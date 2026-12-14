<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\Lurah;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Petugas;
use App\Http\Controllers\Portal;
use App\Http\Controllers\RtRw;
use App\Http\Controllers\SuratResmiController;
use App\Http\Controllers\Warga;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Publik (Akses Bebas Warga & Masyarakat Umum)
|--------------------------------------------------------------------------
*/
Route::get('/', [Portal\HomeController::class, 'index'])->name('home');

// Profil Kelurahan (sub-pages)
Route::get('/profil', [Portal\HomeController::class, 'profil'])->name('profil');
Route::get('/profil/visi-misi', [Portal\HomeController::class, 'visiMisi'])->name('profil.visi-misi');
Route::get('/profil/struktur-organisasi', [Portal\HomeController::class, 'strukturOrganisasi'])->name('profil.struktur');
Route::get('/profil/tupoksi', [Portal\HomeController::class, 'tupoksi'])->name('profil.tupoksi');
Route::get('/profil/program-kegiatan', [Portal\HomeController::class, 'programKegiatan'])->name('profil.program');

// Pelayanan
Route::get('/layanan', [Portal\LayananPublikController::class, 'index'])->name('layanan.index');
Route::get('/layanan/{slug}', [Portal\LayananPublikController::class, 'show'])->name('layanan.show');
Route::get('/tracking', [Portal\HomeController::class, 'tracking'])->middleware('throttle:publik')->name('tracking');
Route::get('/verifikasi-surat/{kode?}', [SuratResmiController::class, 'verifikasiPublik'])->middleware('throttle:publik')->name('verifikasi.surat');

