# Laporan Pengujian Fungsional (*Black Box Testing*)
**Sistem Informasi Pelayanan Kelurahan Terpadu — Kelurahan Poris Jaya, Kota Tangerang**

---

## 4.3.1 Metode dan Lingkungan Pengujian

Verifikasi fungsional sistem dilakukan menggunakan metode *black box testing*, yaitu teknik pengujian perangkat lunak yang menilai perilaku sistem berdasarkan masukan (*input*) dan keluaran (*output*) tanpa memeriksa struktur internal kode program di dalamnya (Myers et al., 2011). Pengujian disusun menyeluruh untuk memverifikasi kesesuaian alur bisnis, validasi masukan formulir, unggah dan unduh berkas privat, notifikasi, pelaporan, serta pembatasan hak akses antarperan (*Role-Based Access Control*) melalui rute dan antarmuka yang sama dengan yang digunakan oleh Masyarakat Umum (Portal Publik), Warga, Pengurus RT/RW (Ketua RT dan Ketua RW), Petugas Kelurahan, Lurah, dan Administrator.

Pengujian dilaksanakan pada **23 November 2026** pada komputer dengan sistem operasi **Windows 11 (Microsoft Windows Build 10.0.26200.9974)**. Aplikasi dijalankan di atas **PHP 8.2.12** dan **Laravel 12.69.3**, dengan eksekusi pengujian fungsional otomatis menggunakan **PHPUnit 11.5.57** pada basis data **SQLite (*in-memory*)** tersendiri untuk keperluan pengujian (`phpunit.xml`), serta kompilasi aset antarmuka responsif menggunakan **Vite 7.3.7** dan **Tailwind CSS**. Data awal setiap skenario disiapkan menggunakan pembantu uji `MenyiapkanDataKelurahan` dan *seeder* sistem, disertai sifat `RefreshDatabase` sehingga basis data selalu dipulihkan ke kondisi awal sebelum setiap kasus uji dijalankan agar hasil suatu skenario tidak memengaruhi skenario berikutnya.

---

## 4.3.2 Skenario dan Hasil Pengujian Fungsional (*Black Box Testing*)

### Tabel 4.1 — Modul Portal Publik, Tracking Tiket, dan Verifikasi QR Surat

| Kode | Fitur / Skenario Uji | Aktor | Masukan (*Input*) / Kondisi | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| BB-PUB-01 | Akses Beranda dan seluruh halaman informasi Portal Publik | Masyarakat Umum | Akses rute `/`, `/berita`, `/berita/{slug}`, `/pengumuman`, `/galeri`, `/ppid`, `/kontak`, `/layanan`, `/layanan/{slug}` | Seluruh halaman publik terbuka normal (HTTP 200) dan menampilkan data kelurahan | Seluruh halaman publik terbuka normal dengan data berita, layanan, dan profil | Valid |
| BB-PUB-02 | Pelacakan status pengajuan publik (*Tracking*) | Masyarakat Umum | Input nomor tiket permohonan surat, nomor pengaduan, atau nomor peminjaman pada `/tracking` | Sistem menampilkan rincian progres dan status terkini sesuai nomor tiket yang dicari | Halaman tracking menampilkan detail progres permohonan, pengaduan, dan peminjaman | Valid |
| BB-PUB-03 | Verifikasi keaslian surat elektronik ber-QR (kode valid) | Masyarakat Umum | Akses `/verifikasi-surat/{kode}` menggunakan kode verifikasi 16 karakter milik arsip surat yang sudah terbit | Sistem menampilkan status dokumen sah beserta nomor surat resmi dan pejabat penandatangan | Halaman verifikasi menampilkan keterangan sah dan nomor surat resmi | Valid |
| BB-PUB-04 | Verifikasi keaslian surat elektronik ber-QR (kode tidak valid) | Masyarakat Umum | Akses `/verifikasi-surat/KODEPALSU9999999` dengan kode acak tidak terdaftar | Sistem menangani permintaan secara aman tanpa galat server (HTTP 200) dan menyatakan data tidak ditemukan | Halaman tampil aman dengan informasi kode `KODEPALSU9999999` tidak valid | Valid |
| BB-PUB-05 | Pembatasan laju (*rate limiting*) pencarian publik | Masyarakat Umum | Melakukan >30 kali permintaan berturut-turut ke halaman `/tracking` atau `/verifikasi-surat` | Permintaan ke-31 diblokir sementara (HTTP 429) agar nomor tiket tidak dapat ditebak/diurutkan | Permintaan ke-31 ditolak dengan status HTTP 429 | Valid |
| BB-PUB-06 | Filter kategori berita pada Portal Publik | Masyarakat Umum | Memilih filter kategori berita di halaman `/berita` sesuai daftar master kategori dari Admin | Daftar berita tersaring akurat mengikuti master kategori berita aktif | Daftar berita tersaring sesuai master kategori | Valid |

---

### Tabel 4.2 — Modul Autentikasi, Registrasi, Pemulihan Kata Sandi, Profil, dan Notifikasi

