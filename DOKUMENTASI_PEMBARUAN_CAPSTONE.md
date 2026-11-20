# DOKUMENTASI PEMBARUAN & ANALISIS KEBUTUHAN CAPSTONE
## Sistem Informasi Pelayanan Kelurahan Terpadu Berbasis Web (Kelurahan Poris Jaya)
*Pembaruan Dokumen: Oktober 2026*

---

### 1. KONDISI PROYEK SAAT INI

Berdasarkan audit komprehensif terhadap basis kode yang telah terbangun:
1. **Arsitektur & Framework:**
   * **Laravel 12.x** dengan PHP 8.2 (ekstensi `pdo_mysql`, `mbstring`, `curl` aktif).
   * **Database:** MySQL terhubung aktif (`kelurahan_poris_jaya` pada Port 3306). Sebanyak 11 berkas migrasi telah berhasil dieksekusi.
   * **Frontend:** Tailwind CSS v4 + Vite terintegrasi rapi dengan palet identitas Poris Jaya (Royal Navy `#0a2647`).
   * **Repositori & Backup:** Git telah diinisialisasi dan di-push ke GitHub (`https://github.com/Danuptr/Capstone23_draft`).
2. **Kondisi Fitur yang Sudah Terbangun:**
   * **Portal Publik (Landing Page):** Beranda, slider responsif, profil, katalog layanan, tracking nomor tiket, berita, galeri, dan kontak sudah memiliki antarmuka yang selesai dan proporsional.
   * **Sistem Akun & Autentikasi:** Sudah mendukung Login, Logout, Register NIK, dan Middleware `CheckRole`. Namun saat ini **baru mencakup 3 peran dasar (`admin`, `petugas`, `warga`)**.
   * **Modul Surat:** Warga sudah dapat memilih surat, upload berkas PDF/JPG, dan Petugas sudah memiliki meja kerja untuk memverifikasi dokumen. Namun alurnya masih bersifat langsung (Petugas saja), belum bertingkat (RT, RW, Lurah).
   * **Modul Peminjaman Fasilitas:** CRUD inventaris barang dan form pinjam warga sudah ada, namun **belum ada algoritma validasi bentrok jadwal pemakaian**.
   * **Modul Pengaduan:** Form pengaduan dan tabel tindak lanjut sudah ada, namun **masih berbasis teks alamat biasa dan belum memiliki koordinat titik lokasi peta GIS**.
   * **Modul Berita & Laporan Cetak:** CMS Berita publikasi dan cetak laporan kop surat resmi Kota Tangerang sudah aktif di panel Admin.

---

### 2. MATRIKS GAP ANALYSIS: KONDISI SAAT INI VS KEBUTUHAN BARU CAPSTONE

