<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TindakLanjutPengaduan extends Model
{
    use HasFactory;

    protected $table = 't_tindak_lanjut_pengaduan';

    protected $fillable = [
        'pengaduan_masyarakat_id',
        'petugas_id',
        'status_pengaduan',
        'tindakan',
        'keterangan',
        'foto_bukti_tindak_lanjut',
    ];

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(PengaduanMasyarakat::class, 'pengaduan_masyarakat_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
