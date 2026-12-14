<?php

namespace Tests\Feature\Portal;

use App\Models\PengaturanKelurahan;
use App\Support\WilayahPorisJaya;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Informasi resmi di portal: kode wilayah Kemendagri yang benar, tanpa nomor kontak karangan,
 * dan daftar pengajuan dashboard warga yang terbaca utuh di layar ponsel.
 */
class InformasiResmiKelurahanTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private const DATA_CONTOH_LAMA = ['36.71.04.1005', '(021) 5579-2810', '0812-9876-5432', '(021) 552-3211', 'Jl. Poris Jaya Raya No. 1'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    // ---- Butir 6: kode wilayah --------------------------------------------------

    public function test_kode_wilayah_poris_jaya_sesuai_kemendagri_di_footer_dan_profil(): void
    {
        $this->assertSame('36.71.03.1007', WilayahPorisJaya::KODE_WILAYAH);

        foreach (['/', '/profil'] as $url) {
            $this->get($url)->assertOk()->assertSee('36.71.03.1007')->assertDontSee('36.71.04.1005');
        }
    }

    public function test_awal_kode_wilayah_sama_dengan_kode_kecamatan_pada_nik(): void
    {
        $this->assertStringStartsWith(
            \App\Rules\NikPorisJaya::KODE_WILAYAH_BATUCEPER,
            str_replace('.', '', WilayahPorisJaya::KODE_WILAYAH)
        );
    }

    // ---- Butir 12: kontak resmi -------------------------------------------------

    public function test_pengaturan_baru_memakai_alamat_dan_telepon_kop_surat_tanpa_kontak_karangan(): void
    {
        $p = PengaturanKelurahan::getAktif();

        $this->assertSame(PengaturanKelurahan::ALAMAT_KANTOR, $p->alamat_kantor);
        $this->assertStringContainsString('KH. Maulana Hasanudin', $p->alamat_kantor);
        $this->assertSame('(021) 5574-6447', $p->no_telepon);
        $this->assertNull($p->no_whatsapp);
        $this->assertSame(PengaturanKelurahan::EMAIL_RESMI, $p->email_resmi);
    }

    public function test_telepon_kantor_tampil_di_kontak_footer_dan_kop_surat(): void
    {
        $this->get('/kontak')->assertOk()
            ->assertSee('(021) 5574-6447')
            ->assertSee('tel:02155746447', false)
            ->assertSee(PengaturanKelurahan::EMAIL_RESMI)
            ->assertSee('Kantor%20Kelurahan%20Poris%20Jaya', false);
        $this->get('/')->assertOk()->assertSee('(021) 5574-6447')->assertSee(PengaturanKelurahan::EMAIL_RESMI);

        $warga = $this->buatWarga();
        $permohonan = $this->buatPermohonan($warga);
        $this->actingAs($warga)->get(route('warga.permohonan.tanda-terima', $permohonan->nomor_tiket))->assertOk()
            ->assertSee('KH. Maulana Hasanudin')->assertSee('Telepon: (021) 5574-6447');
    }

    public function test_portal_tidak_menampilkan_data_contoh_lama(): void
    {
        foreach (['/', '/kontak', '/profil', '/ppid'] as $url) {
            $respons = $this->get($url)->assertOk();
            foreach (self::DATA_CONTOH_LAMA as $contoh) {
                $respons->assertDontSee($contoh, false);
            }
        }
    }

    public function test_kontak_kosong_disembunyikan_dan_diganti_arahan_ke_loket(): void
    {
        PengaturanKelurahan::getAktif()->update(['no_telepon' => null, 'no_whatsapp' => null, 'email_resmi' => null]);

        $this->get('/kontak')->assertOk()
            ->assertSee('Maulana Hasanudin')
            ->assertDontSee('5574-6447')
            ->assertSee('datang langsung ke loket')
            ->assertDontSee('wa.me/', false)
            ->assertDontSee('mailto:', false)
            ->assertSee((string) WilayahPorisJaya::KANTOR_LAT, false);
    }

    public function test_kontak_yang_diisi_admin_langsung_tampil(): void
    {
        PengaturanKelurahan::getAktif()->update([
            'no_telepon' => '(021) 1234-5678', 'no_whatsapp' => '0811-2222-3333', 'email_resmi' => 'loket@contoh.go.id',
        ]);

        $this->get('/kontak')->assertOk()
            ->assertSee('(021) 1234-5678')->assertSee('wa.me/6281122223333', false)->assertSee('mailto:loket@contoh.go.id', false)
            ->assertDontSee('datang langsung ke loket');
    }

    public function test_nomor_darurat_terverifikasi_tampil_di_footer(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Tangerang Siaga')->assertSee('tel:112', false)
            ->assertSee('tel:110', false)->assertSee('tel:113', false)
            ->assertSee('tel:119', false)->assertSee('(021) 5582-144');
    }

    public function test_kop_surat_tidak_memuat_telepon_dan_email_kosong(): void
    {
        PengaturanKelurahan::getAktif()->update(['no_telepon' => null, 'email_resmi' => null]);
        $warga = $this->buatWarga();
        $permohonan = $this->buatPermohonan($warga);

        $this->actingAs($warga)->get(route('warga.permohonan.tanda-terima', $permohonan->nomor_tiket))->assertOk()
            ->assertSee('Maulana Hasanudin')
            ->assertDontSee('Telepon:')
            ->assertDontSee('Email:');
    }

    // ---- Butir 11: dashboard warga di ponsel -----------------------------------

    public function test_dashboard_warga_punya_tampilan_kartu_untuk_ponsel(): void
    {
        $warga = $this->buatWarga();
        $permohonan = $this->buatPermohonan($warga, ['status' => 'Menunggu Persetujuan Lurah', 'rekomendasi_rt_rw' => 'Disetujui RT & RW']);

        $html = $this->actingAs($warga)->get(route('warga.dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('id="kartu-permohonan"', $html);
        $this->assertMatchesRegularExpression('/id="kartu-permohonan"[\s\S]*' . preg_quote($permohonan->nomor_tiket, '/') . '[\s\S]*Menunggu Persetujuan/', $html);
        $this->assertStringContainsString('hidden sm:block overflow-x-auto', $html);
    }
}
