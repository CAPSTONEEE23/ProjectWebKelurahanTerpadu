<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi menu dashboard per peran
|--------------------------------------------------------------------------
| Dipakai oleh resources/views/layouts/dashboard.blade.php.
| 'active' = daftar pola routeIs(); jika kosong, memakai pola dari 'route'.
| 'blank'  = buka di tab baru.
*/

$informasi = [
    'heading' => 'Informasi',
    'items' => [
        ['label' => 'Situs Resmi Kelurahan', 'route' => 'home', 'icon' => 'globe', 'blank' => true, 'active' => []],
    ],
];

$akun = [
    'heading' => 'Akun',
    'items' => [
        ['label' => 'Profil Saya', 'route' => 'profile', 'icon' => 'user'],
    ],
];

return [

    'warga' => [
        'panel' => 'Layanan Warga',
        'header_title' => 'Layanan Mandiri Warga',
        'status_label' => 'Akun Warga',
        'groups' => [
            ['heading' => 'Menu Utama', 'items' => [
                ['label' => 'Beranda', 'route' => 'warga.dashboard', 'icon' => 'home'],
            ]],
            ['heading' => 'Surat dan Perizinan', 'items' => [
                ['label' => 'Ajukan Surat Baru', 'route' => 'warga.permohonan.create', 'icon' => 'plus',
                    'active' => ['warga.permohonan.create', 'warga.permohonan.form']],
                ['label' => 'Riwayat Permohonan', 'route' => 'warga.permohonan.index', 'icon' => 'document',
                    'active' => ['warga.permohonan.index', 'warga.permohonan.show', 'warga.permohonan.tanda-terima']],
            ]],
            ['heading' => 'Layanan Masyarakat', 'items' => [
                ['label' => 'Sampaikan Pengaduan', 'route' => 'warga.pengaduan.create', 'icon' => 'megaphone'],
                ['label' => 'Riwayat Pengaduan', 'route' => 'warga.pengaduan.index', 'icon' => 'clipboard',
                    'active' => ['warga.pengaduan.index', 'warga.pengaduan.show']],
                ['label' => 'Peminjaman Fasilitas', 'route' => 'warga.peminjaman.index', 'icon' => 'building',
                    'active' => ['warga.peminjaman.*']],
                ['label' => 'Agenda Kegiatan', 'route' => 'warga.kegiatan.index', 'icon' => 'calendar',
                    'active' => ['warga.kegiatan.*']],
            ]],
            $informasi,
            $akun,
        ],
    ],

    'petugas' => [
        'panel' => 'Meja Kerja Petugas',
        'header_title' => 'Meja Kerja Petugas Pelayanan',
        'status_label' => 'Petugas Pelayanan',
        'groups' => [
            ['heading' => 'Menu Utama', 'items' => [
                ['label' => 'Beranda', 'route' => 'petugas.dashboard', 'icon' => 'home'],
                ['label' => 'Verifikasi Permohonan', 'route' => 'petugas.permohonan.index', 'icon' => 'check',
                    'active' => ['petugas.permohonan.*']],
            ]],
            ['heading' => 'Layanan dan Operasional', 'items' => [
                ['label' => 'Tindak Lanjut Pengaduan', 'route' => 'petugas.pengaduan.index', 'icon' => 'megaphone',
                    'active' => ['petugas.pengaduan.index', 'petugas.pengaduan.show']],
                ['label' => 'Peta Sebaran Pengaduan', 'route' => 'petugas.pengaduan.gis', 'icon' => 'map'],
                ['label' => 'Peminjaman Fasilitas', 'route' => 'petugas.peminjaman.index', 'icon' => 'building',
                    'active' => ['petugas.peminjaman.*', 'petugas.inventaris.*']],
                ['label' => 'Kegiatan Masyarakat', 'route' => 'petugas.kegiatan.index', 'icon' => 'calendar',
                    'active' => ['petugas.kegiatan.*']],
                ['label' => 'Laporan Rekapitulasi', 'route' => 'admin.laporan.index', 'icon' => 'chart',
                    'active' => ['admin.laporan.*']],
            ]],
            $informasi,
            $akun,
        ],
    ],

    'rtrw' => [
        'panel' => 'Portal Kewilayahan',
        'header_title' => 'Portal Pengurus RT/RW',
        'status_label' => 'Pengurus RT/RW',
        'groups' => [
            ['heading' => 'Menu Utama', 'items' => [
                ['label' => 'Beranda', 'route' => 'rtrw.dashboard', 'icon' => 'home'],
                ['label' => 'Verifikasi Permohonan', 'route' => 'rtrw.permohonan.index', 'icon' => 'check',
                    'active' => ['rtrw.permohonan.*']],
                ['label' => 'Pengaduan Lingkungan', 'route' => 'rtrw.pengaduan.index', 'icon' => 'megaphone',
                    'active' => ['rtrw.pengaduan.*']],
                ['label' => 'Data Warga', 'route' => 'rtrw.warga.index', 'icon' => 'users',
                    'active' => ['rtrw.warga.*']],
            ]],
            $informasi,
            $akun,
        ],
    ],

    'lurah' => [
        'panel' => 'Meja Kerja Lurah',
        'header_title' => 'Meja Kerja Lurah',
        'status_label' => 'Lurah',
        'groups' => [
            ['heading' => 'Menu Utama', 'items' => [
                ['label' => 'Beranda', 'route' => 'lurah.dashboard', 'icon' => 'home'],
                ['label' => 'Persetujuan Surat', 'route' => 'lurah.permohonan.index', 'icon' => 'check',
                    'active' => ['lurah.permohonan.*']],
                ['label' => 'Laporan Rekapitulasi', 'route' => 'admin.laporan.index', 'icon' => 'chart',
                    'active' => ['admin.laporan.*']],
            ]],
            $informasi,
            $akun,
        ],
    ],

    'admin' => [
        'panel' => 'Panel Administrator',
        'header_title' => 'Panel Administrator Sistem',
        'status_label' => 'Administrator',
        'groups' => [
            ['heading' => 'Ringkasan', 'items' => [
                ['label' => 'Beranda', 'route' => 'admin.dashboard', 'icon' => 'home'],
            ]],
            ['heading' => 'Tata Kelola Data', 'items' => [
                ['label' => 'Manajemen Pengguna', 'route' => 'admin.users.index', 'icon' => 'users', 'active' => ['admin.users.*']],
                ['label' => 'Daftar Layanan Surat', 'route' => 'admin.layanan.index', 'icon' => 'document', 'active' => ['admin.layanan.*']],
                ['label' => 'Wilayah RW dan RT', 'route' => 'admin.wilayah.index', 'icon' => 'map', 'active' => ['admin.wilayah.*']],
                ['label' => 'Kategori dan Hak Akses', 'route' => 'admin.referensi.index', 'icon' => 'layers', 'active' => ['admin.referensi.*']],
                ['label' => 'Berita dan Pengumuman', 'route' => 'admin.berita.index', 'icon' => 'newspaper', 'active' => ['admin.berita.*']],
            ]],
            ['heading' => 'Laporan', 'items' => [
                ['label' => 'Pusat Laporan', 'route' => 'admin.laporan.index', 'icon' => 'chart', 'active' => ['admin.laporan.*']],
            ]],
            ['heading' => 'Konfigurasi', 'items' => [
                ['label' => 'Identitas Kelurahan', 'route' => 'admin.pengaturan.index', 'icon' => 'cog', 'active' => ['admin.pengaturan.*']],
                ['label' => 'Jejak Aktivitas', 'route' => 'admin.audit-log.index', 'icon' => 'shield', 'active' => ['admin.audit-log.*']],
            ]],
            $informasi,
            $akun,
        ],
    ],
];
