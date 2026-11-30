<?php

namespace Tests\Feature\Keamanan;

use App\Models\DokumenPermohonan;
use App\Models\SyaratLayanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

class PindahkanBerkasTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private function buatDokumenLama(string $path): void
    {
        $permohonan = $this->buatPermohonan($this->buatWarga());
        $syarat = SyaratLayanan::create([
            'jenis_layanan_id' => $permohonan->jenis_layanan_id, 'nama_syarat' => 'KTP',
            'is_wajib' => true, 'tipe_file' => 'pdf', 'max_size_kb' => 1024, 'urutan' => 1,
        ]);
        DokumenPermohonan::create([
            'permohonan_layanan_id' => $permohonan->id, 'syarat_layanan_id' => $syarat->id,
            'nama_file_asli' => 'ktp.pdf', 'path_file' => $path, 'ukuran_file' => 5,
            'tipe_mime' => 'application/pdf', 'status_validasi' => 'Menunggu',
        ]);
    }

    public function test_uji_coba_tidak_memindahkan_apa_pun(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        Storage::disk('public')->put('dokumen_permohonan/A/ktp.pdf', 'ISI');
        $this->buatDokumenLama('dokumen_permohonan/A/ktp.pdf');

        $this->artisan('berkas:pindahkan-ke-privat --dry-run')->assertSuccessful();

        Storage::disk('public')->assertExists('dokumen_permohonan/A/ktp.pdf');
        Storage::disk('local')->assertMissing('dokumen_permohonan/A/ktp.pdf');
    }

    public function test_berkas_lama_dipindahkan_dan_tidak_lagi_ada_di_publik(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        Storage::disk('public')->put('dokumen_permohonan/A/ktp.pdf', 'ISI');
        $this->buatDokumenLama('dokumen_permohonan/A/ktp.pdf');

        $this->artisan('berkas:pindahkan-ke-privat')->assertSuccessful();

        Storage::disk('local')->assertExists('dokumen_permohonan/A/ktp.pdf');
        $this->assertSame('ISI', Storage::disk('local')->get('dokumen_permohonan/A/ktp.pdf'));
        Storage::disk('public')->assertMissing('dokumen_permohonan/A/ktp.pdf');
    }
}
