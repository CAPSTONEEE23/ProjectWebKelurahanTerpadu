<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriPengaduan extends Model
{
    use HasFactory;

    protected $table = 'm_kategori_pengaduan';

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