// Informasi & Konten
Route::get('/berita', [Portal\HomeController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [Portal\HomeController::class, 'beritaDetail'])->name('berita.detail');
Route::get('/pengumuman', [Portal\HomeController::class, 'pengumuman'])->name('pengumuman');
Route::get('/galeri', [Portal\HomeController::class, 'galeri'])->name('galeri');
Route::get('/ppid', [Portal\HomeController::class, 'ppid'])->name('ppid');
Route::get('/kontak', [Portal\HomeController::class, 'kontak'])->name('kontak');

/*
|--------------------------------------------------------------------------
| Autentikasi & Registrasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [Auth\LoginController::class, 'login'])->middleware('throttle:login');

    Route::get('/register', [Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::get('/register/cek-nik', [Auth\RegisterController::class, 'cekNik'])->middleware('throttle:30,1')->name('register.cek-nik');
    Route::post('/register', [Auth\RegisterController::class, 'register'])->middleware('throttle:register');

    // Pemulihan kata sandi lewat tautan email
    Route::get('/lupa-sandi', [Auth\PasswordResetController::class, 'showRequestForm'])->name('password.request');
    Route::post('/lupa-sandi', [Auth\PasswordResetController::class, 'sendLink'])->middleware('throttle:lupa-sandi')->name('password.email');
    Route::get('/lupa-sandi/terkirim', [Auth\PasswordResetController::class, 'sent'])->name('password.sent');
    Route::get('/atur-ulang-sandi/{token}', [Auth\PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/atur-ulang-sandi', [Auth\PasswordResetController::class, 'reset'])->middleware('throttle:lupa-sandi')->name('password.update');
});

// Tautan verifikasi email bertanda tangan (berfungsi baik saat sudah login maupun dibuka dari perangkat lain)
Route::get('/verifikasi-email/{id}/{hash}', [Auth\EmailVerificationController::class, 'verify'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [Auth\LoginController::class, 'logout'])->name('logout');

    // Pemberitahuan & kirim ulang tautan verifikasi email
    Route::get('/verifikasi-email', [Auth\EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/verifikasi-email/kirim-ulang', [Auth\EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [Auth\ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [Auth\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/foto', [Auth\ProfileController::class, 'updatePhoto'])->name('profile.foto.update');
    Route::delete('/profile/foto', [Auth\ProfileController::class, 'destroyPhoto'])->name('profile.foto.destroy');
    Route::put('/profile/password', [Auth\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Notifikasi In-App
    Route::get('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::delete('/notifikasi/bersihkan-dibaca', [NotifikasiController::class, 'bersihkanDibaca'])->name('notifikasi.bersihkan-dibaca');
    Route::delete('/notifikasi/{id}', [NotifikasiController::class, 'hapus'])->name('notifikasi.hapus');

    // Cetak Dokumen Surat Resmi Ber-QR Code, Surat Pengantar RT/RW, & Tanda Terima Lintas Peran
    Route::get('/surat-resmi/{nomor_tiket}/cetak', [SuratResmiController::class, 'cetakSuratResmi'])->name('surat.cetak-resmi');
    Route::get('/surat-resmi/{nomor_tiket}/pengantar-rtrw', [SuratResmiController::class, 'pengantarRtRw'])->name('surat.pengantar-rtrw');
    Route::get('/surat-resmi/{nomor_tiket}/tanda-terima', [SuratResmiController::class, 'tandaTerima'])->name('surat.tanda-terima');

    // Berkas pribadi (KTP/KK, foto pengaduan, surat peminjaman): privat, diunduh lewat rute terotorisasi
    Route::get('/berkas/permohonan/{dokumen}', [BerkasController::class, 'permohonan'])->name('berkas.permohonan');
    Route::get('/berkas/pengaduan/{nomor_pengaduan}', [BerkasController::class, 'fotoPengaduan'])->name('berkas.pengaduan');
    Route::get('/berkas/tindak-lanjut/{tindakLanjut}', [BerkasController::class, 'buktiTindakLanjut'])->name('berkas.tindak-lanjut');
    Route::get('/berkas/peminjaman/{nomor_peminjaman}', [BerkasController::class, 'suratPeminjaman'])->name('berkas.peminjaman');
});

/*
|--------------------------------------------------------------------------
| Pusat Rekapitulasi & Laporan Eksekutif (Admin, Lurah, & Petugas)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin,lurah,petugas'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/permohonan', [Admin\LaporanController::class, 'permohonan'])->name('laporan.permohonan');
    Route::get('/laporan/permohonan/cetak', [Admin\LaporanController::class, 'cetakPermohonan'])->name('laporan.permohonan.cetak');
    Route::get('/laporan/permohonan/ekspor', [Admin\LaporanController::class, 'eksporPermohonan'])->name('laporan.permohonan.ekspor');
    Route::get('/laporan/pengaduan', [Admin\LaporanController::class, 'pengaduan'])->name('laporan.pengaduan');
    Route::get('/laporan/pengaduan/cetak', [Admin\LaporanController::class, 'cetakPengaduan'])->name('laporan.pengaduan.cetak');
    Route::get('/laporan/pengaduan/ekspor', [Admin\LaporanController::class, 'eksporPengaduan'])->name('laporan.pengaduan.ekspor');
    Route::get('/laporan/peminjaman', [Admin\LaporanController::class, 'peminjaman'])->name('laporan.peminjaman');
    Route::get('/laporan/peminjaman/cetak', [Admin\LaporanController::class, 'cetakPeminjaman'])->name('laporan.peminjaman.cetak');
    Route::get('/laporan/peminjaman/ekspor', [Admin\LaporanController::class, 'eksporPeminjaman'])->name('laporan.peminjaman.ekspor');
});

/*
|--------------------------------------------------------------------------
| Area Administrator
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Pengguna & Petugas
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [Admin\UserController::class, 'create'])->name('users.create');
    Route::post('/users', [Admin\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::put('/users/{user}/reset-password', [Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Master Data Penduduk Kelurahan Poris Jaya (validasi NIK registrasi)
    Route::get('/penduduk', [Admin\PendudukController::class, 'index'])->name('penduduk.index');
    Route::post('/penduduk', [Admin\PendudukController::class, 'store'])->name('penduduk.store');
    Route::put('/penduduk/{penduduk}', [Admin\PendudukController::class, 'update'])->name('penduduk.update');
    Route::delete('/penduduk/{penduduk}', [Admin\PendudukController::class, 'destroy'])->name('penduduk.destroy');

    // Master Jenis Layanan & Syarat
    Route::get('/layanan', [Admin\LayananController::class, 'index'])->name('layanan.index');
    Route::post('/layanan', [Admin\LayananController::class, 'store'])->name('layanan.store');
    Route::patch('/layanan/{layanan}/toggle', [Admin\LayananController::class, 'toggle'])->name('layanan.toggle');
    Route::get('/layanan/{layanan}/edit', [Admin\LayananController::class, 'edit'])->name('layanan.edit');
    Route::put('/layanan/{layanan}', [Admin\LayananController::class, 'update'])->name('layanan.update');
    Route::delete('/layanan/{layanan}', [Admin\LayananController::class, 'destroy'])->name('layanan.destroy');
    Route::post('/layanan/{layanan}/syarat', [Admin\LayananController::class, 'storeSyarat'])->name('layanan.syarat.store');
    Route::delete('/syarat/{syarat}', [Admin\LayananController::class, 'destroySyarat'])->name('layanan.syarat.destroy');

    // CMS Berita & Pengumuman Portal
    Route::get('/berita', [Admin\BeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [Admin\BeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita', [Admin\BeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{berita}/edit', [Admin\BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{berita}', [Admin\BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{berita}', [Admin\BeritaController::class, 'destroy'])->name('berita.destroy');

    // Pengaturan Identitas & Profil Kelurahan
    Route::get('/pengaturan', [Admin\PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [Admin\PengaturanController::class, 'update'])->name('pengaturan.update');

    // Audit Log Aktivitas Sistem
    Route::get('/audit-log', [Admin\AuditLogController::class, 'index'])->name('audit-log.index');

    // Master Wilayah Administratif RW & RT (m_wilayah_rw & m_wilayah_rt)
    Route::get('/wilayah', [Admin\WilayahController::class, 'index'])->name('wilayah.index');
    Route::post('/wilayah/rw', [Admin\WilayahController::class, 'storeRw'])->name('wilayah.rw.store');
    Route::put('/wilayah/rw/{rw}', [Admin\WilayahController::class, 'updateRw'])->name('wilayah.rw.update');
    Route::delete('/wilayah/rw/{rw}', [Admin\WilayahController::class, 'destroyRw'])->name('wilayah.rw.destroy');
    Route::post('/wilayah/rt', [Admin\WilayahController::class, 'storeRt'])->name('wilayah.rt.store');
    Route::put('/wilayah/rt/{rt}', [Admin\WilayahController::class, 'updateRt'])->name('wilayah.rt.update');
    Route::delete('/wilayah/rt/{rt}', [Admin\WilayahController::class, 'destroyRt'])->name('wilayah.rt.destroy');

    // Master Referensi Kategori, Kamus Dokumen, & Matriks RBAC Hak Akses
    Route::get('/referensi', [Admin\ReferensiController::class, 'index'])->name('referensi.index');
    Route::post('/referensi/kategori-pengaduan', [Admin\ReferensiController::class, 'storeKategoriPengaduan'])->name('referensi.pengaduan.store');
    Route::put('/referensi/kategori-pengaduan/{kategori}', [Admin\ReferensiController::class, 'updateKategoriPengaduan'])->name('referensi.pengaduan.update');
    Route::delete('/referensi/kategori-pengaduan/{kategori}', [Admin\ReferensiController::class, 'destroyKategoriPengaduan'])->name('referensi.pengaduan.destroy');

    Route::post('/referensi/kategori-inventaris', [Admin\ReferensiController::class, 'storeKategoriInventaris'])->name('referensi.inventaris.store');
    Route::put('/referensi/kategori-inventaris/{kategori}', [Admin\ReferensiController::class, 'updateKategoriInventaris'])->name('referensi.inventaris.update');
    Route::delete('/referensi/kategori-inventaris/{kategori}', [Admin\ReferensiController::class, 'destroyKategoriInventaris'])->name('referensi.inventaris.destroy');

    Route::post('/referensi/kategori-kegiatan', [Admin\ReferensiController::class, 'storeKategoriKegiatan'])->name('referensi.kegiatan.store');
    Route::put('/referensi/kategori-kegiatan/{kategori}', [Admin\ReferensiController::class, 'updateKategoriKegiatan'])->name('referensi.kegiatan.update');
    Route::delete('/referensi/kategori-kegiatan/{kategori}', [Admin\ReferensiController::class, 'destroyKategoriKegiatan'])->name('referensi.kegiatan.destroy');

    Route::post('/referensi/kategori-berita', [Admin\ReferensiController::class, 'storeKategoriBerita'])->name('referensi.berita.store');
    Route::put('/referensi/kategori-berita/{kategori}', [Admin\ReferensiController::class, 'updateKategoriBerita'])->name('referensi.berita.update');
    Route::delete('/referensi/kategori-berita/{kategori}', [Admin\ReferensiController::class, 'destroyKategoriBerita'])->name('referensi.berita.destroy');

    Route::post('/referensi/jenis-dokumen', [Admin\ReferensiController::class, 'storeJenisDokumen'])->name('referensi.dokumen.store');
    Route::put('/referensi/jenis-dokumen/{dokumen}', [Admin\ReferensiController::class, 'updateJenisDokumen'])->name('referensi.dokumen.update');
    Route::delete('/referensi/jenis-dokumen/{dokumen}', [Admin\ReferensiController::class, 'destroyJenisDokumen'])->name('referensi.dokumen.destroy');

});

/*
|--------------------------------------------------------------------------
| Area Pejabat Lurah
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:lurah'])->prefix('lurah')->name('lurah.')->group(function () {
    Route::get('/dashboard', [Lurah\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/permohonan', [Lurah\PermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/{nomor_tiket}', [Lurah\PermohonanController::class, 'show'])->name('permohonan.show');
    Route::put('/permohonan/{nomor_tiket}/keputusan', [Lurah\PermohonanController::class, 'keputusan'])->name('permohonan.keputusan');
});

/*
|--------------------------------------------------------------------------
| Area Mitra Kewilayahan Pengurus RT / RW
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:rt_rw'])->prefix('rt-rw')->name('rtrw.')->group(function () {
    Route::get('/dashboard', [RtRw\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/permohonan', [RtRw\DashboardController::class, 'permohonanIndex'])->name('permohonan.index');
    Route::get('/permohonan/{nomor_tiket}', [RtRw\DashboardController::class, 'permohonanShow'])->name('permohonan.show');
    Route::put('/permohonan/{nomor_tiket}/rekomendasi', [RtRw\DashboardController::class, 'permohonanRekomendasi'])->name('permohonan.rekomendasi');
    Route::get('/pengaduan', [RtRw\DashboardController::class, 'pengaduanIndex'])->name('pengaduan.index');
    Route::get('/warga', [RtRw\DashboardController::class, 'wargaIndex'])->name('warga.index');
});

/*
|--------------------------------------------------------------------------
| Area Petugas Kelurahan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [Petugas\DashboardController::class, 'index'])->name('dashboard');

    // Verifikasi Permohonan Surat Warga
    Route::get('/permohonan', [Petugas\PermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/{nomor_tiket}', [Petugas\PermohonanController::class, 'show'])->name('permohonan.show');
    Route::post('/dokumen/{dokumen}/validasi', [Petugas\PermohonanController::class, 'validasiDokumen'])->name('permohonan.dokumen.validasi');
    Route::put('/permohonan/{nomor_tiket}/status', [Petugas\PermohonanController::class, 'updateStatus'])->name('permohonan.status.update');

    // Penanganan Pengaduan Masyarakat
    Route::get('/pengaduan', [Petugas\PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/peta-gis', [Petugas\PengaduanController::class, 'petaGis'])->name('pengaduan.gis');
    Route::get('/pengaduan/{nomor_pengaduan}', [Petugas\PengaduanController::class, 'show'])->name('pengaduan.show');
    Route::post('/pengaduan/{nomor_pengaduan}/tindak-lanjut', [Petugas\PengaduanController::class, 'tindakLanjut'])->name('pengaduan.tindak-lanjut');

    // Peminjaman Fasilitas & Inventaris
    Route::get('/peminjaman', [Petugas\PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/{nomor_peminjaman}', [Petugas\PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::get('/peminjaman/{nomor_peminjaman}/surat-permohonan', [Petugas\PeminjamanController::class, 'suratPermohonan'])->name('peminjaman.surat-permohonan');
    Route::get('/peminjaman/{nomor_peminjaman}/tanda-terima', [Petugas\PeminjamanController::class, 'tandaTerima'])->name('peminjaman.tanda-terima');
    Route::put('/peminjaman/{nomor_peminjaman}/status', [Petugas\PeminjamanController::class, 'updateStatus'])->name('peminjaman.status.update');
    Route::get('/inventaris', [Petugas\PeminjamanController::class, 'inventarisIndex'])->name('peminjaman.inventaris');
    Route::post('/inventaris', [Petugas\PeminjamanController::class, 'inventarisStore'])->name('peminjaman.inventaris.store');
    Route::put('/inventaris/{id}', [Petugas\PeminjamanController::class, 'inventarisUpdate'])->name('peminjaman.inventaris.update');
    Route::delete('/inventaris/{id}', [Petugas\PeminjamanController::class, 'inventarisDestroy'])->name('peminjaman.inventaris.destroy');
    Route::post('/inventaris/{id}/restore', [Petugas\PeminjamanController::class, 'inventarisRestore'])->name('peminjaman.inventaris.restore');

    // Manajemen Kegiatan Masyarakat
    Route::get('/kegiatan', [Petugas\KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/buat', [Petugas\KegiatanController::class, 'create'])->name('kegiatan.create');
    Route::post('/kegiatan', [Petugas\KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::get('/kegiatan/{id}/edit', [Petugas\KegiatanController::class, 'edit'])->name('kegiatan.edit');
    Route::put('/kegiatan/{id}', [Petugas\KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('/kegiatan/{id}', [Petugas\KegiatanController::class, 'destroy'])->name('kegiatan.destroy');
});

/*
|--------------------------------------------------------------------------
| Area Warga
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:warga'])->prefix('warga')->name('warga.')->group(function () {
    Route::get('/dashboard', [Warga\DashboardController::class, 'index'])->name('dashboard');

    // Pelayanan Surat
    Route::get('/permohonan', [Warga\PermohonanController::class, 'index'])->name('permohonan.index');
    Route::middleware('penduduk.aktif')->group(function () {
        Route::get('/permohonan/buat', [Warga\PermohonanController::class, 'create'])->name('permohonan.create');
        Route::get('/permohonan/buat/{slug}', [Warga\PermohonanController::class, 'form'])->name('permohonan.form');
        Route::post('/permohonan', [Warga\PermohonanController::class, 'store'])->name('permohonan.store');
    });
    Route::get('/permohonan/{nomor_tiket}', [Warga\PermohonanController::class, 'show'])->name('permohonan.show');
    Route::get('/permohonan/{nomor_tiket}/tanda-terima', [Warga\PermohonanController::class, 'tandaTerima'])->name('permohonan.tanda-terima');
    Route::put('/permohonan/{nomor_tiket}/perbaikan', [Warga\PermohonanController::class, 'perbaikan'])->name('permohonan.perbaikan');
    Route::put('/permohonan/{nomor_tiket}/batal', [Warga\PermohonanController::class, 'batal'])->name('permohonan.batal');

    // Pengaduan Masyarakat
    Route::get('/pengaduan', [Warga\PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/buat', [Warga\PengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [Warga\PengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{nomor_pengaduan}', [Warga\PengaduanController::class, 'show'])->name('pengaduan.show');

    // Peminjaman Fasilitas & Inventaris
    Route::get('/peminjaman', [Warga\PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/katalog', [Warga\PeminjamanController::class, 'katalog'])->name('peminjaman.katalog');
    Route::middleware('penduduk.aktif')->group(function () {
        Route::get('/peminjaman/buat', [Warga\PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [Warga\PeminjamanController::class, 'store'])->name('peminjaman.store');
    });
    Route::get('/peminjaman/{nomor_peminjaman}', [Warga\PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::get('/peminjaman/{nomor_peminjaman}/surat-permohonan', [Warga\PeminjamanController::class, 'suratPermohonan'])->name('peminjaman.surat-permohonan');
    Route::put('/peminjaman/{nomor_peminjaman}/batal', [Warga\PeminjamanController::class, 'batal'])->name('peminjaman.batal');
    Route::get('/peminjaman/{nomor_peminjaman}/tanda-terima', [Warga\PeminjamanController::class, 'tandaTerima'])->name('peminjaman.tanda-terima');

    // Kegiatan Masyarakat
    Route::get('/kegiatan', [Warga\KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/{slug}', [Warga\KegiatanController::class, 'show'])->name('kegiatan.show');
});