| Kode | Fitur / Skenario Uji | Aktor | Masukan (*Input*) / Kondisi | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| BB-AUTH-01 | Login sesuai 5 peran dan pengalihan dashboard serta Logout | Warga, RT/RW, Petugas, Lurah, Admin | Kirim email dan kata sandi valid masing-masing peran ke `/login`, lalu kirim `/logout` | Pengguna masuk terautentikasi, diarahkan ke dashboard perannya masing-masing, lalu keluar ke Beranda saat logout | Kelima peran berhasil login ke dashboard masing-masing dan logout ke Beranda | Valid |
| BB-AUTH-02 | Proteksi halaman dashboard sebelum autentikasi | Tamu (Belum Login) | Mengakses rute dashboard internal tanpa login | Sistem menolak akses tamu dan mengarahkan ke halaman `/login` | Tamu diarahkan otomatis ke halaman login | Valid |
| BB-AUTH-03 | Pembatasan percobaan login gagal (*Brute-Force Protection*) | Masyarakat / Pengguna | Memasukkan kata sandi salah 5 kali berturut-turut, lalu mencoba lagi (termasuk dengan sandi benar) | Percobaan berulang diblokir sementara per email dengan pesan ramah; email lain tetap dapat login normal | Pemblokiran aktif sesuai email tanpa mengganggu akun lain; login normal tetap berjalan | Valid |
| BB-AUTH-04 | Registrasi akun Warga dengan wilayah RW & RT terdaftar | Calon Warga | Mengisi NIK 16 digit, nama, email, HP, alamat, RW `5`, RT `4`, sandi kuat (`RahasiaKu2026`), lalu daftar | Akun `warga` terbentuk, nomor wilayah dibakukan 3 digit (`005`/`004`) dan terhubung ke master wilayah, diarahkan ke `/login` | Akun warga tersimpan dengan `rw=005`, `rt=004`, dan relasi wilayah terhubung | Valid |
| BB-AUTH-05 | Validasi penolakan registrasi tidak valid dan batas IP | Calon Warga | Input RW/RT tidak terdaftar atau nonaktif, sandi lemah tanpa kombinasi huruf-angka, atau kirim ulang >5 kali | Validasi menolak pendaftaran wilayah tidak valid dan sandi lemah; >5 percobaan per IP diblokir sementara | Penolakan validasi wilayah, sandi lemah, serta batas percobaan per IP berjalan sesuai harapan | Valid |
| BB-AUTH-06 | Permintaan tautan pemulihan kata sandi (*Lupa Sandi*) | Pengguna | Input email terdaftar, tidak terdaftar, akun nonaktif, format email salah, serta permintaan berulang | Email valid dikirim tautan bahasa Indonesia dan tercatat; akun nonaktif tidak dikirim; pesan respons seragam; permintaan berulang dibatasi | Tautan reset hanya terkirim ke akun aktif; respons seragam dan rate limit berfungsi | Valid |
| BB-AUTH-07 | Atur ulang kata sandi menggunakan tautan token | Pengguna | Input sandi baru melalui token valid, token bekas/kadaluarsa, konfirmasi tidak cocok, atau akun dinonaktifkan | Sandi terbarui pada token valid; token hanya berlaku satu kali; token salah/kadaluarsa dan sandi lemah ditolak | Pemulihan sandi berhasil satu kali pakai dan seluruh kasus negatif ditolak | Valid |
| BB-AUTH-08 | Pembaruan data wilayah domisili oleh Warga di halaman Profil | Warga | Ubah profil Warga dengan RW/RT terdaftar maupun RW/RT yang belum terdaftar | Wilayah terdaftar diterima dan diseragamkan 3 digit; RW atau RT tidak terdaftar ditolak validasi | Pembaruan wilayah valid berhasil; wilayah tidak terdaftar ditolak | Valid |
| BB-AUTH-09 | Pembatasan pengubahan RT/RW oleh Pengurus pada Profil | Pengurus RT/RW | Pengurus RT mengubah profil (data umum & upaya mengubah field RT/RW sendiri) | Pembaruan nama/kontak diterima, sedangkan cakupan wilayah RT/RW tetap terkunci (tidak dapat diperluas sendiri) | Data non-wilayah diperbarui; RT/RW akun pengurus tidak berubah | Valid |
| BB-AUTH-10 | Pembaruan kata sandi pengguna pada halaman Profil | Warga / Pengguna | Kirim `current_password` salah, kemudian `current_password` benar beserta sandi baru yang valid | Sandi lama salah ditolak pada kolom `current_password`; sandi lama benar memperbarui hash kata sandi baru | Sandi salah ditolak dan sandi benar berhasil disimpan | Valid |
| BB-AUTH-11 | Pengelolaan notifikasi in-app (baca, tandai semua, hapus) | Warga / Pengguna | Klik notifikasi (`GET baca`), `DELETE bersihkan-dibaca`, `POST baca-semua`, dan `DELETE hapus` satuan | Status `is_dibaca` berubah saat dibuka/tandai semua; notifikasi terbaca dapat dibersihkan; hapus satuan menghapus baris terkait | Seluruh aksi baca, baca semua, bersihkan yang dibaca, dan hapus satuan berfungsi normal | Valid |
| BB-AUTH-12 | Proteksi notifikasi antarpengguna dan pengiriman notifikasi massal | Pengguna & Sistem | Pengguna B mencoba baca/hapus notifikasi Pengguna A; kirim notifikasi ke peran dengan akun aktif dan nonaktif | Akses notifikasi milik orang lain ditolak (HTTP 404); notifikasi peran hanya dikirim satu baris ke akun berstatus aktif | Akses lintas pengguna mendapat 404; distribusi notifikasi massal akurat | Valid |

