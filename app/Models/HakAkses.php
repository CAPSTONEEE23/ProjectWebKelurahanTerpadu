<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HakAkses extends Model
{
    use HasFactory;

    protected $table = 'c_hak_akses';

    protected $fillable = [
        'kode_akses',
        'nama_modul',
        'grup_menu',
        'url_path',
        'deskripsi',
        'urutan',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'urutan'   => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    public function roleHakAkses(): HasMany
    {
        return $this->hasMany(RoleHakAkses::class, 'hak_akses_id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'c_role_hak_akses', 'hak_akses_id', 'role_id')
            ->withPivot(['can_view', 'can_create', 'can_update', 'can_delete', 'can_approve'])
            ->withTimestamps();
    }
}

