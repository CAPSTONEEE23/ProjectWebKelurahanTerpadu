<?php

namespace Database\Seeders;

use App\Models\BeritaKelurahan;
use App\Models\PengaturanKelurahan;
use App\Models\User;
use Illuminate\Database\Seeder;

class KontenDanPengaturanSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengaturan Kelurahan
        PengaturanKelurahan::getAktif();

        // 2. Berita Kelurahan
        $admin = User::whereHas('role', fn($q) => $q->where('nama_role', 'admin'))->first();
        $adminId = $admin ? $admin->id : 1;

        $beritaList = [
            [
                'judul' => 'Pelayanan Surat Menyurat Kini Tersedia Secara Online di Poris Jaya',
                'slug' => 'pelayanan-surat-menyurat-kini-tersedia-secara-online',
                'kategori' => 'Pelayanan Publik',
                'ringkasan' => 'Warga Kelurahan Poris Jaya kini dapat mengajukan permohonan surat keterangan administrasi tanpa perlu antre berlama-lama di kantor kelurahan.',
                'konten' => '<p>Kelurahan Poris Jaya resmi meluncurkan pembaruan portal layanan mandiri warga yang memungkinkan pengurusan berbagai surat keterangan seperti SKTM, Surat Keterangan Usaha (SKU), Domisili, dan Keterangan Belum Menikah secara digital.</p><p>Melalui inovasi ini, warga dapat mengunggah berkas persyaratan langsung dari ponsel atau laptop, memantau proses verifikasi secara transparan, serta mengunduh tanda terima resmi ber-QR Code untuk verifikasi keabsahan dokumen.</p><p>Lurah Poris Jaya menegaskan bahwa digitalisasi ini bertujuan untuk memberikan kemudahan, kecepatan, dan kepastian hukum bagi seluruh warga tanpa dipungut biaya sepeserpun (gratis).</p>',
                'gambar' => 'galeri/pelayanan.jpg',
                'penulis_id' => $adminId,
                'is_publikasi' => true,
                'dilihat' => 142,
                'published_at' => now()->subDays(5),
            ],
            [
                'judul' => 'Musrenbang Kelurahan Poris Jaya Tahun 2026 Digelar Pekan Ini',
                'slug' => 'musrenbang-kelurahan-poris-jaya-tahun-2026-digelar-pekan-ini',
                'kategori' => 'Kemasyarakatan',
                'ringkasan' => 'Kelurahan Poris Jaya mengundang seluruh perwakilan RT/RW untuk berpartisipasi aktif dalam Musyawarah Perencanaan Pembangunan tahun 2026.',
                'konten' => '<p>Musyawarah Perencanaan Pembangunan (Musrenbang) tingkat Kelurahan Poris Jaya akan segera diselenggarakan di Aula Kelurahan. Agenda tahunan ini memfokuskan pada pembenahan drainase lingkungan, penerangan jalan umum (PJU), dan penguatan sarana posyandu balita serta lansia.</p><p>Partisipasi ketua RT dan RW menjadi kunci dalam menjaring aspirasi riil dari tiap gang dan perumahan agar alokasi pembangunan tepat sasaran.</p>',
                'gambar' => 'galeri/musyawarah.jpg',
                'penulis_id' => $adminId,
                'is_publikasi' => true,
                'dilihat' => 98,
                'published_at' => now()->subDays(3),
            ],
            [
                'judul' => 'Jadwal Posyandu Balita & Lansia Kelurahan Poris Jaya Bulan Ini',
                'slug' => 'jadwal-posyandu-balita-dan-lansia-poris-jaya',
                'kategori' => 'Kesehatan',
                'ringkasan' => 'Posyandu balita dan lansia dilaksanakan di setiap RW secara bergilir bekerja sama dengan Puskesmas Batuceper.',
                'konten' => '<p>Layanan posyandu keliling kembali hadir di seluruh RW se-Kelurahan Poris Jaya. Pelayanan mencakup imunisasi dasar lengkap, pengukuran berat dan tinggi badan balita, pemberian vitamin A, serta pemeriksaan tensi dan gula darah gratis untuk para lansia.</p><p>Warga diimbau untuk membawa buku KIA dan kartu identitas saat berkunjung ke pos posyandu terdekat di lingkungan masing-masing.</p>',
                'gambar' => 'galeri/posyandu.jpg',
                'penulis_id' => $adminId,
                'is_publikasi' => true,
                'dilihat' => 76,
                'published_at' => now()->subDays(4),
            ],
            [
                'judul' => 'Jumat Bersih: Kerja Bakti Gotong Royong Warga RW 03–05',
                'slug' => 'jumat-bersih-kerja-bakti-gotong-royong-rw-03-05',
                'kategori' => 'Lingkungan',
                'ringkasan' => 'Pembersihan saluran air dan penataan lingkungan serentak untuk mencegah genangan air dan menjaga keasrian lingkungan bersama.',
                'konten' => '<p>Warga lingkungan RW 03 hingga RW 05 bersama aparat Kelurahan Poris Jaya melaksanakan kerja bakti massal membersihkan saluran pembuangan air dan pangkas dahan pohon yang rawan tumbang menjelang musim penghujan.</p><p>Kegiatan ini menjadi tradisi gotong royong warga Poris Jaya demi menciptakan suasana lingkungan yang asri, bersih, dan bebas dari jentik nyamuk demam berdarah.</p>',
                'gambar' => 'galeri/kerja-bakti.jpg',
                'penulis_id' => $adminId,
                'is_publikasi' => true,
                'dilihat' => 115,
                'published_at' => now()->subDays(3),
            ],
            [
                'judul' => 'Koordinasi Siskamling Bersama Babinsa dan Bhabinkamtibmas',
                'slug' => 'koordinasi-siskamling-bersama-babinsa-dan-bhabinkamtibmas',
                'kategori' => 'Keamanan',
                'ringkasan' => 'Rapat pembinaan pos ronda untuk memperkuat keamanan dan ketertiban lingkungan serta deteksi dini potensi kerawanan warga.',
                'konten' => '<p>Aparatur Kelurahan Poris Jaya bersama Babinsa TNI dan Bhabinkamtibmas Polsek Batuceper menggelar silaturahmi sekaligus pembinaan siskamling bersama para ketua RT, RW, dan perwakilan Pokdarkamtibmas.</p><p>Pertemuan ini menekankan pentingnya ronda malam terpadu dan aktivasi portal keamanan pada malam hari guna mengantisipasi gangguan kamtibmas di pemukiman warga.</p>',
                'gambar' => 'galeri/upacara.jpg',
                'penulis_id' => $adminId,
                'is_publikasi' => true,
                'dilihat' => 89,
                'published_at' => now()->subDays(2),
            ],
            [
                'judul' => 'Sosialisasi Penyaluran Bantuan Sosial Pemkot Tangerang',
                'slug' => 'sosialisasi-penyaluran-bantuan-sosial-pemkot-tangerang',
                'kategori' => 'Sosialisasi',
                'ringkasan' => 'Penjelasan alur verifikasi data penerima bansos agar penyaluran tepat sasaran dan transparan bagi keluarga pra-sejahtera.',
                'konten' => '<p>Dinas Sosial Kota Tangerang bersama Seksi Kemasyarakatan Kelurahan Poris Jaya menyelenggarakan sosialisasi pemutakhiran data terpadu kesejahteraan sosial (DTKS) di aula kelurahan.</p><p>Masyarakat diberikan panduan terkait tata cara pendaftaran mandiri, kriteria penerima manfaat, dan alur sanggah bagi warga yang belum terdata secara adil.</p>',
                'gambar' => 'galeri/sosialisasi.jpg',
                'penulis_id' => $adminId,
                'is_publikasi' => true,
                'dilihat' => 134,
                'published_at' => now()->subDay(),
            ],
            [
                'judul' => 'Pemberitahuan: Batas Akhir Pendaftaran Bantuan Sosial Terpadu',
                'slug' => 'pemberitahuan-batas-akhir-pendaftaran-bansos',
                'kategori' => 'Pengumuman',
                'ringkasan' => 'Bagi warga pemegang SKTM yang membutuhkan bantuan sosial disilakan melengkapi berkas administrasi sebelum akhir bulan.',
                'konten' => '<p>Diberitahukan kepada seluruh warga Kelurahan Poris Jaya bahwa pemutakhiran data penerima bantuan sosial terpadu DTKS akan ditutup pada akhir bulan ini. Harap segera menghubungi seksi Kesejahteraan Masyarakat di kantor kelurahan atau mengajukan SKTM melalui portal ini.</p>',
                'gambar' => 'galeri/sosialisasi.jpg',
                'penulis_id' => $adminId,
                'is_publikasi' => true,
                'dilihat' => 210,
                'published_at' => now()->subHours(12),
            ],
            [
                'judul' => 'Jadwal Pelayanan Administrasi Kelurahan & Loket Pengambilan Surat',
                'slug' => 'pengumuman-jadwal-pelayanan-administrasi-kelurahan',
                'kategori' => 'Pengumuman',
                'ringkasan' => 'Jam operasional pelayanan tatap muka dan loket pengambilan surat resmi Kelurahan Poris Jaya buka Senin s.d. Jumat pukul 08.00–15.30 WIB.',
                'konten' => '<p>Dalam rangka meningkatkan ketertiban dan kualitas pelayanan masyarakat, Kantor Kelurahan Poris Jaya menginformasikan jadwal pelayanan loket tatap muka beroperasi setiap hari Senin sampai Jumat pukul 08.00 s.d. 15.30 WIB (istirahat pukul 12.00–13.00 WIB).</p><p>Pengajuan surat secara daring melalui portal layanan mandiri warga dapat diakses selama 24 jam dan akan diverifikasi oleh pengurus RT/RW serta petugas loket pada jam kerja aktif.</p>',
                'gambar' => 'galeri/pelayanan.jpg',
                'penulis_id' => $adminId,
                'is_publikasi' => true,
                'dilihat' => 165,
                'published_at' => now()->subDays(2),
            ],
            [
                'judul' => 'Surat Edaran Penertiban Dokumen Kependudukan & Pembaruan KK',
                'slug' => 'pengumuman-surat-edaran-penertiban-dokumen-kependudukan',
                'kategori' => 'Pengumuman',
                'ringkasan' => 'Warga diimbau memastikan kesesuaian data NIK, alamat RT/RW pada KTP-el dan Kartu Keluarga sebelum mengajukan surat keterangan.',
                'konten' => '<p>Sehubungan dengan integrasi sistem layanan administrasi kependudukan Kota Tangerang, seluruh warga Kelurahan Poris Jaya diimbau untuk memeriksa kembali kesesuaian data Kartu Keluarga (KK) dan KTP-el masing-masing.</p><p>Pastikan nomor RT dan RW pada dokumen telah sesuai dengan domisili terkini agar proses verifikasi surat pengantar maupun layanan kelurahan lainnya dapat berjalan lancar tanpa kendala perbaikan berkas.</p>',
                'gambar' => 'galeri/musyawarah.jpg',
                'penulis_id' => $adminId,
                'is_publikasi' => true,
                'dilihat' => 124,
                'published_at' => now()->subDays(4),
            ],
            [
                'judul' => 'Imbauan Kerja Bakti Serentak & Pemberantasan Sarang Nyamuk (PSN)',
                'slug' => 'pengumuman-imbauan-kerja-bakti-serentak-psn',
                'kategori' => 'Pengumuman',
                'ringkasan' => 'Mengajak seluruh pengurus RT/RW dan warga melaksanakan pembersihan saluran drainase lingkungan setiap akhir pekan.',
                'konten' => '<p>Mengantisipasi musim penghujan dan mencegah penyebaran demam berdarah dengue (DBD), Kelurahan Poris Jaya mengimbau seluruh ketua RT, ketua RW, serta kader jumantik untuk menggerakkan warga melakukan kerja bakti serentak dan gerakan 3M Plus di lingkungan masing-masing.</p><p>Apabila terdapat saluran air tersumbat atau genangan di fasilitas umum yang membutuhkan penanganan lanjutan, warga dapat melaporkannya melalui menu Pengaduan Masyarakat disertai titik lokasi.</p>',
                'gambar' => 'galeri/kerja-bakti.jpg',
                'penulis_id' => $adminId,
                'is_publikasi' => true,
                'dilihat' => 152,
                'published_at' => now()->subDays(6),
            ],
        ];

        foreach ($beritaList as $item) {
            BeritaKelurahan::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
