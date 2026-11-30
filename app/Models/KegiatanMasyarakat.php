<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KegiatanMasyarakat extends Model
{
    use HasFactory;

    protected $table = 't_kegiatan_masyarakat';

    protected $fillable = [
        'kategori_kegiatan_id',
        'kategori',
        'nama_kegiatan',
        'slug',
        'deskripsi',
        'tanggal_kegiatan',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'penyelenggara',
        'foto_kegiatan',
        'is_publikasi',
        'penulis_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'is_publikasi' => 'boolean',
        ];
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }

    public function kategoriKegiatan(): BelongsTo
    {
        return $this->belongsTo(KategoriKegiatan::class, 'kategori_kegiatan_id');
    }

    protected static function booted(): void
    {
        static::saving(function (KegiatanMasyarakat $kegiatan) {
            try {
                if (!empty($kegiatan->kategori) && empty($kegiatan->kategori_kegiatan_id)) {
                    $kat = KategoriKegiatan::where('nama_kategori', $kegiatan->kategori)->first();
                    if ($kat) {
                        $kegiatan->kategori_kegiatan_id = $kat->id;
                    }
                }
            } catch (\Throwable $e) {
            }
        });
    }
}

