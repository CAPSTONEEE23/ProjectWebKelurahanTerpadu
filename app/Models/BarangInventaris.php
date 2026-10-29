<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangInventaris extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'barang_inventaris';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'jumlah_total',
        'jumlah_tersedia',
        'kondisi',
        'foto_barang',
        'lokasi_penyimpanan',
        'dapat_dipinjam',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'dapat_dipinjam' => 'boolean',
            'jumlah_total' => 'integer',
            'jumlah_tersedia' => 'integer',
        ];
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(PeminjamanInventaris::class, 'barang_inventaris_id');
    }

    public function getKondisiBadgeAttribute(): string
    {
        return match($this->kondisi) {
            'Baik' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Rusak Ringan' => 'bg-amber-100 text-amber-800 border-amber-200',
            'Rusak Berat' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-800 border-slate-200',
        };
    }

    public function getIsTersediaAttribute(): bool
    {
        return $this->dapat_dipinjam && $this->jumlah_tersedia > 0;
    }
}
