<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPengaduan extends Model
{
    use HasFactory;

    protected $table = 't_dokumen_pengaduan';

    protected $fillable = [
        'pengaduan_masyarakat_id',
        'diunggah_oleh',
        'jenis_dokumen_lampiran',
        'nama_file_asli',
        'path_file',
        'ukuran_file',
        'tipe_mime',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'ukuran_file' => 'integer',
        ];
    }

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(PengaduanMasyarakat::class, 'pengaduan_masyarakat_id');
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diunggah_oleh');
    }
}

