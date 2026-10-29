<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'nik',
        'no_hp',
        'alamat',
        'rt',
        'rw',
        'foto_profil',
        'is_aktif',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_aktif' => 'boolean',
        ];
    }

    /**
     * Relasi ke Role
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Helper Role Checking
     */
    public function isAdmin(): bool
    {
        return $this->role && $this->role->nama_role === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->role && $this->role->nama_role === 'petugas';
    }

    public function isWarga(): bool
    {
        return $this->role && $this->role->nama_role === 'warga';
    }

    public function isLurah(): bool
    {
        return $this->role && $this->role->nama_role === 'lurah';
    }

    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return $this->role && in_array($this->role->nama_role, $roles, true);
        }
        return $this->role && $this->role->nama_role === $roles;
    }

    public function permohonanLayanan(): HasMany
    {
        return $this->hasMany(PermohonanLayanan::class, 'user_id');
    }

    public function pengaduanMasyarakat(): HasMany
    {
        return $this->hasMany(PengaduanMasyarakat::class, 'user_id');
    }

    public function peminjamanInventaris(): HasMany
    {
        return $this->hasMany(PeminjamanInventaris::class, 'user_id');
    }
}
