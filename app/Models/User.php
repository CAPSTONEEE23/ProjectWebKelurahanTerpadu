<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable implements MustVerifyEmail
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

    /**
     * Biodata kependudukan lengkap dari master m_penduduk berdasarkan NIK.
     */
    public function penduduk(): HasOne
    {
        return $this->hasOne(Penduduk::class, 'nik', 'nik');
    }

    /**
     * Alasan warga belum boleh mengajukan layanan baru (surat / peminjaman), atau null bila boleh.
     * Layanan hanya untuk pemilik NIK yang tercatat dan masih aktif di data kependudukan kelurahan;
     * penduduk yang sudah pindah atau meninggal dinonaktifkan petugas di menu Data Penduduk.
     */
    public function alasanTidakBolehMengajukanLayanan(): ?string
    {
        $penduduk = $this->penduduk;

        if (!$penduduk) {
            return 'Akun Anda belum tertaut dengan data kependudukan Kelurahan Poris Jaya, sehingga belum dapat mengajukan layanan. '
                . 'Silakan datang ke loket kelurahan dengan membawa KTP-el dan Kartu Keluarga.';
        }

        if (!$penduduk->is_aktif) {
            return 'Data kependudukan Anda berstatus tidak aktif di Kelurahan Poris Jaya (misalnya sudah pindah domisili), '
                . 'sehingga belum dapat mengajukan layanan baru. Silakan hubungi loket kelurahan dengan membawa KTP-el dan Kartu Keluarga.';
        }

        return null;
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
                            $user->wilayah_rt_id = $rtModel?->id;
                        } else {
                            $user->wilayah_rt_id = null;
                        }
                    } else {
                        $user->wilayah_rw_id = null;
                        $user->wilayah_rt_id = null;
                    }
                } else {
                    $user->wilayah_rw_id = null;
                    $user->wilayah_rt_id = null;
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

    /**
     * Apakah pengguna ini satu-satunya admin yang masih aktif?
     * Admin seperti ini tidak boleh diturunkan, dinonaktifkan, atau dihapus agar sistem tidak terkunci.
     */
    public static function adalahAdminAktifTerakhir(User $user): bool
    {
        if (!$user->isAdmin() || !$user->is_aktif) {
            return false;
        }

        return !static::query()
            ->where('id', '!=', $user->id)
            ->where('is_aktif', true)
            ->whereHas('role', fn ($q) => $q->where('nama_role', 'admin'))
            ->exists();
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

    /**
     * Ambil angka dari penulisan nomor RT/RW ("005", "5", "RW 05" -> 5). Kosong -> null.
     * Dipakai agar perbandingan wilayah tidak bergantung pada format penulisan.
     */
    public static function nomorWilayah(?string $nilai): ?int
    {
        $digit = preg_replace('/\D/', '', (string) $nilai);

        return $digit === '' ? null : (int) $digit;
    }

    /**
     * Apakah pengurus RT/RW ini berwenang atas warga tersebut?
     * - Ketua RW: seluruh warga di RW-nya.
     * - Ketua RT: hanya warga di RT dan RW-nya.
     * Pengurus yang belum memiliki data RW tidak berwenang atas siapa pun.
     */
    public function berwenangAtasWarga(?User $warga): bool
    {
        if (!$warga || !$this->isRtRw()) {
            return false;
        }

        $rwSaya = static::nomorWilayah($this->rw);
        if ($rwSaya === null) {
            return false;
        }

        $rwWarga = static::nomorWilayah($warga->rw);
        $satuRw = ($rwWarga !== null && $rwWarga === $rwSaya)
            || ($this->wilayah_rw_id && $this->wilayah_rw_id === $warga->wilayah_rw_id);
        if (!$satuRw) {
            return false;
        }

        $rtSaya = static::nomorWilayah($this->rt);
        if ($rtSaya === null) {
            return true; // Ketua RW
        }

        return static::nomorWilayah($warga->rt) === $rtSaya;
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

    /**
     * Format NIK tersamarkan untuk keamanan tampilan informasi (contoh: 3671********0003)
     */
    public function getMaskedNikAttribute(): string
    {
        $nik = trim((string) ($this->nik ?? ''));
        if ($nik === '') {
            return '-';
        }

        $len = strlen($nik);
        if ($len <= 8) {
            return substr($nik, 0, 2) . str_repeat('*', max(0, $len - 4)) . substr($nik, -2);
        }

        return substr($nik, 0, 4) . str_repeat('*', $len - 8) . substr($nik, -4);
    }

    /**
     * URL foto profil jika pengguna sudah mengunggah dan berkasnya tersedia di disk publik.
     */
    public function getFotoProfilUrlAttribute(): ?string
    {
        static $existsCache = [];

        $path = trim((string) ($this->foto_profil ?? ''));
        if ($path === '') {
            return null;
        }

        if (!array_key_exists($path, $existsCache)) {
            $existsCache[$path] = Storage::disk('public')->exists($path);
        }

        return $existsCache[$path] ? asset('storage/' . ltrim($path, '/')) : null;
    }

    /**
     * Email pemulihan kata sandi memakai templat berbahasa Indonesia.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \App\Notifications\ResetKataSandi($token));
    }

    /**
     * Email verifikasi pendaftaran memakai templat berbahasa Indonesia.
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new \App\Notifications\VerifikasiEmailWarga);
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