| Aspek / Kebutuhan | Kondisi Saat Ini (Tersedia) | Kebutuhan Baru Capstone | Status Kesenjangan (Gap) |
| :--- | :--- | :--- | :--- |
| **Hak Akses (Roles)** | 3 Peran: Admin, Petugas, Warga | **6 Peran:** Admin Sistem, Petugas Kelurahan, **Lurah, Ketua RW, Ketua RT**, Warga | Perlu penambahan 3 role baru di database, seeder, dan otorisasi menu |
| **Alur Pelayanan Administrasi** | Alur kaku/langsung (Warga ➔ Petugas ➔ Selesai) | **Alur Fleksibel & Dinamis:** Tiap jenis surat punya alur berbeda (bisa butuh verifikasi RT, RW, Petugas, atau persetujuan Lurah) | Perlu konfigurasi flag alur pada `jenis_layanan` dan filter data per RT/RW |
| **Pengaduan & GIS** | Form aduan berbasis teks `lokasi_kejadian` | **Integrasi GIS Pemetaan Aduan:** Titik koordinat Leaflet/OSM, filter peta kategori & status, proteksi privasi pelapor, fallback alamat | Perlu kolom koordinat (`latitude`, `longitude`), pemilih peta di form warga, dan peta sebaran di meja petugas |
| **Pengelolaan Aset/Fasilitas** | Hapus fisik (Hard Delete) | Manajemen fasilitas dengan **Soft Deletes / Status Tidak Aktif** agar riwayat tidak rusak | Perlu migrasi `softDeletes()` pada aset |
| **Manajemen Kegiatan Masyarakat** | Hanya berita & galeri statis | **Modul Khusus Kegiatan:** CRUD Petugas (nama, deskripsi, tgl/waktu, lokasi, status publikasi) dan View Jadwal Kegiatan oleh Warga | Perlu tabel baru `kegiatan_masyarakat`, controller, dan tampilan kalender/list kegiatan |
| **Peminjaman Fasilitas** | Pengajuan kuota jumlah barang biasa | Form pengajuan dengan **Deteksi Bentrok Jadwal Fasilitas** pada rentang tanggal/jam yang sama | Perlu validasi bentrok tanggal overlap sebelum disimpan |
| **Audit Log** | Riwayat status surat & pengaduan terpisah | **Audit Log Terpusat:** Pencatatan aktivitas penting pengguna (login, verifikasi, approval, penolakan, perubahan data master) | Perlu tabel `audit_logs` dan helper/listener logging aktivitas |
| **Notifikasi In-App** | Notifikasi flash session biasa (`alert`) | **Notifikasi Dalam Aplikasi (In-App):** Notifikasi lonceng untuk update status surat, aduan, dan fasilitas bagi Warga & Aparatur | Perlu tabel notifikasi dan ikon lonceng interaktif |
| **Dashboard & Hak Akses** | Dashboard Admin, Petugas, Warga | Dashboard khusus untuk **Lurah, Ketua RW, dan Ketua RT** sesuai lingkup wilayahnya | Perlu controller & view dashboard aparatur wilayah |

---

### 3. RISIKO & MASALAH KONFIGURASI YANG DITEMUKAN

1. **Risiko Integritas Data Wilayah RT/RW:**
   * Akun Ketua RT dan Ketua RW harus terikat dengan nomor RT dan RW spesifik pada profilnya. Jika data RT/RW akun tidak konsisten, mereka berisiko melihat atau memverifikasi berkas warga dari wilayah lain.
   * *Solusi:* Tambahkan validasi scoping pada query (contoh: Ketua RT 02 hanya bisa melihat permohonan dari warga yang beralamat di RT 02).
2. **Keterbatasan Layanan Peta GIS (Offline / Sandbox Boundary):**
   * Peta GIS interaktif membutuhkan *tileset map* (Leaflet / OpenStreetMap). Jika dijalankan di lingkungan lokal tanpa internet, peta online bisa gagal memuat gambar petak peta (*tiles*).
   * *Solusi:* Implementasikan Leaflet.js dengan mekanisme fallback yang aman; jika koordinat tidak dipilih atau offline, sistem otomatis menampilkan alamat teks tanpa memicu galat JavaScript pada halaman.
3. **Kompatibilitas Skema Status Permohonan:**
   * Saat ini status permohonan menggunakan `enum` kaku di tabel `permohonan_layanan`. Alur berjenjang (menunggu RT -> menunggu RW -> diproses Petugas -> disetujui Lurah) membutuhkan status yang fleksibel (`Menunggu Verifikasi RT`, `Menunggu Verifikasi RW`, `Dalam Verifikasi Petugas`, `Menunggu Persetujuan Lurah`, `Disetujui`, `Selesai`, `Perlu Perbaikan`, `Ditolak`).
   * *Solusi:* Ubah kolom status menjadi `string` atau sesuaikan `enum` agar mendukung tahapan multi-level.
4. **Keamanan Data Pribadi Pelapor Aduan:**
   * Kebutuhan menyatakan: *"Jangan menampilkan informasi pribadi pelapor kepada pengguna yang tidak berwenang"*.
   * *Solusi:* Pada peta GIS dan tabel publik/petugas non-otoritas, terapkan anonimisasi (sensor nama/NIK pelapor jika opsi anonim dipilih atau jika dilihat oleh pihak non-petugas).

---