---

### Tabel 4.3 — Modul Pelayanan Administrasi Surat Berjenjang (Warga → RT → RW → Petugas → Lurah)

| Kode | Fitur / Skenario Uji | Aktor | Masukan (*Input*) / Kondisi | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| BB-SRV-01 | Akses katalog, formulir pengajuan, daftar riwayat, dan tanda terima | Warga | Membuka seluruh rute pelayanan surat pada panel Warga | Katalog layanan aktif, formulir syarat dinamis, riwayat, detail, dan tanda terima terbuka (HTTP 200) | Seluruh halaman pelayanan surat Warga tampil tanpa galat | Valid |
| BB-SRV-02 | Pengajuan permohonan surat baru beserta unggahan dokumen syarat | Warga | Pilih layanan aktif (`SKU`), isi keperluan, centang pernyataan, unggah file PDF syarat wajib | Permohonan tersimpan dengan status `Diajukan`, `rekomendasi_rt_rw = Menunggu Verifikasi RT`, dan dokumen tersimpan privat | Tiket baru, status awal, tahapan RT/RW, dan dokumen unggahan tersimpan benar | Valid |
| BB-SRV-03 | Penolakan pengajuan layanan nonaktif atau tanpa jenis layanan | Warga | Kirim POST langsung ke `warga.permohonan.store` dengan `jenis_layanan_id` nonaktif atau kosong | Sistem menolak kiriman melalui pesan validasi yang ramah (bukan galat 404/500) | Kedua kondisi ditolak rapi oleh validasi formulir | Valid |
| BB-SRV-04 | Verifikasi pengantar berjenjang Ketua RT → pengesahan Ketua RW | Ketua RT & Ketua RW | Ketua RT memutuskan `setuju` + catatan; dilanjutkan Ketua RW memutuskan `setuju` + catatan | Status `rekomendasi_rt_rw` bertransisi dari `Menunggu Verifikasi RT` → `Menunggu Verifikasi RW` → `Disetujui RT & RW` | Alur persetujuan berjenjang RT → RW berjalan berurutan | Valid |
| BB-SRV-05 | Penguncian verifikasi Petugas sebelum pengantar RT/RW tuntas | Petugas Kelurahan | Petugas mengubah status ke `Diverifikasi` saat `rekomendasi_rt_rw` masih `Menunggu Verifikasi RW` | Sistem menolak perubahan status dengan pesan error; baru diizinkan setelah berstatus `Disetujui RT & RW` | Verifikasi ditolak saat pengantar belum selesai dan berhasil setelah disahkan RW | Valid |
| BB-SRV-06 | Layanan tanpa syarat pengantar RT/RW langsung diproses Petugas | Petugas Kelurahan | Petugas memverifikasi permohonan layanan dengan `perlu_pengantar_rt_rw = false` | Permohonan dapat langsung diubah ke status `Diverifikasi` tanpa menunggu persetujuan RT/RW | Status langsung berhasil diubah menjadi `Diverifikasi` | Valid |
| BB-SRV-07 | Penolakan permohonan oleh Petugas walau pengantar belum selesai | Petugas Kelurahan | Petugas mengubah status menjadi `Ditolak` dengan alasan penolakan saat pengantar belum tuntas | Sistem mengizinkan penolakan dini oleh petugas dengan alasan tercatat | Permohonan berstatus `Ditolak` beserta pesan sukses | Valid |
| BB-SRV-08 | Validasi kelayakan dokumen dan penguncian setelah diverifikasi | Petugas Kelurahan | Tandai dokumen `Valid`; kemudian coba ubah validasi ulang saat status sudah `Menunggu Persetujuan Lurah` | Penilaian `Valid` tersimpan; perubahan ulang setelah lolos tahap pemeriksaan ditolak sistem | Dokumen terkunci tidak dapat dinilai ulang setelah tahap verifikasi | Valid |
| BB-SRV-09 | Pengiriman ulang perbaikan berkas tidak valid oleh Warga | Warga | Pada status `Perlu Perbaikan`, warga mengunggah file PDF pengganti pada dokumen `Tidak Valid` + catatan perbaikan | Status kembali menjadi `Diajukan`, file lama terhapus dari penyimpanan, file baru tersimpan berstatus `Menunggu`, riwayat tercatat | Perbaikan berkas berhasil dikirim dan file lama bersih terhapus | Valid |
| BB-SRV-10 | Validasi wajib ganti dokumen tidak valid & pengulangan tahap RT | Warga | Submit perbaikan tanpa mengganti dokumen `Tidak Valid`; serta submit perbaikan setelah ditolak RT/RW | Pengajuan tanpa file pengganti ditolak validasi; perbaikan pasca-penolakan RT/RW mengulang antrean dari `Menunggu Verifikasi RT` | Validasi file pengganti berjalan ketat dan siklus revisi RT/RW kembali ke RT | Valid |
| BB-SRV-11 | Proteksi kepemilikan dan status pada fitur perbaikan berkas | Warga Lain / Pemilik | Warga lain mencoba mengirim perbaikan, atau pemilik mengirim perbaikan saat status bukan `Perlu Perbaikan` | Warga lain mendapat 404; pengajuan di luar status `Perlu Perbaikan` ditolak pesan error | Proteksi kepemilikan (404) dan status terpenuhi | Valid |
| BB-SRV-12 | Keputusan otorisasi oleh Lurah tanpa menimpa catatan Petugas | Lurah | Lurah memilih keputusan `Disetujui` atau `Ditolak` beserta `catatan_lurah` pada status `Menunggu Persetujuan Lurah` | Keputusan dan `catatan_lurah`, ID pemutus, serta waktu keputusan tersimpan terpisah dari `catatan_petugas` | Data keputusan Lurah tersimpan akurat tanpa menimpa catatan Petugas | Valid |
| BB-SRV-13 | Penerbitan nomor surat resmi berurut per tahun & kode QR unik | Petugas & Sistem | Petugas mengubah status permohonan dari `Diproses` menjadi `Selesai` | `ArsipSuratKeluar` otomatis terbit melanjutkan nomor urut tahun berjalan dengan kode verifikasi 16 karakter tetap | Nomor surat resmi urut tahunan dan kode QR konsisten tidak pernah berubah | Valid |
| BB-SRV-14 | Pencegahan penerbitan arsip prematur & pembatasan cetak sebelum selesai | Warga, Petugas, Lurah, Tamu | Membuka detail permohonan `Selesai` tanpa arsip dan mencoba cetak surat saat status `Disetujui` | Membuka halaman detail/tracking tidak menciptakan arsip; cetak sebelum `Selesai` ditolak | Pembacaan detail bersifat *read-only* dan cetak sebelum selesai ditolak | Valid |
| BB-SRV-15 | Pencetakan dokumen surat resmi ber-QR oleh Warga setelah Selesai | Warga | Warga pemilik tiket mengakses `surat.cetak-resmi` pada permohonan berstatus `Selesai` | Halaman cetak menampilkan kop resmi, data pemohon, nomor surat resmi, dan kode verifikasi QR | Halaman cetak tampil lengkap dengan nomor surat dan kode verifikasi | Valid |
| BB-SRV-16 | Pelengkapan arsip surat untuk permohonan selesai data lama | Administrator (CLI) | Menjalankan perintah Artisan untuk melengkapi arsip surat selesai yang belum berarsip | Sistem menerbitkan arsip surat keluar yang hilang secara aman dan idempoten | Arsip surat untuk data selesai lama berhasil dilengkapi | Valid |

