<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\Petugas;
use App\Http\Controllers\Portal;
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
Route::get('/tracking', [Portal\HomeController::class, 'tracking'])->name('tracking');

// Informasi & Konten
Route::get('/berita', [Portal\HomeController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [Portal\HomeController::class, 'beritaDetail'])->name('berita.detail');
Route::get('/pengumuman', [Portal\HomeController::class, 'pengumuman'])->name('pengumuman');
Route::get('/galeri', [Portal\HomeController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [Portal\HomeController::class, 'kontak'])->name('kontak');

/*
|--------------------------------------------------------------------------
| Autentikasi & Registrasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [Auth\LoginController::class, 'login']);

    Route::get('/register', [Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [Auth\RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [Auth\LoginController::class, 'logout'])->name('logout');
    Route::get('/profile', [Auth\ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [Auth\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [Auth\ProfileController::class, 'updatePassword'])->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| Area Administrator
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Pengguna & Petugas
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [Admin\UserController::class, 'create'])->name('users.create');
    Route::post('/users', [Admin\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::put('/users/{user}/reset-password', [Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Master Jenis Layanan & Syarat
    Route::get('/layanan', [Admin\LayananController::class, 'index'])->name('layanan.index');
    Route::patch('/layanan/{layanan}/toggle', [Admin\LayananController::class, 'toggle'])->name('layanan.toggle');
    Route::get('/layanan/{layanan}/edit', [Admin\LayananController::class, 'edit'])->name('layanan.edit');
    Route::put('/layanan/{layanan}', [Admin\LayananController::class, 'update'])->name('layanan.update');
    Route::post('/layanan/{layanan}/syarat', [Admin\LayananController::class, 'storeSyarat'])->name('layanan.syarat.store');
    Route::delete('/syarat/{syarat}', [Admin\LayananController::class, 'destroySyarat'])->name('layanan.syarat.destroy');

    // Pusat Rekapitulasi & Laporan Eksekutif
    Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/permohonan', [Admin\LaporanController::class, 'permohonan'])->name('laporan.permohonan');
    Route::get('/laporan/permohonan/cetak', [Admin\LaporanController::class, 'cetakPermohonan'])->name('laporan.permohonan.cetak');
    Route::get('/laporan/pengaduan', [Admin\LaporanController::class, 'pengaduan'])->name('laporan.pengaduan');
    Route::get('/laporan/pengaduan/cetak', [Admin\LaporanController::class, 'cetakPengaduan'])->name('laporan.pengaduan.cetak');
    Route::get('/laporan/peminjaman', [Admin\LaporanController::class, 'peminjaman'])->name('laporan.peminjaman');
    Route::get('/laporan/peminjaman/cetak', [Admin\LaporanController::class, 'cetakPeminjaman'])->name('laporan.peminjaman.cetak');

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
});

/*
|--------------------------------------------------------------------------
| Area Petugas Kelurahan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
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
Route::middleware(['auth', 'role:warga'])->prefix('warga')->name('warga.')->group(function () {
    Route::get('/dashboard', [Warga\DashboardController::class, 'index'])->name('dashboard');

    // Pelayanan Surat
    Route::get('/permohonan', [Warga\PermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/buat', [Warga\PermohonanController::class, 'create'])->name('permohonan.create');
    Route::get('/permohonan/buat/{slug}', [Warga\PermohonanController::class, 'form'])->name('permohonan.form');
    Route::post('/permohonan', [Warga\PermohonanController::class, 'store'])->name('permohonan.store');
    Route::get('/permohonan/{nomor_tiket}', [Warga\PermohonanController::class, 'show'])->name('permohonan.show');
    Route::get('/permohonan/{nomor_tiket}/tanda-terima', [Warga\PermohonanController::class, 'tandaTerima'])->name('permohonan.tanda-terima');

    // Pengaduan Masyarakat
    Route::get('/pengaduan', [Warga\PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/buat', [Warga\PengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [Warga\PengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{nomor_pengaduan}', [Warga\PengaduanController::class, 'show'])->name('pengaduan.show');

    // Peminjaman Fasilitas & Inventaris
    Route::get('/peminjaman', [Warga\PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/katalog', [Warga\PeminjamanController::class, 'katalog'])->name('peminjaman.katalog');
    Route::get('/peminjaman/buat', [Warga\PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [Warga\PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{nomor_peminjaman}', [Warga\PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::put('/peminjaman/{nomor_peminjaman}/batal', [Warga\PeminjamanController::class, 'batal'])->name('peminjaman.batal');
    Route::get('/peminjaman/{nomor_peminjaman}/tanda-terima', [Warga\PeminjamanController::class, 'tandaTerima'])->name('peminjaman.tanda-terima');

    // Kegiatan Masyarakat
    Route::get('/kegiatan', [Warga\KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/{slug}', [Warga\KegiatanController::class, 'show'])->name('kegiatan.show');
});
