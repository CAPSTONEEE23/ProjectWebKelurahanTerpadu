# DOKUMENTASI DAN PANDUAN PENGEMBANGAN SISTEM
## Sistem Informasi Pelayanan Kelurahan Terpadu Berbasis Web pada Kelurahan Poris Jaya

---

### 1. RINGKASAN EKSEKUTIF & KONTEKS PROYEK

* **Nama Proyek:** Sistem Informasi Pelayanan Kelurahan Terpadu Poris Jaya
* **Instansi/Lokasi:** Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang, Banten
* **Kategori Proyek:** Proyek Akademik Program Studi Sistem Informasi
* **Bahasa Aplikasi:** Bahasa Indonesia
* **Teknologi Utama:**
  * **Backend:** Laravel 12.x (PHP 8.2+)
  * **Frontend:** Blade Templating Engine + Tailwind CSS v4 + Vanilla JS
  * **Database:** MySQL (phpMyAdmin / XAMPP)
  * **Autentikasi & Otorisasi:** Laravel Session Auth + Role-Based Access Control (RBAC) via Custom Middleware / Spatie RBAC

---

### 2. HASIL AUDIT PROYEK (TAHAP 0 — DIAGNOSTIK AWAL)

Berdasarkan pemeriksaan langsung pada sistem:
1. **Versi PHP:** `PHP 8.2.12 (cli)` — Ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl` aktif.
2. **Versi Laravel:** `Laravel Framework 12.69.3` — Dependensi Composer siap.
3. **Kondisi Database Saat Ini:**
   * Konfigurasi `.env` bawaan masih mengarah ke `DB_CONNECTION=sqlite`.
   * Layanan MySQL lokal (XAMPP Port 3306) **sudah aktif dan terdeteksi online**.
   * Target migrasi: Database MySQL `kelurahan_poris_jaya` pada phpMyAdmin / XAMPP.
4. **Kondisi Frontend:**
   * Konfigurasi `package.json` sudah memiliki Tailwind CSS v4 (`@tailwindcss/vite` & `tailwindcss ^4.0.0`).
   * Dependensi NPM belum diinstal (`node_modules` belum ada, perlu dijalankan `npm install`).
5. **Autentikasi & Model:**
   * Masih berupa template awal Laravel (hanya tabel default `users`, `cache`, `jobs`).
   * Belum ada controller modul, middleware role, atau views khusus kelurahan.

---

### 3. STANDAR STRUKTUR KODE & ARSITEKTUR FILE MODULAR

Untuk menjamin kerapian standar profesional akademik dan industri, sistem dipisahkan berdasarkan domain fungsional dan peran pengguna (*Separation of Concerns*):

```text
Kel-poris-jaya/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                     # Otentikasi (Login, Register, Password, Profil)
│   │   │   │   ├── LoginController.php
│   │   │   │   ├── RegisterController.php
│   │   │   │   └── ProfileController.php
│   │   │   ├── Portal/                   # Halaman Publik / Landing Page Warga
│   │   │   │   ├── HomeController.php
│   │   │   │   └── LayananPublikController.php
│   │   │   ├── Admin/                    # Modul Admin
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── RoleController.php
│   │   │   │   ├── JenisLayananController.php
│   │   │   │   ├── PermohonanController.php
│   │   │   │   ├── InventarisController.php
│   │   │   │   ├── PengaduanController.php
│   │   │   │   └── LaporanController.php
│   │   │   ├── Petugas/                  # Modul Petugas Kelurahan
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── VerifikasiPermohonanController.php
│   │   │   │   ├── TindakLanjutPengaduanController.php
│   │   │   │   └── TransaksiInventarisController.php
│   │   │   └── Warga/                    # Modul Warga (Masyarakat)
│   │   │       ├── DashboardController.php
│   │   │       ├── PengajuanLayananController.php
│   │   │       ├── RiwayatPermohonanController.php
│   │   │       ├── PeminjamanInventarisController.php
│   │   │       └── PengaduanWargaController.php
│   │   ├── Middleware/
│   │   │   └── CheckRole.php             # Middleware proteksi hak akses multi-role
│   │   └── Requests/                     # Form Request Validasi Khusus
│   │       ├── Auth/
│   │       ├── Permohonan/
│   │       ├── Pengaduan/
│   │       └── Inventaris/
│   ├── Models/                           # Eloquent Models & Relasi
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── JenisLayanan.php
│   │   ├── SyaratLayanan.php
│   │   ├── PermohonanLayanan.php
│   │   ├── DokumenPermohonan.php
│   │   ├── RiwayatStatusPermohonan.php
│   │   ├── BarangInventaris.php
│   │   ├── PeminjamanInventaris.php
│   │   ├── PengaduanMasyarakat.php
│   │   └── TindakLanjutPengaduan.php
├── database/
│   ├── migrations/                       # Migration terstruktur berurutan
│   └── seeders/                          # Seeder data awal (Admin, Petugas, Warga, Layanan Dasar)
├── resources/
│   ├── css/
│   │   └── app.css                       # Tema desain, palet warna Poris Jaya, utilities
│   ├── js/
│   │   └── app.js                        # Script interaktif (modal, upload preview, alerts)
│   └── views/
│       ├── layouts/                      # Base Layouts
│       │   ├── guest.blade.php           # Layout untuk Portal Publik / Landing & Auth
│       │   ├── admin.blade.php           # Layout Dashboard Admin
│       │   ├── petugas.blade.php         # Layout Dashboard Petugas
│       │   └── warga.blade.php           # Layout Dashboard Warga
│       ├── components/                   # Komponen Reusable (UI Modular)
│       │   ├── navbar.blade.php
│       │   ├── sidebar.blade.php
│       │   ├── footer.blade.php
│       │   ├── card-stat.blade.php
│       │   ├── status-badge.blade.php
│       │   ├── alert.blade.php
│       │   ├── modal.blade.php
│       │   └── file-uploader.blade.php
│       ├── portal/                       # View Portal Utama / Beranda Publik
│       ├── auth/                         # View Login, Register, Lupa Password
│       ├── admin/                        # View Khusus Admin
│       ├── petugas/                      # View Khusus Petugas
│       └── warga/                        # View Khusus Warga
└── routes/
    ├── web.php                           # Route terstruktur dengan Group Middleware & Prefix
