<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPermohonan extends Model
{
    use HasFactory;

    protected $table = 't_dokumen_permohonan';

    protected $fillable = [
        'permohonan_layanan_id',
        'syarat_layanan_id',
        'nama_file_asli',
        'path_file',
        'ukuran_file',
        'tipe_mime',
        'status_validasi',
        'catatan_validasi',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(PermohonanLayanan::class, 'permohonan_layanan_id');
    }

    public function syarat(): BelongsTo
    {
        return $this->belongsTo(SyaratLayanan::class, 'syarat_layanan_id');
    }
}
