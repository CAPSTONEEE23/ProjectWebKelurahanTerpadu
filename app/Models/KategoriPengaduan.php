<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriPengaduan extends Model
{
    use HasFactory;

    protected $table = 'm_kategori_pengaduan';

    /** Cadangan bila tabel master masih kosong (mis. pemasangan baru sebelum seeding). */
    public const BAWAAN = [
        'Infrastruktur',
        'Kebersihan & Lingkungan',
        'Ketertiban & Keamanan',
        'Pelayanan Administrasi',
        'Sosial & Kemasyarakatan',
        'Lainnya',
    ];

    /**
     * Nama kategori yang aktif sesuai pengaturan admin (satu-satunya sumber daftar kategori pengaduan).
     */
    public static function daftarNama(): array
    {
        $nama = static::where('is_aktif', true)->orderBy('id')->pluck('nama_kategori')->all();

        return $nama ?: self::BAWAAN;
    }

    /**
     * Untuk filter petugas: kategori aktif ditambah kategori yang sudah terpakai pada pengaduan lama,
     * agar pengaduan dengan kategori yang kini dinonaktifkan tetap bisa disaring.
     */
    public static function daftarNamaUntukFilter(): array
    {
        $terpakai = PengaduanMasyarakat::query()->whereNotNull('kategori')->distinct()->pluck('kategori')->all();

        return array_values(array_unique(array_merge(static::daftarNama(), $terpakai)));
    }

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'slug',
        'deskripsi',
        'icon',
        'estimasi_tl_hari',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'estimasi_tl_hari' => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    public function pengaduan(): HasMany
    {
        return $this->hasMany(PengaduanMasyarakat::class, 'kategori_pengaduan_id');
    }
}