### 4. RENCANA PERUBAHAN BERKAS (FILE CHANGE PLAN)

Untuk menyempurnakan proyek secara bertahap tanpa membongkar kode yang sudah berjalan, perubahan file direncanakan sebagai berikut:

#### A. Database & Migrasi Baru:
* `database/migrations/xxxx_add_new_roles_and_wilayah_scopes.php`: Menambahkan 3 role baru (`lurah`, `ketua_rw`, `ketua_rt`) dan seeder akunnya.
* `database/migrations/xxxx_add_gis_coordinates_to_pengaduan_table.php`: Menambahkan kolom `latitude` dan `longitude` (nullable decimal) pada `pengaduan_masyarakat`.
* `database/migrations/xxxx_add_workflow_flags_to_jenis_layanan_table.php`: Menambahkan flag alur (`perlu_rt`, `perlu_rw`, `perlu_lurah`) pada `jenis_layanan`.
* `database/migrations/xxxx_create_kegiatan_masyarakat_table.php`: Tabel kegiatan masyarakat (Modul 5).
* `database/migrations/xxxx_create_audit_logs_and_notifications_tables.php`: Tabel pencatatan audit log penting dan notifikasi in-app.
* `database/migrations/xxxx_add_soft_deletes_to_barang_inventaris_table.php`: Soft deletes untuk aset fasilitas.

#### B. Model & Logika Bisnis:
* `app/Models/User.php`: Tambahkan helper `isLurah()`, `isKetuaRw()`, `isKetuaRt()`, serta scope wilayah `scopeWilayah()`.
* `app/Models/PengaduanMasyarakat.php`: Cast koordinat, helper penyamaran identitas pelapor.
* `app/Models/KegiatanMasyarakat.php`: Model baru untuk kegiatan kelurahan.
* `app/Models/AuditLog.php`: Model pencatatan aktivitas penting sistem.
* `app/Models/PeminjamanInventaris.php`: Scope pemeriksaan bentrok jadwal pemakaian fasilitas.

#### C. Controller & Routing:
* `routes/web.php`: Tambahkan grup route untuk `lurah`, `rw`, `rt`, serta route GIS dan kegiatan.
* `app/Http/Controllers/Aparatur/`: Controller verifikasi untuk RT, RW, dan persetujuan Lurah.
* `app/Http/Controllers/Petugas/KegiatanController.php`: Manajemen kegiatan masyarakat oleh petugas.
* `app/Http/Controllers/Petugas/GisPengaduanController.php`: Tampilan peta GIS pengaduan terpadu.

#### D. Views & Antarmuka:
* Komponen Peta Leaflet GIS: Diintegrasikan pada form aduan warga dan halaman pantau aduan petugas.
* Antarmuka Verifikasi Cepat: Untuk Ketua RT dan RW (ramah tampilan mobile/desktop).
* Kalender/List Kegiatan Masyarakat: Di portal warga dan meja petugas.

---

### 5. REKOMENDASI LANGKAH PERTAMA YANG AKAN DILAKUKAN

Sesuai instruksi Anda untuk **tidak langsung mengimplementasikan seluruh modul sekaligus**, langkah pertama yang paling aman, terukur, dan menjadi fondasi utama bagi modul-modul lainnya adalah:

> **Langkah 1: Setup 6 Peran Pengguna (Admin, Petugas, Lurah, Ketua RW, Ketua RT, Warga) & Data Master Alur Layanan**
> 1. Memperbarui `RoleSeeder` untuk menyuntikkan 3 peran baru: **Lurah, Ketua RW, dan Ketua RT**.
> 2. Menyiapkan akun contoh resmi untuk masing-masing peran wilayah (contoh: `lurah@porisjaya.go.id`, `rw01@porisjaya.go.id`, `rt01@porisjaya.go.id`) agar siap diuji.
> 3. Memperbarui model `User.php` dan middleware `CheckRole.php` agar mengenali keenam peran ini secara presisi.
> 4. Menambahkan flag alur bertingkat (`perlu_rt`, `perlu_rw`, `perlu_lurah`) pada `jenis_layanan` sehingga alur surat tidak lagi kaku.

