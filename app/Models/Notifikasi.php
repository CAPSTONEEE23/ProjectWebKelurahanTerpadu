<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 't_notifikasi';

    protected $fillable = [
        'user_id',
        'judul',
        'pesan',
        'link_url',
        'tipe',
        'is_dibaca',
    ];

    protected function casts(): array
    {
        return [
            'is_dibaca' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Kirim notifikasi yang sama ke banyak pengguna dengan satu kali penyimpanan
     * (bukan satu per satu), agar tetap cepat walau penerimanya banyak.
     */
    public static function kirimKeBanyak(iterable $userIds, string $judul, string $pesan, ?string $linkUrl = null, string $tipe = 'info'): int
    {
        $sekarang = now();
        $baris = collect($userIds)->unique()->map(fn ($id) => [
            'user_id'    => (int) $id,
            'judul'      => $judul,
            'pesan'      => $pesan,
            'link_url'   => $linkUrl,
            'tipe'       => $tipe,
            'is_dibaca'  => false,
            'created_at' => $sekarang,
            'updated_at' => $sekarang,
        ])->values()->all();

        if ($baris) {
            self::insert($baris);
        }

        return count($baris);
    }

    /**
     * Kirim notifikasi ke seluruh pengguna aktif dengan peran tertentu (mis. 'petugas', 'lurah').
     */
    public static function kirimKePeran(string $peran, string $judul, string $pesan, ?string $linkUrl = null, string $tipe = 'info'): int
    {
        $ids = User::where('is_aktif', true)
            ->whereHas('role', fn ($r) => $r->where('nama_role', $peran))
            ->pluck('id');

        return self::kirimKeBanyak($ids, $judul, $pesan, $linkUrl, $tipe);
    }

    /**
     * Kirim notifikasi ke pengurus kewilayahan aktif (Ketua RT, Ketua RW, atau keduanya)
     * yang berwenang atas warga tertentu.
     *
     * @param  string  $tingkat  'rt' | 'rw' | 'semua'
     */
    public static function kirimKePengurusWilayah(User $warga, string $tingkat, string $judul, string $pesan, ?string $linkUrl = null, string $tipe = 'info'): int
    {
        $pengurusAktif = User::with('role')
            ->where('is_aktif', true)
            ->whereHas('role', fn ($r) => $r->where('nama_role', 'rt_rw'))
            ->get();

        $ids = $pengurusAktif
            ->filter(function (User $pengurus) use ($warga, $tingkat) {
                if (!$pengurus->berwenangAtasWarga($warga)) {
                    return false;
                }

                return match ($tingkat) {
                    'rt'    => $pengurus->isKetuaRt(),
                    'rw'    => !$pengurus->isKetuaRt(),
                    default => true,
                };
            })
            ->pluck('id');

        return self::kirimKeBanyak($ids, $judul, $pesan, $linkUrl, $tipe);
    }

    /**
     * Helper cepat untuk mengirim notifikasi ke user
     */
    public static function kirim(int $userId, string $judul, string $pesan, ?string $linkUrl = null, string $tipe = 'info'): self
    {
        return self::create([
            'user_id' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'link_url' => $linkUrl,
            'tipe' => $tipe,
            'is_dibaca' => false,
        ]);
    }
}

