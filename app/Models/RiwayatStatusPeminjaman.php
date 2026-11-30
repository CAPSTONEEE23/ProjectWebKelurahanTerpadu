<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatusPeminjaman extends Model
{
    use HasFactory;

    protected $table = 't_riwayat_status_peminjaman';

    protected $fillable = [
        'peminjaman_inventaris_id',
        'user_id',
        'status_sebelumnya',
        'status_baru',
        'kondisi_barang',
        'keterangan',
    ];

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(PeminjamanInventaris::class, 'peminjaman_inventaris_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

