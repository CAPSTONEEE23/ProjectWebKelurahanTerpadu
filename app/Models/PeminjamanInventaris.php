<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeminjamanInventaris extends Model
{
    use HasFactory;

    protected $table = 't_peminjaman_inventaris';

    protected $fillable = [
        'nomor_peminjaman',
        'user_id',
        'barang_inventaris_id',
        'jumlah_pinjam',
        'tujuan_peminjaman',
        'surat_permohonan',
        'nama_surat_asli',
        'tanggal_mulai',
        'tanggal_selesai_rencana',
        'tanggal_kembali_aktual',
        'status',
        'kondisi_sebelum',
        'kondisi_sesudah',
        'catatan_petugas',
        'petugas_id',
    ];

    /** Status yang mengikat unit barang pada rentang tanggalnya. */
    public const STATUS_MENGIKAT_JADWAL = ['Diajukan', 'Disetujui', 'Sedang Dipinjam'];

    /**
     * Jumlah unit suatu barang yang sudah terikat jadwal lain pada rentang [mulai, selesai].
     * Barang yang terlambat dikembalikan (masih "Sedang Dipinjam" melewati rencana) tetap dianggap terpakai.
     */
    public static function unitTerpesan(int $barangId, string $mulai, string $selesai, array $status = self::STATUS_MENGIKAT_JADWAL, ?int $kecualiId = null): int
    {
        $hariIni = now()->toDateString();

        // whereDate: dibandingkan sebagai tanggal (bukan teks) agar hasilnya sama di MySQL maupun SQLite,
        // termasuk saat rentang bersinggungan tepat di hari yang sama.
        return (int) static::where('barang_inventaris_id', $barangId)
            ->whereIn('status', $status)
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->whereDate('tanggal_mulai', '<=', $selesai)
            ->where(function ($q) use ($mulai, $hariIni) {
                $q->whereDate('tanggal_selesai_rencana', '>=', $mulai)
                  ->orWhere(fn ($terlambat) => $terlambat->where('status', 'Sedang Dipinjam')->whereDate('tanggal_selesai_rencana', '<', $hariIni));
            })
            ->sum('jumlah_pinjam');
    }

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai_rencana' => 'date',
            'tanggal_kembali_aktual' => 'date',
            'jumlah_pinjam' => 'integer',
        ];
    }

    public function peminjam(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function warga(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(BarangInventaris::class, 'barang_inventaris_id')->withTrashed();
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusPeminjaman::class, 'peminjaman_inventaris_id')->latest();
    }

    public function getStatusBadgeAttribute(): string
    {
        if ($this->dibatalkanPemohon()) {
            return 'bg-slate-100 text-slate-700 border-slate-200';
        }

        return match($this->status) {
            'Diajukan'                   => 'bg-amber-50 text-amber-800 border-amber-200',
            'Sedang Dipinjam'            => 'bg-blue-50 text-blue-800 border-blue-200',
            'Disetujui'                  => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'Dikembalikan', 'Selesai'    => 'bg-emerald-100 text-emerald-900 border-emerald-300',
            'Ditolak', 'Dibatalkan'      => 'bg-rose-50 text-rose-800 border-rose-200',
            default                      => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    /**
     * Apakah peminjaman dibatalkan sendiri oleh pemohon (status tersendiri, bukan penolakan).
     */
    public function dibatalkanPemohon(): bool
    {
        return $this->status === 'Dibatalkan';
    }

    public function getLabelStatusAttribute(): string
    {
        if ($this->dibatalkanPemohon()) {
            return 'Dibatalkan';
        }

        return match ($this->status) {
            'Diajukan'        => 'Menunggu Persetujuan',
            'Sedang Dipinjam' => 'Sedang Digunakan',
            'Dikembalikan'    => 'Selesai',
            default           => $this->status,
        };
    }

    public function getDurasiHariAttribute(): int
    {
        if (!$this->tanggal_mulai || !$this->tanggal_selesai_rencana) {
            return 1;
        }

        return max(1, $this->tanggal_mulai->diffInDays($this->tanggal_selesai_rencana) + 1);
    }
}
