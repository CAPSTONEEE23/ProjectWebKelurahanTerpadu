<?php

namespace Database\Seeders;

use App\Models\BarangInventaris;
use App\Models\PeminjamanInventaris;
use App\Models\RiwayatStatusPeminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $warga = User::where('email', 'warga@porisjaya.go.id')->first();
        $petugas = User::where('email', 'petugas@porisjaya.go.id')->first();

        if (!$warga || !$petugas) {
            return;
        }

        $tenda = BarangInventaris::where('kode_barang', 'INV-TND-001')->first();
        $kursi = BarangInventaris::where('kode_barang', 'INV-KRS-002')->first();
        $sound = BarangInventaris::where('kode_barang', 'INV-SND-003')->first();
        $aula = BarangInventaris::where('kode_barang', 'INV-AUL-004')->first();

        // 1. Peminjaman Disetujui (Tenda)
        if ($tenda) {
            $pinjam1 = PeminjamanInventaris::updateOrCreate(
                ['nomor_peminjaman' => 'PINJAM-202610-0001'],
                [
                    'user_id' => $warga->id,
                    'barang_inventaris_id' => $tenda->id,
                    'jumlah_pinjam' => 2,
                    'tujuan_peminjaman' => 'Kegiatan rutin posyandu balita & lansia Pos Cempaka RW 05 Poris Jaya.',
                    'tanggal_mulai' => now()->addDay(),
                    'tanggal_selesai_rencana' => now()->addDays(2),
                    'status' => 'Disetujui',
                    'kondisi_sebelum' => 'Baik & Bersih',
                    'catatan_petugas' => 'Disetujui. Pengambilan tenda dapat dilakukan H-1 sore di gudang kelurahan.',
                    'petugas_id' => $petugas->id,
                    'created_at' => now()->subDay(),
                ]
            );

            RiwayatStatusPeminjaman::updateOrCreate(
                ['peminjaman_inventaris_id' => $pinjam1->id, 'status_baru' => 'Disetujui'],
                [
                    'user_id' => $petugas->id,
                    'status_sebelumnya' => 'Diajukan',
                    'kondisi_barang' => 'Baik & Bersih',
                    'keterangan' => 'Disetujui. Pengambilan tenda dapat dilakukan H-1 sore di gudang kelurahan.',
                ]
            );
        }

        // 2. Peminjaman Sedang Dipinjam (Sound System)
        if ($sound) {
            PeminjamanInventaris::updateOrCreate(
                ['nomor_peminjaman' => 'PINJAM-202610-0002'],
                [
                    'user_id' => $warga->id,
                    'barang_inventaris_id' => $sound->id,
                    'jumlah_pinjam' => 1,
                    'tujuan_peminjaman' => 'Rapat koordinasi pengurus RT 04 / RW 05 dan persiapan kerja bakti lingkungan.',
                    'tanggal_mulai' => now()->subDay(),
                    'tanggal_selesai_rencana' => now()->addDay(),
                    'status' => 'Sedang Dipinjam',
                    'kondisi_sebelum' => 'Baik dan Lengkap',
                    'catatan_petugas' => 'Barang telah diserahkan langsung kepada Bpk. Budi Santoso.',
                    'petugas_id' => $petugas->id,
                    'created_at' => now()->subDays(2),
                ]
            );
        }

        // 3. Peminjaman Baru Diajukan (Kursi Lipat)
        if ($kursi) {
            PeminjamanInventaris::updateOrCreate(
                ['nomor_peminjaman' => 'PINJAM-202610-0003'],
                [
                    'user_id' => $warga->id,
                    'barang_inventaris_id' => $kursi->id,
                    'jumlah_pinjam' => 40,
                    'tujuan_peminjaman' => 'Peringatan Hari Besar Islam & santunan anak yatim di Musala Al-Ikhlas RW 03.',
                    'tanggal_mulai' => now()->addDays(3),
                    'tanggal_selesai_rencana' => now()->addDays(5),
                    'status' => 'Diajukan',
                    'kondisi_sebelum' => 'Baik',
                    'created_at' => now()->subHours(6),
                ]
            );
        }

        // 4. Peminjaman Selesai Dikembalikan (Aula)
        if ($aula) {
            $pinjam4 = PeminjamanInventaris::updateOrCreate(
                ['nomor_peminjaman' => 'PINJAM-202610-0004'],
                [
                    'user_id' => $warga->id,
                    'barang_inventaris_id' => $aula->id,
                    'jumlah_pinjam' => 1,
                    'tujuan_peminjaman' => 'Sosialisasi pemilahan sampah organik dan anorganik bersama kader bank sampah Poris Jaya.',
                    'tanggal_mulai' => now()->subDays(10),
                    'tanggal_selesai_rencana' => now()->subDays(10),
                    'tanggal_kembali_aktual' => now()->subDays(10),
                    'status' => 'Dikembalikan',
                    'kondisi_sebelum' => 'Ruangan Bersih & AC Baik',
                    'kondisi_sesudah' => 'Ruangan bersih & rapi',
                    'catatan_petugas' => 'Kegiatan selesai tepat waktu. Kondisi aula bersih dan rapi.',
                    'petugas_id' => $petugas->id,
                    'created_at' => now()->subDays(12),
                ]
            );

            RiwayatStatusPeminjaman::updateOrCreate(
                ['peminjaman_inventaris_id' => $pinjam4->id, 'status_baru' => 'Dikembalikan'],
                [
                    'user_id' => $petugas->id,
                    'status_sebelumnya' => 'Sedang Dipinjam',
                    'kondisi_barang' => 'Ruangan bersih & rapi',
                    'keterangan' => 'Kegiatan selesai tepat waktu. Kondisi aula bersih dan rapi.',
                ]
            );
        }
    }
}