```

---

### 4. RANCANGAN STRUKTUR DATABASE MYSQL (BAHASA INDONESIA & STANDAR)

Tabel umum sistem menggunakan nama standar (`users`, `roles`), sedangkan tabel domain kelurahan menggunakan bahasa Indonesia yang representatif:

```mermaid
erDiagram
    ROLES ||--o{ USERS : "memiliki"
    USERS ||--o{ PERMOHONAN_LAYANAN : "mengajukan"
    USERS ||--o{ PEMINJAMAN_INVENTARIS : "meminjam"
    USERS ||--o{ PENGADUAN_MASYARAKAT : "melaporkan"
    
    JENIS_LAYANAN ||--o{ SYARAT_LAYANAN : "memerlukan"
    JENIS_LAYANAN ||--o{ PERMOHONAN_LAYANAN : "diklasifikasikan"
    
    PERMOHONAN_LAYANAN ||--o{ DOKUMEN_PERMOHONAN : "melampirkan"
    PERMOHONAN_LAYANAN ||--o{ RIWAYAT_STATUS_PERMOHONAN : "mencatat"
    
    BARANG_INVENTARIS ||--o{ PEMINJAMAN_INVENTARIS : "dipinjam"
    
    PENGADUAN_MASYARAKAT ||--o{ TINDAK_LANJUT_PENGADUAN : "memiliki"
```

#### Rincian Tabel Utama:
1. **`roles`**: `id`, `nama_role` (`admin`, `petugas`, `warga`), `deskripsi`, `timestamps`.
2. **`users`**: `id`, `role_id` (FK), `nik` (16 digit, unique), `name`, `email` (unique), `no_hp`, `alamat`, `rt`, `rw`, `password`, `foto_profil`, `is_aktif`, `timestamps`.
3. **`jenis_layanan`**: `id`, `kode_layanan`, `nama_layanan`, `deskripsi`, `estimasi_hari`, `biaya` (0/Gratis), `icon`, `is_aktif`, `timestamps`.
4. **`syarat_layanan`**: `id`, `jenis_layanan_id` (FK), `nama_syarat`, `keterangan`, `is_wajib`, `tipe_file`, `timestamps`.
5. **`permohonan_layanan`**: `id`, `nomor_tiket` (Unique, e.g. `SRV-202610-0001`), `user_id` (FK), `jenis_layanan_id` (FK), `catatan_pemohon`, `status` (`Diajukan`, `Perlu Perbaikan`, `Diverifikasi`, `Diproses`, `Selesai`, `Ditolak`), `catatan_petugas`, `petugas_id` (FK nullable), `tanggal_selesai`, `timestamps`.
6. **`dokumen_permohonan`**: `id`, `permohonan_layanan_id` (FK), `syarat_layanan_id` (FK), `nama_file_asli`, `path_file`, `ukuran_file`, `status_validasi` (`Menunggu`, `Valid`, `Tidak Valid`), `timestamps`.
7. **`riwayat_status_permohonan`**: `id`, `permohonan_layanan_id` (FK), `user_id` (FK penindak), `status_sebelumnya`, `status_baru`, `keterangan`, `timestamps`.
8. **`barang_inventaris`**: `id`, `kode_barang`, `nama_barang`, `kategori`, `jumlah_total`, `jumlah_tersedia`, `kondisi` (`Baik`, `Rusak Ringan`, `Rusak Berat`), `foto_barang`, `lokasi_penyimpanan`, `dapat_dipinjam` (boolean), `timestamps`.
9. **`peminjaman_inventaris`**: `id`, `nomor_peminjaman` (e.g. `PINJAM-202610-0001`), `user_id` (FK peminjam), `barang_inventaris_id` (FK), `jumlah_pinjam`, `tujuan_peminjaman`, `tanggal_mulai`, `tanggal_selesai_rencana`, `tanggal_kembali_aktual`, `status` (`Diajukan`, `Disetujui`, `Ditolak`, `Sedang Dipinjam`, `Dikembalikan`), `kondisi_sebelum`, `kondisi_sesudah`, `catatan_petugas`, `timestamps`.
10. **`pengaduan_masyarakat`**: `id`, `nomor_pengaduan` (e.g. `ADU-202610-0001`), `user_id` (FK pelapor), `judul_pengaduan`, `kategori` (`Infrastruktur`, `Kebersihan`, `Ketertiban`, `Pelayanan`, `Lainnya`), `isi_laporan`, `lokasi_kejadian`, `foto_lampiran`, `status` (`Diajukan`, `Diverifikasi`, `Ditindaklanjuti`, `Diteruskan ke Instansi Terkait`, `Selesai`, `Ditolak`), `is_anonim` (boolean), `timestamps`.
11. **`tindak_lanjut_pengaduan`**: `id`, `pengaduan_masyarakat_id` (FK), `petugas_id` (FK), `tindakan`, `keterangan`, `foto_bukti_tindak_lanjut`, `timestamps`.

---

### 5. DESAIN SISTEM & PALET VISUAL (PORIS JAYA BRANDING)

* **Warna Utama (Primary Navy/Blue):** `#1E3A8A` (Tailwind `blue-900` / `indigo-950`) — Menyimbolkan ketegasan, profesionalisme pemerintahan kelurahan.
* **Warna Aksen (Teal/Emerald):** `#0D9488` (Tailwind `teal-600` / `emerald-600`) — Menyimbolkan pelayanan publik yang ramah dan segar.
* **Warna Netral & Latar:** `#F8FAFC` (Slate 50) dengan kartu putih bersih (`#FFFFFF`) dan border halus (`#E2E8F0`).
* **Typography:** `Plus Jakarta Sans` / `Inter` dari Google Fonts untuk kenyamanan membaca data formulir dan tabel administrasi.

---

### 6. ROADMAP & URUTAN IMPLEMENTASI

[Tahap 1] SELESAI: Setup Fondasi & Konfigurasi Inti
   ├── [✓] 1.1 Konfigurasi MySQL (.env), npm install, Tailwind CSS v4 & Vite
   ├── [✓] 1.2 Migrasi 11 Tabel Domain Kelurahan & Seeder Akun Default
   ├── [✓] 1.3 Autentikasi Multi-role (Admin, Petugas, Warga) & Middleware CheckRole
   └── [✓] 1.4 Base Layout Modular dengan Identitas Resmi Kota Tangerang (Navbar, Sidebar, Footer)
   │
   ▼
[Tahap 2] SELESAI: Portal Publik & Modul Pelayanan Surat Terpadu
   ├── [✓] 2.1 Portal Publik (Beranda, Profil Visi Misi, Berita, Pengumuman, Galeri, Tracking)
   ├── [✓] 2.2 Alur Lengkap Warga (Katalog Surat, Form Dinamis Upload Persyaratan, Riwayat, Stepper Timeline, Cetak Tanda Terima)
   └── [✓] 2.3 Meja Kerja Petugas Kelurahan (Antrean FIFO/LIFO, Validasi Berkas Valid/Tidak Valid, Transisi Status Berjenjang, Audit Log Riwayat)
   │
   ▼
[Tahap 3] SELESAI: Modul Pengaduan Masyarakat (Aspirasi Warga & Lapangan)
   ├── [✓] 3.1 Formulir Pengaduan Warga (Kategori, Lokasi/RT RW, Deskripsi, Upload Foto Bukti)
   ├── [✓] 3.2 Halaman Riwayat & Pelacakan Aduan Warga
   └── [✓] 3.3 Meja Petugas: Penanganan & Tindak Lanjut Pengaduan Kelurahan (+ Foto Bukti Lapangan)
   │
   ▼
[Tahap 4] SELESAI: Modul Peminjaman Fasilitas & Inventaris Kelurahan
   ├── [✓] 4.1 Katalog & Ketersediaan Barang Inventaris Publik & Warga
   ├── [✓] 4.2 Alur Pengajuan Peminjaman oleh Warga & Otomasi Cek Kuota
   └── [✓] 4.3 Persetujuan & Manajemen Kondisi Barang oleh Petugas + Cetak Bukti Peminjaman
   │
   ▼
[Tahap 5] SELESAI: Modul Administrator, Analitik Eksekutif, & Rekapitulasi Laporan Cetak
   ├── [✓] 5.1 Dashboard Eksekutif Administrator & Quick Hubs
   ├── [✓] 5.2 Manajemen Pengguna & Petugas (Filter Role, Search, Tambah Petugas, Reset Password, Status)
   ├── [✓] 5.3 Master Layanan Surat & Persyaratan Berkas (Toggle Aktif, Edit Hari/Biaya, Tambah/Hapus Syarat)
   ├── [✓] 5.4 Pusat Laporan & Rekapitulasi Eksekutif Siap Cetak (Kop Surat Resmi, Surat, Pengaduan, Inventaris, Tanda Tangan Lurah)
   ├── [✓] 5.5 CMS Berita & Pengumuman Portal Publik (Tulis, Publikasi, Baca Detail Berita)
   └── [✓] 5.6 Pengaturan Profil Resmi Kelurahan (Nama Lurah, NIP, Alamat, Kontak, Jam Layanan)

---

### 7. REKOMENDASI IMPLEMENTASI PERTAMA

**Pertanyaan:** *Apakah setup database dulu, atau buat halaman portal/landing page dulu?*

**Rekomendasi Terbaik:**
Langkah pertama yang paling kokoh dan benar secara arsitektur Laravel adalah **Setup Fondasi Database MySQL + NPM Assets (Tahap 1.1 & 1.2)**:
1. Menghubungkan `.env` ke MySQL XAMPP (Database: `kelurahan_poris_jaya`).
2. Menjalankan `npm install` agar Tailwind CSS & Vite siap menyusun UI portal dan dashboard secara presisi tanpa kendala styling.
3. Menjalankan migrasi tabel master (`roles`, `users`, `jenis_layanan`, dll.) beserta seeder akun default (`admin@porisjaya.go.id`, `petugas@porisjaya.go.id`, `warga@porisjaya.go.id`).

Setelah fondasi database dan assets aktif (hanya butuh 1 langkah terukur), kita langsung membangun **Halaman Portal Publik Kelurahan Poris Jaya** yang terintegrasi dinamis dengan data layanan dan sistem autentikasi.
