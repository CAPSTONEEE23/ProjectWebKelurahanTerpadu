# Sistem Informasi Pelayanan Kelurahan Terpadu — Kelurahan Poris Jaya

Aplikasi web layanan publik Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang. Warga dapat mengajukan surat, menyampaikan pengaduan, meminjam fasilitas, dan memantau prosesnya secara daring. Aparatur kelurahan (petugas, Lurah, pengurus RT/RW, admin) memprosesnya melalui meja kerja masing-masing.

**Teknologi:** Laravel 12 (PHP 8.2+), Blade, Tailwind CSS v4 (Vite), MySQL, Leaflet (peta pengaduan).

## Fitur utama

| Area | Isi |
|---|---|
| **Portal publik** | Beranda, profil kelurahan, katalog layanan, berita, pengumuman, galeri, PPID, kontak, **pelacakan tiket**, dan **verifikasi keaslian surat** lewat kode/QR |
| **Pelayanan surat** | Pengajuan dengan unggah persyaratan, pengantar RT → RW (bila layanan memerlukannya), pemeriksaan berkas petugas, persetujuan Lurah (bila diperlukan), surat resmi bernomor dan ber-QR, perbaikan berkas oleh warga |
| **Pengaduan** | Laporan warga dengan foto, titik peta, opsi anonim; tindak lanjut petugas dan peta sebaran |
| **Fasilitas** | Katalog inventaris, pengajuan peminjaman dengan cek bentrok jadwal, serah-terima dan pengembalian, soft delete aset |
| **Kegiatan** | Agenda kegiatan masyarakat oleh petugas, dilihat warga |
| **Administrasi** | Pengguna, layanan dan persyaratan, wilayah RW/RT, kategori dan kamus dokumen, berita, pengaturan kelurahan, audit log, laporan cetak |
| **Notifikasi** | Lonceng notifikasi dalam aplikasi untuk semua peran |
| **Pemulihan kata sandi** | Tautan sekali pakai lewat email (`/lupa-sandi`) |

## Peran pengguna

| Peran | Tugas |
|---|---|
| `warga` | Mengajukan surat, pengaduan, peminjaman; memantau dan memperbaiki berkas |
| `rt_rw` | Ketua RT/RW memverifikasi pengantar warga di wilayahnya (RT dulu, lalu RW). Akun tanpa data RW tidak dapat mengakses |
| `petugas` | Memeriksa berkas, menerbitkan surat, menangani pengaduan, peminjaman, inventaris, kegiatan |
| `lurah` | Menyetujui atau menolak permohonan yang memerlukan pengesahan, melihat laporan |
| `admin` | Mengelola pengguna, master data, konten, laporan, dan audit |

## Pemasangan (lokal dengan XAMPP)

Prasyarat: PHP 8.2+, Composer, Node.js, MySQL (XAMPP).

```bash
# 1. Pasang dependensi
composer install
npm install

# 2. Siapkan lingkungan
cp .env.example .env
php artisan key:generate
#    lalu ubah DB_* di .env jika perlu (bawaan: MySQL 127.0.0.1, database kelurahan_poris_jaya, user root)

# 3. Buat database kosong bernama kelurahan_poris_jaya (lewat phpMyAdmin), lalu:
php artisan migrate --seed
php artisan storage:link

# 4. Bangun aset tampilan
npm run build        # atau: npm run dev  (saat mengembangkan)

# 5. Jalankan
php artisan serve    # buka http://127.0.0.1:8000
```

### Akun demo (hanya untuk lingkungan lokal)

Seeder membuat akun berikut dengan kata sandi `password123`. **Jangan dipakai di server sungguhan.**

| Peran | Email |
|---|---|
| Admin | `admin@porisjaya.go.id` |
| Petugas | `petugas@porisjaya.go.id` |
| Lurah | `lurah@porisjaya.go.id` |
| Ketua RW 005 | `rtrw@porisjaya.go.id` |
| Ketua RT 004 / RW 005 | `rt@porisjaya.go.id` |
| Ketua RT 002 / RW 005 | `rt002@porisjaya.go.id` |
| Ketua RW 004 | `rw004@porisjaya.go.id` |
| Ketua RT 001 / RW 004 | `rt001rw004@porisjaya.go.id` |
| Warga | `warga@porisjaya.go.id`, `warga2@porisjaya.go.id` |