---

### Tabel 4.4 — Modul Pengaduan Masyarakat dan Pemetaan WebGIS

| Kode | Fitur / Skenario Uji | Aktor | Masukan (*Input*) / Kondisi | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| BB-ADU-01 | Pengajuan laporan pengaduan masyarakat & penerimaan loket | Warga & Petugas | Warga mengisi judul, kategori, isi laporan, lokasi kejadian, dan koordinat wilayah valid | Pengaduan tersimpan berstatus `Diajukan` dan tampil di antrean pemeriksaan Petugas | Pengaduan tercatat akurat dan muncul di daftar Petugas | Valid |
| BB-ADU-02 | Kesesuaian opsi kategori pengaduan dengan Master Referensi Admin | Warga | Membuka formulir pengaduan setelah Admin menambah/mengatur kategori pengaduan aktif | Pilihan kategori pada form pengaduan mengikuti kategori aktif dari Master Referensi Admin | Daftar kategori di formulir Warga sesuai dengan data master | Valid |
| BB-ADU-03 | Penolakan pengaduan tidak lengkap, kategori nonaktif, atau koordinat tidak valid | Warga | Kirim form pengaduan dengan kategori nonaktif, isian kurang, atau koordinat di luar batas geografis masuk akal | Sistem menolak seluruh masukan tidak valid dan tidak menyimpan rekaman pengaduan | Validasi menolak kategori nonaktif, data tidak lengkap, dan koordinat ekstrem | Valid |
| BB-ADU-04 | Pengurutan status tindak lanjut pengaduan oleh Petugas | Petugas Kelurahan | Petugas memperbarui status pengaduan secara bertahap vs mencoba melompati tahap status | Status hanya dapat bertransisi secara berurutan sesuai alur; lompatan status ditolak sistem | Transisi berurutan diterima dan pelompatan tahap status ditolak | Valid |
| BB-ADU-05 | Proteksi privasi detail pengaduan antarwarga | Warga Lain | Warga B mengakses detail pengaduan milik Warga A | Sistem menolak akses Warga B agar laporan pribadi/anonim tetap terlindungi | Akses ditolak sesuai hak kepemilikan pelapor | Valid |
| BB-ADU-06 | Peta sebaran WebGIS & filter kategori pengaduan Petugas | Petugas Kelurahan | Membuka halaman WebGIS `/petugas/pengaduan/peta-gis` dan memeriksa filter kategori di index | Peta WebGIS terbuka (HTTP 200) dan dropdown filter tetap menyertakan kategori lama yang sudah terpakai | Halaman WebGIS dan filter kategori berfungsi tanpa galat | Valid |
| BB-ADU-07 | Pengelompokan cakupan pengaduan di Portal RT/RW | Pengurus RT/RW | Pengaduan oleh warga RT 004/RW 005 menuliskan teks lokasi menyebut wilayah lain | Cakupan di portal RT/RW tetap mengikuti wilayah domisili warga pelapor, bukan menebak teks bebas lokasi | Pengaduan muncul tepat di portal RT/RW domisili pelapor | Valid |

