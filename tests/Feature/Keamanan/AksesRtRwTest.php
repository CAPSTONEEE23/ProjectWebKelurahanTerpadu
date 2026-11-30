<?php

namespace Tests\Feature\Keamanan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Pengurus RT/RW hanya boleh menangani permohonan warga di wilayahnya,
 * dan keputusan harus mengikuti urutan RT -> RW.
 */
class AksesRtRwTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private function keputusan(string $nilai = 'setuju'): array
    {
        return ['keputusan' => $nilai, 'catatan_rt_rw' => 'Sudah diperiksa pengurus.'];
    }

    // ---- Cakupan wilayah ----------------------------------------------------

    public function test_ketua_rt_boleh_melihat_permohonan_warga_rt_sendiri(): void
    {
        $rt = $this->buatKetuaRt('005', '004');
        $p = $this->buatPermohonan($this->buatWarga('005', '004'));

        $this->actingAs($rt)->get(route('rtrw.permohonan.show', $p->nomor_tiket))->assertOk();
    }

    public function test_ketua_rt_tidak_boleh_melihat_permohonan_rt_lain(): void
    {
        $rt = $this->buatKetuaRt('005', '004');
        $p = $this->buatPermohonan($this->buatWarga('005', '002'));

        $this->actingAs($rt)->get(route('rtrw.permohonan.show', $p->nomor_tiket))->assertNotFound();
    }

    public function test_pengurus_tidak_boleh_melihat_permohonan_rw_lain(): void
    {
        $rw = $this->buatKetuaRw('005');
        $p = $this->buatPermohonan($this->buatWarga('007', '001'));

        $this->actingAs($rw)->get(route('rtrw.permohonan.show', $p->nomor_tiket))->assertNotFound();
    }

    public function test_format_nomor_wilayah_berbeda_tetap_dianggap_sama(): void
    {
        // Pengurus tersimpan "005"/"004", warga tersimpan "5"/"4".
        $rt = $this->buatKetuaRt('005', '004');
        $p = $this->buatPermohonan($this->buatWarga('5', '4'));

        $this->actingAs($rt)->get(route('rtrw.permohonan.show', $p->nomor_tiket))->assertOk();
    }

    public function test_pengurus_tidak_boleh_memutuskan_permohonan_di_luar_wilayah(): void
    {
        $rt = $this->buatKetuaRt('005', '004');
        $p = $this->buatPermohonan($this->buatWarga('005', '002'));

        $this->actingAs($rt)
            ->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), $this->keputusan())
            ->assertNotFound();

        $this->assertSame('Menunggu Verifikasi RT', $p->fresh()->rekomendasi_rt_rw);
    }

    public function test_akun_pengurus_tanpa_wilayah_ditolak_bukan_diarahkan_ke_rw_005(): void
    {
        $tanpaRw = $this->buatUser('rt_rw', ['rw' => null, 'rt' => null]);
        $p = $this->buatPermohonan($this->buatWarga('005', '004'));

        $this->actingAs($tanpaRw)->get(route('rtrw.dashboard'))->assertForbidden();
        $this->actingAs($tanpaRw)->get(route('rtrw.permohonan.show', $p->nomor_tiket))->assertForbidden();
    }

    // ---- Urutan dan tahap keputusan ----------------------------------------

    public function test_alur_normal_rt_menyetujui_lalu_rw_mengesahkan(): void
    {
        $rt = $this->buatKetuaRt('005', '004');
        $rw = $this->buatKetuaRw('005');
        $p = $this->buatPermohonan($this->buatWarga('005', '004'));

        $this->actingAs($rt)->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), $this->keputusan())
            ->assertSessionHas('success');
        $this->assertSame('Menunggu Verifikasi RW', $p->fresh()->rekomendasi_rt_rw);

        $this->actingAs($rw)->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), $this->keputusan())
            ->assertSessionHas('success');
        $this->assertSame('Disetujui RT & RW', $p->fresh()->rekomendasi_rt_rw);
    }

    public function test_ketua_rw_tidak_boleh_mengesahkan_sebelum_rt(): void
    {
        $rw = $this->buatKetuaRw('005');
        $p = $this->buatPermohonan($this->buatWarga('005', '004'), ['rekomendasi_rt_rw' => 'Menunggu Verifikasi RT']);

        $this->actingAs($rw)->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), $this->keputusan())
            ->assertSessionHas('error');

        $this->assertSame('Menunggu Verifikasi RT', $p->fresh()->rekomendasi_rt_rw);
    }

    public function test_ketua_rt_tidak_boleh_memutuskan_ulang_yang_sudah_naik_ke_rw(): void
    {
        $rt = $this->buatKetuaRt('005', '004');
        $p = $this->buatPermohonan($this->buatWarga('005', '004'), ['rekomendasi_rt_rw' => 'Menunggu Verifikasi RW']);

        $this->actingAs($rt)->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), $this->keputusan('tolak'))
            ->assertSessionHas('error');

        $this->assertSame('Menunggu Verifikasi RW', $p->fresh()->rekomendasi_rt_rw);
        $this->assertSame('Diajukan', $p->fresh()->status);
    }

    public function test_penolakan_tidak_boleh_menimpa_permohonan_yang_sudah_selesai(): void
    {
        $rt = $this->buatKetuaRt('005', '004');
        $p = $this->buatPermohonan($this->buatWarga('005', '004'), ['status' => 'Selesai']);

        $this->actingAs($rt)->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), $this->keputusan('tolak'))
            ->assertSessionHas('error');

        $this->assertSame('Selesai', $p->fresh()->status);
    }

    public function test_layanan_tanpa_pengantar_tidak_bisa_diputuskan_rt_rw(): void
    {
        $rt = $this->buatKetuaRt('005', '004');
        $layanan = $this->buatLayanan(['perlu_pengantar_rt_rw' => false]);
        $p = $this->buatPermohonan($this->buatWarga('005', '004'), ['rekomendasi_rt_rw' => 'Tidak Diperlukan'], $layanan);

        $this->actingAs($rt)->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), $this->keputusan())
            ->assertSessionHas('error');

        $this->assertSame('Tidak Diperlukan', $p->fresh()->rekomendasi_rt_rw);
    }

    // ---- Tanda terima -------------------------------------------------------

    public function test_pengurus_di_luar_wilayah_tidak_boleh_membuka_tanda_terima(): void
    {
        $rt = $this->buatKetuaRt('005', '004');
        $p = $this->buatPermohonan($this->buatWarga('007', '001'));

        $this->actingAs($rt)->get(route('surat.tanda-terima', $p->nomor_tiket))->assertForbidden();
    }

    public function test_pengurus_di_wilayahnya_boleh_membuka_tanda_terima(): void
    {
        $rt = $this->buatKetuaRt('005', '004');
        $p = $this->buatPermohonan($this->buatWarga('005', '004'));

        $this->actingAs($rt)->get(route('surat.tanda-terima', $p->nomor_tiket))->assertOk();
    }

    public function test_warga_lain_tidak_boleh_membuka_tanda_terima_orang_lain(): void
    {
        $pemilik = $this->buatWarga('005', '004');
        $p = $this->buatPermohonan($pemilik);

        $this->actingAs($this->buatWarga('005', '004'))->get(route('surat.tanda-terima', $p->nomor_tiket))->assertForbidden();
        $this->actingAs($pemilik)->get(route('surat.tanda-terima', $p->nomor_tiket))->assertOk();
    }
}
