<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipSuratKeluar extends Model
{
    use HasFactory;

    protected $table = 't_arsip_surat_keluar';

    protected $fillable = [
        'permohonan_layanan_id',
        'nomor_surat_resmi',
        'tahun_surat',
        'nomor_urut',
        'tanggal_terbit',
        'pejabat_penandatangan',
        'nip_penandatangan',
        'jabatan_penandatangan',
        'diterbitkan_oleh',
        'file_arsip',
        'kode_verifikasi',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'tahun_surat'    => 'integer',
            'nomor_urut'     => 'integer',
        ];
    }

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(PermohonanLayanan::class, 'permohonan_layanan_id');
    }

    public function petugasPenerbit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diterbitkan_oleh');
    }
}

