<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoleHakAkses extends Model
{
    use HasFactory;

    protected $table = 'c_role_hak_akses';

    protected $fillable = [
        'role_id',
        'hak_akses_id',
        'can_view',
        'can_create',
        'can_update',
        'can_delete',
        'can_approve',
    ];

    protected function casts(): array
    {
        return [
            'can_view'    => 'boolean',
            'can_create'  => 'boolean',
            'can_update'  => 'boolean',
            'can_delete'  => 'boolean',
            'can_approve' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function hakAkses(): BelongsTo
    {
        return $this->belongsTo(HakAkses::class, 'hak_akses_id');
    }
}

