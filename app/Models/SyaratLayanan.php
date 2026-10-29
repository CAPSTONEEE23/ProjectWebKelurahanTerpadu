<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SyaratLayanan extends Model
{
    use HasFactory;

    protected $table = 'syarat_layanan';

    protected $fillable = [
        'jenis_layanan_id',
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

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPermohonan::class, 'syarat_layanan_id');
    }
}
