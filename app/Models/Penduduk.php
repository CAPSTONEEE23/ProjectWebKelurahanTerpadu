<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penduduk extends Model
{
    protected $table = 'm_penduduk';

    public const AGAMA_LIST = [
        'Islam',
        'Kristen',
        'Katolik',
        'Hindu',
        'Buddha',
        'Konghucu',
        'Kepercayaan Terhadap Tuhan YME',
    ];

    public const STATUS_PERKAWINAN_LIST = [
        'Belum Kawin',
        'Kawin',
        'Cerai Hidup',
        'Cerai Mati',
    ];

    protected $fillable = [
        'nik',
        'no_kk',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'status_perkawinan',
        'pekerjaan',
        'kewarganegaraan',
        'alamat',
        'rt',
        'rw',
        'status_domisili',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'is_aktif' => 'boolean',
        ];
    }

    /**
     * Akun portal warga yang tertaut berdasarkan NIK (jika sudah mendaftar).
     */
    public function akun(): HasOne
    {
        return $this->hasOne(User::class, 'nik', 'nik');
    }

    /**
     * Bentuk baku nama untuk pencocokan: huruf besar, tanpa tanda baca, spasi tunggal.
     * "  rizky   PRATAMA " dan "Rizky Pratama" dianggap sama.
     */
    public static function bentukBakuNama(?string $nama): string
    {
        $nama = preg_replace('/[^\p{L}\p{N}\s]/u', '', (string) $nama);

        return mb_strtoupper(trim(preg_replace('/\s+/u', ' ', $nama)));
    }

    public function namaCocok(?string $nama): bool
    {
        return self::bentukBakuNama($nama) !== '' && self::bentukBakuNama($nama) === self::bentukBakuNama($this->nama_lengkap);
    }

    /**
     * Scope penduduk yang berstatus aktif di Kelurahan Poris Jaya.
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_aktif', true);
    }

    /**
     * Masking nama untuk respons publik Cek NIK agar menjaga privasi (UU PDP).
     * Contoh: "Rizky Pratama" -> "R**** P******"
     */
    public function getNamaTersamarAttribute(): string
    {
        $kata = preg_split('/\s+/', trim($this->nama_lengkap)) ?: [];
        $masked = array_map(function (string $k) {
            $len = mb_strlen($k);
            if ($len <= 1) {
                return $k;
            }
            if ($len === 2) {
                return mb_substr($k, 0, 1) . '*';
            }

            return mb_substr($k, 0, 1) . str_repeat('*', min($len - 1, 5));
        }, $kata);

        return implode(' ', $masked);
    }
}
