<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WilayahRt extends Model
{
    use HasFactory;

    protected $table = 'm_wilayah_rt';

    protected $fillable = [
        'wilayah_rw_id',
        'nomor_rt',
        'nama_ketua_rt',
        'no_hp_ketua_rt',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
        ];
    }

    public function rw(): BelongsTo
    {
        return $this->belongsTo(WilayahRw::class, 'wilayah_rw_id');
    }

    public function warga(): HasMany
    {
        return $this->hasMany(User::class, 'wilayah_rt_id');
    }
}

