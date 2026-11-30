# DOKUMENTASI TEKNIS SISTEM
## Sistem Informasi Pelayanan Kelurahan Terpadu — Kelurahan Poris Jaya

*Pembaruan terakhir: November 2026. Dokumen ini menjelaskan kondisi sistem yang berjalan. Untuk cara memasang dan menjalankan, lihat [`README.md`](README.md).*

---

## 1. Ringkasan

| | |
|---|---|
| **Instansi** | Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang, Banten |
| **Jenis proyek** | Proyek akademik (capstone) Program Studi Sistem Informasi |
| **Backend** | Laravel 12, PHP 8.2+ |
| **Frontend** | Blade, Tailwind CSS v4 (Vite), JavaScript biasa, Leaflet (peta) |
| **Database** | MySQL (XAMPP) — pengujian otomatis memakai SQLite di memori |
| **Zona waktu / bahasa** | `Asia/Jakarta` (WIB) / Bahasa Indonesia |
| **Otorisasi** | Sesi Laravel + middleware `role` (`CheckRole`) per peran, pembatasan wilayah untuk RT/RW |

---

## 2. Struktur kode

```text
app/
├── Console/Commands/          # pengguna:buat-admin, berkas:pindahkan-ke-privat, surat:lengkapi-arsip
├── Http/
│   ├── Controllers/
│   │   ├── Auth/              # Login, Register, Profile
│   │   ├── Portal/            # Halaman publik (beranda, berita, tracking, ...)
│   │   ├── Warga/             # Dashboard, Permohonan, Pengaduan, Peminjaman, Kegiatan
│   │   ├── Petugas/           # Dashboard, Permohonan, Pengaduan, Peminjaman+Inventaris, Kegiatan
│   │   ├── RtRw/              # Dashboard (verifikasi pengantar, pengaduan, data warga wilayah)
│   │   ├── Lurah/             # Dashboard, Permohonan (persetujuan)
│   │   ├── Admin/             # Dashboard, User, Layanan, Berita, Wilayah, Referensi, Pengaturan, AuditLog, Laporan
│   │   ├── BerkasController.php        # unduhan berkas pribadi terotorisasi
│   │   ├── SuratResmiController.php    # cetak surat resmi, tanda terima, verifikasi publik (QR)
│   │   └── NotifikasiController.php
│   └── Middleware/CheckRole.php
├── Models/                    # 28 model Eloquent
├── Rules/Turnstile.php        # validasi CAPTCHA Cloudflare
└── Support/                   # HtmlBersih (sanitasi HTML), Wilayah (pembakuan nomor RT/RW)
database/{migrations,seeders}/
resources/views/               # layouts/, components/, portal/, warga/, petugas/, rtrw/, lurah/, admin/, surat/, auth/
routes/web.php
tests/Feature/{Keamanan,Alur}/ # 100+ tes otomatis
```

---

## 3. Peran dan cakupan akses

| Peran (`m_roles.nama_role`) | Area | Pembatasan |
|---|---|---|
| `warga` | `/warga/*` | Hanya data miliknya sendiri |
| `rt_rw` | `/rt-rw/*` | Ketua RT: warga RT dan RW-nya. Ketua RW: seluruh warga di RW-nya. Wajib memiliki data RW; di luar cakupan dijawab 404 |
| `petugas` | `/petugas/*`, laporan | Semua antrean kelurahan |
| `lurah` | `/lurah/*`, laporan | Permohonan yang memerlukan persetujuan |
| `admin` | `/admin/*` | Seluruh pengaturan sistem. Tidak dapat mengubah peran atau menonaktifkan diri sendiri maupun admin aktif terakhir |

Akses ditentukan oleh peran pada rute (`role:...`). Matriks "hak akses" di basis data (`c_hak_akses`, `c_role_hak_akses`) tidak dipakai sebagai penentu dan tidak lagi ditampilkan di panel admin.

---

## 4. Alur bisnis

### 4.1 Permohonan surat

