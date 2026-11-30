<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisDokumen extends Model
{
    use HasFactory;

    protected $table = 'm_jenis_dokumen';

    protected $fillable = [
        'kode_dokumen',
        'nama_dokumen',
        'deskripsi',
        'tipe_file_default',
        'max_size_kb_default',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'max_size_kb_default' => 'integer',
            'is_aktif'            => 'boolean',
        ];
    }

    public function syaratLayanan(): HasMany
    {
        return $this->hasMany(SyaratLayanan::class, 'jenis_dokumen_id');
    }
}