Setelah Langkah 1 disetujui dan aktif, kita dapat melanjutkan langkah demi langkah ke **Peta GIS Pengaduan (Modul 3)**, **Validasi Bentrok Jadwal Fasilitas (Modul 6)**, **Kegiatan Masyarakat (Modul 5)**, hingga **Audit Log & Notifikasi (Modul 1 & 7)**.

---

### 6. STATUS PENYELESAIAN IMPLEMENTASI (UPDATE TERBARU)

Seluruh 7 Modul Capstone telah selesai diimplementasikan dengan penyelarasan kebijakan **Perpres No. 96 Tahun 2018** (4 Peran Inti: **Admin Sistem, Petugas Kelurahan, Lurah, dan Warga**; di mana surat pengantar RT/RW untuk kasus khusus seperti meninggal di rumah cukup dilampirkan sebagai dokumen unggahan):

1. **Modul 1 — Manajemen Akun, Hak Akses 4 Peran, & Audit Log (`/admin/audit-log`):**
   * Akun Lurah (`lurah@porisjaya.go.id` / `password123`) telah aktif bersama Admin, Petugas, dan Warga.
   * Pencatatan *Audit Log* otomatis untuk aktivitas login, logout, pengajuan warga, verifikasi petugas, otorisasi Lurah, perubahan aset, dan master data.
2. **Modul 2 — Pelayanan Administrasi & Alur Persetujuan Lurah Fleksibel (`/lurah/permohonan` & `/petugas/permohonan`):**
   * Konfigurasi `perlu_persetujuan_lurah` pada setiap jenis layanan surat di panel Admin.
   * Layanan standar (seperti Pengantar SKCK & Domisili) dapat diselesaikan langsung oleh Petugas setelah diverifikasi.
   * Layanan yang membutuhkan pengesahan pimpinan (seperti SKTM, SKU, Surat Kematian, Belum Menikah) otomatis diarahkan ke status `Menunggu Persetujuan Lurah` untuk disetujui (`Disetujui`) atau ditolak (`Ditolak`) oleh Lurah.
3. **Modul 3 — Pengaduan Masyarakat & Peta Spasial GIS (`/petugas/pengaduan/peta-gis`):**
   * Pemilih titik lokasi interaktif berbasis Leaflet.js & OpenStreetMap pada form pengaduan warga beserta tombol deteksi GPS.
   * Peta GIS sebaran pengaduan di meja petugas lengkap dengan penyaringan kategori & status, kode warna pin, penyamaran identitas pelapor anonim, serta daftar pengaduan tanpa koordinat di panel samping.
4. **Modul 4 — Pengelolaan Aset & Fasilitas dengan Soft Delete (`/petugas/inventaris`):**
   * Mendukung pengarsipan lunak (*Soft Delete*) dan pemulihan (*Restore*) aset fasilitas tanpa merusak riwayat peminjaman terdahulu.
   * Proteksi penghapusan apabila aset masih sedang dipinjam atau dalam pengajuan aktif.
5. **Modul 5 — Manajemen Kegiatan Masyarakat (`/petugas/kegiatan` & `/warga/kegiatan`):**
   * CRUD agenda kegiatan kemasyarakatan oleh petugas dan tampilan jadwal kegiatan terpublikasi bagi warga.
6. **Modul 6 — Penggunaan/Peminjaman Fasilitas & Validasi Bentrok Jadwal (`/warga/peminjaman/buat`):**
   * Pemeriksaan otomatis potensi bentrok jadwal pemakaian fasilitas pada rentang tanggal yang bertumpukan sebelum pengajuan disimpan.
7. **Modul 7 — Dashboard Eksekutif Lurah, Notifikasi In-App Lonceng, & Laporan PDF (`/lurah/dashboard` & `/admin/laporan`):**
   * Dashboard eksekutif Lurah dengan KPI layanan, antrean otorisasi surat, dan distribusi layanan.
   * Komponen lonceng notifikasi *in-app* di bilah atas (*topbar*) untuk Warga, Petugas, Lurah, dan Admin.
   * Fitur rekapitulasi laporan dan cetak/simpan PDF ber-Kop Resmi Kelurahan Poris Jaya yang dapat diakses oleh Admin, Lurah, dan Petugas.

