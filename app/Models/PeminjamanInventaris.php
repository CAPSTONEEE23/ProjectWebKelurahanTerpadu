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
        'tanggal_mulai',
        'tanggal_selesai_rencana',
        'tanggal_kembali_aktual',
        'status',
        'kondisi_sebelum',
        'kondisi_sesudah',
        'catatan_petugas',
        'petugas_id',
    ];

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
        return $this->belongsTo(BarangInventaris::class, 'barang_inventaris_id');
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
        return match($this->status) {
            'Diajukan' => 'bg-blue-100 text-blue-800 border-blue-200',
            'Disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
            'Sedang Dipinjam' => 'bg-amber-100 text-amber-800 border-amber-200',
            'Dikembalikan' => 'bg-slate-100 text-slate-800 border-slate-200',
            default => 'bg-slate-100 text-slate-800 border-slate-200',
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
