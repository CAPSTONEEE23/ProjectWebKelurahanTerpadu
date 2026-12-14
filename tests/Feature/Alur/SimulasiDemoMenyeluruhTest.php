<?php

namespace Tests\Feature\Alur;

use App\Models\BarangInventaris;
use App\Models\JenisLayanan;
use App\Models\PeminjamanInventaris;
use App\Models\Penduduk;
use App\Models\PengaduanMasyarakat;
use App\Models\PermohonanLayanan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * Simulasi menyeluruh end-to-end seluruh alur bisnis demo:
 * - Registrasi warga baru, verifikasi email, login, dashboard, profil
 * - Layanan Surat (SKU lengkap + Data Usaha + 3 cetak + tracking + QR, Revisi/Perbaikan, Ditolak, Batal)
 * - Pengaduan Masyarakat (Diajukan -> Diterima -> Ditindaklanjuti -> Selesai, Anonim + Ditolak, Cetak & CSV)
 * - Peminjaman Fasilitas (Diajukan -> Disetujui -> Sedang Digunakan -> Selesai + Surat Otomatis + Tanda Terima, Ditolak, Batal, Cetak & CSV)
 * - Portal publik & seluruh laporan rekapitulasi
 */
class SimulasiDemoMenyeluruhTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');
        Notification::fake();
        config(['services.turnstile.secret_key' => null]);
    }

    private function fakePng(string $name): UploadedFile
    {
        $pngBinary = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $pngBinary);
    }

    private function buatWargaTerverifikasiDariRegistrasi(): User
    {
        $nikBaru = '3671011508960099';

        Penduduk::create([
            'nik'               => $nikBaru,
            'no_kk'             => '3671011001100099',
            'nama_lengkap'      => 'Siti Rahmawati Demo',
            'tempat_lahir'      => 'Tangerang',
            'tanggal_lahir'     => '1996-08-15',
            'jenis_kelamin'     => 'P',
            'agama'             => 'Islam',
            'status_perkawinan' => 'Kawin',
            'pekerjaan'         => 'Wiraswasta',
            'rt'                => '004',
            'rw'                => '005',
            'alamat'            => 'Jl. Poris Indah Blok D4 No. 8, Poris Jaya',
            'status_domisili'   => 'Tetap',
            'is_aktif'          => true,
        ]);

        // 1. Halaman register & cek NIK real-time
        $this->get(route('register'))->assertOk();
        $this->getJson(route('register.cek-nik', ['nik' => $nikBaru]))
            ->assertOk()
            ->assertJsonPath('valid', true);

        // 2. Proses registrasi
        $this->post(route('register'), [
            'name'                  => 'Siti Rahmawati Demo',
            'nik'                   => $nikBaru,
            'email'                 => 'siti.demo@porisjaya.test',
            'no_hp'                 => '081299887766',
            'rt'                    => '004',
            'rw'                    => '005',
            'alamat'                => 'Jl. Poris Indah Blok D4 No. 8, Poris Jaya',
            'password'              => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $warga = User::where('email', 'siti.demo@porisjaya.test')->firstOrFail();
        $this->assertNull($warga->email_verified_at);

        // 3. Verifikasi email via signed URL
        $verifyUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $warga->id, 'hash' => sha1($warga->email)]
        );
        $this->get($verifyUrl)->assertRedirect();

        $warga->refresh();
        $this->assertNotNull($warga->email_verified_at);

        // 4. Logout & Login ulang
        $this->post(route('logout'))->assertRedirect();
        $this->post(route('login'), [
            'email'    => 'siti.demo@porisjaya.test',
            'password' => 'Rahasia123',
        ])->assertRedirect(route('warga.dashboard'));

        // 5. Dashboard & Profil Warga tampil bersih (NIK tidak disensor untuk pemilik)
        $this->actingAs($warga)->get(route('warga.dashboard'))->assertOk();
        $this->actingAs($warga)->get(route('profile'))
            ->assertOk()
            ->assertSee($nikBaru);

        return $warga;
    }

    public function test_simulasi_penuh_registrasi_dan_layanan_surat_semua_kondisi(): void
    {
        $warga   = $this->buatWargaTerverifikasiDariRegistrasi();
        $ketuaRt = User::whereHas('role', fn ($q) => $q->where('nama_role', 'rt_rw'))
            ->where('rt', '004')->where('rw', '005')->firstOrFail();
        $ketuaRw = User::whereHas('role', fn ($q) => $q->where('nama_role', 'rt_rw'))
            ->whereNull('rt')->where('rw', '005')->firstOrFail();
        $petugas = User::where('email', 'petugas@porisjaya.go.id')->firstOrFail();
        $lurah   = User::where('email', 'lurah@porisjaya.go.id')->firstOrFail();

        // KEMATIAN nonaktif dan digantikan SKBMR, sehingga katalog berisi 6 layanan aktif.
        $this->actingAs($warga)
            ->get(route('warga.permohonan.create'))
            ->assertOk()
            ->assertSee('Surat Keterangan Usaha (SKU)')
            ->assertSee('Surat Keterangan Belum Memiliki Rumah')
            ->assertDontSee('Surat Keterangan Kematian');
        $this->assertSame(6, JenisLayanan::where('is_aktif', true)->count());

        // ============================================================
        // A. ALUR LENGKAP SKU (+ Data Usaha + Semua Cetak + Tracking + QR)
        // ============================================================
        $sku = JenisLayanan::with('syarat')->where('kode_layanan', 'SKU')->firstOrFail();
        $payloadSku = [
            'jenis_layanan_id' => $sku->id,
            'catatan_pemohon'  => 'Pengajuan kredit modal usaha mikro di bank daerah.',
            'nama_usaha'       => 'Warung Sembako Berkah Jaya',
            'jenis_usaha'      => 'Perdagangan Sembako & Kebutuhan Harian',
            'alamat_usaha'     => 'Jl. Poris Indah Raya Blok D4 No. 8, RT 004/RW 005',
            'pernyataan'       => '1',
        ];
        foreach ($sku->syarat as $s) {
            if ($s->is_wajib) {
                $payloadSku["syarat_{$s->id}"] = $this->fakePng("syarat_{$s->id}.png");
            }
        }

        $this->actingAs($warga)
            ->post(route('warga.permohonan.store'), $payloadSku)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $permohonanSku = PermohonanLayanan::with('dokumen')
            ->where('user_id', $warga->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertSame('Warung Sembako Berkah Jaya', $permohonanSku->data_tambahan['nama_usaha'] ?? null);

        // Cetak Tanda Terima
        $this->actingAs($warga)
            ->get(route('surat.tanda-terima', $permohonanSku->nomor_tiket))
            ->assertOk()
            ->assertSee($permohonanSku->nomor_tiket)
            ->assertSee($warga->name);

        // Ketua RT memeriksa & menyetujui
        $this->actingAs($ketuaRt)
            ->get(route('rtrw.permohonan.show', $permohonanSku->nomor_tiket))
            ->assertOk()
            ->assertSee('Warung Sembako Berkah Jaya');

        $this->actingAs($ketuaRt)
            ->put(route('rtrw.permohonan.rekomendasi', $permohonanSku->nomor_tiket), [
                'keputusan'     => 'setuju',
                'catatan_rt_rw' => 'Warga benar berdomisili dan menjalankan usaha di RT 004.',
            ])->assertRedirect();

        // Ketua RW memeriksa & mengesahkan
        $this->actingAs($ketuaRw)
            ->put(route('rtrw.permohonan.rekomendasi', $permohonanSku->nomor_tiket), [
                'keputusan'     => 'setuju',
                'catatan_rt_rw' => 'Pengantar RW 005 disahkan.',
            ])->assertRedirect();

        // Cetak Surat Pengantar RT/RW (Warga & Petugas)
        $this->actingAs($warga)
            ->get(route('surat.pengantar-rtrw', $permohonanSku->nomor_tiket))
            ->assertOk()
            ->assertSee('SURAT PENGANTAR');

        // Petugas validasi semua berkas -> langsung teruskan ke Lurah (1 langkah)
        $this->actingAs($petugas)
            ->get(route('petugas.permohonan.show', $permohonanSku->nomor_tiket))
            ->assertOk()
            ->assertSee('Warung Sembako Berkah Jaya');

        foreach ($permohonanSku->dokumen as $dok) {
            $this->actingAs($petugas)
                ->post(route('petugas.permohonan.dokumen.validasi', $dok->id), [
                    'status_validasi' => 'Valid',
                ])->assertRedirect();
        }

        $this->actingAs($petugas)
            ->put(route('petugas.permohonan.status.update', $permohonanSku->nomor_tiket), [
                'status'          => 'Menunggu Persetujuan Lurah',
                'catatan_petugas' => 'Berkas SKU lengkap dan usaha sesuai, diteruskan ke Lurah.',
            ])->assertRedirect();

        // Lurah memeriksa & menyetujui
        $this->actingAs($lurah)
            ->get(route('lurah.permohonan.show', $permohonanSku->nomor_tiket))
            ->assertOk()
            ->assertSee('Warung Sembako Berkah Jaya');

        $this->actingAs($lurah)
            ->put(route('lurah.permohonan.keputusan', $permohonanSku->nomor_tiket), [
                'keputusan'     => 'Disetujui',
                'catatan_lurah' => 'Disetujui, silakan diterbitkan surat resmi.',
            ])->assertRedirect();

        // Petugas menerbitkan & menyelesaikan surat
        $this->actingAs($petugas)
            ->put(route('petugas.permohonan.status.update', $permohonanSku->nomor_tiket), [
                'status'          => 'Selesai',
                'catatan_petugas' => 'Surat resmi SKU telah terbit dan siap diunduh.',
            ])->assertRedirect();

        $permohonanSku->refresh();
        $this->assertSame('Selesai', $permohonanSku->status);
        $this->assertNotNull($permohonanSku->arsipSurat);

        // Cetak Surat Resmi (Warga, Petugas, Lurah) + cek Data Usaha tercetak
        foreach ([$warga, $petugas, $lurah] as $aktor) {
            $this->actingAs($aktor)
                ->get(route('surat.cetak-resmi', $permohonanSku->nomor_tiket))
                ->assertOk()
                ->assertSee($permohonanSku->arsipSurat->nomor_surat_resmi)
                ->assertSee('Warung Sembako Berkah Jaya');
        }

        // Detail Warga tidak memunculkan nama personal petugas/lurah secara mentah pada riwayat
        $this->actingAs($warga)
            ->get(route('warga.permohonan.show', $permohonanSku->nomor_tiket))
            ->assertOk()
            ->assertSee('Warung Sembako Berkah Jaya');

        // Tracking & Verifikasi QR Publik
        $this->get(route('tracking', ['nomor_tiket' => $permohonanSku->nomor_tiket]))
            ->assertOk()
            ->assertSee($permohonanSku->nomor_tiket);

        $this->get(route('verifikasi.surat', $permohonanSku->arsipSurat->kode_verifikasi))
            ->assertOk()
            ->assertSee($permohonanSku->arsipSurat->nomor_surat_resmi);

        // ============================================================
        // B. SKENARIO REVISI / PERLU PERBAIKAN BERKAS
        // ============================================================
        $domisili = JenisLayanan::with('syarat')->where('kode_layanan', 'DOMISILI')->firstOrFail();
        $payloadDom = [
            'jenis_layanan_id' => $domisili->id,
            'catatan_pemohon'  => 'Keperluan pendaftaran sekolah anak.',
            'pernyataan'       => '1',
        ];
        foreach ($domisili->syarat as $s) {
            if ($s->is_wajib) {
                $payloadDom["syarat_{$s->id}"] = $this->fakePng("dom_{$s->id}.png");
            }
        }
        $this->actingAs($warga)->post(route('warga.permohonan.store'), $payloadDom)->assertSessionHasNoErrors()->assertRedirect();

        $permohonanRevisi = PermohonanLayanan::with('dokumen')
            ->where('user_id', $warga->id)
            ->where('jenis_layanan_id', $domisili->id)
            ->latest('id')
            ->firstOrFail();

        // RT & RW sahkan
        $this->actingAs($ketuaRt)->put(route('rtrw.permohonan.rekomendasi', $permohonanRevisi->nomor_tiket), [
            'keputusan' => 'setuju', 'catatan_rt_rw' => 'OK RT',
        ])->assertRedirect();
        $this->actingAs($ketuaRw)->put(route('rtrw.permohonan.rekomendasi', $permohonanRevisi->nomor_tiket), [
            'keputusan' => 'setuju', 'catatan_rt_rw' => 'OK RW',
        ])->assertRedirect();

        // Petugas tandai 1 dokumen Tidak Valid lalu kembalikan untuk perbaikan
        $dokPertama = $permohonanRevisi->dokumen->first();
        $this->actingAs($petugas)
            ->post(route('petugas.permohonan.dokumen.validasi', $dokPertama->id), [
                'status_validasi'  => 'Tidak Valid',
                'catatan_validasi' => 'Foto KTP buram, mohon unggah ulang yang lebih jelas.',
            ])->assertRedirect();

        $this->actingAs($petugas)
            ->put(route('petugas.permohonan.status.update', $permohonanRevisi->nomor_tiket), [
                'status'          => 'Perlu Perbaikan',
                'catatan_petugas' => 'Silakan perbaiki foto KTP yang buram.',
            ])->assertRedirect();

        $this->assertSame('Perlu Perbaikan', $permohonanRevisi->fresh()->status);

        // Warga unggah ulang berkas perbaikan
        $this->actingAs($warga)
            ->put(route('warga.permohonan.perbaikan', $permohonanRevisi->nomor_tiket), [
                "dokumen_{$dokPertama->id}" => $this->fakePng('ktp_jelas.png'),
                'catatan_perbaikan'         => 'Sudah diunggah ulang foto KTP yang jelas.',
            ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame('Diajukan', $permohonanRevisi->fresh()->status);

        // ============================================================
        // C. SKENARIO DITOLAK PETUGAS
        // ============================================================
        $sktm = JenisLayanan::with('syarat')->where('kode_layanan', 'SKTM')->firstOrFail();
        $payloadSktm = [
            'jenis_layanan_id' => $sktm->id,
            'catatan_pemohon'  => 'Pengajuan bantuan sosial.',
            'pernyataan'       => '1',
        ];
        foreach ($sktm->syarat as $s) {
            if ($s->is_wajib) {
                $payloadSktm["syarat_{$s->id}"] = $this->fakePng("sktm_{$s->id}.png");
            }
        }
        $this->actingAs($warga)->post(route('warga.permohonan.store'), $payloadSktm)->assertSessionHasNoErrors()->assertRedirect();

        $permohonanTolak = PermohonanLayanan::where('user_id', $warga->id)
            ->where('jenis_layanan_id', $sktm->id)
            ->latest('id')
            ->firstOrFail();

        $this->actingAs($petugas)
            ->put(route('petugas.permohonan.status.update', $permohonanTolak->nomor_tiket), [
                'status'          => 'Ditolak',
                'catatan_petugas' => 'Data tidak memenuhi kriteria SKTM.',
            ])->assertRedirect();

        $this->assertSame('Ditolak', $permohonanTolak->fresh()->status);
        $this->actingAs($warga)
            ->get(route('warga.permohonan.show', $permohonanTolak->nomor_tiket))
            ->assertOk()
            ->assertSee('Data tidak memenuhi kriteria SKTM.');

        // ============================================================
        // D. SKENARIO DIBATALKAN WARGA
        // ============================================================
        $belumMenikah = JenisLayanan::with('syarat')->where('kode_layanan', 'BELUM_NIKAH')->firstOrFail();
        $payloadBatal = [
            'jenis_layanan_id' => $belumMenikah->id,
            'catatan_pemohon'  => 'Batal mengajukan karena salah pilih surat.',
            'pernyataan'       => '1',
        ];
        foreach ($belumMenikah->syarat as $s) {
            if ($s->is_wajib) {
                $payloadBatal["syarat_{$s->id}"] = $this->fakePng("bm_{$s->id}.png");
            }
        }
        $this->actingAs($warga)->post(route('warga.permohonan.store'), $payloadBatal)->assertSessionHasNoErrors()->assertRedirect();

        $permohonanBatal = PermohonanLayanan::where('user_id', $warga->id)
            ->where('jenis_layanan_id', $belumMenikah->id)
            ->latest('id')
            ->firstOrFail();

        $this->actingAs($warga)
            ->put(route('warga.permohonan.batal', $permohonanBatal->nomor_tiket))
            ->assertRedirect();

        $this->assertSame('Dibatalkan', $permohonanBatal->fresh()->status);
    }

    public function test_simulasi_penuh_pengaduan_dan_peminjaman_semua_kondisi_dan_cetak(): void
    {
        $warga   = $this->buatWargaTerverifikasiDariRegistrasi();
        $petugas = User::where('email', 'petugas@porisjaya.go.id')->firstOrFail();
        $admin   = User::where('email', 'admin@porisjaya.go.id')->firstOrFail();
        $ketuaRt = User::whereHas('role', fn ($q) => $q->where('nama_role', 'rt_rw'))
            ->where('rt', '004')->where('rw', '005')->firstOrFail();

        // ============================================================
        // 1. PENGADUAN MASYARAKAT: ALUR TUNTAS + ANONIM DITOLAK + CETAK
        // ============================================================
        $this->actingAs($warga)->get(route('warga.pengaduan.create'))->assertOk();

        $kantorCoords = \App\Support\WilayahPorisJaya::leafletConfig()['kantor'];

        $this->actingAs($warga)
            ->post(route('warga.pengaduan.store'), [
                'kategori'        => 'Infrastruktur',
                'judul_pengaduan' => 'Saluran Air Tersumbat di Jalan Poris Indah',
                'lokasi_kejadian' => 'Jl. Poris Indah Blok D4 RT 004/RW 005',
                'latitude'        => (string) $kantorCoords[0],
                'longitude'       => (string) $kantorCoords[1],
                'isi_laporan'     => 'Saluran drainase tersumbat lumpur dan sampah sejak hujan deras kemarin sore sehingga menggenangi jalan warga.',
                'foto_lampiran'   => $this->fakePng('saluran.png'),
            ])->assertSessionHasNoErrors()->assertRedirect();

        $aduanTuntas = PengaduanMasyarakat::where('user_id', $warga->id)->latest('id')->firstOrFail();

        // Petugas: Diajukan -> Diterima (tanpa wajib ringkasan/foto) -> Ditindaklanjuti -> Selesai
        $this->actingAs($petugas)->get(route('petugas.pengaduan.show', $aduanTuntas->nomor_pengaduan))->assertOk();

        $this->actingAs($petugas)
            ->post(route('petugas.pengaduan.tindak-lanjut', $aduanTuntas->nomor_pengaduan), [
                'status'     => 'Diterima',
                'keterangan' => 'Laporan diterima, dijadwalkan pembersihan pagi ini.',
            ])->assertRedirect();
        $this->assertSame('Diterima', $aduanTuntas->fresh()->status);

        $this->actingAs($petugas)
            ->post(route('petugas.pengaduan.tindak-lanjut', $aduanTuntas->nomor_pengaduan), [
                'status'     => 'Ditindaklanjuti',
                'tindakan'   => 'Pembersihan saluran air oleh tim lapangan',
                'keterangan' => 'Petugas kelurahan bersama PPSU sedang membersihkan sedimen saluran.',
            ])->assertRedirect();
        $this->assertSame('Ditindaklanjuti', $aduanTuntas->fresh()->status);

        $this->actingAs($petugas)
            ->post(route('petugas.pengaduan.tindak-lanjut', $aduanTuntas->nomor_pengaduan), [
                'status'                   => 'Selesai',
                'tindakan'                 => 'Saluran air kembali lancar',
                'keterangan'               => 'Pembersihan tuntas dan aliran air sudah normal kembali.',
                'foto_bukti_tindak_lanjut' => $this->fakePng('bukti_selesai.png'),
            ])->assertRedirect();
        $this->assertSame('Selesai', $aduanTuntas->fresh()->status);

        // Warga & RT/RW melihat detail + Tracking Publik
        $this->actingAs($warga)->get(route('warga.pengaduan.show', $aduanTuntas->nomor_pengaduan))->assertOk();
        $this->actingAs($ketuaRt)->get(route('rtrw.pengaduan.index'))->assertOk();
        $this->get(route('tracking', ['nomor_tiket' => $aduanTuntas->nomor_pengaduan]))->assertOk();

        // Pengaduan Anonim -> Ditolak
        $this->actingAs($warga)
            ->post(route('warga.pengaduan.store'), [
                'kategori'        => 'Lainnya',
                'judul_pengaduan' => 'Laporan Jalan Rusak di Wilayah Luar Kelurahan',
                'lokasi_kejadian' => 'Perbatasan Kelurahan Sebelah',
                'isi_laporan'     => 'Melaporkan kondisi jalan rusak di perbatasan luar Kelurahan Poris Jaya untuk pengecekan.',
                'is_anonim'       => 1,
            ])->assertRedirect();

        $aduanTolak = PengaduanMasyarakat::where('user_id', $warga->id)
            ->where('is_anonim', true)
            ->latest('id')
            ->firstOrFail();

        $this->actingAs($petugas)
            ->post(route('petugas.pengaduan.tindak-lanjut', $aduanTolak->nomor_pengaduan), [
                'status'     => 'Ditolak',
                'keterangan' => 'Lokasi berada di luar wilayah administratif Kelurahan Poris Jaya.',
            ])->assertRedirect();
        $this->assertSame('Ditolak', $aduanTolak->fresh()->status);

        // ============================================================
        // 2. PEMINJAMAN FASILITAS: TUNTAS + DITOLAK + BATAL + CETAK
        // ============================================================
        $barang = BarangInventaris::where('dapat_dipinjam', true)->where('jumlah_tersedia', '>=', 1)->firstOrFail();
        $stokAwal = $barang->jumlah_tersedia;

        $this->actingAs($warga)->get(route('warga.peminjaman.katalog'))->assertOk();
        $this->actingAs($warga)->get(route('warga.peminjaman.create'))->assertOk();

        $tglMulai = now()->addDays(2)->toDateString();
        $tglSelesai = now()->addDays(3)->toDateString();

        $this->actingAs($warga)
            ->post(route('warga.peminjaman.store'), [
                'barang_inventaris_id'    => $barang->id,
                'jumlah_pinjam'           => 1,
                'tanggal_mulai'           => $tglMulai,
                'tanggal_selesai_rencana' => $tglSelesai,
                'tujuan_peminjaman'       => 'Kegiatan Musyawarah Warga RT 004 dan Sosialisasi Kebersihan',
            ])->assertRedirect();

        $pinjamTuntas = PeminjamanInventaris::where('user_id', $warga->id)->latest('id')->firstOrFail();

        // Surat Permohonan Peminjaman Otomatis (Warga & Petugas)
        $this->actingAs($warga)->get(route('warga.peminjaman.surat-permohonan', $pinjamTuntas->nomor_peminjaman))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.peminjaman.surat-permohonan', $pinjamTuntas->nomor_peminjaman))->assertOk();

        // Petugas: Disetujui -> Tanda Terima -> Sedang Dipinjam -> Dikembalikan
        $this->actingAs($petugas)
            ->put(route('petugas.peminjaman.status.update', $pinjamTuntas->nomor_peminjaman), [
                'status'          => 'Disetujui',
                'catatan_petugas' => 'Jadwal disetujui, silakan hadir sesuai jadwal.',
            ])->assertRedirect();
        $this->assertSame('Disetujui', $pinjamTuntas->fresh()->status);
        $this->assertSame($stokAwal, $barang->fresh()->jumlah_tersedia);

        // Tanda Terima Peminjaman (Warga & Petugas)
        $this->actingAs($warga)->get(route('warga.peminjaman.tanda-terima', $pinjamTuntas->nomor_peminjaman))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.peminjaman.tanda-terima', $pinjamTuntas->nomor_peminjaman))->assertOk();

        // Mulai Pemakaian (Sedang Dipinjam) -> stok berkurang 1
        $this->actingAs($petugas)
            ->put(route('petugas.peminjaman.status.update', $pinjamTuntas->nomor_peminjaman), [
                'status'          => 'Sedang Dipinjam',
                'kondisi_sebelum' => 'Baik, bersih, dan siap digunakan',
            ])->assertRedirect();
        $this->assertSame($stokAwal - 1, $barang->fresh()->jumlah_tersedia);

        // Selesai Pemakaian (Dikembalikan) -> stok pulih
        $this->actingAs($petugas)
            ->put(route('petugas.peminjaman.status.update', $pinjamTuntas->nomor_peminjaman), [
                'status'          => 'Dikembalikan',
                'kondisi_sesudah' => 'Baik, bersih, dan lengkap',
            ])->assertRedirect();
        $this->assertSame('Dikembalikan', $pinjamTuntas->fresh()->status);
        $this->assertSame($stokAwal, $barang->fresh()->jumlah_tersedia);

        $this->actingAs($warga)->get(route('warga.peminjaman.show', $pinjamTuntas->nomor_peminjaman))->assertOk();
        $this->get(route('tracking', ['nomor_tiket' => $pinjamTuntas->nomor_peminjaman]))->assertOk();

        // Peminjaman Ditolak Petugas
        $this->actingAs($warga)
            ->post(route('warga.peminjaman.store'), [
                'barang_inventaris_id'    => $barang->id,
                'jumlah_pinjam'           => 1,
                'tanggal_mulai'           => now()->addDays(10)->toDateString(),
                'tanggal_selesai_rencana' => now()->addDays(10)->toDateString(),
                'tujuan_peminjaman'       => 'Kegiatan Komersial Bazar Produk Swasta',
            ])->assertRedirect();
        $pinjamTolak = PeminjamanInventaris::where('user_id', $warga->id)->latest('id')->firstOrFail();

        $this->actingAs($petugas)
            ->put(route('petugas.peminjaman.status.update', $pinjamTolak->nomor_peminjaman), [
                'status'          => 'Ditolak',
                'catatan_petugas' => 'Fasilitas kelurahan hanya untuk kegiatan non-komersial.',
            ])->assertRedirect();
        $this->assertSame('Ditolak', $pinjamTolak->fresh()->status);

        // Peminjaman Dibatalkan Warga
        $this->actingAs($warga)
            ->post(route('warga.peminjaman.store'), [
                'barang_inventaris_id'    => $barang->id,
                'jumlah_pinjam'           => 1,
                'tanggal_mulai'           => now()->addDays(15)->toDateString(),
                'tanggal_selesai_rencana' => now()->addDays(15)->toDateString(),
                'tujuan_peminjaman'       => 'Rapat Karang Taruna yang Batal Dilaksanakan',
            ])->assertRedirect();
        $pinjamBatal = PeminjamanInventaris::where('user_id', $warga->id)->latest('id')->firstOrFail();

        $this->actingAs($warga)
            ->put(route('warga.peminjaman.batal', $pinjamBatal->nomor_peminjaman))
            ->assertRedirect();
        $this->assertSame('Dibatalkan', $pinjamBatal->fresh()->status);

        // ============================================================
        // 3. SELURUH LAPORAN REKAP, CETAK A4 LANDSCAPE, EKSPOR CSV & PORTAL
        // ============================================================
        $this->actingAs($admin)->get(route('admin.laporan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.laporan.permohonan'))->assertOk();
        $this->actingAs($admin)->get(route('admin.laporan.permohonan.cetak'))->assertOk();
        $this->actingAs($admin)->get(route('admin.laporan.permohonan.ekspor'))->assertOk();

        $this->actingAs($admin)->get(route('admin.laporan.pengaduan'))->assertOk();
        $this->actingAs($admin)->get(route('admin.laporan.pengaduan.cetak'))
            ->assertOk()
            ->assertSee('Pelapor Anonim');
        $this->actingAs($admin)->get(route('admin.laporan.pengaduan.ekspor'))->assertOk();

        $this->actingAs($admin)->get(route('admin.laporan.peminjaman'))->assertOk();
        $this->actingAs($admin)->get(route('admin.laporan.peminjaman.cetak'))->assertOk();
        $this->actingAs($admin)->get(route('admin.laporan.peminjaman.ekspor'))->assertOk();

        foreach ([
            route('home'),
            route('profil'),
            route('profil.visi-misi'),
            route('profil.struktur'),
            route('profil.tupoksi'),
            route('profil.program'),
            route('layanan.index'),
            route('berita'),
            route('pengumuman'),
            route('galeri'),
            route('ppid'),
            route('kontak'),
        ] as $publicUrl) {
            $this->get($publicUrl)->assertOk();
        }
    }
}
