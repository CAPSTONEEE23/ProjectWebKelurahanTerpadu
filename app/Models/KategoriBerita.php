<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriBerita extends Model
{
    use HasFactory;

    protected $table = 'm_kategori_berita';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'slug',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
        ];
    }

    public function berita(): HasMany
    {
        return $this->hasMany(BeritaKelurahan::class, 'kategori_berita_id');
    }
}

