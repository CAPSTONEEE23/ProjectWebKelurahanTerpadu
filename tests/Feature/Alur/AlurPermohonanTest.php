<?php

namespace Tests\Feature\Alur;

use App\Models\ArsipSuratKeluar;
use App\Models\DokumenPermohonan;
use App\Models\PermohonanLayanan;
use App\Models\RiwayatStatusPermohonan;
use App\Models\SyaratLayanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Alur permohonan surat: pengantar RT/RW sebagai syarat, perbaikan berkas oleh warga,
 * keputusan Lurah, dan penerbitan arsip surat ber-QR.
 */
class AlurPermohonanTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private const PDF = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF";

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
    }

    private function dokumen(PermohonanLayanan $p, string $status = 'Valid', ?string $catatan = null): DokumenPermohonan
    {
        $syarat = SyaratLayanan::create([
            'jenis_layanan_id' => $p->jenis_layanan_id, 'nama_syarat' => 'Fotokopi KTP ' . uniqid(),
            'is_wajib' => true, 'tipe_file' => 'pdf', 'max_size_kb' => 2048, 'urutan' => 1,
        ]);
        $path = "dokumen_permohonan/{$p->nomor_tiket}/lama-{$syarat->id}.pdf";
        Storage::disk('local')->put($path, self::PDF);

        return DokumenPermohonan::create([
            'permohonan_layanan_id' => $p->id, 'syarat_layanan_id' => $syarat->id,
            'nama_file_asli' => 'ktp.pdf', 'path_file' => $path, 'ukuran_file' => 40,
            'tipe_mime' => 'application/pdf', 'status_validasi' => $status, 'catatan_validasi' => $catatan,
        ]);
    }

    private function ubahStatus($petugas, PermohonanLayanan $p, string $status, ?string $catatan = null)
    {
        return $this->actingAs($petugas)->put(route('petugas.permohonan.status.update', $p->nomor_tiket), array_filter([
            'status' => $status, 'catatan_petugas' => $catatan,
        ]));
    }

    // ---- Pengantar RT/RW sebagai syarat petugas -----------------------------

    public function test_petugas_tidak_bisa_memverifikasi_sebelum_pengantar_rt_rw_selesai(): void
    {
        $petugas = $this->buatUser('petugas');
        $p = $this->buatPermohonan($this->buatWarga(), ['rekomendasi_rt_rw' => 'Menunggu Verifikasi RW']);
        $this->dokumen($p);

        $this->ubahStatus($petugas, $p, 'Diverifikasi')->assertSessionHas('error');
        $this->assertSame('Diajukan', $p->fresh()->status);

        $p->update(['rekomendasi_rt_rw' => 'Disetujui RT & RW']);
        $this->ubahStatus($petugas, $p, 'Diverifikasi')->assertSessionHas('success');
        $this->assertSame('Diverifikasi', $p->fresh()->status);
    }

    public function test_layanan_tanpa_pengantar_langsung_bisa_diverifikasi(): void
    {
        $layanan = $this->buatLayanan(['perlu_pengantar_rt_rw' => false]);
        $p = $this->buatPermohonan($this->buatWarga(), ['rekomendasi_rt_rw' => 'Tidak Diperlukan'], $layanan);
        $this->dokumen($p);

        $this->ubahStatus($this->buatUser('petugas'), $p, 'Diverifikasi')->assertSessionHas('success');
    }

    public function test_petugas_tetap_boleh_menolak_walau_pengantar_belum_selesai(): void
    {
        $p = $this->buatPermohonan($this->buatWarga(), ['rekomendasi_rt_rw' => 'Menunggu Verifikasi RT']);

        $this->ubahStatus($this->buatUser('petugas'), $p, 'Ditolak', 'Bukan warga Kelurahan Poris Jaya.')
            ->assertSessionHas('success');
        $this->assertSame('Ditolak', $p->fresh()->status);
    }

    public function test_validasi_dokumen_tidak_bisa_diubah_setelah_diverifikasi(): void
    {
        $p = $this->buatPermohonan($this->buatWarga(), ['status' => 'Menunggu Persetujuan Lurah']);
        $dok = $this->dokumen($p);

        $this->actingAs($this->buatUser('petugas'))
            ->post(route('petugas.permohonan.dokumen.validasi', $dok), ['status_validasi' => 'Tidak Valid', 'catatan_validasi' => 'Buram'])
            ->assertSessionHas('error');

        $this->assertSame('Valid', $dok->fresh()->status_validasi);
    }

    // ---- Perbaikan berkas oleh warga ----------------------------------------

    public function test_warga_mengunggah_ulang_berkas_tidak_valid_dan_permohonan_kembali_diperiksa(): void
    {
        $warga = $this->buatWarga();
        $p = $this->buatPermohonan($warga, ['status' => 'Perlu Perbaikan', 'rekomendasi_rt_rw' => 'Disetujui RT & RW']);
        $tidakValid = $this->dokumen($p, 'Tidak Valid', 'KTP buram');
        $valid = $this->dokumen($p, 'Valid');
        $pathLama = $tidakValid->path_file;

        $this->actingAs($warga)->put(route('warga.permohonan.perbaikan', $p->nomor_tiket), [
            'catatan_perbaikan' => 'KTP sudah dipindai ulang dengan jelas.',
            "dokumen_{$tidakValid->id}" => UploadedFile::fake()->createWithContent('ktp-baru.pdf', self::PDF),
        ])->assertSessionHas('success');

        $p->refresh();
        $tidakValid->refresh();
        $this->assertSame('Diajukan', $p->status);
        $this->assertSame('Disetujui RT & RW', $p->rekomendasi_rt_rw);
        $this->assertSame('Menunggu', $tidakValid->status_validasi);
        $this->assertNull($tidakValid->catatan_validasi);
        $this->assertNotSame($pathLama, $tidakValid->path_file);
        Storage::disk('local')->assertExists($tidakValid->path_file);
        Storage::disk('local')->assertMissing($pathLama);
        $this->assertSame('Valid', $valid->fresh()->status_validasi);
        $this->assertTrue(RiwayatStatusPermohonan::where('permohonan_layanan_id', $p->id)->where('status_baru', 'Diajukan')->exists());
    }

    public function test_berkas_tidak_valid_wajib_diganti(): void
    {
        $warga = $this->buatWarga();
        $p = $this->buatPermohonan($warga, ['status' => 'Perlu Perbaikan']);
        $tidakValid = $this->dokumen($p, 'Tidak Valid', 'KTP buram');

        $this->actingAs($warga)->put(route('warga.permohonan.perbaikan', $p->nomor_tiket), [
            'catatan_perbaikan' => 'Sudah saya perbaiki.',
        ])->assertSessionHasErrors("dokumen_{$tidakValid->id}");

        $this->assertSame('Perlu Perbaikan', $p->fresh()->status);
    }

    public function test_perbaikan_setelah_ditolak_rt_rw_mengulang_verifikasi_dari_rt(): void
    {
        $warga = $this->buatWarga();
        $p = $this->buatPermohonan($warga, ['status' => 'Perlu Perbaikan', 'rekomendasi_rt_rw' => 'Ditolak RT/RW']);
        $this->dokumen($p, 'Menunggu');

        $this->actingAs($warga)->put(route('warga.permohonan.perbaikan', $p->nomor_tiket), [
            'catatan_perbaikan' => 'Alamat KK sudah diperbarui sesuai domisili.',
        ])->assertSessionHas('success');

        $this->assertSame('Diajukan', $p->fresh()->status);
        $this->assertSame('Menunggu Verifikasi RT', $p->fresh()->rekomendasi_rt_rw);
    }

    public function test_perbaikan_hanya_untuk_pemilik_dan_status_perlu_perbaikan(): void
    {
        $warga = $this->buatWarga();
        $p = $this->buatPermohonan($warga, ['status' => 'Diajukan']);

        $this->actingAs($this->buatWarga())->put(route('warga.permohonan.perbaikan', $p->nomor_tiket), ['catatan_perbaikan' => 'Coba ubah.'])
            ->assertNotFound();
        $this->actingAs($warga)->put(route('warga.permohonan.perbaikan', $p->nomor_tiket), ['catatan_perbaikan' => 'Coba ubah.'])
            ->assertSessionHas('error');
    }

    // ---- Keputusan Lurah ----------------------------------------------------

    public function test_keputusan_lurah_tersimpan_terpisah_dari_catatan_petugas(): void
    {
        $lurah = $this->buatUser('lurah');
        $p = $this->buatPermohonan($this->buatWarga(), ['status' => 'Menunggu Persetujuan Lurah', 'catatan_petugas' => 'Berkas lengkap dan valid.']);

        $this->actingAs($lurah)->put(route('lurah.permohonan.keputusan', $p->nomor_tiket), [
            'keputusan' => 'Ditolak', 'catatan_lurah' => 'Keperluan tidak sesuai ketentuan.',
        ])->assertSessionHas('success');

        $p->refresh();
        $this->assertSame('Ditolak', $p->status);
        $this->assertSame('Berkas lengkap dan valid.', $p->catatan_petugas);
        $this->assertSame('Keperluan tidak sesuai ketentuan.', $p->catatan_lurah);
        $this->assertSame($lurah->id, $p->diputuskan_lurah_oleh);
        $this->assertNotNull($p->tanggal_keputusan_lurah);
    }

    // ---- Arsip surat dan QR -------------------------------------------------

    public function test_surat_selesai_mendapat_nomor_urut_per_tahun(): void
    {
        $petugas = $this->buatUser('petugas');
        $layanan = $this->buatLayanan(['perlu_pengantar_rt_rw' => false, 'kode_layanan' => 'SKD']);
        $tahun = now()->year;

        // Arsip lama hasil penomoran sebelumnya (nomor 7) tetap dihormati.
        $lama = $this->buatPermohonan($this->buatWarga(), ['status' => 'Selesai', 'rekomendasi_rt_rw' => 'Tidak Diperlukan'], $layanan);
        ArsipSuratKeluar::create([
            'permohonan_layanan_id' => $lama->id, 'nomor_surat_resmi' => "470/0007-SKD/KEL.PJ/{$tahun}",
            'tahun_surat' => $tahun, 'nomor_urut' => 7, 'tanggal_terbit' => now(), 'pejabat_penandatangan' => 'Lurah',
            'kode_verifikasi' => 'LAMA000000000001',
        ]);

        $p = $this->buatPermohonan($this->buatWarga(), ['status' => 'Diproses', 'rekomendasi_rt_rw' => 'Tidak Diperlukan'], $layanan);
        $this->ubahStatus($petugas, $p, 'Selesai')->assertSessionHas('success');

        $arsip = $p->fresh()->arsipSurat;
        $this->assertNotNull($arsip);
        $this->assertSame(8, $arsip->nomor_urut);
        $this->assertSame("470/0008-SKD/KEL.PJ/{$tahun}", $arsip->nomor_surat_resmi);
        $this->assertSame(16, strlen($arsip->kode_verifikasi));
    }

    public function test_kode_verifikasi_tidak_pernah_berganti_setelah_terbit(): void
    {
        $p = $this->buatPermohonan($this->buatWarga(), ['status' => 'Selesai']);
        $pertama = $p->terbitkanArsipSurat();
        $kedua = $p->fresh()->terbitkanArsipSurat();

        $this->assertSame($pertama->id, $kedua->id);
        $this->assertSame($pertama->kode_verifikasi, $kedua->kode_verifikasi);
    }

    public function test_membuka_halaman_detail_tidak_membuat_arsip(): void
    {
        $warga = $this->buatWarga();
        $p = $this->buatPermohonan($warga, ['status' => 'Selesai']);

        $this->actingAs($warga)->get(route('warga.permohonan.show', $p->nomor_tiket))->assertOk();
        $this->actingAs($this->buatUser('petugas'))->get(route('petugas.permohonan.show', $p->nomor_tiket))->assertOk();
        $this->actingAs($this->buatUser('lurah'))->get(route('lurah.permohonan.show', $p->nomor_tiket))->assertOk();
        $this->get(route('tracking', ['nomor_tiket' => $p->nomor_tiket]))->assertOk();

        $this->assertSame(0, ArsipSuratKeluar::count());
    }

    public function test_surat_resmi_hanya_bisa_dicetak_setelah_selesai(): void
    {
        $petugas = $this->buatUser('petugas');
        $belum = $this->buatPermohonan($this->buatWarga(), ['status' => 'Disetujui']);
        $this->actingAs($petugas)->get(route('surat.cetak-resmi', $belum->nomor_tiket))->assertSessionHas('error');
        $this->assertSame(0, ArsipSuratKeluar::count());

        $selesai = $this->buatPermohonan($this->buatWarga(), ['status' => 'Selesai']);
        $selesai->terbitkanArsipSurat($petugas->id);
        $this->actingAs($petugas)->get(route('surat.cetak-resmi', $selesai->nomor_tiket))->assertOk();
    }

    // ---- Pengajuan baru -----------------------------------------------------

    public function test_layanan_nonaktif_tidak_bisa_diajukan_lewat_kiriman_langsung(): void
    {
        $warga = $this->buatWarga();
        $layanan = $this->buatLayanan(['is_aktif' => false]);

        $this->actingAs($warga)->post(route('warga.permohonan.store'), [
            'jenis_layanan_id' => $layanan->id, 'catatan_pemohon' => 'Untuk keperluan kerja.', 'pernyataan' => '1',
        ])->assertSessionHasErrors('jenis_layanan_id');

        $this->assertSame(0, PermohonanLayanan::count());
    }

    public function test_pengajuan_tanpa_jenis_layanan_mendapat_pesan_validasi_bukan_404(): void
    {
        $this->actingAs($this->buatWarga())->post(route('warga.permohonan.store'), ['catatan_pemohon' => 'Keperluan'])
            ->assertSessionHasErrors('jenis_layanan_id');
    }

    public function test_halaman_detail_menampilkan_form_perbaikan_saat_perlu_perbaikan(): void
    {
        $warga = $this->buatWarga();
        $p = $this->buatPermohonan($warga, ['status' => 'Perlu Perbaikan', 'catatan_petugas' => 'KK tidak terbaca.']);
        $this->dokumen($p, 'Tidak Valid', 'KK buram');

        $this->actingAs($warga)->get(route('warga.permohonan.show', $p->nomor_tiket))
            ->assertOk()
            ->assertSee('Kirim Perbaikan')
            ->assertSee('KK tidak terbaca.')
            ->assertSee('KK buram');
    }

    public function test_perintah_melengkapi_arsip_untuk_permohonan_selesai_lama(): void
    {
        $p = $this->buatPermohonan($this->buatWarga(), ['status' => 'Selesai', 'tanggal_selesai' => now()]);

        $this->artisan('surat:lengkapi-arsip')->assertSuccessful();

        $this->assertNotNull($p->fresh()->arsipSurat);
        $this->artisan('surat:lengkapi-arsip')->assertSuccessful(); // dijalankan ulang tidak menggandakan
        $this->assertSame(1, ArsipSuratKeluar::count());
    }

    public function test_surat_pengantar_rt_rw_hanya_terbit_setelah_disahkan_rt_dan_rw_serta_terotorisasi(): void
    {
        $warga = $this->buatWarga('005', '004');
        $wargaLain = $this->buatWarga('005', '002');
        $petugas = $this->buatUser('petugas');
        $lurah = $this->buatUser('lurah');

        $p = $this->buatPermohonan($warga, [
            'rekomendasi_rt_rw' => 'Menunggu Verifikasi RT',
        ]);

        // Sebelum disetujui RT & RW, surat pengantar belum bisa dibuka
        $this->actingAs($warga)
            ->get(route('surat.pengantar-rtrw', $p->nomor_tiket))
            ->assertSessionHas('error');

        // Setelah disahkan RT & RW, surat pengantar terbit untuk Warga pemilik, Petugas, dan Lurah
        $p->update([
            'rekomendasi_rt_rw' => 'Disetujui RT & RW',
            'tanggal_rekomendasi_rt_rw' => now(),
        ]);

        $this->actingAs($warga)
            ->withoutVite()
            ->get(route('surat.pengantar-rtrw', $p->nomor_tiket))
            ->assertOk()
            ->assertSee('SURAT PENGANTAR RT')
            ->assertSee($warga->name);

        $this->actingAs($petugas)
            ->withoutVite()
            ->get(route('surat.pengantar-rtrw', $p->nomor_tiket))
            ->assertOk()
            ->assertSee('SURAT PENGANTAR RT');

        $this->actingAs($lurah)
            ->withoutVite()
            ->get(route('surat.pengantar-rtrw', $p->nomor_tiket))
            ->assertOk()
            ->assertSee('SURAT PENGANTAR RT');

        // Warga lain tetap ditolak (403)
        $this->actingAs($wargaLain)
            ->get(route('surat.pengantar-rtrw', $p->nomor_tiket))
            ->assertForbidden();
    }
}
