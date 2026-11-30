<?php

namespace Database\Seeders;

use App\Models\HakAkses;
use App\Models\JenisDokumen;
use App\Models\KategoriBerita;
use App\Models\KategoriInventaris;
use App\Models\KategoriKegiatan;
use App\Models\KategoriPengaduan;
use App\Models\Role;
use App\Models\RoleHakAkses;
use App\Models\WilayahRt;
use App\Models\WilayahRw;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasterReferensiSeeder extends Seeder
{
    /**
     * Seed data master wilayah (RW & RT) serta master kategori untuk seluruh modul.
     */
    public function run(): void
    {
        // 1. Seed Master Wilayah RW 001 s.d RW 008 Kelurahan Poris Jaya & RT masing-masing
        $daftarRw = [
            ['nomor_rw' => '001', 'nama_ketua_rw' => 'H. Abdul Rozak', 'no_hp_ketua_rw' => '081210010001', 'alamat_sekretariat' => 'Jl. Poris Jaya Raya RT 001/RW 001', 'latitude' => -6.172500, 'longitude' => 106.676800, 'jumlah_rt' => 5],
            ['nomor_rw' => '002', 'nama_ketua_rw' => 'Drs. Bambang Sutrisno', 'no_hp_ketua_rw' => '081210010002', 'alamat_sekretariat' => 'Jl. KH. Mustofa Gang Masjid RT 002/RW 002', 'latitude' => -6.173800, 'longitude' => 106.675800, 'jumlah_rt' => 4],
            ['nomor_rw' => '003', 'nama_ketua_rw' => 'M. Ridwan Kamiludin', 'no_hp_ketua_rw' => '081210010003', 'alamat_sekretariat' => 'Jl. Maulana Hasanudin RT 002/RW 003', 'latitude' => -6.175200, 'longitude' => 106.674600, 'jumlah_rt' => 5],
            ['nomor_rw' => '004', 'nama_ketua_rw' => 'H. Syamsul Maarif', 'no_hp_ketua_rw' => '081210010004', 'alamat_sekretariat' => 'Lingkungan Posyandu Dahlia RT 003/RW 004', 'latitude' => -6.176500, 'longitude' => 106.676200, 'jumlah_rt' => 4],
            ['nomor_rw' => '005', 'nama_ketua_rw' => 'Ir. Hendra Wijaya', 'no_hp_ketua_rw' => '081210010005', 'alamat_sekretariat' => 'Komplek Poris Indah Blok C RT 004/RW 005', 'latitude' => -6.177800, 'longitude' => 106.675000, 'jumlah_rt' => 6],
            ['nomor_rw' => '006', 'nama_ketua_rw' => 'Supriyadi, S.Pd', 'no_hp_ketua_rw' => '081210010006', 'alamat_sekretariat' => 'Jl. Poris Indah Raya RT 001/RW 006', 'latitude' => -6.178800, 'longitude' => 106.673300, 'jumlah_rt' => 5],
            ['nomor_rw' => '007', 'nama_ketua_rw' => 'H. Nasrullah', 'no_hp_ketua_rw' => '081210010007', 'alamat_sekretariat' => 'Jl. Benteng Betawi Gang Damai RT 002/RW 007', 'latitude' => -6.169500, 'longitude' => 106.678800, 'jumlah_rt' => 4],
            ['nomor_rw' => '008', 'nama_ketua_rw' => 'Agus Salim', 'no_hp_ketua_rw' => '081210010008', 'alamat_sekretariat' => 'Perumahan Taman Poris RT 003/RW 008', 'latitude' => -6.165500, 'longitude' => 106.679800, 'jumlah_rt' => 4],
        ];

        foreach ($daftarRw as $rwData) {
            $jumlahRt = $rwData['jumlah_rt'];
            unset($rwData['jumlah_rt']);

            $rw = WilayahRw::updateOrCreate(
                ['nomor_rw' => $rwData['nomor_rw']],
                array_merge($rwData, ['is_aktif' => true])
            );

            for ($i = 1; $i <= $jumlahRt; $i++) {
                $nomorRt = str_pad((string) $i, 3, '0', STR_PAD_LEFT);
                WilayahRt::updateOrCreate(
                    [
                        'wilayah_rw_id' => $rw->id,
                        'nomor_rt'      => $nomorRt,
                    ],
                    [
                        'nama_ketua_rt'  => "Ketua RT {$nomorRt} / RW {$rw->nomor_rw}",
                        'no_hp_ketua_rt' => '0813' . $rw->nomor_rw . $nomorRt . '00',
                        'is_aktif'       => true,
                    ]
                );
            }
        }

        // 2. Seed Master Kategori Pengaduan (m_kategori_pengaduan)
        $kategoriPengaduan = [
            ['kode_kategori' => 'KAT-ADU-01', 'nama_kategori' => 'Infrastruktur', 'icon' => 'road', 'estimasi_tl_hari' => 3, 'deskripsi' => 'Kerusakan jalan lingkungan, jembatan, lampu penerangan jalan umum (PJU), dan fasilitas publik.'],
            ['kode_kategori' => 'KAT-ADU-02', 'nama_kategori' => 'Kebersihan & Lingkungan', 'icon' => 'trash', 'estimasi_tl_hari' => 2, 'deskripsi' => 'Tumpukan sampah liar, saluran drainase/gorong-gorong tersumbat, banjir/genangan, dan pohon rawan tumbang.'],
            ['kode_kategori' => 'KAT-ADU-03', 'nama_kategori' => 'Ketertiban & Keamanan', 'icon' => 'shield', 'estimasi_tl_hari' => 1, 'deskripsi' => 'Gangguan ketenteraman dan ketertiban umum (Trantibum), parkir liar, dan keamanan lingkungan.'],
            ['kode_kategori' => 'KAT-ADU-04', 'nama_kategori' => 'Pelayanan Administrasi', 'icon' => 'document-text', 'estimasi_tl_hari' => 2, 'deskripsi' => 'Keluhan atau masukan terkait prosedur pelayanan surat menyurat dan loket kelurahan.'],
            ['kode_kategori' => 'KAT-ADU-05', 'nama_kategori' => 'Sosial & Kemasyarakatan', 'icon' => 'users', 'estimasi_tl_hari' => 3, 'deskripsi' => 'Permasalahan kesejahteraan sosial, warga terlantar, bantuan sosial, dan kemasyarakatan.'],
            ['kode_kategori' => 'KAT-ADU-06', 'nama_kategori' => 'Lainnya', 'icon' => 'information-circle', 'estimasi_tl_hari' => 3, 'deskripsi' => 'Laporan atau aspirasi umum masyarakat di luar kategori utama.'],
        ];

        foreach ($kategoriPengaduan as $kat) {
            KategoriPengaduan::updateOrCreate(
                ['kode_kategori' => $kat['kode_kategori']],
                array_merge($kat, [
                    'slug'     => Str::slug($kat['nama_kategori']),
                    'is_aktif' => true,
                ])
            );
        }

        // 3. Seed Master Kategori Inventaris / Aset (m_kategori_inventaris)
        $kategoriInventaris = [
            ['kode_kategori' => 'KAT-INV-01', 'nama_kategori' => 'Tenda & Terpal', 'deskripsi' => 'Tenda kerucut, tenda plafon, dan terpal untuk kegiatan warga.'],
            ['kode_kategori' => 'KAT-INV-02', 'nama_kategori' => 'Mebel & Kursi', 'deskripsi' => 'Kursi lipat, meja rapat, dan podium kegiatan masyarakat.'],
            ['kode_kategori' => 'KAT-INV-03', 'nama_kategori' => 'Elektronik & Audio', 'deskripsi' => 'Sound system portable, mikrofon wireless, dan proyektor.'],
            ['kode_kategori' => 'KAT-INV-04', 'nama_kategori' => 'Ruangan & Fasilitas', 'deskripsi' => 'Aula serbaguna kelurahan dan ruang rapat bersama.'],
            ['kode_kategori' => 'KAT-INV-05', 'nama_kategori' => 'Perlengkapan Umum', 'deskripsi' => 'Peralatan kerja bakti dan perlengkapan penunjang acara kelurahan.'],
        ];

        foreach ($kategoriInventaris as $kat) {
            KategoriInventaris::updateOrCreate(
                ['kode_kategori' => $kat['kode_kategori']],
                array_merge($kat, [
                    'slug'     => Str::slug($kat['nama_kategori']),
                    'is_aktif' => true,
                ])
            );
        }

        // 4. Seed Master Kategori Kegiatan (m_kategori_kegiatan)
        $kategoriKegiatan = [
            ['kode_kategori' => 'KAT-KEG-01', 'nama_kategori' => 'Gotong Royong & Lingkungan', 'warna_badge' => 'emerald'],
            ['kode_kategori' => 'KAT-KEG-02', 'nama_kategori' => 'Kesehatan & Posyandu', 'warna_badge' => 'rose'],
            ['kode_kategori' => 'KAT-KEG-03', 'nama_kategori' => 'Sosialisasi & Pelayanan', 'warna_badge' => 'blue'],
            ['kode_kategori' => 'KAT-KEG-04', 'nama_kategori' => 'Musyawarah & Pembangunan', 'warna_badge' => 'amber'],
            ['kode_kategori' => 'KAT-KEG-05', 'nama_kategori' => 'Kemasyarakatan', 'warna_badge' => 'indigo'],
        ];

        foreach ($kategoriKegiatan as $kat) {
            KategoriKegiatan::updateOrCreate(
                ['kode_kategori' => $kat['kode_kategori']],
                array_merge($kat, [
                    'slug'     => Str::slug($kat['nama_kategori']),
                    'is_aktif' => true,
                ])
            );
        }

        // 5. Seed Master Kategori Berita (m_kategori_berita)
        $kategoriBerita = [
            ['kode_kategori' => 'KAT-BRT-01', 'nama_kategori' => 'Pelayanan Publik'],
            ['kode_kategori' => 'KAT-BRT-02', 'nama_kategori' => 'Kemasyarakatan'],
            ['kode_kategori' => 'KAT-BRT-03', 'nama_kategori' => 'Kesehatan'],
            ['kode_kategori' => 'KAT-BRT-04', 'nama_kategori' => 'Lingkungan'],
            ['kode_kategori' => 'KAT-BRT-05', 'nama_kategori' => 'Keamanan'],
            ['kode_kategori' => 'KAT-BRT-06', 'nama_kategori' => 'Sosialisasi'],
            ['kode_kategori' => 'KAT-BRT-07', 'nama_kategori' => 'Pengumuman'],
        ];

        foreach ($kategoriBerita as $kat) {
            KategoriBerita::updateOrCreate(
                ['kode_kategori' => $kat['kode_kategori']],
                array_merge($kat, [
                    'slug'     => Str::slug($kat['nama_kategori']),
                    'is_aktif' => true,
                ])
            );
        }

        // 6. Seed Master Jenis Dokumen Kependudukan (m_jenis_dokumen)
        $jenisDokumenList = [
            ['kode_dokumen' => 'DOK-01', 'nama_dokumen' => 'KTP (Kartu Tanda Penduduk)', 'tipe_file_default' => 'pdf,jpg,jpeg,png', 'max_size_kb_default' => 2048, 'deskripsi' => 'Kartu Tanda Penduduk Elektronik (KTP-el) asli atau fotokopi yang masih berlaku.'],
            ['kode_dokumen' => 'DOK-02', 'nama_dokumen' => 'Kartu Keluarga (KK)', 'tipe_file_default' => 'pdf,jpg,jpeg,png', 'max_size_kb_default' => 2048, 'deskripsi' => 'Kartu Keluarga resmi yang diterbitkan oleh Dinas Kependudukan dan Pencatatan Sipil.'],
            ['kode_dokumen' => 'DOK-03', 'nama_dokumen' => 'Pas Foto Resmi', 'tipe_file_default' => 'jpg,jpeg,png', 'max_size_kb_default' => 2048, 'deskripsi' => 'Pas foto formal latar merah atau biru ukuran 3x4 atau 4x6.'],
            ['kode_dokumen' => 'DOK-04', 'nama_dokumen' => 'Surat Pengantar / Keterangan Lingkungan RT/RW', 'tipe_file_default' => 'pdf,jpg,jpeg,png', 'max_size_kb_default' => 2048, 'deskripsi' => 'Surat pengantar atau keterangan dari pengurus RT/RW setempat untuk kondisi khusus.'],
            ['kode_dokumen' => 'DOK-05', 'nama_dokumen' => 'Surat Pernyataan Bermaterai', 'tipe_file_default' => 'pdf,jpg,jpeg,png', 'max_size_kb_default' => 2048, 'deskripsi' => 'Surat pernyataan mandiri pemohon yang ditandatangani di atas materai Rp 10.000.'],
            ['kode_dokumen' => 'DOK-06', 'nama_dokumen' => 'Foto Dokumentasi Objek / Tempat Usaha / Rumah', 'tipe_file_default' => 'jpg,jpeg,png', 'max_size_kb_default' => 3072, 'deskripsi' => 'Foto dokumentasi fisik lokasi usaha atau tampak depan rumah tempat tinggal pemohon.'],
            ['kode_dokumen' => 'DOK-07', 'nama_dokumen' => 'Surat Keterangan Medis RS / Puskesmas', 'tipe_file_default' => 'pdf,jpg,jpeg,png', 'max_size_kb_default' => 2048, 'deskripsi' => 'Surat keterangan pemeriksaan medis atau visum kematian dari Rumah Sakit/Puskesmas.'],
            ['kode_dokumen' => 'DOK-08', 'nama_dokumen' => 'Dokumen Pendukung Domisili / PBB / Perjanjian Sewa', 'tipe_file_default' => 'pdf,jpg,jpeg,png', 'max_size_kb_default' => 2048, 'deskripsi' => 'Bukti kepemilikan/sewa tempat tinggal atau SPPT PBB bagi warga pendatang.'],
        ];

        foreach ($jenisDokumenList as $dok) {
            JenisDokumen::updateOrCreate(
                ['kode_dokumen' => $dok['kode_dokumen']],
                array_merge($dok, ['is_aktif' => true])
            );
        }

        // 7. Seed Konfigurasi Modul Sistem (c_hak_akses) & Matriks Role (c_role_hak_akses)
        $daftarModul = [
            ['kode_akses' => 'MOD_DASHBOARD',      'nama_modul' => 'Dashboard Utama',                 'grup_menu' => 'Utama',                  'url_path' => '/dashboard',        'urutan' => 1,  'deskripsi' => 'Halaman ringkasan statistik dan pemantauan aktivitas sesuai peran pengguna.'],
            ['kode_akses' => 'MOD_PERMOHONAN',     'nama_modul' => 'Pelayanan Permohonan Surat',      'grup_menu' => 'Pelayanan Administrasi', 'url_path' => '/permohonan',       'urutan' => 2,  'deskripsi' => 'Pengajuan surat oleh warga dan verifikasi berkas persyaratan oleh petugas.'],
            ['kode_akses' => 'MOD_APPROVAL_LURAH', 'nama_modul' => 'Persetujuan & Pengesahan Lurah',  'grup_menu' => 'Pelayanan Administrasi', 'url_path' => '/lurah/permohonan', 'urutan' => 3,  'deskripsi' => 'Panel otorisasi dan keputusan persetujuan akhir permohonan surat oleh Lurah.'],
            ['kode_akses' => 'MOD_PENGADUAN',      'nama_modul' => 'Pengaduan Masyarakat',            'grup_menu' => 'Pengaduan & GIS',        'url_path' => '/pengaduan',        'urutan' => 4,  'deskripsi' => 'Pelaporan keluhan warga dan pencatatan riwayat tindak lanjut lapangan.'],
            ['kode_akses' => 'MOD_PETA_GIS',       'nama_modul' => 'Pemetaan Spasial GIS Pengaduan',  'grup_menu' => 'Pengaduan & GIS',        'url_path' => '/pengaduan/peta-gis','urutan' => 5, 'deskripsi' => 'Visualisasi titik koordinat laporan pengaduan masyarakat pada peta interaktif.'],
            ['kode_akses' => 'MOD_PEMINJAMAN',     'nama_modul' => 'Peminjaman Sarana & Prasarana',   'grup_menu' => 'Sarana & Prasarana',     'url_path' => '/peminjaman',       'urutan' => 6,  'deskripsi' => 'Pengajuan pinjam fasilitas kelurahan, deteksi konflik jadwal, dan serah terima.'],
            ['kode_akses' => 'MOD_INVENTARIS',     'nama_modul' => 'Manajemen Inventaris & Aset',     'grup_menu' => 'Sarana & Prasarana',     'url_path' => '/inventaris',       'urutan' => 7,  'deskripsi' => 'Pengelolaan stok, kondisi fisik, dan pengarsipan (soft delete) aset kelurahan.'],
            ['kode_akses' => 'MOD_KEGIATAN',       'nama_modul' => 'Agenda & Kegiatan Masyarakat',    'grup_menu' => 'Informasi Publik',       'url_path' => '/kegiatan',         'urutan' => 8,  'deskripsi' => 'Publikasi jadwal dan dokumentasi kegiatan warga di lingkungan kelurahan.'],
            ['kode_akses' => 'MOD_BERITA',         'nama_modul' => 'CMS Berita & Pengumuman',         'grup_menu' => 'Informasi Publik',       'url_path' => '/admin/berita',     'urutan' => 9,  'deskripsi' => 'Manajemen artikel berita dan pengumuman resmi portal publik kelurahan.'],
            ['kode_akses' => 'MOD_MASTER_LAYANAN', 'nama_modul' => 'Master Jenis & Syarat Layanan',   'grup_menu' => 'Manajemen & Konfigurasi','url_path' => '/admin/layanan',    'urutan' => 10, 'deskripsi' => 'Konfigurasi jenis layanan surat, syarat berkas, dan kewenangan persetujuan Lurah.'],
            ['kode_akses' => 'MOD_PENGGUNA',       'nama_modul' => 'Manajemen Pengguna & Aparatur',   'grup_menu' => 'Manajemen & Konfigurasi','url_path' => '/admin/users',      'urutan' => 11, 'deskripsi' => 'Pengelolaan akun warga, petugas kelurahan, lurah, dan administrator.'],
            ['kode_akses' => 'MOD_LAPORAN',        'nama_modul' => 'Pusat Rekapitulasi & Laporan',    'grup_menu' => 'Manajemen & Konfigurasi','url_path' => '/admin/laporan',    'urutan' => 12, 'deskripsi' => 'Cetak laporan eksekutif pelayanan surat, pengaduan masyarakat, dan peminjaman aset.'],
            ['kode_akses' => 'MOD_PENGATURAN',     'nama_modul' => 'Konfigurasi Profil Kelurahan',    'grup_menu' => 'Manajemen & Konfigurasi','url_path' => '/admin/pengaturan', 'urutan' => 13, 'deskripsi' => 'Pengaturan profil instansi, jam layanan, kontak resmi, dan pejabat penandatangan.'],
            ['kode_akses' => 'MOD_AUDIT_LOG',      'nama_modul' => 'Audit Trail Aktivitas Sistem',    'grup_menu' => 'Manajemen & Konfigurasi','url_path' => '/admin/audit-log',  'urutan' => 14, 'deskripsi' => 'Pemantauan jejak rekam aktivitas keamanan pengguna di seluruh modul.'],
        ];

        $modulMap = [];
        foreach ($daftarModul as $mod) {
            $hak = HakAkses::updateOrCreate(
                ['kode_akses' => $mod['kode_akses']],
                array_merge($mod, ['is_aktif' => true])
            );
            $modulMap[$mod['kode_akses']] = $hak->id;
        }

        // Pemetaan matriks hak akses untuk 4 Role (1: admin, 2: petugas, 3: warga, 4: lurah)
        $roles = Role::pluck('id', 'nama_role');
        $matrix = [
            'admin' => [
                'MOD_DASHBOARD'      => [true, true, true, true, true],
                'MOD_MASTER_LAYANAN' => [true, true, true, true, false],
                'MOD_PENGGUNA'       => [true, true, true, true, false],
                'MOD_BERITA'         => [true, true, true, true, true],
                'MOD_PENGATURAN'     => [true, false, true, false, false],
                'MOD_LAPORAN'        => [true, true, false, false, false],
                'MOD_AUDIT_LOG'      => [true, false, false, false, false],
            ],
            'petugas' => [
                'MOD_DASHBOARD'      => [true, false, false, false, false],
                'MOD_PERMOHONAN'     => [true, false, true, false, true],
                'MOD_PENGADUAN'      => [true, false, true, false, true],
                'MOD_PETA_GIS'       => [true, false, false, false, false],
                'MOD_PEMINJAMAN'     => [true, false, true, false, true],
                'MOD_INVENTARIS'     => [true, true, true, true, false],
                'MOD_KEGIATAN'       => [true, true, true, true, true],
                'MOD_LAPORAN'        => [true, false, false, false, false],
            ],
            'warga' => [
                'MOD_DASHBOARD'      => [true, false, false, false, false],
                'MOD_PERMOHONAN'     => [true, true, true, false, false],
                'MOD_PENGADUAN'      => [true, true, false, false, false],
                'MOD_PEMINJAMAN'     => [true, true, true, false, false],
                'MOD_KEGIATAN'       => [true, false, false, false, false],
            ],
            'lurah' => [
                'MOD_DASHBOARD'      => [true, false, false, false, false],
                'MOD_APPROVAL_LURAH' => [true, false, true, false, true],
                'MOD_PERMOHONAN'     => [true, false, false, false, true],
                'MOD_LAPORAN'        => [true, false, false, false, true],
            ],
        ];

        foreach ($matrix as $roleName => $perms) {
            if (!isset($roles[$roleName])) {
                continue;
            }
            $roleId = $roles[$roleName];
            foreach ($perms as $kodeAkses => $flags) {
                if (!isset($modulMap[$kodeAkses])) {
                    continue;
                }
                RoleHakAkses::updateOrCreate(
                    [
                        'role_id'      => $roleId,
                        'hak_akses_id' => $modulMap[$kodeAkses],
                    ],
                    [
                        'can_view'    => $flags[0],
                        'can_create'  => $flags[1],
                        'can_update'  => $flags[2],
                        'can_delete'  => $flags[3],
                        'can_approve' => $flags[4],
                    ]
                );
            }
        }
    }
}

