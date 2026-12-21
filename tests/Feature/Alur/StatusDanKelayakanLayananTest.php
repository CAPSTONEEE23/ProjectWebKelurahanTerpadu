<?php

namespace Tests\Feature\Alur;

use App\Models\BarangInventaris;
use App\Models\PeminjamanInventaris;
use App\Models\Penduduk;
use App\Models\PermohonanLayanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Tahap 2:
 * - layanan baru hanya untuk penduduk yang tercatat dan aktif,
 * - pembatalan pemohon berstatus "Dibatalkan" (bukan "Ditolak"),
 * - petunjuk nomor pada halaman Lacak sesuai format nomor sebenarnya,
 * - posisi berkas surat menunjukkan tahap yang sebenarnya.
 */
class StatusDanKelayakanLayananTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function barang(): BarangInventaris
    {
        return BarangInventaris::create([
            'kode_barang' => 'BRG-' . Str::upper(Str::random(5)), 'nama_barang' => 'Tenda Kelurahan',
            'kategori' => 'Perlengkapan', 'jumlah_total' => 3, 'jumlah_tersedia' => 3,
            'kondisi' => 'Baik', 'dapat_dipinjam' => true,
        ]);
    }

    private function pinjaman($warga, string $status = 'Diajukan', array $atribut = []): PeminjamanInventaris
    {
        return PeminjamanInventaris::create(array_merge([
            'nomor_peminjaman' => 'PINJAM-UJI-' . Str::upper(Str::random(6)), 'user_id' => $warga->id,
            'barang_inventaris_id' => $this->barang()->id, 'jumlah_pinjam' => 1, 'tujuan_peminjaman' => 'Acara warga',
            'tanggal_mulai' => now()->addDays(2)->toDateString(), 'tanggal_selesai_rencana' => now()->addDays(3)->toDateString(),
            'status' => $status, 'kondisi_sebelum' => 'Baik',
        ], $atribut));
    }

    // ---- 1. Kelayakan pengajuan layanan --------------------------------------

    public function test_penduduk_nonaktif_tidak_bisa_mengajukan_surat_maupun_peminjaman(): void
    {
        $warga = $this->buatWarga();
        Penduduk::where('nik', $warga->nik)->update(['is_aktif' => false]);
        $layanan = $this->buatLayanan();

        foreach ([route('warga.permohonan.create'), route('warga.permohonan.form', $layanan->slug), route('warga.peminjaman.create')] as $url) {
            $this->actingAs($warga)->get($url)
                ->assertRedirect(route('warga.dashboard'))
                ->assertSessionHas('error', fn ($pesan) => str_contains($pesan, 'tidak aktif'));
        }

        $this->actingAs($warga)->post(route('warga.permohonan.store'), [
            'jenis_layanan_id' => $layanan->id, 'catatan_pemohon' => 'Keperluan administrasi', 'pernyataan' => '1',
        ])->assertRedirect(route('warga.dashboard'));
        $this->actingAs($warga)->post(route('warga.peminjaman.store'), [])->assertRedirect(route('warga.dashboard'));

        $this->assertSame(0, PermohonanLayanan::count());
        $this->assertSame(0, PeminjamanInventaris::count());
    }

    public function test_akun_tanpa_data_penduduk_tidak_bisa_mengajukan_layanan(): void
    {
        $warga = $this->buatWarga();
        Penduduk::where('nik', $warga->nik)->delete();

        $this->actingAs($warga)->get(route('warga.permohonan.create'))
            ->assertRedirect(route('warga.dashboard'))
            ->assertSessionHas('error', fn ($pesan) => str_contains($pesan, 'belum tertaut'));
    }

    public function test_penduduk_nonaktif_tetap_bisa_melihat_riwayat_dan_mengirim_pengaduan(): void
    {
        $warga = $this->buatWarga();
        $permohonan = $this->buatPermohonan($warga);
        Penduduk::where('nik', $warga->nik)->update(['is_aktif' => false]);

        $this->actingAs($warga)->get(route('warga.dashboard'))->assertOk()
            ->assertSee('Pengajuan layanan baru belum dapat dilakukan');
        $this->actingAs($warga)->get(route('warga.permohonan.index'))->assertOk();
        $this->actingAs($warga)->get(route('warga.permohonan.show', $permohonan->nomor_tiket))->assertOk();
        $this->actingAs($warga)->get(route('warga.pengaduan.create'))->assertOk();
    }

    public function test_penduduk_aktif_bisa_membuka_formulir_dan_dashboard_tanpa_peringatan(): void
    {
        $warga = $this->buatWarga();

        $this->actingAs($warga)->get(route('warga.permohonan.create'))->assertOk();
        $this->actingAs($warga)->get(route('warga.dashboard'))->assertOk()
            ->assertDontSee('Pengajuan layanan baru belum dapat dilakukan');
    }

    // ---- 2. Status Dibatalkan --------------------------------------------------

    public function test_pembatalan_surat_berstatus_dibatalkan_dan_tidak_terhitung_ditolak(): void
    {
        $warga = $this->buatWarga();
        $dibatalkan = $this->buatPermohonan($warga);
        $this->buatPermohonan($warga, ['status' => 'Ditolak', 'catatan_petugas' => 'Berkas tidak sesuai.']);

        $this->actingAs($warga)->put(route('warga.permohonan.batal', $dibatalkan->nomor_tiket))->assertSessionHas('success');

        $dibatalkan->refresh();
        $this->assertSame('Dibatalkan', $dibatalkan->status);
        $this->assertTrue($dibatalkan->dibatalkanPemohon());
        $this->assertSame('Dibatalkan', $dibatalkan->label_status);
        $this->assertSame(1, PermohonanLayanan::where('status', 'Ditolak')->count());

        // Status akhir: petugas tidak punya tindakan lanjutan.
        $this->assertSame([], app(\App\Http\Controllers\Petugas\PermohonanController::class)->getStatusTujuan($dibatalkan->load('jenisLayanan')));
    }

    public function test_pembatalan_peminjaman_berstatus_dibatalkan_dan_jadwal_dilepas(): void
    {
        $warga = $this->buatWarga();
        $pinjam = $this->pinjaman($warga);

        $this->actingAs($warga)->put(route('warga.peminjaman.batal', $pinjam->nomor_peminjaman))->assertSessionHas('success');

        $this->assertSame('Dibatalkan', $pinjam->fresh()->status);
        $this->assertSame(0, PeminjamanInventaris::unitTerpesan($pinjam->barang_inventaris_id, now()->toDateString(), now()->addDays(5)->toDateString()));
    }

    public function test_dashboard_lurah_memisahkan_dibatalkan_dari_ditolak(): void
    {
        $warga = $this->buatWarga();
        $this->buatPermohonan($warga, ['status' => 'Dibatalkan']);
        $this->buatPermohonan($warga, ['status' => 'Ditolak']);
        $this->buatPermohonan($warga, ['status' => 'Diajukan']);
        $this->pinjaman($warga, 'Dibatalkan');

        $data = $this->actingAs($this->buatUser('lurah'))->get(route('lurah.dashboard'))->assertOk()
            ->viewData('ringkasanKinerja');

        $this->assertSame(1, $data['ditolak']);
        $this->assertSame(2, $data['dibatalkan']);
        $this->assertSame(1, $data['berjalan']);
    }

    public function test_rekap_cetak_laporan_memisahkan_dibatalkan(): void
    {
        $warga = $this->buatWarga();
        $this->buatPermohonan($warga, ['status' => 'Dibatalkan']);
        $this->buatPermohonan($warga, ['status' => 'Ditolak']);

        $rekap = $this->actingAs($this->buatUser('admin'))->get(route('admin.laporan.permohonan.cetak'))->assertOk()
            ->assertSee('Dibatalkan Pemohon')->viewData('rekapStatus');

        $this->assertSame(1, $rekap['Ditolak']);
        $this->assertSame(1, $rekap['Dibatalkan']);
    }

    public function test_migrasi_memindahkan_pembatalan_lama_ke_status_dibatalkan(): void
    {
        $warga = $this->buatWarga();
        $lama = $this->buatPermohonan($warga, ['status' => 'Ditolak', 'catatan_petugas' => 'Dibatalkan oleh pemohon secara mandiri.']);
        $ditolakSungguhan = $this->buatPermohonan($warga, ['status' => 'Ditolak', 'catatan_petugas' => 'Berkas tidak lengkap.']);
        $pinjamLama = $this->pinjaman($warga, 'Ditolak', ['catatan_petugas' => 'Dibatalkan oleh pemohon secara mandiri.']);

        $migrasi = require database_path('migrations/2026_12_11_000001_tambah_status_dibatalkan_pemohon.php');
        $migrasi->up();

        $this->assertSame('Dibatalkan', $lama->fresh()->status);
        $this->assertSame('Ditolak', $ditolakSungguhan->fresh()->status);
        $this->assertSame('Dibatalkan', $pinjamLama->fresh()->status);

        $migrasi->down();
        $this->assertSame('Ditolak', DB::table('t_permohonan_layanan')->where('id', $lama->id)->value('status'));
    }

    // ---- 3. Petunjuk nomor di halaman Lacak ----------------------------------

    public function test_petunjuk_lacak_sesuai_format_nomor_dan_pencarian_tidak_peka_huruf(): void
    {
        $this->get(route('tracking'))->assertOk()->assertSee('PINJAM-')->assertDontSee('PJ-PNJ');

        $pinjam = $this->pinjaman($this->buatWarga());
        $this->get(route('tracking', ['nomor_tiket' => '  ' . strtolower($pinjam->nomor_peminjaman) . ' ']))
            ->assertOk()->assertViewHas('hasilPeminjaman', fn ($hasil) => $hasil?->id === $pinjam->id);
    }

    // ---- 4. Posisi berkas surat --------------------------------------------------

    public function test_posisi_berkas_mengikuti_tahap_sebenarnya(): void
    {
        $warga = $this->buatWarga('005', '004');

        $diRt = $this->buatPermohonan($warga);
        $this->actingAs($warga)->get(route('warga.permohonan.show', $diRt->nomor_tiket))->assertOk()
            ->assertSee('Posisi Berkas Saat Ini')
            ->assertSee('Ketua RT 004 / RW 005 (verifikasi pengantar)')
            ->assertDontSee('Menunggu Pemeriksaan Loket');

        $this->assertSame('Ketua RW 005 (verifikasi pengantar)',
            $this->buatPermohonan($warga, ['rekomendasi_rt_rw' => 'Menunggu Verifikasi RW'])->posisi_berkas);
        $this->assertSame('Petugas Loket Kelurahan (pemeriksaan berkas)',
            $this->buatPermohonan($warga, ['rekomendasi_rt_rw' => 'Disetujui RT & RW'])->posisi_berkas);
        $this->assertSame('Lurah Poris Jaya (menunggu persetujuan)',
            $this->buatPermohonan($warga, ['status' => 'Menunggu Persetujuan Lurah', 'rekomendasi_rt_rw' => 'Disetujui RT & RW'])->posisi_berkas);
        $this->assertSame('Menunggu perbaikan berkas dari pemohon',
            $this->buatPermohonan($warga, ['status' => 'Perlu Perbaikan'])->posisi_berkas);
        $this->assertSame('Dibatalkan oleh pemohon',
            $this->buatPermohonan($warga, ['status' => 'Dibatalkan'])->posisi_berkas);
    }

    // ---- 5. Guard Tanda Terima & Surat Permohonan pada status tidak aktif --------

    public function test_tanda_terima_ditahan_saat_dibatalkan_ditolak_atau_belum_disetujui(): void
    {
        $warga = $this->buatWarga('005', '004');
        $petugas = $this->buatUser('petugas');

        // 1. Permohonan surat Dibatalkan & Ditolak: tombol disembunyikan dan route ditahan
        $suratBatal = $this->buatPermohonan($warga, ['status' => 'Dibatalkan', 'rekomendasi_rt_rw' => 'Disetujui RT & RW']);
        $suratTolak = $this->buatPermohonan($warga, ['status' => 'Ditolak']);

        $this->actingAs($warga)->get(route('warga.permohonan.show', $suratBatal->nomor_tiket))
            ->assertOk()
            ->assertDontSee(route('warga.permohonan.tanda-terima', $suratBatal->nomor_tiket))
            ->assertDontSee(route('surat.pengantar-rtrw', $suratBatal->nomor_tiket));
        $this->actingAs($warga)->get(route('warga.permohonan.tanda-terima', $suratBatal->nomor_tiket))
            ->assertRedirect(route('warga.permohonan.show', $suratBatal->nomor_tiket))->assertSessionHas('error');
        $this->actingAs($warga)->get(route('surat.pengantar-rtrw', $suratBatal->nomor_tiket))
            ->assertRedirect()->assertSessionHas('error');
        $this->actingAs($petugas)->get(route('surat.tanda-terima', $suratTolak->nomor_tiket))
            ->assertRedirect()->assertSessionHas('error');

        // 2. Peminjaman Diajukan & Dibatalkan: tanda terima ditahan di controller; Surat Permohonan disembunyikan saat Dibatalkan di warga
        $pinjamDiajukan = $this->pinjaman($warga, 'Diajukan');
        $pinjamBatal = $this->pinjaman($warga, 'Dibatalkan');
        $pinjamKembali = $this->pinjaman($warga, 'Dikembalikan');

        $this->actingAs($warga)->get(route('warga.peminjaman.tanda-terima', $pinjamDiajukan->nomor_peminjaman))
            ->assertRedirect(route('warga.peminjaman.show', $pinjamDiajukan->nomor_peminjaman))->assertSessionHas('error');
        $this->actingAs($petugas)->get(route('petugas.peminjaman.tanda-terima', $pinjamBatal->nomor_peminjaman))
            ->assertRedirect(route('petugas.peminjaman.show', $pinjamBatal->nomor_peminjaman))->assertSessionHas('error');
        $this->actingAs($warga)->get(route('warga.peminjaman.show', $pinjamBatal->nomor_peminjaman))
            ->assertOk()->assertDontSee(route('warga.peminjaman.surat-permohonan', $pinjamBatal->nomor_peminjaman));

        // 3. Peminjaman Dikembalikan: tombol cetak tanda terima tetap konsisten tampil di tabel index & bisa dibuka
        $this->actingAs($warga)->get(route('warga.peminjaman.index'))
            ->assertOk()->assertSee(route('warga.peminjaman.tanda-terima', $pinjamKembali->nomor_peminjaman));
        $this->actingAs($warga)->get(route('warga.peminjaman.tanda-terima', $pinjamKembali->nomor_peminjaman))->assertOk();
    }
}
