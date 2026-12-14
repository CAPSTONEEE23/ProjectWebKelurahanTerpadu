<?php

namespace Tests\Feature\Alur;

use App\Models\KategoriPengaduan;
use App\Models\Notifikasi;
use App\Models\PermohonanLayanan;
use App\Models\SyaratLayanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Verifikasi rantai notifikasi berjenjang (Warga -> Ketua RT -> Ketua RW -> Petugas),
 * notifikasi pengaduan ke pengurus wilayah, dan fitur pembatalan surat mandiri oleh Warga.
 */
class NotifikasiDanBatalSuratTest extends TestCase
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

    public function test_rantai_notifikasi_surat_mengalir_ke_rt_lalu_rw_lalu_petugas(): void
    {
        $warga   = $this->buatWarga('005', '004');
        $rt004   = $this->buatKetuaRt('005', '004');
        $rt002   = $this->buatKetuaRt('005', '002');
        $rw005   = $this->buatKetuaRw('005');
        $rw004   = $this->buatKetuaRw('004');
        $petugas = $this->buatUser('petugas');

        $layanan = $this->buatLayanan(['perlu_pengantar_rt_rw' => true]);
        $syarat  = SyaratLayanan::create([
            'jenis_layanan_id' => $layanan->id,
            'nama_syarat'      => 'KTP Pemohon',
            'is_wajib'         => true,
            'tipe_file'        => 'pdf',
            'max_size_kb'      => 2048,
            'urutan'           => 1,
        ]);

        // 1. Warga ajukan surat -> Ketua RT 004/005 menerima notifikasi (RT lain & Petugas belum)
        $this->actingAs($warga)->post(route('warga.permohonan.store'), [
            'jenis_layanan_id'      => $layanan->id,
            'catatan_pemohon'       => 'Keperluan pengurusan surat resmi.',
            'pernyataan'            => '1',
            "syarat_{$syarat->id}"  => UploadedFile::fake()->createWithContent('ktp.pdf', self::PDF),
        ])->assertSessionHas('success');

        $permohonan = PermohonanLayanan::firstOrFail();
        $this->assertTrue(Notifikasi::where('user_id', $rt004->id)->where('judul', 'like', "%{$permohonan->nomor_tiket}%")->exists());
        $this->assertFalse(Notifikasi::where('user_id', $rt002->id)->exists());
        $this->assertFalse(Notifikasi::where('user_id', $petugas->id)->exists());

        // 2. Ketua RT 004/005 menyetujui -> Ketua RW 005 menerima notifikasi (RW 004 tidak)
        $this->actingAs($rt004)->put(route('rtrw.permohonan.rekomendasi', $permohonan->nomor_tiket), [
            'keputusan'     => 'setuju',
            'catatan_rt_rw' => 'Data warga RT 004 sesuai dan diteruskan ke RW.',
        ])->assertSessionHas('success');

        $this->assertTrue(Notifikasi::where('user_id', $rw005->id)->where('judul', 'like', "%{$permohonan->nomor_tiket}%")->exists());
        $this->assertFalse(Notifikasi::where('user_id', $rw004->id)->exists());
        $this->assertFalse(Notifikasi::where('user_id', $petugas->id)->exists());

        // 3. Ketua RW 005 mengesahkan -> Petugas menerima notifikasi bahwa berkas siap diperiksa
        $this->actingAs($rw005)->put(route('rtrw.permohonan.rekomendasi', $permohonan->nomor_tiket), [
            'keputusan'     => 'setuju',
            'catatan_rt_rw' => 'Pengantar RW 005 disahkan.',
        ])->assertSessionHas('success');

        $this->assertTrue(Notifikasi::where('user_id', $petugas->id)->where('judul', 'like', "%{$permohonan->nomor_tiket}%")->exists());
    }

    public function test_pengaduan_baru_mengirim_notifikasi_ke_petugas_dan_pengurus_wilayah_pelapor(): void
    {
        $warga   = $this->buatWarga('005', '004');
        $rt004   = $this->buatKetuaRt('005', '004');
        $rt002   = $this->buatKetuaRt('005', '002');
        $rw005   = $this->buatKetuaRw('005');
        $petugas = $this->buatUser('petugas');

        KategoriPengaduan::create([
            'kode_kategori'    => 'INFRASTRUKTUR',
            'nama_kategori'    => 'Infrastruktur',
            'slug'             => 'infrastruktur',
            'estimasi_tl_hari' => 3,
            'is_aktif'         => true,
        ]);

        $this->actingAs($warga)->post(route('warga.pengaduan.store'), [
            'judul_pengaduan' => 'Saluran air mampet di Gang Mawar',
            'kategori'        => 'Infrastruktur',
            'isi_laporan'     => 'Air menggenang setiap hujan deras karena saluran tertutup sampah.',
            'lokasi_kejadian' => 'Gang Mawar RT 004 RW 005',
            'latitude'        => '-6.175330',
            'longitude'       => '106.675441',
        ])->assertSessionHas('success');

        $this->assertTrue(Notifikasi::where('user_id', $petugas->id)->where('tipe', 'pengaduan')->exists());
        $this->assertTrue(Notifikasi::where('user_id', $rt004->id)->where('tipe', 'pengaduan')->exists());
        $this->assertTrue(Notifikasi::where('user_id', $rw005->id)->where('tipe', 'pengaduan')->exists());
        $this->assertFalse(Notifikasi::where('user_id', $rt002->id)->exists());
    }

    public function test_warga_boleh_membatalkan_permohonan_saat_diajukan_dan_ditolak_setelah_diverifikasi(): void
    {
        $warga     = $this->buatWarga('005', '004');
        $wargaLain = $this->buatWarga('005', '004');
        $rt004     = $this->buatKetuaRt('005', '004');

        $diajukan = $this->buatPermohonan($warga, ['status' => 'Diajukan']);

        // Warga lain tidak boleh membatalkan permohonan orang lain (404)
        $this->actingAs($wargaLain)->put(route('warga.permohonan.batal', $diajukan->nomor_tiket))
            ->assertNotFound();
        $this->assertSame('Diajukan', $diajukan->fresh()->status);

        // Pemilik boleh membatalkan saat status masih Diajukan
        $this->actingAs($warga)->put(route('warga.permohonan.batal', $diajukan->nomor_tiket))
            ->assertRedirect(route('warga.permohonan.index'))
            ->assertSessionHas('success');

        $this->assertSame('Dibatalkan', $diajukan->fresh()->status);
        $this->assertTrue(Notifikasi::where('user_id', $rt004->id)->where('judul', 'like', "%{$diajukan->nomor_tiket}%")->exists());

        // Tidak boleh dibatalkan jika sudah Diverifikasi petugas
        $diverifikasi = $this->buatPermohonan($warga, ['status' => 'Diverifikasi', 'rekomendasi_rt_rw' => 'Disetujui RT & RW']);
        $this->actingAs($warga)->put(route('warga.permohonan.batal', $diverifikasi->nomor_tiket))
            ->assertSessionHas('error');
        $this->assertSame('Diverifikasi', $diverifikasi->fresh()->status);
    }
}
