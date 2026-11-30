<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Stok fisik (jumlah_tersedia) kini berkurang saat barang diserahkan ("Sedang Dipinjam"),
 * bukan saat peminjaman disetujui. Peminjaman lama berstatus "Disetujui" sudah terlanjur
 * mengurangi stok, jadi jumlahnya dikembalikan agar tidak terpotong dua kali saat diserahkan.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->sesuaikan(+1);
    }

    public function down(): void
    {
        $this->sesuaikan(-1);
    }

    private function sesuaikan(int $arah): void
    {
        $perBarang = DB::table('t_peminjaman_inventaris')
            ->where('status', 'Disetujui')
            ->groupBy('barang_inventaris_id')
            ->selectRaw('barang_inventaris_id, SUM(jumlah_pinjam) as total')
            ->pluck('total', 'barang_inventaris_id');

        foreach ($perBarang as $barangId => $total) {
            $barang = DB::table('m_barang_inventaris')->where('id', $barangId)->first(['jumlah_total', 'jumlah_tersedia']);
            if (!$barang) {
                continue;
            }

            $baru = (int) $barang->jumlah_tersedia + ($arah * (int) $total);
            $baru = max(0, min((int) $barang->jumlah_total, $baru));

            DB::table('m_barang_inventaris')->where('id', $barangId)->update(['jumlah_tersedia' => $baru]);
        }
    }
};