---

### Tabel 4.5 — Modul Peminjaman Inventaris dan Agenda Kegiatan Masyarakat

| Kode | Fitur / Skenario Uji | Aktor | Masukan (*Input*) / Kondisi | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| BB-PNJ-01 | Pengajuan peminjaman pada tanggal berbeda tanpa bentrok | Warga | Mengajukan peminjaman barang yang sama untuk rentang tanggal yang berbeda dari peminjam lain | Pengajuan diterima karena kuota barang pada tanggal yang dipilih masih tersedia | Pengajuan peminjaman pada tanggal berbeda berhasil disimpan | Valid |
| BB-PNJ-02 | Penolakan pengajuan melebihi stok atau bentrok jadwal penuh | Warga | Mengajukan jumlah melebihi total unit atau pada tanggal yang total pinjamannya sudah penuh | Sistem menolak pengajuan dengan pesan validasi ketersediaan stok | Kedua kondisi penolakan stok & bentrok jadwal berjalan akurat | Valid |
| BB-PNJ-03 | Perhitungan keterlambatan pengembalian dalam kuota ketersediaan | Warga & Sistem | Mengajukan pinjaman baru saat ada pinjaman berstatus `Dipinjam` yang melewati tanggal rencana kembali | Barang yang belum dikembalikan tetap dihitung terpakai sehingga stok tidak mengalami overbooking | Stok efektif tetap memperhitungkan unit yang terlambat kembali | Valid |
| BB-PNJ-04 | Pembaruan stok fisik pada saat serah-terima dan pengembalian | Petugas Kelurahan | Petugas menyetujui pinjaman, lalu mengubah ke `Dipinjam` (diserahkan), kemudian ke `Dikembalikan` | `jumlah_tersedia` tidak berkurang saat `Disetujui`; berkurang saat `Dipinjam`, bertambah kembali saat `Dikembalikan`, tidak pernah negatif/melebihi total | Pergerakan stok fisik persis terjadi pada serah-terima dan pengembalian | Valid |
| BB-PNJ-05 | Penolakan persetujuan jadwal penuh, penyerahan stok kurang, & tolak setelah disetujui | Petugas Kelurahan | Menyetujui bentrok jadwal, menyerahkan saat stok fisik 0, dan menolak pinjaman berstatus `Disetujui` | Sistem menolak secara aman tanpa galat 500; penolakan setelah `Disetujui` menjaga stok fisik tetap utuh | Penanganan edge case stok dan penolakan berjalan aman | Valid |
| BB-PNJ-06 | Pembatalan peminjaman oleh Warga sebelum diserahkan vs saat dipinjam | Warga | Warga membatalkan pinjaman berstatus `Diajukan` vs berstatus `Dipinjam` | Pembatalan sebelum barang diserahkan diterima dan tercatat; pembatalan saat barang sedang dipinjam ditolak | Aksi pembatalan mengikuti status penguasaan barang | Valid |
| BB-PNJ-07 | Akses katalog, formulir, inventaris, dan tanda terima peminjaman | Warga & Petugas | Membuka seluruh halaman katalog, riwayat, inventaris, dan cetak tanda terima peminjaman | Seluruh halaman peminjaman & manajemen inventaris terbuka normal (HTTP 200) | Semua halaman peminjaman dan tanda terima terbuka sempurna | Valid |
| BB-PNJ-08 | Pembuatan, penayangan ke Warga, dan penghapusan Agenda Kegiatan | Petugas & Warga | Petugas membuat kegiatan baru (`is_publikasi = 1`), Warga melihat di daftar kegiatan, lalu Petugas menghapusnya | Kegiatan terpublikasi terlihat pada panel Warga dan terhapus bersih dari basis data saat dihapus Petugas | CRUD agenda kegiatan dan penayangannya ke Warga berjalan lancar | Valid |
| BB-PNJ-09 | Validasi waktu pelaksanaan agenda kegiatan masyarakat | Petugas Kelurahan | Mengubah jadwal kegiatan dengan mengisi `waktu_selesai` lebih awal daripada `waktu_mulai` | Sistem menolak perubahan dengan pesan validasi jam selesai | Validasi rentang waktu kegiatan menolak jam yang terbalik | Valid |

---

### Tabel 4.6 — Modul Portal Kewilayahan Pengurus RT / RW

