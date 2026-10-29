<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisLayanan extends Model
{
    use HasFactory;

    protected $table = 'jenis_layanan';

    protected $fillable = [
        'kode_layanan',
        'nama_layanan',
        'slug',
        'deskripsi',
        'estimasi_hari',
        'biaya',
        'perlu_persetujuan_lurah',
        'icon',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
            'perlu_persetujuan_lurah' => 'boolean',
            'biaya' => 'decimal:2',
            'estimasi_hari' => 'integer',
        ];
    }

    public function syarat(): HasMany
    {
        return $this->hasMany(SyaratLayanan::class, 'jenis_layanan_id')->orderBy('urutan');
    }

    public function permohonan(): HasMany
    {
        return $this->hasMany(PermohonanLayanan::class, 'jenis_layanan_id');
    }
}
