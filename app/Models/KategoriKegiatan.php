<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriKegiatan extends Model
{
    use HasFactory;

    protected $table = 'm_kategori_kegiatan';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'slug',
        'warna_badge',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
        ];
    }

    public function kegiatan(): HasMany
    {
        return $this->hasMany(KegiatanMasyarakat::class, 'kategori_kegiatan_id');
    }
}

