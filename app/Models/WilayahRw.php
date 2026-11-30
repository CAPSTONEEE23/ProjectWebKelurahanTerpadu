<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WilayahRw extends Model
{
    use HasFactory;

    protected $table = 'm_wilayah_rw';

    protected $fillable = [
        'nomor_rw',
        'nama_ketua_rw',
        'no_hp_ketua_rw',
        'alamat_sekretariat',
        'latitude',
        'longitude',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_aktif' => 'boolean',
        ];
    }

    public function rtList(): HasMany
    {
        return $this->hasMany(WilayahRt::class, 'wilayah_rw_id')->orderBy('nomor_rt');
    }

    public function warga(): HasMany
    {
        return $this->hasMany(User::class, 'wilayah_rw_id');
    }
}

