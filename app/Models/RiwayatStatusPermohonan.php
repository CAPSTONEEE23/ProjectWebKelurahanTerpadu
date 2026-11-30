<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatusPermohonan extends Model
{
    use HasFactory;

    protected $table = 't_riwayat_status_permohonan';

    protected $fillable = [
        'permohonan_layanan_id',
        'user_id',
        'status_sebelumnya',
        'status_baru',
        'keterangan',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(PermohonanLayanan::class, 'permohonan_layanan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
