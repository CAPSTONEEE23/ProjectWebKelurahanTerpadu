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

    protected $table = 'm_users';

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
        'wilayah_rw_id',
        'wilayah_rt_id',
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
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function wilayahRw(): BelongsTo
    {
        return $this->belongsTo(WilayahRw::class, 'wilayah_rw_id');
    }

    public function wilayahRt(): BelongsTo
    {
        return $this->belongsTo(WilayahRt::class, 'wilayah_rt_id');
    }

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            try {
                if (!empty($user->rw)) {
                    $nomorRw = str_pad(trim((string) $user->rw), 3, '0', STR_PAD_LEFT);
                    $rwModel = WilayahRw::where('nomor_rw', $nomorRw)->first();
                    if ($rwModel) {
                        $user->wilayah_rw_id = $rwModel->id;
                        if (!empty($user->rt)) {
                            $nomorRt = str_pad(trim((string) $user->rt), 3, '0', STR_PAD_LEFT);
                            $rtModel = WilayahRt::where('wilayah_rw_id', $rwModel->id)
                                ->where('nomor_rt', $nomorRt)
                                ->first();
                            if ($rtModel) {
                                $user->wilayah_rt_id = $rtModel->id;
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Abaikan jika tabel belum dimigrasikan saat proses bootstrap awal
            }
        });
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

    public function isRtRw(): bool
    {
        return $this->role && $this->role->nama_role === 'rt_rw';
    }

    public function isKetuaRt(): bool
    {
        return $this->isRtRw() && !empty(trim((string) $this->rt));
    }

    public function isKetuaRw(): bool
    {
        return $this->isRtRw() && empty(trim((string) $this->rt));
    }

    public function getLabelJabatanWilayahAttribute(): string
    {
        $rw = str_pad(trim((string) ($this->rw ?? '005')), 3, '0', STR_PAD_LEFT);
        if (!empty(trim((string) $this->rt))) {
            $rt = str_pad(trim((string) $this->rt), 3, '0', STR_PAD_LEFT);
            return "Ketua RT {$rt} (RW {$rw})";
        }
        return "Ketua RW {$rw}";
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
