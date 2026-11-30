<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriInventaris extends Model
{
    use HasFactory;

    protected $table = 'm_kategori_inventaris';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'slug',
        'deskripsi',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
        ];
    }

    public function barang(): HasMany
    {
        return $this->hasMany(BarangInventaris::class, 'kategori_inventaris_id');
    }
}