| Kode | Fitur / Skenario Uji | Aktor | Masukan (*Input*) / Kondisi | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| BB-RTRW-01 | Akses seluruh halaman Portal Kewilayahan Ketua RT dan Ketua RW | Ketua RT & Ketua RW | Membuka Dashboard, Verifikasi Permohonan, Monitoring Pengaduan, dan Data Warga | Seluruh halaman kewilayahan dapat dibuka sesuai cakupan RT atau RW masing-masing | Seluruh halaman RT/RW terbuka tanpa galat (HTTP 200) | Valid |
| BB-RTRW-02 | Isolasi cakupan data tingkat RT (menolak akses RT lain) | Ketua RT 004/005 | Membuka permohonan warga RT 004/005 vs mencoba membuka permohonan warga RT 002/005 | Permohonan RT sendiri terbuka (200); permohonan RT lain ditolak (404) agar keberadaan tiket terlindungi | Isolasi antar-RT berjalan ketat (200 vs 404) | Valid |
| BB-RTRW-03 | Isolasi antar-RW dan penolakan akun Pengurus tanpa RW | Ketua RW & Pengurus Tanpa RW | Ketua RW 005 mengakses tiket RW 007; akun `rt_rw` dengan `rw=null` mencoba membuka panel RT/RW | Akses lintas RW ditolak (404); akun tanpa wilayah RW ditolak (403), tidak otomatis diarahkan ke RW 005 | Isolasi lintas RW (404) dan blokir akun tanpa RW (403) terpenuhi | Valid |
| BB-RTRW-04 | Normalisasi format angka wilayah pada pencocokan cakupan | Ketua RT (`005`/`004`) | Mengakses permohonan warga yang tersimpan berformat `rw='5'` dan `rt='4'` | Sistem mengenali keduanya sebagai wilayah yang sama sehingga tetap dapat diakses oleh pengurus bersangkutan | Pencocokan format `5`/`4` vs `005`/`004` berhasil | Valid |
| BB-RTRW-05 | Penegakan urutan tahap verifikasi Ketua RT sebelum Ketua RW | Ketua RT & Ketua RW | Ketua RW mencoba mengesahkan tiket tahap RT; Ketua RT mencoba mengubah tiket yang sudah di tahap RW | Kedua upaya melangkahi urutan ditolak dengan pesan error dan status tetap aman | Urutan berjenjang RT → RW tidak dapat dilangkahi | Valid |
| BB-RTRW-06 | Penguncian keputusan di luar wilayah, sudah selesai, atau tanpa pengantar | Ketua RT | Mencoba memutus permohonan RT lain, permohonan `Selesai`, dan layanan tanpa pengantar RT/RW | Semua aksi tidak sah ditolak sistem tanpa mengubah status maupun catatan permohonan | Keputusan tidak sah tertolak seluruhnya | Valid |
| BB-RTRW-07 | Otorisasi akses cetak Tanda Terima bagi pengurus wilayah & warga | Ketua RT & Warga | Ketua RT membuka tanda terima warga RW lain vs warga sendiri; Warga lain membuka tanda terima | Pengurus luar wilayah dan warga lain ditolak (403); pengurus satu wilayah dan pemilik diizinkan (200) | Otorisasi akses tanda terima akurat sesuai peran dan wilayah | Valid |

---

### Tabel 4.7 — Modul Panel Administrator dan Pusat Laporan Rekapitulasi Bersama

