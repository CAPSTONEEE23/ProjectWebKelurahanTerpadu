<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangInventaris extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'm_barang_inventaris';

    protected $fillable = [
        'kategori_inventaris_id',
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

    public function kategoriInventaris(): BelongsTo
    {
        return $this->belongsTo(KategoriInventaris::class, 'kategori_inventaris_id');
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(PeminjamanInventaris::class, 'barang_inventaris_id');
    }

    protected static function booted(): void
    {
        static::saving(function (BarangInventaris $barang) {
            // Stok tersedia tidak boleh negatif atau melebihi jumlah unit yang dimiliki.
            if ($barang->jumlah_total !== null && $barang->jumlah_tersedia !== null) {
                $barang->jumlah_tersedia = max(0, min((int) $barang->jumlah_tersedia, (int) $barang->jumlah_total));
            }

            try {
                if (!empty($barang->kategori) && empty($barang->kategori_inventaris_id)) {
                    $kat = KategoriInventaris::where('nama_kategori', $barang->kategori)->first();
                    if ($kat) {
                        $barang->kategori_inventaris_id = $kat->id;
                    }
                }
            } catch (\Throwable $e) {
            }
        });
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
