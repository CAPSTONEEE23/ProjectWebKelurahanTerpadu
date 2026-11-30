<?php

namespace Tests\Feature\Alur;

use App\Models\BeritaKelurahan;
use App\Models\PengaduanMasyarakat;
use App\Models\TindakLanjutPengaduan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

class PengaduanDanAdminTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private function kirimPengaduan($warga, array $ubah = [])
    {
        return $this->actingAs($warga)->post(route('warga.pengaduan.store'), array_merge([
            'judul_pengaduan' => 'Sampah menumpuk di ujung gang',
            'kategori'        => 'Kebersihan & Lingkungan',
            'isi_laporan'     => 'Sampah sudah menumpuk lebih dari seminggu dan mulai berbau.',
            'lokasi_kejadian' => 'Ujung Gang Melati RT 004 RW 005',
            'latitude'        => '-6.175330',
            'longitude'       => '106.675441',
        ], $ubah));
    }

    private function tindakLanjut($petugas, PengaduanMasyarakat $p, string $status)
    {
        return $this->actingAs($petugas)->post(route('petugas.pengaduan.tindak-lanjut', $p->nomor_pengaduan), [
            'status' => $status, 'tindakan' => 'Pengecekan lapangan', 'keterangan' => 'Petugas sudah memeriksa lokasi dan mencatat kondisinya.',
        ]);
    }

    // ---- Pengaduan ----------------------------------------------------------

    public function test_pengaduan_dibuat_warga_dan_diterima_petugas(): void
    {
        $warga = $this->buatWarga();
        $this->buatUser('petugas');

        $this->kirimPengaduan($warga)->assertSessionHasNoErrors();

        $p = PengaduanMasyarakat::firstOrFail();
        $this->assertSame('Diajukan', $p->status);
        $this->assertSame($warga->id, $p->user_id);
        $this->assertMatchesRegularExpression('/^PJ-ADU-\d{6}-\d{4}$/', $p->nomor_pengaduan);
        $this->assertSame(1, \App\Models\Notifikasi::where('user_id', $warga->id)->count());
    }

    public function test_alur_status_pengaduan_berurutan_dan_tidak_bisa_melompat(): void
    {
        $petugas = $this->buatUser('petugas');
        $this->kirimPengaduan($this->buatWarga());
        $p = PengaduanMasyarakat::firstOrFail();

        $this->tindakLanjut($petugas, $p, 'Selesai')->assertSessionHasErrors('status'); // melompat dari Diajukan
        $this->assertSame('Diajukan', $p->fresh()->status);

        foreach (['Diverifikasi', 'Ditindaklanjuti', 'Selesai'] as $status) {
            $this->tindakLanjut($petugas, $p, $status)->assertSessionHasNoErrors();
            $this->assertSame($status, $p->fresh()->status);
        }

        $this->assertSame(3, TindakLanjutPengaduan::where('pengaduan_masyarakat_id', $p->id)->count());
        $this->tindakLanjut($petugas, $p, 'Diverifikasi')->assertSessionHasErrors('status'); // sudah selesai
    }

    public function test_warga_lain_tidak_bisa_melihat_pengaduan_orang_lain(): void
    {
        $pemilik = $this->buatWarga();
        $this->kirimPengaduan($pemilik);
        $p = PengaduanMasyarakat::firstOrFail();

        $this->actingAs($this->buatWarga())->get(route('warga.pengaduan.show', $p->nomor_pengaduan))->assertNotFound();
        $this->actingAs($pemilik)->withoutVite()->get(route('warga.pengaduan.show', $p->nomor_pengaduan))->assertOk();
    }

    public function test_pengaduan_ditolak_bila_isian_tidak_lengkap_atau_koordinat_tidak_masuk_akal(): void
    {
        $warga = $this->buatWarga();

        $this->kirimPengaduan($warga, ['judul_pengaduan' => 'Singkat'])->assertSessionHasErrors('judul_pengaduan');
        $this->kirimPengaduan($warga, ['latitude' => '999'])->assertSessionHasErrors('latitude');
        $this->kirimPengaduan($warga, ['latitude' => '-6.1612', 'longitude' => '106.6307'])->assertSessionHasErrors('latitude');
        $this->assertSame(0, PengaduanMasyarakat::count());
    }

    // ---- Admin: berita dan layanan ------------------------------------------

    public function test_admin_menerbitkan_berita_dan_isinya_dibersihkan(): void
    {
        $this->actingAs($this->buatUser('admin'))->post(route('admin.berita.store'), [
            'judul' => 'Pengumuman Penting Warga', 'kategori' => 'Pengumuman', 'ringkasan' => 'Ringkasan singkat.',
            'konten' => '<p>Isi pengumuman.</p><script>alert(1)</script>', 'is_publikasi' => '1',
        ])->assertSessionHasNoErrors();

        $berita = BeritaKelurahan::firstOrFail();
        $this->assertSame('<p>Isi pengumuman.</p>', $berita->konten);
        $this->assertTrue($berita->is_publikasi);
        $this->assertNotNull($berita->published_at);
    }

    public function test_admin_dapat_menonaktifkan_layanan_dan_warga_tidak_lagi_melihatnya(): void
    {
        $admin = $this->buatUser('admin');
        $layanan = $this->buatLayanan();

        $this->actingAs($this->buatWarga())->withoutVite()->get(route('warga.permohonan.create'))->assertSee($layanan->nama_layanan);

        $this->actingAs($admin)->patch(route('admin.layanan.toggle', $layanan->id))->assertSessionHasNoErrors();
        $this->assertFalse($layanan->fresh()->is_aktif);

        $this->flushSession();
        $this->actingAs($this->buatWarga())->withoutVite()->get(route('warga.permohonan.create'))->assertDontSee($layanan->nama_layanan);
    }

    public function test_peran_non_admin_tidak_bisa_membuka_halaman_admin(): void
    {
        foreach (['warga', 'petugas', 'lurah', 'rt_rw'] as $peran) {
            $this->actingAs($this->buatUser($peran, ['rw' => '005']))->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($this->buatUser($peran, ['rw' => '005']))->get(route('admin.berita.create'))->assertForbidden();
        }
    }
}
