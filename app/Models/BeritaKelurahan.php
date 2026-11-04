<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BeritaKelurahan extends Model
{
    protected $table = 't_berita_kelurahan';

    protected $fillable = [
        'kategori_berita_id',
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'konten',
        'gambar',
        'penulis_id',
        'is_publikasi',
        'dilihat',
        'published_at',
    ];

    protected $casts = [
        'is_publikasi' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function penulis()
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }

    public function kategoriBerita()
    {
        return $this->belongsTo(KategoriBerita::class, 'kategori_berita_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            try {
                if (!empty($model->kategori) && empty($model->kategori_berita_id)) {
                    $kat = KategoriBerita::where('nama_kategori', $model->kategori)->first();
                    if ($kat) {
                        $model->kategori_berita_id = $kat->id;
                    }
                }
            } catch (\Throwable $e) {
            }
        });

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $baseSlug = Str::slug($model->judul);
                $slug = $baseSlug;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
                $model->slug = $slug;
            }
            if (empty($model->published_at) && $model->is_publikasi) {
                $model->published_at = now();
            }
        });
    }
}
