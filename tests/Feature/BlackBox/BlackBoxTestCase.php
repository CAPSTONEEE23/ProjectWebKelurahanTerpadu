<?php

namespace Tests\Feature\BlackBox;

use App\Models\JenisLayanan;
use App\Models\PermohonanLayanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Dasar eksekusi test case black box (docs/Test_Case_BlackBox_Poris_Jaya.xlsx).
 *
 * Setiap metode test_tc_xxx_nn menjalankan satu Case ID di workbook (TC-XXX-NN) lewat permintaan HTTP
 * dengan data awal sistem (seeder, akun demo). Hasil lulus/gagal dipakai untuk mengisi kolom Status.
 */
abstract class BlackBoxTestCase extends TestCase
{
    use RefreshDatabase;

    /** Database uji diisi seeder bawaan (akun demo, wilayah, layanan, penduduk, inventaris). */
    protected bool $seed = true;

    protected const SANDI_DEMO = 'password123';

    protected function setUp(): void
    {
        parent::setUp();

        // Database memori dimigrasikan sekali per proses; bila kelas tes lain lebih dulu
        // memigrasikannya tanpa seeder, data demo diisi di sini (dibatalkan lagi di akhir tiap tes).
        if (!User::where('email', 'admin@porisjaya.go.id')->exists()) {
            $this->seed();
        }

        Storage::fake('local');
        Storage::fake('public');
        Notification::fake();
        $this->withoutVite();
        config(['services.turnstile.secret_key' => null, 'services.turnstile.site_key' => null]);
    }

    protected function akun(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    protected function admin(): User { return $this->akun('admin@porisjaya.go.id'); }
    protected function petugas(): User { return $this->akun('petugas@porisjaya.go.id'); }
    protected function warga(): User { return $this->akun('warga@porisjaya.go.id'); }
    protected function warga2(): User { return $this->akun('warga2@porisjaya.go.id'); }
    protected function lurah(): User { return $this->akun('lurah@porisjaya.go.id'); }
    protected function ketuaRt(): User { return $this->akun('rt@porisjaya.go.id'); }
    protected function ketuaRw(): User { return $this->akun('rtrw@porisjaya.go.id'); }

    /** Gambar PNG asli; $kb > 0 menambah muatan agar ukuran berkas sesuai batas yang diuji. */
    protected function png(string $nama = 'bukti.png', int $kb = 0): UploadedFile
    {
        $isi = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($nama, $isi . str_repeat("\0", $kb * 1024));
    }

    protected function pdf(string $nama = 'berkas.pdf', int $kb = 100): UploadedFile
    {
        return UploadedFile::fake()->create($nama, $kb, 'application/pdf');
    }

    protected function layanan(string $kode): JenisLayanan
    {
        return JenisLayanan::with('syarat')->where('kode_layanan', $kode)->firstOrFail();
    }

    /** Isian formulir permohonan surat yang lengkap dan valid. */
    protected function isianSurat(string $kode = 'SKCK', array $ubah = []): array
    {
        $layanan = $this->layanan($kode);
        $isian = [
            'jenis_layanan_id' => $layanan->id,
            'catatan_pemohon'  => 'Persyaratan administrasi melamar pekerjaan.',
            'pernyataan'       => '1',
        ];
        foreach ($layanan->syarat as $syarat) {
            if ($syarat->is_wajib) {
                $isian["syarat_{$syarat->id}"] = $this->png("syarat_{$syarat->id}.png");
            }
        }
        if (strtoupper($kode) === 'SKU') {
            $isian += ['nama_usaha' => 'Warung Berkah', 'jenis_usaha' => 'Kuliner', 'alamat_usaha' => 'Jl. Poris Indah No. 5, RT 004/RW 005'];
        }

        return array_merge($isian, $ubah);
    }

    protected function ajukanSurat(?User $warga = null, string $kode = 'SKCK', array $ubah = []): TestResponse
    {
        return $this->actingAs($warga ?? $this->warga())->post(route('warga.permohonan.store'), $this->isianSurat($kode, $ubah));
    }

    /** Ajukan surat lalu kembalikan permohonan yang tersimpan. */
    protected function permohonanBaru(?User $warga = null, string $kode = 'SKCK'): PermohonanLayanan
    {
        $warga ??= $this->warga();
        $this->ajukanSurat($warga, $kode)->assertSessionHasNoErrors();

        return PermohonanLayanan::with('dokumen')->where('user_id', $warga->id)->latest('id')->firstOrFail();
    }

    protected function setujuiRtRw(PermohonanLayanan $p, ?User $rt = null, ?User $rw = null): void
    {
        $this->actingAs($rt ?? $this->ketuaRt())->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Benar warga kami.'])->assertSessionHasNoErrors();
        $this->actingAs($rw ?? $this->ketuaRw())->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Pengantar disahkan.'])->assertSessionHasNoErrors();
    }

    protected function validasiSemuaDokumen(PermohonanLayanan $p): void
    {
        foreach ($p->fresh('dokumen')->dokumen as $dok) {
            $this->actingAs($this->petugas())->post(route('petugas.permohonan.dokumen.validasi', $dok->id), ['status_validasi' => 'Valid'])->assertSessionHasNoErrors();
        }
    }

    protected function ubahStatusSurat(PermohonanLayanan $p, string $status, string $catatan = 'Berkas telah diperiksa petugas.'): TestResponse
    {
        return $this->actingAs($this->petugas())->put(route('petugas.permohonan.status.update', $p->nomor_tiket), ['status' => $status, 'catatan_petugas' => $catatan]);
    }

    /** Permohonan yang sudah lolos RT/RW dan seluruh dokumennya valid (siap diputuskan petugas). */
    protected function permohonanSiapPetugas(string $kode = 'SKCK', ?User $warga = null): PermohonanLayanan
    {
        $p = $this->permohonanBaru($warga, $kode);
        $this->setujuiRtRw($p);
        $this->validasiSemuaDokumen($p);

        return $p->fresh();
    }

    /** Alur penuh hingga surat terbit (status Selesai). */
    protected function permohonanSelesai(string $kode = 'SKCK', ?User $warga = null): PermohonanLayanan
    {
        $p = $this->permohonanSiapPetugas($kode, $warga);
        $this->ubahStatusSurat($p, 'Menunggu Persetujuan Lurah')->assertSessionHasNoErrors();
        $this->actingAs($this->lurah())->put(route('lurah.permohonan.keputusan', $p->nomor_tiket), ['keputusan' => 'Disetujui', 'catatan_lurah' => 'Disetujui.'])->assertSessionHasNoErrors();
        $this->ubahStatusSurat($p, 'Selesai', 'Surat terbit.')->assertSessionHasNoErrors();

        return $p->fresh(['arsipSurat', 'jenisLayanan']);
    }

    /** Masuk lewat formulir login seperti pengguna sungguhan. */
    protected function masuk(string $email, string $sandi = self::SANDI_DEMO): TestResponse
    {
        return $this->post('/login', ['email' => $email, 'password' => $sandi]);
    }
}
