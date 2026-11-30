<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $table = 'm_roles';

    protected $fillable = [
        'nama_role',
        'display_name',
        'deskripsi',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }

    public function roleHakAkses(): HasMany
    {
        return $this->hasMany(RoleHakAkses::class, 'role_id');
    }

    public function hakAkses(): BelongsToMany
    {
        return $this->belongsToMany(HakAkses::class, 'c_role_hak_akses', 'role_id', 'hak_akses_id')
            ->withPivot(['can_view', 'can_create', 'can_update', 'can_delete', 'can_approve'])
            ->withTimestamps();
    }
}