Pada database yang sudah berisi data, akun pengurus tambahan bisa dimasukkan tanpa mengubah data lama dengan `php artisan db:seed --class=AkunPengurusUjiSeeder`.

Di lingkungan `production`, seeder pengguna dilewati. Buat admin pertama dengan:

```bash
php artisan pengguna:buat-admin admin@kelurahan.example --nama="Administrator" 
# kata sandi akan ditanyakan (minimal 8 karakter, huruf dan angka)
```

### Pengaturan penting di `.env`

| Variabel | Keterangan |
|---|---|
| `APP_ENV`, `APP_DEBUG` | Di server publik wajib `production` dan `false` |
| `APP_TIMEZONE` | Bawaan `Asia/Jakarta` (WIB) |
| `DB_*` | Koneksi MySQL |
| `MAIL_*` | Pengiriman email pemulihan kata sandi. Untuk Gmail: `MAIL_MAILER=smtp`, `MAIL_HOST=smtp.gmail.com`, `MAIL_PORT=587`, `MAIL_USERNAME` dan `MAIL_FROM_ADDRESS` = alamat Gmail, `MAIL_PASSWORD` = **Sandi Aplikasi** Google (bukan kata sandi Gmail). Bawaan `MAIL_MAILER=log` hanya menulis email ke `storage/logs` |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | CAPTCHA Cloudflare pada login dan daftar. Jika kosong, CAPTCHA mati — **wajib diisi di produksi** |

## Pengujian

```bash
php artisan test
```

Tes memakai SQLite di memori, jadi **tidak menyentuh database MySQL Anda**. Cakupan: keamanan dan hak akses, alur permohonan, peminjaman, pengaduan, registrasi, zona waktu, dan pembukaan seluruh halaman utama tiap peran.

## Perintah perawatan

| Perintah | Fungsi |
|---|---|
| `php artisan pengguna:buat-admin {email}` | Membuat akun admin (mis. admin pertama di produksi) |
| `php artisan berkas:pindahkan-ke-privat [--dry-run]` | Memindahkan berkas pribadi lama (KTP/KK, foto pengaduan) dari folder publik ke penyimpanan privat |
| `php artisan surat:lengkapi-arsip [--dry-run]` | Menerbitkan arsip surat (nomor resmi + kode QR) untuk permohonan Selesai yang belum memilikinya |

Catatan: migrasi `geser_waktu_tersimpan_utc_ke_wib` menggeser data waktu lama +7 jam. Migrasi hanya berjalan sekali; jangan dibalik atau diulang pada database yang sama kecuali memang bermaksud mengembalikan.

## Keamanan singkat

- Otorisasi per peran lewat middleware `role`; pengurus RT/RW dibatasi pada wilayahnya.
- Berkas pribadi tersimpan di `storage/app/private` dan hanya diunduh lewat rute yang memeriksa hak akses.
- Login, pendaftaran, dan pencarian publik dibatasi percobaannya; CAPTCHA Turnstile opsional.
- Isi berita dibersihkan dari skrip; aksi penting tercatat di audit log.

## Dokumentasi lanjutan

- [`DOKUMENTASI_PROYEK.md`](DOKUMENTASI_PROYEK.md) — arsitektur, alur bisnis, struktur database, aturan sistem.
- [`DOKUMENTASI_PEMBARUAN_CAPSTONE.md`](DOKUMENTASI_PEMBARUAN_CAPSTONE.md) — riwayat analisis kebutuhan dan pembaruan modul capstone.

## Pencadangan

Selain kode (Git), cadangkan juga: database MySQL, folder `storage/app/private` (berkas unggahan warga), dan file `.env` (tidak ikut Git).
