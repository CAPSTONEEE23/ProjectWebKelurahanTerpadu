<?php

namespace Tests\Feature\Keamanan;

use App\Models\DokumenPermohonan;
use App\Models\PengaduanMasyarakat;
use App\Models\SyaratLayanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Berkas pribadi (KTP/KK, foto pengaduan) tersimpan privat dan hanya dapat diunduh
 * lewat rute terotorisasi — bukan lewat URL publik /storage.
 */
class BerkasPrivatTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
    }

    private function buatDokumen(array $wargaAtribut = []): array
    {
        $warga = $this->buatWarga('005', '004', $wargaAtribut);
        $permohonan = $this->buatPermohonan($warga);
        $syarat = SyaratLayanan::create([
            'jenis_layanan_id' => $permohonan->jenis_layanan_id,
            'nama_syarat'      => 'Fotokopi KTP',
            'is_wajib'         => true,
            'tipe_file'        => 'pdf,jpg,png',
            'max_size_kb'      => 2048,
            'urutan'           => 1,
        ]);
        $path = "dokumen_permohonan/{$permohonan->nomor_tiket}/ktp.png";
        Storage::disk('local')->put($path, base64_decode(self::PNG));

        $dokumen = DokumenPermohonan::create([
            'permohonan_layanan_id' => $permohonan->id,
            'syarat_layanan_id'     => $syarat->id,
            'nama_file_asli'        => 'ktp.png',
            'path_file'             => $path,
            'ukuran_file'           => 70,
            'tipe_mime'             => 'image/png',
            'status_validasi'       => 'Menunggu',
        ]);

        return [$warga, $permohonan, $dokumen];
    }

    public function test_tamu_tidak_bisa_mengunduh_berkas_permohonan(): void
    {
        [, , $dokumen] = $this->buatDokumen();

        $this->get(route('berkas.permohonan', $dokumen->id))->assertRedirect(route('login'));
    }

    public function test_pemilik_dan_aparatur_boleh_mengunduh_berkas_permohonan(): void
    {
        [$warga, , $dokumen] = $this->buatDokumen();

        foreach ([$warga, $this->buatUser('petugas'), $this->buatUser('lurah'), $this->buatUser('admin'), $this->buatKetuaRt('005', '004'), $this->buatKetuaRw('005')] as $pengguna) {
            $this->actingAs($pengguna)->get(route('berkas.permohonan', $dokumen->id))->assertOk();
        }
    }

    public function test_warga_lain_dan_pengurus_wilayah_lain_ditolak(): void
    {
        [, , $dokumen] = $this->buatDokumen();

        $this->actingAs($this->buatWarga('005', '004'))->get(route('berkas.permohonan', $dokumen->id))->assertForbidden();
        $this->actingAs($this->buatKetuaRt('005', '002'))->get(route('berkas.permohonan', $dokumen->id))->assertForbidden();
        $this->actingAs($this->buatKetuaRw('007'))->get(route('berkas.permohonan', $dokumen->id))->assertForbidden();
    }

    public function test_berkas_lama_di_disk_publik_tetap_dilayani_lewat_rute_terotorisasi(): void
    {
        [$warga, $permohonan, $dokumen] = $this->buatDokumen();
        Storage::disk('local')->delete($dokumen->path_file);
        Storage::disk('public')->put($dokumen->path_file, base64_decode(self::PNG));

        $this->actingAs($warga)->get(route('berkas.permohonan', $dokumen->id))->assertOk();
    }

    public function test_berkas_tidak_ada_menghasilkan_404(): void
    {
        [$warga, , $dokumen] = $this->buatDokumen();
        Storage::disk('local')->delete($dokumen->path_file);

        $this->actingAs($warga)->get(route('berkas.permohonan', $dokumen->id))->assertNotFound();
    }

    public function test_foto_pengaduan_hanya_untuk_pemilik_dan_aparatur_berwenang(): void
    {
        $warga = $this->buatWarga('005', '004');
        $pengaduan = PengaduanMasyarakat::create([
            'nomor_pengaduan' => 'PJ-ADU-UJI-0001', 'user_id' => $warga->id, 'judul_pengaduan' => 'Jalan berlubang di depan rumah',
            'kategori' => 'Infrastruktur', 'isi_laporan' => 'Ada lubang besar di jalan yang membahayakan.',
            'lokasi_kejadian' => 'RT 004 RW 005', 'status' => 'Diajukan', 'foto_lampiran' => 'pengaduan/PJ-ADU-UJI-0001/bukti.png',
        ]);
        Storage::disk('local')->put($pengaduan->foto_lampiran, base64_decode(self::PNG));

        $this->get(route('berkas.pengaduan', $pengaduan->nomor_pengaduan))->assertRedirect(route('login'));
        $this->actingAs($warga)->get(route('berkas.pengaduan', $pengaduan->nomor_pengaduan))->assertOk();
        $this->actingAs($this->buatUser('petugas'))->get(route('berkas.pengaduan', $pengaduan->nomor_pengaduan))->assertOk();
        $this->actingAs($this->buatKetuaRt('005', '004'))->get(route('berkas.pengaduan', $pengaduan->nomor_pengaduan))->assertOk();
        $this->actingAs($this->buatWarga('005', '004'))->get(route('berkas.pengaduan', $pengaduan->nomor_pengaduan))->assertForbidden();
        $this->actingAs($this->buatKetuaRt('005', '002'))->get(route('berkas.pengaduan', $pengaduan->nomor_pengaduan))->assertForbidden();
    }

    // ---- Penyimpanan saat unggah -------------------------------------------

    private function kirimPengaduanDenganFoto(UploadedFile $berkas)
    {
        return $this->actingAs($this->buatWarga('005', '004'))->post(route('warga.pengaduan.store'), [
            'judul_pengaduan' => 'Lampu jalan mati sudah seminggu',
            'kategori'        => 'Infrastruktur',
            'isi_laporan'     => 'Lampu penerangan jalan di gang mati total sejak seminggu lalu.',
            'lokasi_kejadian' => 'Gang Mawar RT 004 RW 005',
            'foto_lampiran'   => $berkas,
        ]);
    }

    public function test_unggahan_pengaduan_disimpan_privat_dan_ekstensi_dari_isi_berkas(): void
    {
        // Nama berkas berekstensi huruf besar; ekstensi tersimpan ditentukan dari isi berkas.
        $berkas = UploadedFile::fake()->createWithContent('BUKTI.PNG', base64_decode(self::PNG));

        $this->kirimPengaduanDenganFoto($berkas)->assertSessionHasNoErrors();

        $pengaduan = PengaduanMasyarakat::firstOrFail();
        $this->assertStringEndsWith('.png', $pengaduan->foto_lampiran);
        Storage::disk('local')->assertExists($pengaduan->foto_lampiran);
        Storage::disk('public')->assertMissing($pengaduan->foto_lampiran);
    }

    public function test_berkas_berekstensi_php_ditolak_validasi(): void
    {
        $berkas = UploadedFile::fake()->createWithContent('bukti.php', base64_decode(self::PNG));

        $this->kirimPengaduanDenganFoto($berkas)->assertSessionHasErrors('foto_lampiran');

        $this->assertSame(0, PengaduanMasyarakat::count());
    }
}