```text
Warga mengajukan (status Diajukan)
   │
   ├─ layanan perlu pengantar RT/RW?
   │     ya  → Menunggu Verifikasi RT → (Ketua RT setuju) → Menunggu Verifikasi RW → (Ketua RW sahkan) → Disetujui RT & RW
   │              └ tolak → status "Perlu Perbaikan", pengantar "Ditolak RT/RW"
   │     tidak → pengantar "Tidak Diperlukan"
   ▼
Petugas memeriksa berkas (setiap dokumen Valid / Tidak Valid)
   │   selama pengantar belum tuntas, petugas hanya boleh: Perlu Perbaikan atau Ditolak
   ├─ Perlu Perbaikan → warga mengunggah ulang berkas yang tidak valid → kembali ke Diajukan
   ▼
Diverifikasi
   ├─ layanan perlu persetujuan Lurah → Menunggu Persetujuan Lurah → Disetujui / Ditolak (oleh Lurah)
   └─ tidak                                       → Disetujui / Diproses
   ▼
Selesai  → arsip surat diterbitkan SEKALI: nomor resmi urut per tahun (470/0004-SKCK/KEL.PJ/2026) + kode verifikasi 16 karakter + QR
```

Aturan penting:
- Arsip surat dibuat saat status menjadi **Selesai**, bukan saat halaman dibuka. Kode QR tidak pernah berganti.
- Surat resmi hanya dapat dicetak setelah **Selesai**.
- Keputusan Lurah disimpan di kolom sendiri (`catatan_lurah`, `diputuskan_lurah_oleh`, `tanggal_keputusan_lurah`).
- Perubahan status dicek ulang di dalam transaksi berkunci agar dua petugas tidak saling menimpa.
- Verifikasi publik: `/verifikasi-surat/{kode}` (hasil pindai QR) dan `/tracking`.

### 4.2 Pengaduan

`Diajukan → Diverifikasi → Ditindaklanjuti / Diteruskan ke Instansi Terkait → Selesai` (atau `Ditolak` dari Diajukan/Diverifikasi). Setiap tindak lanjut mencatat tindakan, keterangan, dan foto bukti. Pelapor dapat memilih anonim; titik lokasi ditandai di peta. Pengurus RT/RW melihat pengaduan dari warga di wilayahnya.

### 4.3 Peminjaman fasilitas

`Diajukan → Disetujui → Sedang Dipinjam → Dikembalikan` (atau `Ditolak`).
- **Jadwal** dicek per tanggal terhadap **jumlah total unit** (bukan stok hari ini), di dalam transaksi yang mengunci baris barang. Barang yang terlambat dikembalikan tetap dihitung terpakai.
- **Stok fisik** (`jumlah_tersedia`) berkurang saat barang **diserahkan** (Sedang Dipinjam) dan bertambah saat **dikembalikan**. Nilainya selalu di antara 0 dan jumlah total.
- Warga dapat membatalkan selama barang belum diserahkan; pembatalan tercatat sebagai `Ditolak` dengan catatan.

---

## 5. Database

Awalan tabel: `c_` konfigurasi, `m_` master, `t_` transaksi.

| Kelompok | Tabel |
|---|---|
| Konfigurasi | `c_pengaturan_kelurahan`, `c_hak_akses`, `c_role_hak_akses` (tidak dipakai sebagai penentu akses) |
| Master | `m_roles`, `m_users`, `m_wilayah_rw`, `m_wilayah_rt`, `m_jenis_layanan`, `m_syarat_layanan`, `m_jenis_dokumen`, `m_barang_inventaris` (soft delete), `m_kategori_pengaduan`, `m_kategori_inventaris`, `m_kategori_kegiatan`, `m_kategori_berita` |
| Transaksi | `t_permohonan_layanan`, `t_dokumen_permohonan`, `t_riwayat_status_permohonan`, `t_arsip_surat_keluar`, `t_peminjaman_inventaris`, `t_riwayat_status_peminjaman`, `t_pengaduan_masyarakat`, `t_tindak_lanjut_pengaduan`, `t_dokumen_pengaduan`, `t_berita_kelurahan`, `t_kegiatan_masyarakat`, `t_audit_logs`, `t_notifikasi` |

Ketentuan:
- **Status** disimpan sebagai teks. Kelompok status yang sering dipakai statistik dipusatkan sebagai konstanta model: `PermohonanLayanan::STATUS_DALAM_PROSES`, `STATUS_ANTREAN_PETUGAS`; `PengaduanMasyarakat::STATUS_DALAM_PROSES`; `PeminjamanInventaris::STATUS_MENGIKAT_JADWAL`.
- **Kategori** (pengaduan, berita, kegiatan, inventaris) bersumber dari tabel master yang dikelola admin; daftar bawaan hanya dipakai bila tabel kosong.
- **Nomor RT/RW** dibandingkan sebagai angka dan disimpan tiga digit (`005`) lewat `App\Support\Wilayah`.
- **Waktu** disimpan menurut zona waktu aplikasi (WIB). Migrasi `2026_11_20_110000` menggeser data lama dari UTC; hanya menyentuh tabel aplikasi (awalan `c_`, `m_`, `t_`) pada database yang sedang dipakai.
- **Nomor surat** memakai kolom `tahun_surat` dan `nomor_urut` (unik per tahun).

