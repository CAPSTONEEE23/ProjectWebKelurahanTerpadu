<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SyaratLayanan extends Model
{
    use HasFactory;

    protected $table = 'm_syarat_layanan';

    protected $fillable = [
        'jenis_layanan_id',
        'jenis_dokumen_id',
        'nama_syarat',
        'keterangan',
        'is_wajib',
        'tipe_file',
        'max_size_kb',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'is_wajib' => 'boolean',
            'max_size_kb' => 'integer',
            'urutan' => 'integer',
        ];
    }

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class, 'jenis_layanan_id');
    }

    public function jenisDokumen(): BelongsTo
    {
        return $this->belongsTo(JenisDokumen::class, 'jenis_dokumen_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPermohonan::class, 'syarat_layanan_id');
    }

    protected static function booted(): void
    {
        static::saving(function (SyaratLayanan $syarat) {
            try {
                if (!empty($syarat->nama_syarat) && empty($syarat->jenis_dokumen_id)) {
                    $nama = strtolower($syarat->nama_syarat);
                    $kode = 'DOK-08';
                    if (str_contains($nama, 'ktp')) {
                        $kode = 'DOK-01';
                    } elseif (str_contains($nama, 'kartu keluarga') || str_contains($nama, '(kk)')) {
                        $kode = 'DOK-02';
                    } elseif (str_contains($nama, 'pas foto')) {
                        $kode = 'DOK-03';
                    } elseif (str_contains($nama, 'rs / puskesmas')) {
                        $kode = 'DOK-07';
                    } elseif (str_contains($nama, 'foto')) {
                        $kode = 'DOK-06';
                    } elseif (str_contains($nama, 'pernyataan')) {
                        $kode = 'DOK-05';
                    } elseif (str_contains($nama, 'pengantar')) {
                        $kode = 'DOK-04';
                    }

                    $dok = JenisDokumen::where('kode_dokumen', $kode)->first();
                    if ($dok) {
                        $syarat->jenis_dokumen_id = $dok->id;
                    }
                }
            } catch (\Throwable $e) {
            }
        });
    }
}