| Kode | Fitur / Skenario Uji | Aktor | Masukan (*Input*) / Kondisi | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| BB-ADM-01 | Akses Dashboard Admin, grafik status, & seluruh halaman manajemen | Administrator | Membuka dashboard admin, pengguna, layanan, berita, wilayah, referensi, pengaturan, audit log, dan laporan | Seluruh halaman admin terbuka (HTTP 200) dan statistik status terhitung sesuai skema status aktif | Seluruh halaman admin dan rekap dashboard tampil akurat | Valid |
| BB-ADM-02 | Proteksi seluruh halaman Admin dari peran non-Admin | Warga, RT/RW, Petugas, Lurah | Mencoba mengakses rute `/admin/users`, `/admin/layanan`, `/admin/audit-log`, `/admin/pengaturan` | Seluruh peran non-Admin ditolak aksesnya (HTTP 403) | Seluruh peran non-Admin terblokir dari area Admin | Valid |
| BB-ADM-03 | Validasi tambah pengguna baru (sandi kuat, NIK 16 digit, RW pengurus) | Administrator | Input sandi lemah, NIK bukan 16 digit, atau akun `rt_rw` tanpa nomor RW vs data valid lengkap | Seluruh masukan tidak memenuhi syarat ditolak validasi; pengguna dengan data valid tersimpan dan tercatat di audit log | Aturan sandi kuat, NIK 16 digit, dan RW pengurus berjalan ketat | Valid |
| BB-ADM-04 | Proteksi pengubah peran, nonaktif, dan penghapusan akun sendiri / admin terakhir | Administrator | Admin mencoba menurunkan peran sendiri, menonaktifkan sendiri, menghapus sendiri, atau menonaktifkan admin aktif terakhir | Sistem menolak seluruh aksi yang mengancam kunci akses admin; penghapusan admin lain diizinkan selama masih ada admin aktif | Proteksi diri sendiri dan admin terakhir berjalan sesuai ketentuan | Valid |
| BB-ADM-05 | Proteksi hapus pengguna berriwayat & reset kata sandi | Administrator | Menghapus user berriwayat permohonan, menghapus user tanpa riwayat, dan mereset sandi user dengan sandi kuat/lemah | User berriwayat ditolak dihapus; user tanpa riwayat terhapus & tercatat di audit log; reset sandi mewajibkan sandi kuat | Integritas riwayat pengguna dan audit log reset sandi terjaga | Valid |
| BB-ADM-06 | Pengelolaan Master Layanan, syarat dokumen, dan proteksi hapus layanan | Administrator | Tambah layanan (`SKBN`), tambah & hapus syarat, nonaktifkan layanan, dan coba hapus layanan yang sudah pernah diajukan | Syarat dinamis dapat ditambah/dihapus; layanan nonaktif hilang dari portal warga; layanan berriwayat ditolak dihapus | Seluruh aturan Master Layanan & syarat berfungsi normal | Valid |
| BB-ADM-07 | Pengelolaan Master Wilayah RW dan RT serta penolakan duplikat | Administrator | Tambah RW `7`, coba tambah duplikat RW `7`, tambah RT `2` di bawah RW `007`, lalu hapus RT dan RW | RW tersimpan `007`, duplikat ditolak validasi, RT tersimpan `002`, penghapusan berurutan berhasil | Normalisasi 3 digit, anti-duplikat, dan CRUD wilayah berfungsi | Valid |
| BB-ADM-08 | Halaman Master Referensi Kategori & Kamus Dokumen | Administrator | Membuka halaman `/admin/referensi` | Tampil tab referensi kategori dan kamus dokumen tanpa memaparkan matriks hak akses internal | Halaman referensi tampil bersih sesuai peruntukan | Valid |
| BB-ADM-09 | Penerbitan berita portal dari CMS Admin beserta sanitasi | Administrator | Membuat berita baru berisi campuran format HTML sah dan kode skrip berbahaya | Berita tersimpan dengan konten dibersihkan dari skrip berbahaya | Berita terbit aman pada portal publik | Valid |
| BB-ADM-10 | Pembaruan pengaturan profil dan identitas resmi Kelurahan | Administrator | Mengubah data nama kelurahan, alamat, kontak, jam layanan, nama Lurah, NIP, dan jabatan | Pengaturan resmi tersimpan dan langsung terbaca melalui `PengaturanKelurahan::getAktif()` | Pengaturan identitas kelurahan berhasil diperbarui | Valid |
| BB-ADM-11 | Laporan Rekapitulasi Bersama (Permohonan, Pengaduan, Peminjaman) & Cetak | Admin, Lurah, Petugas | Membuka halaman index, rincian permohonan, pengaduan, peminjaman, dan tampilan cetak | Rekapitulasi menghitung status dalam proses dengan tepat dan seluruh tampilan cetak terbuka normal | Seluruh halaman laporan dan cetak terbuka akurat | Valid |
| BB-ADM-12 | Ekspor CSV Laporan Rekapitulasi dan otorisasi per peran | Admin, Lurah, Petugas, Warga, RT/RW | Unduh CSV permohonan, pengaduan, & peminjaman oleh Admin/Lurah/Petugas vs Warga/RT-RW | Admin, Lurah, Petugas memperoleh file `text/csv` (HTTP 200); Warga & RT/RW ditolak (HTTP 403) | Ekspor CSV berhasil bagi 3 peran berwenang dan ditolak bagi Warga/RT-RW | Valid |
| BB-ADM-13 | Keamanan seeder akun demo & perintah CLI pembuatan akun Admin | Administrator (CLI) | Simulasi `App::environment('production')` pada `UserSeeder` serta eksekusi perintah pembuatan admin CLI | Akun demo dilewati otomatis di lingkungan produksi; perintah pembuatan admin menolak sandi lemah & email ganda | Proteksi akun demo produksi dan perintah admin CLI tervalidasi | Valid |
| BB-ADM-14 | Konsistensi zona waktu WIB (Asia/Jakarta) & antrean pasca-Lurah | Sistem & Petugas | Verifikasi zona waktu aplikasi/migrasi serta antrean petugas untuk tiket berstatus `Disetujui` | Aplikasi berjalan pada Asia/Jakarta; tiket `Disetujui` Lurah langsung muncul di antrean pengerjaan Petugas | Konsistensi zona waktu WIB dan antrean Petugas akurat | Valid |

---

### Tabel 4.8 — Modul Keamanan Berkas Privat, Sanitasi Konten, dan Integritas Sistem