---

## 6. Berkas dan penyimpanan

| Jenis | Lokasi | Akses |
|---|---|---|
| KTP/KK dan dokumen persyaratan, foto pengaduan, bukti tindak lanjut | `storage/app/private` | Hanya lewat `BerkasController` (`/berkas/...`): pemilik, admin/petugas/lurah, dan pengurus RT/RW yang berwenang |
| Gambar berita, kegiatan, barang | `storage/app/public` | Publik (`/storage/...`) |

Berkas lama yang masih di folder publik dipindahkan dengan `php artisan berkas:pindahkan-ke-privat`.

---

## 7. Keamanan

- Otorisasi per peran dan pembatasan wilayah RT/RW (data di luar cakupan dijawab 404).
- Pembatasan percobaan: login 5/menit per email+IP, pendaftaran 5/menit, pencarian publik 30/menit, permintaan tautan pemulihan 5/menit per IP dan 3 per 15 menit per email.
- Pemulihan kata sandi: tautan sekali pakai berlaku 60 menit; respons selalu sama agar email tidak dapat ditebak; akun nonaktif tidak dipulihkan; sesi di semua perangkat diakhiri setelah kata sandi diganti; tercatat di audit log dan notifikasi aplikasi.
- CAPTCHA Cloudflare Turnstile (opsional; diwajibkan bila kunci diisi).
- Isi berita dibersihkan dengan daftar putih tag (`App\Support\HtmlBersih`) saat disimpan dan saat ditampilkan.
- Manajemen pengguna: kata sandi minimal 8 karakter berisi huruf dan angka; NIK 16 digit; pengguna yang memiliki riwayat layanan tidak dapat dihapus permanen (dinonaktifkan saja); semua aksi tercatat di `t_audit_logs`.
- Akun demo berkata sandi bawaan tidak dibuat di lingkungan `production`.
- Ekstensi berkas unggahan ditentukan dari isi berkas, bukan nama dari klien.

---

## 8. Pengujian

`php artisan test` — tes memakai SQLite di memori. Berkas tes di `tests/Feature/`:

| Folder/berkas | Isi |
|---|---|
| `Keamanan/` | Akses RT/RW, berkas privat, pembatasan percobaan, sanitasi berita, manajemen pengguna, akun demo, profil wilayah |
| `Alur/AlurPermohonanTest` | Pengantar RT/RW sebagai syarat, perbaikan berkas, arsip surat dan QR, keputusan Lurah |
| `Alur/PeminjamanTest` | Jadwal, stok fisik, pembatalan |
| `Alur/RegistrasiWargaTest`, `PengaduanDanAdminTest`, `StatistikStatusTest`, `PerapianSistemTest` | Pendaftaran, alur pengaduan, admin, statistik, kategori, notifikasi |
| `Alur/HalamanPerPeranTest` | Membuka seluruh halaman utama tiap peran dengan data nyata |
| `ZonaWaktuTest` | Zona waktu WIB dan migrasi pergeseran |

---

## 9. Batasan yang diketahui dan rencana

- Notifikasi hanya di dalam aplikasi (belum email/WhatsApp). Pemulihan kata sandi lewat tautan email sudah tersedia (`/lupa-sandi`) dan memerlukan pengaturan `MAIL_*` di `.env`; pemulihan oleh petugas di loket (kata sandi sementara + wajib ganti) belum dibuat.
- Matriks hak akses di basis data belum menjadi penentu akses (akses ditentukan peran). Jika kelak diperlukan, perlu pemasangan pemeriksaan izin di setiap aksi.
- Verifikasi pengantar bersifat ketat RT → RW; RT tanpa akun Ketua RT tidak dapat disahkan RW.
- Tampilan antarmuka sedang menunggu perombakan terencana (konsistensi komponen, ukuran huruf, bahasa) dan akan dikerjakan terpisah dari logika sistem.