---

### 7. PEMBARUAN STABILISASI & KEAMANAN (NOVEMBER 2026)

Setelah ketujuh modul selesai, dilakukan peninjauan menyeluruh dan perbaikan bertahap. Catatan: sistem kini memiliki **5 peran** (Admin, Petugas, Lurah, **Pengurus RT/RW**, Warga); peran RT/RW ditambahkan setelah bagian 6 di atas ditulis. Seluruh perbaikan diuji dengan tes otomatis (`php artisan test`).

#### 7.1 Keamanan
| Temuan | Perbaikan |
|---|---|
| Pengurus RT/RW dapat membuka dan memutuskan permohonan warga wilayah lain | Pembatasan cakupan wilayah (RT/RW, nomor dibandingkan sebagai angka); di luar cakupan dijawab 404; akun tanpa data RW ditolak |
| Keputusan RW dapat melompati RT dan menimpa permohonan yang sudah selesai | Urutan RT → RW dipaksa; keputusan dicek ulang dalam transaksi berkunci |
| Berkas KTP/KK dan foto pengaduan dapat diunduh siapa pun yang tahu alamatnya | Penyimpanan privat dan unduhan terotorisasi (`/berkas/...`); perintah `berkas:pindahkan-ke-privat` untuk berkas lama |
| Tanpa pembatasan percobaan login | Pembatasan login, pendaftaran, dan pencarian publik |
| Isi berita ditampilkan sebagai HTML mentah (XSS) | Sanitasi daftar putih saat simpan dan saat tampil |
| Admin dapat mengunci diri sendiri; pengguna berriwayat dapat dihapus berantai | Perlindungan diri sendiri dan admin aktif terakhir; hapus permanen ditolak bila ada riwayat; kata sandi kuat; log audit |
| Akun demo berkata sandi lemah ikut terbuat di produksi | Dilewati di `production`; perintah `pengguna:buat-admin` |
| Warga/pengurus dapat mengubah RT/RW sendiri | Pengurus tidak dapat mengubah; warga hanya memilih wilayah terdaftar |

#### 7.2 Alur bisnis
- Pengantar RT/RW menjadi syarat sebelum petugas memproses; petugas tetap dapat mengembalikan atau menolak.
- Warga dapat **mengunggah ulang berkas** pada status "Perlu Perbaikan" (sebelumnya alur berhenti di sana).
- **Arsip surat** diterbitkan satu kali saat Selesai; kode QR tidak berganti; nomor surat berurutan per tahun (bukan berdasar ID); surat resmi hanya dicetak setelah Selesai.
- **Keputusan Lurah** disimpan di kolom sendiri sehingga catatan petugas tidak tertimpa.
- **Peminjaman:** bentrok jadwal dicek per tanggal terhadap total unit dalam transaksi berkunci; stok fisik berkurang saat diserahkan; warga dapat membatalkan sebelum penyerahan.
- Pendaftaran memvalidasi RT/RW terhadap data master; perhitungan laporan dan dashboard disesuaikan dengan status yang benar-benar ada.

#### 7.3 Perapian
- Zona waktu aplikasi menjadi **WIB** (migrasi menggeser data lama +7 jam).
- Daftar kategori pengaduan/berita bersumber dari tabel master yang dikelola admin.
- Cakupan pengaduan RT/RW ditentukan dari wilayah pelapor (bukan pencocokan teks lokasi).
- Validasi ubah kegiatan disamakan dengan tambah kegiatan; notifikasi massal dikirim dengan satu penyimpanan; hitungan dashboard digabung.
- Matriks hak akses RBAC (yang tidak berpengaruh pada akses) disembunyikan dari panel admin.
- `README.md` dan `DOKUMENTASI_PROYEK.md` ditulis ulang sesuai kondisi sistem.
