<?php

namespace Tests\Feature\Alur;

use App\Models\JenisLayanan;
use App\Models\PermohonanLayanan;
use App\Models\User;
use Database\Seeders\JenisLayananSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Surat Keterangan Belum Memiliki Rumah (SKBMR) menggantikan Surat Kematian yang dinonaktifkan:
 * tampil di katalog, pengisiannya sederhana, dan melewati alur lengkap RT → RW → petugas → Lurah → terbit.
 */
class LayananBelumMemilikiRumahTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');
        Notification::fake();
        $this->withoutVite();
    }

    private function skbmr(): JenisLayanan
    {
        return JenisLayanan::with('syarat')->where('kode_layanan', 'SKBMR')->firstOrFail();
    }

    private function berkas(string $nama): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nama, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_katalog_berisi_enam_layanan_aktif_dengan_skbmr_menggantikan_kematian(): void
    {
        $aktif = JenisLayanan::where('is_aktif', true)->pluck('kode_layanan')->sort()->values()->all();

        $this->assertSame(['BELUM_NIKAH', 'DOMISILI', 'SKBMR', 'SKCK', 'SKTM', 'SKU'], $aktif);
        $this->assertFalse((bool) JenisLayanan::where('kode_layanan', 'KEMATIAN')->value('is_aktif'));

        $layanan = $this->skbmr();
        $this->assertTrue($layanan->perlu_pengantar_rt_rw);
        $this->assertTrue($layanan->perlu_persetujuan_lurah);
        $this->assertSame(3, $layanan->syarat->count());

        $this->get('/')->assertOk()->assertSee('Surat Keterangan Belum Memiliki Rumah')->assertDontSee('Surat Keterangan Kematian');
        $this->get(route('layanan.show', $layanan->slug))->assertOk()->assertSee('Surat Pernyataan Belum Memiliki Rumah Bermaterai');
        $this->actingAs($this->user('warga@porisjaya.go.id'))->get(route('warga.permohonan.form', $layanan->slug))->assertOk()
            ->assertSee('KPR rumah bersubsidi')
            ->assertDontSee('name="nama_usaha"', false);
    }

    public function test_alur_lengkap_skbmr_hingga_surat_resmi_terbit(): void
    {
        $warga = $this->user('warga@porisjaya.go.id');
        $layanan = $this->skbmr();

        $data = ['jenis_layanan_id' => $layanan->id, 'catatan_pemohon' => 'Persyaratan KPR rumah bersubsidi di Bank BTN.', 'pernyataan' => '1'];
        foreach ($layanan->syarat as $syarat) {
            $data["syarat_{$syarat->id}"] = $this->berkas("syarat_{$syarat->id}.png");
        }
        $this->actingAs($warga)->post(route('warga.permohonan.store'), $data)->assertSessionHasNoErrors()->assertRedirect();

        $permohonan = PermohonanLayanan::with('dokumen')->where('jenis_layanan_id', $layanan->id)->latest('id')->firstOrFail();
        $this->assertSame('Menunggu Verifikasi RT', $permohonan->rekomendasi_rt_rw);

        $rt = User::whereHas('role', fn ($q) => $q->where('nama_role', 'rt_rw'))->where('rw', $warga->rw)->where('rt', $warga->rt)->firstOrFail();
        $rw = User::whereHas('role', fn ($q) => $q->where('nama_role', 'rt_rw'))->where('rw', $warga->rw)->whereNull('rt')->firstOrFail();
        $this->actingAs($rt)->put(route('rtrw.permohonan.rekomendasi', $permohonan->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Benar warga kami.'])->assertRedirect();
        $this->actingAs($rw)->put(route('rtrw.permohonan.rekomendasi', $permohonan->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Pengantar disahkan.'])->assertRedirect();

        $petugas = $this->user('petugas@porisjaya.go.id');
        foreach ($permohonan->dokumen as $dok) {
            $this->actingAs($petugas)->post(route('petugas.permohonan.dokumen.validasi', $dok->id), ['status_validasi' => 'Valid'])->assertRedirect();
        }
        $this->actingAs($petugas)->put(route('petugas.permohonan.status.update', $permohonan->nomor_tiket), [
            'status' => 'Menunggu Persetujuan Lurah', 'catatan_petugas' => 'Berkas lengkap.',
        ])->assertRedirect();

        $this->actingAs($this->user('lurah@porisjaya.go.id'))->put(route('lurah.permohonan.keputusan', $permohonan->nomor_tiket), [
            'keputusan' => 'Disetujui', 'catatan_lurah' => 'Disetujui.',
        ])->assertRedirect();

        $this->actingAs($petugas)->put(route('petugas.permohonan.status.update', $permohonan->nomor_tiket), [
            'status' => 'Selesai', 'catatan_petugas' => 'Surat terbit.',
        ])->assertRedirect();

        $permohonan->refresh();
        $this->assertSame('Selesai', $permohonan->status);
        $this->assertMatchesRegularExpression('#^470/\d{4}-SKBMR/KEL\.PJ/\d{4}$#', $permohonan->arsipSurat->nomor_surat_resmi);

        $this->actingAs($warga)->get(route('surat.cetak-resmi', $permohonan->nomor_tiket))->assertOk()
            ->assertSee('SURAT KETERANGAN BELUM MEMILIKI RUMAH')
            ->assertSee('belum memiliki rumah tinggal sendiri')
            ->assertSee('Persyaratan KPR rumah bersubsidi di Bank BTN</strong>.', false)
            ->assertDontSee('Bank BTN.</strong>.', false)
            ->assertSee($permohonan->arsipSurat->nomor_surat_resmi);

        $this->get(route('verifikasi.surat', $permohonan->arsipSurat->kode_verifikasi))->assertOk()
            ->assertSee('Surat Keterangan Belum Memiliki Rumah');
    }

    public function test_migrasi_menambah_skbmr_ke_database_lama_tanpa_menimpa_data_admin(): void
    {
        // Kondisi database yang sudah berjalan sebelum ada SKBMR.
        $this->skbmr()->syarat()->delete();
        $this->skbmr()->delete();
        JenisLayanan::where('kode_layanan', 'SKU')->update(['deskripsi' => 'Deskripsi hasil ubahan admin.']);

        $migrasi = require database_path('migrations/2026_12_13_000001_tambah_layanan_surat_keterangan_belum_memiliki_rumah.php');
        $migrasi->up();
        $migrasi->up(); // dijalankan ulang tetap aman

        $this->assertSame(1, JenisLayanan::where('kode_layanan', 'SKBMR')->count());
        $this->assertSame(3, $this->skbmr()->syarat->count());
        $this->assertSame('Deskripsi hasil ubahan admin.', JenisLayanan::where('kode_layanan', 'SKU')->value('deskripsi'));

        $migrasi->down();
        $this->assertFalse(JenisLayanan::where('kode_layanan', 'SKBMR')->exists());
    }

    public function test_seeder_dijalankan_ulang_tidak_menggandakan_skbmr(): void
    {
        $this->seed(JenisLayananSeeder::class);

        $this->assertSame(1, JenisLayanan::where('kode_layanan', 'SKBMR')->count());
        $this->assertSame(3, $this->skbmr()->syarat->count());
    }
}
