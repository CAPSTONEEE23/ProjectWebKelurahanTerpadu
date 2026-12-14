<?php

namespace Database\Seeders;

use App\Models\DokumenPengaduan;
use App\Models\PengaduanMasyarakat;
use App\Models\TindakLanjutPengaduan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengaduanSeeder extends Seeder
{
    public function run(): void
    {
        $warga = User::where('email', 'warga@porisjaya.go.id')->first();
        $petugas = User::where('email', 'petugas@porisjaya.go.id')->first();

        if (!$warga || !$petugas) {
            return;
        }

        // Nomor pengaduan mengikuti format sistem: PJ-ADU-YYYYMM-XXXX.
        // Database yang pernah diisi seeder versi lama (ADU-...) disesuaikan dulu agar tidak terbentuk data ganda.
        PengaduanMasyarakat::where('nomor_pengaduan', 'like', 'ADU-%')->get()->each(function (PengaduanMasyarakat $lama) {
            $baru = 'PJ-' . $lama->nomor_pengaduan;
            if (!PengaduanMasyarakat::where('nomor_pengaduan', $baru)->exists()) {
                $lama->update(['nomor_pengaduan' => $baru]);
            }
        });
        DokumenPengaduan::where('path_file', 'like', 'pengaduan/ADU-%')->get()->each(function (DokumenPengaduan $dok) {
            $dok->update(['path_file' => preg_replace('#^pengaduan/ADU-#', 'pengaduan/PJ-ADU-', $dok->path_file)]);
        });

        // 1. Aduan Baru (Diajukan)
        $aduan1 = PengaduanMasyarakat::updateOrCreate(
            ['nomor_pengaduan' => 'PJ-ADU-202610-0001'],
            [
                'user_id' => $warga->id,
                'judul_pengaduan' => 'Lampu PJU Padam di Tikungan Dekat Lapangan Poris',
                'kategori' => 'Infrastruktur',
                'isi_laporan' => 'Mohon bantuan petugas kelurahan untuk perbaikan lampu penerangan jalan umum (PJU) yang padam sejak 3 hari lalu. Lokasi cukup gelap dan rawan kecelakaan di malam hari.',
                'lokasi_kejadian' => 'Jl. Maulana Hasanudin, tikungan dekat Lapangan Poris Jaya RT 02 / RW 03',
                'latitude' => -6.175200,
                'longitude' => 106.674600,
                'status' => 'Diajukan',
                'is_anonim' => false,
                'created_at' => now()->subHours(5),
            ]
        );

        DokumenPengaduan::updateOrCreate(
            [
                'pengaduan_masyarakat_id' => $aduan1->id,
                'nama_file_asli'          => 'foto_lampu_pju_padam_rw03.jpg',
            ],
            [
                'diunggah_oleh'          => $warga->id,
                'jenis_dokumen_lampiran' => 'Bukti Laporan Awal',
                'path_file'              => 'pengaduan/PJ-ADU-202610-0001/bukti_pju_padam.jpg',
                'ukuran_file'            => 425984,
                'tipe_mime'              => 'image/jpeg',
                'keterangan'             => 'Foto kondisi tiang lampu PJU yang padam di malam hari.',
            ]
        );

        // 2. Aduan Ditindaklanjuti (dengan log penanganan)
        $aduan2 = PengaduanMasyarakat::updateOrCreate(
            ['nomor_pengaduan' => 'PJ-ADU-202610-0002'],
            [
                'user_id' => $warga->id,
                'judul_pengaduan' => 'Saluran Air / Drainase Mampet Mengakibatkan Genangan',
                'kategori' => 'Kebersihan & Lingkungan',
                'isi_laporan' => 'Saluran drainase depan pos ronda RW 05 tersumbat sampah dan endapan pasir tebal. Jika hujan deras air meluap ke jalan setinggi 20 cm.',
                'lokasi_kejadian' => 'Jl. KH. Mustofa, depan Pos Ronda RW 05',
                'latitude' => -6.177800,
                'longitude' => 106.675000,
                'status' => 'Ditindaklanjuti',
                'is_anonim' => false,
                'created_at' => now()->subDays(2),
            ]
        );

        TindakLanjutPengaduan::updateOrCreate(
            [
                'pengaduan_masyarakat_id' => $aduan2->id,
                'tindakan' => 'Pengecekan dan Observasi Lapangan',
            ],
            [
                'petugas_id' => $petugas->id,
                'status_pengaduan' => 'Diterima',
                'keterangan' => 'Petugas telah menerima laporan dan melakukan peninjauan lapangan bersama Ketua RW 05. Ditemukan penyumbatan pada gorong-gorong akibat material puing dan sedimentasi lumpur.',
                'created_at' => now()->subDay(),
            ]
        );

        TindakLanjutPengaduan::updateOrCreate(
            [
                'pengaduan_masyarakat_id' => $aduan2->id,
                'tindakan' => 'Pembersihan Gorong-gorong dengan Tim Lingkungan',
            ],
            [
                'petugas_id' => $petugas->id,
                'status_pengaduan' => 'Ditindaklanjuti',
                'keterangan' => 'Tim kebersihan kelurahan diturunkan untuk pengurasan lumpur dan pengangkatan puing. Pekerjaan sedang berlangsung hari ini.',
                'created_at' => now()->subHours(3),
            ]
        );

        // 3. Aduan Selesai Tuntas
        $aduan3 = PengaduanMasyarakat::updateOrCreate(
            ['nomor_pengaduan' => 'PJ-ADU-202610-0003'],
            [
                'user_id' => $warga->id,
                'judul_pengaduan' => 'Tumpukan Sampah Liar di Dekat Pembatas Rel Kereta',
                'kategori' => 'Kebersihan & Lingkungan',
                'isi_laporan' => 'Banyak oknum tidak bertanggung jawab membuang kantong sampah liar di tepi pagar rel. Bau menyengat mengganggu pengguna jalan dan warga sekitar.',
                'lokasi_kejadian' => 'Jalan samping rel kereta KM 14 Poris Jaya',
                'latitude' => -6.169500,
                'longitude' => 106.678800,
                'status' => 'Selesai',
                'is_anonim' => false,
                'created_at' => now()->subDays(4),
            ]
        );

        TindakLanjutPengaduan::updateOrCreate(
            [
                'pengaduan_masyarakat_id' => $aduan3->id,
                'tindakan' => 'Pengangkutan Sampah Bersama Armada Dinas LH',
            ],
            [
                'petugas_id' => $petugas->id,
                'status_pengaduan' => 'Selesai',
                'keterangan' => 'Seluruh tumpukan sampah liar telah diangkut menggunakan truk armada DLH. Lokasi telah dipasang spanduk larangan pembuangan sampah berkoordinasi dengan pengurus RT setempat.',
                'created_at' => now()->subDay(),
            ]
        );

        DokumenPengaduan::updateOrCreate(
            [
                'pengaduan_masyarakat_id' => $aduan3->id,
                'nama_file_asli'          => 'bukti_angkut_sampah_dlh_selesai.jpg',
            ],
            [
                'diunggah_oleh'          => $petugas->id,
                'jenis_dokumen_lampiran' => 'Bukti Tindak Lanjut Petugas',
                'path_file'              => 'pengaduan/PJ-ADU-202610-0003/tindak_lanjut/bukti_bersih.jpg',
                'ukuran_file'            => 612352,
                'tipe_mime'              => 'image/jpeg',
                'keterangan'             => 'Dokumentasi setelah pengangkutan sampah selesai dilakukan bersama petugas DLH.',
            ]
        );

        // 4. Aduan Anonim (Ketertiban Umum)
        $aduan4 = PengaduanMasyarakat::updateOrCreate(
            ['nomor_pengaduan' => 'PJ-ADU-202610-0004'],
            [
                'user_id' => $warga->id,
                'judul_pengaduan' => 'Penertiban Parkir Liar dan Bongkar Muat Mengganggu Akses Jalan',
                'kategori' => 'Ketertiban & Keamanan',
                'isi_laporan' => 'Kendaraan truk sering parkir dan bongkar muat di badan jalan saat jam sibuk pagi hari sehingga memicu kemacetan parah di perempatan.',
                'lokasi_kejadian' => 'Perempatan Pasar Poris Jaya',
                'status' => 'Diterima',
                'is_anonim' => true,
                'created_at' => now()->subHours(12),
            ]
        );

        TindakLanjutPengaduan::updateOrCreate(
            [
                'pengaduan_masyarakat_id' => $aduan4->id,
                'tindakan' => 'Pemberian Himbauan kepada Pemilik Usaha',
            ],
            [
                'petugas_id' => $petugas->id,
                'status_pengaduan' => 'Diterima',
                'keterangan' => 'Laporan telah diterima dan petugas trantib kelurahan telah memberikan surat himbauan tertulis kepada para pemilik ruko dan pengemudi truk agar jam bongkar muat dialihkan ke luar jam sibuk.',
                'created_at' => now()->subHours(4),
            ]
        );
    }
}
