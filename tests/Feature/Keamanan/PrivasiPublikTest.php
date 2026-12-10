<?php

namespace Tests\Feature\Keamanan;

use App\Models\ArsipSuratKeluar;
use App\Models\BarangInventaris;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PermohonanLayanan;
use App\Models\RiwayatStatusPermohonan;
use App\Models\TindakLanjutPengaduan;
use App\Models\User;
use App\Support\Samarkan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Halaman publik (tanpa login) hanya boleh menampilkan data seperlunya,
 * karena nomor tiket dan nomor surat berurutan sehingga mudah ditebak.
 */
class PrivasiPublikTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private const NIK = '3671010303950003';
    private const KODE = 'KODERAHASIA12345';
    private const NOMOR_SURAT = '470/0001-UJI/KEL.PJ/2026';

    private User $warga;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->warga = $this->buatWarga('005', '004', ['name' => 'Budi Santoso', 'nik' => self::NIK]);
    }

    private function suratTerbit(): PermohonanLayanan
    {
        $p = $this->buatPermohonan($this->warga, [
            'status' => 'Selesai', 'catatan_pemohon' => 'KEPERLUAN-RAHASIA', 'catatan_petugas' => 'CATATAN-PETUGAS-RAHASIA',
        ]);
        RiwayatStatusPermohonan::create([
            'permohonan_layanan_id' => $p->id, 'user_id' => $this->warga->id, 'status_baru' => 'Selesai',
            'keterangan' => 'KETERANGAN-RIWAYAT-RAHASIA',
        ]);
        ArsipSuratKeluar::create([
            'permohonan_layanan_id' => $p->id, 'nomor_surat_resmi' => self::NOMOR_SURAT, 'tahun_surat' => 2026, 'nomor_urut' => 1,
            'tanggal_terbit' => now()->toDateString(), 'pejabat_penandatangan' => 'Lurah Uji', 'jabatan_penandatangan' => 'LURAH',
            'diterbitkan_oleh' => $this->buatUser('petugas')->id, 'kode_verifikasi' => self::KODE,
        ]);

        return $p;
    }

    private function pengaduan(): PengaduanMasyarakat
    {
        $adu = PengaduanMasyarakat::create([
            'nomor_pengaduan' => 'PJ-ADU-UJI-0001', 'user_id' => $this->warga->id, 'judul_pengaduan' => 'JUDUL-RAHASIA',
            'kategori' => 'Infrastruktur', 'isi_laporan' => 'ISI-LAPORAN-RAHASIA', 'lokasi_kejadian' => 'LOKASI-RAHASIA', 'status' => 'Diverifikasi',
        ]);
        TindakLanjutPengaduan::create([
            'pengaduan_masyarakat_id' => $adu->id, 'petugas_id' => $this->buatUser('petugas')->id, 'status_pengaduan' => 'Diverifikasi',
            'tindakan' => 'TINDAKAN-RAHASIA', 'keterangan' => 'KETERANGAN-TINDAKAN-RAHASIA',
        ]);

        return $adu;
    }

    public function test_pelacakan_surat_publik_tidak_membuka_catatan_maupun_kode_verifikasi(): void
    {
        $p = $this->suratTerbit();

        $respons = $this->get(route('tracking', ['nomor_tiket' => $p->nomor_tiket]))
            ->assertOk()->assertSee($p->nomor_tiket)->assertSee('Selesai')->assertSee('Surat Telah Terbit');

        foreach (['KEPERLUAN-RAHASIA', 'CATATAN-PETUGAS-RAHASIA', 'KETERANGAN-RIWAYAT-RAHASIA', self::KODE, self::NOMOR_SURAT, 'Budi Santoso', self::NIK] as $rahasia) {
            $respons->assertDontSee($rahasia);
        }
    }

    public function test_pelacakan_pengaduan_publik_hanya_menampilkan_status_dan_tahapan(): void
    {
        $adu = $this->pengaduan();

        $respons = $this->get(route('tracking', ['nomor_tiket' => $adu->nomor_pengaduan]))
            ->assertOk()->assertSee($adu->nomor_pengaduan)->assertSee('Infrastruktur')->assertSee('Diverifikasi')->assertSee('Masuk ke Akun');

        foreach (['JUDUL-RAHASIA', 'ISI-LAPORAN-RAHASIA', 'LOKASI-RAHASIA', 'TINDAKAN-RAHASIA', 'KETERANGAN-TINDAKAN-RAHASIA', 'Budi Santoso'] as $rahasia) {
            $respons->assertDontSee($rahasia);
        }
    }

    public function test_pelacakan_peminjaman_publik_tidak_membuka_tujuan_dan_catatan(): void
    {
        $barang = BarangInventaris::create([
            'kode_barang' => 'BRG-PRIV', 'nama_barang' => 'Tenda Uji', 'kategori' => 'Perlengkapan',
            'jumlah_total' => 3, 'jumlah_tersedia' => 3, 'kondisi' => 'Baik', 'dapat_dipinjam' => true,
        ]);
        PeminjamanInventaris::create([
            'nomor_peminjaman' => 'PINJAM-UJI-PRIV', 'user_id' => $this->warga->id, 'barang_inventaris_id' => $barang->id,
            'jumlah_pinjam' => 1, 'tujuan_peminjaman' => 'TUJUAN-RAHASIA', 'catatan_petugas' => 'CATATAN-PINJAM-RAHASIA',
            'tanggal_mulai' => now()->addDay()->toDateString(), 'tanggal_selesai_rencana' => now()->addDays(2)->toDateString(),
            'status' => 'Diajukan', 'kondisi_sebelum' => 'Baik',
        ]);

        $this->get(route('tracking', ['nomor_tiket' => 'PINJAM-UJI-PRIV']))
            ->assertOk()->assertSee('Tenda Uji')
            ->assertDontSee('TUJUAN-RAHASIA')->assertDontSee('CATATAN-PINJAM-RAHASIA')->assertDontSee('Budi Santoso');
    }

    public function test_hanya_pemilik_yang_mendapat_tautan_rincian(): void
    {
        $adu = $this->pengaduan();
        $tautan = route('warga.pengaduan.show', $adu->nomor_pengaduan);
        $lacak = route('tracking', ['nomor_tiket' => $adu->nomor_pengaduan]);

        $this->actingAs($this->warga)->get($lacak)->assertSee($tautan, false);
        $this->actingAs($this->buatWarga())->get($lacak)->assertDontSee($tautan, false);
    }

    public function test_verifikasi_dengan_kode_menampilkan_nama_tanpa_data_pribadi_lain(): void
    {
        $p = $this->suratTerbit();

        $respons = $this->get(route('verifikasi.surat', self::KODE))
            ->assertOk()->assertSee('Dokumen Surat Terdaftar dan Sah')->assertSee('Budi Santoso')->assertSee(self::NOMOR_SURAT);

        foreach (['367101', 'KEPERLUAN-RAHASIA', $p->nomor_tiket, 'RT 004'] as $rahasia) {
            $respons->assertDontSee($rahasia);
        }
    }

    public function test_verifikasi_dengan_nomor_surat_menyamarkan_nama_dan_tidak_membocorkan_kode(): void
    {
        $this->suratTerbit();

        $this->get(route('verifikasi.surat') . '?' . http_build_query(['kode' => self::NOMOR_SURAT]))
            ->assertOk()->assertSee('Dokumen Surat Terdaftar dan Sah')->assertSee('Budi S******')
            ->assertDontSee('Santoso')->assertDontSee(self::KODE)->assertDontSee('367101');
    }

    public function test_verifikasi_menolak_nomor_tiket(): void
    {
        $p = $this->suratTerbit();

        $this->get(route('verifikasi.surat', ['kode' => $p->nomor_tiket]))
            ->assertOk()->assertSee('Data Dokumen Tidak Ditemukan')->assertDontSee('Budi')->assertDontSee(self::KODE);
    }

    public function test_aturan_penyamaran(): void
    {
        $this->assertSame('367101******0003', Samarkan::nik(self::NIK));
        $this->assertSame('-', Samarkan::nik(null));
        $this->assertSame('*****', Samarkan::nik('12345'));
        $this->assertSame('Budi S******', Samarkan::nama('Budi Santoso'));
        $this->assertSame('S*****', Samarkan::nama('Suyono'));
        $this->assertSame('-', Samarkan::nama('  '));
    }

    public function test_ekspor_dan_cetak_laporan_menyamarkan_nik(): void
    {
        $this->suratTerbit();
        $this->actingAs($this->buatUser('admin'));

        $csv = $this->get(route('admin.laporan.permohonan.ekspor'))->assertOk()->streamedContent();
        $this->assertStringContainsString('367101******0003', $csv);
        $this->assertStringNotContainsString(self::NIK, $csv);

        $this->get(route('admin.laporan.permohonan.cetak'))
            ->assertOk()->assertSee('367101******0003')->assertDontSee(self::NIK);
    }
}
