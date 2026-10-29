<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermohonanLayanan extends Model
{
    use HasFactory;

    protected $table = 'permohonan_layanan';

    protected $fillable = [
        'nomor_tiket',
        'user_id',
        'jenis_layanan_id',
        'catatan_pemohon',
        'status',
        'catatan_petugas',
        'petugas_id',
        'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_selesai' => 'datetime',
        ];
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class, 'jenis_layanan_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPermohonan::class, 'permohonan_layanan_id');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusPermohonan::class, 'permohonan_layanan_id')->latest();
    }

    /**
     * Badge status color helper
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'Diajukan' => 'bg-blue-100 text-blue-800 border-blue-200',
            'Perlu Perbaikan' => 'bg-amber-100 text-amber-800 border-amber-200',
            'Diverifikasi' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'Diproses' => 'bg-purple-100 text-purple-800 border-purple-200',
            'Selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-800 border-slate-200',
        };
    }
}
