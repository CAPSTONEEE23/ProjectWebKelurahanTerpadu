<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengaduanMasyarakat extends Model
{
    use HasFactory;

    protected $table = 't_pengaduan_masyarakat';

    protected $fillable = [
        'nomor_pengaduan',
        'user_id',
        'kategori_pengaduan_id',
        'judul_pengaduan',
        'kategori',
        'isi_laporan',
        'lokasi_kejadian',
        'latitude',
        'longitude',
        'foto_lampiran',
        'status',
        'is_anonim',
    ];

    protected function casts(): array
    {
        return [
            'is_anonim' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategoriPengaduan(): BelongsTo
    {
        return $this->belongsTo(KategoriPengaduan::class, 'kategori_pengaduan_id');
    }

    public function tindakLanjut(): HasMany
    {
        return $this->hasMany(TindakLanjutPengaduan::class, 'pengaduan_masyarakat_id')->latest();
    }

    public function dokumenLampiran(): HasMany
    {
        return $this->hasMany(DokumenPengaduan::class, 'pengaduan_masyarakat_id')->latest();
    }

    protected static function booted(): void
    {
        static::saving(function (PengaduanMasyarakat $pengaduan) {
            try {
                if (!empty($pengaduan->kategori) && empty($pengaduan->kategori_pengaduan_id)) {
                    $kat = KategoriPengaduan::where('nama_kategori', $pengaduan->kategori)->first();
                    if ($kat) {
                        $pengaduan->kategori_pengaduan_id = $kat->id;
                    }
                }
            } catch (\Throwable $e) {
            }
        });
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'Diajukan' => 'bg-blue-100 text-blue-800 border-blue-200',
            'Diverifikasi' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'Ditindaklanjuti' => 'bg-purple-100 text-purple-800 border-purple-200',
            'Diteruskan ke Instansi Terkait' => 'bg-amber-100 text-amber-800 border-amber-200',
            'Selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-800 border-slate-200',
        };
    }
}