| Kode | Fitur / Skenario Uji | Aktor | Masukan (*Input*) / Kondisi | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| BB-SEC-01 | Kontrol akses unduh berkas persyaratan permohonan privat | Tamu, Pemilik, Aparatur, Warga Lain, Pengurus Wilayah Lain | Meminta rute `/berkas/permohonan/{dokumen}` dari masing-masing aktor | Pemilik dan aparatur berwenang dapat mengunduh; tamu dialihkan ke login; warga lain & pengurus luar wilayah ditolak | Pembatasan unduh berkas privat berjalan sesuai otorisasi | Valid |
| BB-SEC-02 | Kompatibilitas berkas lama di disk publik & berkas hilang (404) | Pemilik / Petugas | Meminta rute berkas yang masih berada di disk `public` lama dan ID berkas yang filenya hilang | Berkas lama tetap terlayani lewat rute terotorisasi; berkas hilang menghasilkan HTTP 404 yang bersih | Kompatibilitas mundur dan respons 404 berfungsi | Valid |
| BB-SEC-03 | Privasi foto lampiran pengaduan & ekstensi berbasis MIME asli | Warga & Petugas | Warga mengunggah gambar pengaduan dan dilakukan percobaan akses oleh pelapor, petugas, vs warga lain | Berkas tersimpan pada disk `local` privat dengan ekstensi hasil deteksi konten; warga lain ditolak mengakses foto | Penyimpanan privat dan pembatasan akses foto pengaduan terjamin | Valid |
| BB-SEC-04 | Penolakan unggahan skrip berbahaya berekstensi `.php` | Warga | Mencoba mengunggah file `.php` pada formulir unggahan dokumen / lampiran | Validasi sistem menolak file tersebut sebelum tersimpan ke server | Unggahan skrip `.php` ditolak oleh validasi | Valid |
| BB-SEC-05 | Utilitas CLI pemindahan berkas publik ke penyimpanan privat | Administrator (CLI) | Menjalankan perintah pemindahan berkas dengan opsi `--dry-run` maupun eksekusi penuh | Mode uji coba tidak mengubah file; eksekusi memindahkan berkas lama ke disk privat dan menghapus sisa publik | Perintah migrasi berkas privat bekerja aman | Valid |
| BB-SEC-06 | Sanitasi konten berita (*Anti-XSS*) pada model & tampilan publik | Admin & Masyarakat Umum | Menyimpan konten berita berisi `<script>`, atribut `onclick`/`onerror`, gaya inline, gambar luar, dan teks normal | Elemen/atribut berbahaya dibuang, tautan aman dan format teks biasa tetap utuh saat ditampilkan ke publik | Sanitasi HTML Anti-XSS berhasil pada penyimpanan dan tampilan | Valid |
| BB-SEC-07 | Integritas seluruh migrasi skema basis data aplikasi | Sistem | Menjalankan seluruh berkas migrasi dari kondisi basis data kosong (`RefreshDatabase`) | Seluruh tabel, relasi, indeks, dan kolom terbentuk bersih tanpa error migrasi | Seluruh migrasi basis data berjalan sukses | Valid |

---

## 4.3.3 Rekapitulasi dan Kesimpulan Hasil Pengujian

Berdasarkan hasil eksekusi pengujian otomatis menggunakan PHPUnit terhadap seluruh modul sistem yang telah dibangun, diperoleh rekapitulasi hasil sebagai berikut:

| No | Kelompok Modul Pengujian | Jumlah Skenario | Valid (Lulus) | Tidak Valid (Gagal) | Tingkat Keberhasilan |
| :---: | :--- | :---: | :---: | :---: | :---: |
| 1 | Portal Publik, Tracking Tiket, & Verifikasi QR | 6 | 6 | 0 | 100% |
| 2 | Autentikasi, Registrasi, Profil, & Notifikasi | 12 | 12 | 0 | 100% |
| 3 | Pelayanan Administrasi Surat Berjenjang (5 Peran) | 16 | 16 | 0 | 100% |
| 4 | Pengaduan Masyarakat & Pemetaan WebGIS | 7 | 7 | 0 | 100% |
| 5 | Peminjaman Inventaris & Agenda Kegiatan | 9 | 9 | 0 | 100% |
| 6 | Portal Kewilayahan Pengurus RT / RW | 7 | 7 | 0 | 100% |
| 7 | Panel Administrator & Laporan Rekapitulasi | 14 | 14 | 0 | 100% |
| 8 | Keamanan Berkas Privat, Anti-XSS, & Integritas | 7 | 7 | 0 | 100% |
| **Total** | **Seluruh Modul Sistem** | **78 Skenario Utama** *(148 Kasus Uji PHPUnit / 686 Asersi)* | **78** *(148/148)* | **0** | **100%** |

**Catatan Eksekusi Otomatis Aktual (`php artisan test`):**
- **Total Kasus Uji Dijalankan:** `148 passed` (`0 failed`), `686 assertions`
- **Waktu Eksekusi Total:** `16.52 detik`

**Kesimpulan:** Seluruh skenario pengujian fungsional metode *black box* pada Sistem Informasi Pelayanan Kelurahan Terpadu Kelurahan Poris Jaya — baik skenario positif maupun skenario negatif — dinyatakan **Valid (100% berhasil)**. Alur pelayanan surat berjenjang (Warga → Ketua RT → Ketua RW → Petugas Kelurahan → Lurah → Cetak QR & Verifikasi Publik), pengelolaan pengaduan dan WebGIS, pengendalian stok peminjaman inventaris, pengelolaan master data serta laporan rekapitulasi CSV oleh Administrator, hingga kontrol akses lintas peran dan proteksi berkas privat telah berjalan sesuai spesifikasi kebutuhan sistem.
