<?php

namespace Tests\Feature\Keamanan;

use App\Models\Penduduk;
use App\Models\User;
use App\Models\WilayahRt;
use App\Models\WilayahRw;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Identitas akun warga (nama dan RT/RW) harus sama dengan data kependudukan:
 * tidak bisa didaftarkan memakai NIK orang lain dan tidak bisa diubah sendiri lewat profil.
 */
class IdentitasWargaTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private const NIK = '3671031508980001';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.turnstile.secret_key' => null]);
        Notification::fake();
        $this->withoutVite();

        $this->peran('warga');
        $rw = WilayahRw::create(['nomor_rw' => '005', 'is_aktif' => true]);
        foreach (['002', '004'] as $rt) {
            WilayahRt::create(['wilayah_rw_id' => $rw->id, 'nomor_rt' => $rt, 'is_aktif' => true]);
        }

        Penduduk::create([
            'nik' => self::NIK, 'nama_lengkap' => 'Rizky Pratama', 'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Poris Jaya Raya No. 24', 'rt' => '004', 'rw' => '005',
            'status_domisili' => 'Tetap', 'is_aktif' => true,
        ]);
    }

    private function daftar(array $ubah = [])
    {
        return $this->post('/register', array_merge([
            'nik' => self::NIK, 'name' => 'Rizky Pratama', 'email' => 'rizky@contoh.test', 'no_hp' => '081234567890',
            'rw' => '005', 'rt' => '004', 'alamat' => 'Jl. Poris Jaya Raya No. 24',
            'password' => 'Sandi12345', 'password_confirmation' => 'Sandi12345',
        ], $ubah));
    }

    // ---- Pendaftaran ---------------------------------------------------------

    public function test_nik_orang_lain_dengan_nama_berbeda_ditolak(): void
    {
        $this->daftar(['name' => 'Orang Lain Sama Sekali'])->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('m_users', ['nik' => self::NIK]);
    }

    public function test_beda_huruf_besar_dan_spasi_tetap_diterima_dan_disimpan_sesuai_data_penduduk(): void
    {
        $this->daftar(['name' => '  rizky   PRATAMA '])->assertSessionHasNoErrors()->assertRedirect(route('login'));

        $this->assertSame('Rizky Pratama', User::where('nik', self::NIK)->value('name'));
    }

    public function test_rt_rw_tidak_cocok_ditolak_tanpa_membocorkan_rt_rw_yang_tercatat(): void
    {
        $this->daftar(['rt' => '002'])->assertSessionHasErrors('rw');

        $pesan = session('errors')->first('rw');
        $this->assertStringNotContainsString('004', $pesan);
        $this->assertDatabaseMissing('m_users', ['nik' => self::NIK]);
    }

    public function test_cek_nik_tidak_membuka_nama_maupun_wilayah(): void
    {
        $respons = $this->getJson('/register/cek-nik?nik=' . self::NIK)->assertOk()->assertJson(['valid' => true]);

        $this->assertArrayNotHasKey('data', $respons->json());
        $this->assertStringNotContainsString('004', $respons->json('message'));
        $this->assertStringNotContainsString('R****', $respons->getContent());
    }

    // ---- Profil warga --------------------------------------------------------

    public function test_warga_tidak_bisa_mengubah_nama_dan_rt_rw_sendiri(): void
    {
        $warga = $this->buatWarga('005', '004', ['nik' => self::NIK, 'name' => 'Rizky Pratama']);

        $this->actingAs($warga)->put(route('profile.update'), [
            'name' => 'Nama Diganti Bebas', 'email' => $warga->email, 'no_hp' => '089999999999',
            'alamat' => 'Alamat baru', 'rt' => '002', 'rw' => '005',
        ])->assertSessionHasNoErrors();

        $warga->refresh();
        $this->assertSame('Rizky Pratama', $warga->name);
        $this->assertSame('004', $warga->rt);
        $this->assertSame('005', $warga->rw);
        $this->assertSame('089999999999', $warga->no_hp);
        $this->assertSame('Alamat baru', $warga->alamat);
    }

    public function test_halaman_profil_warga_menampilkan_nama_dan_wilayah_sebagai_terkunci(): void
    {
        $warga = $this->buatWarga('005', '004', ['nik' => self::NIK, 'name' => 'Rizky Pratama']);

        $this->actingAs($warga)->get(route('profile'))->assertOk()
            ->assertDontSee('name="name"', false)->assertDontSee('name="rt"', false)->assertDontSee('name="rw"', false)
            ->assertSee('Rizky Pratama')->assertSee('loket kelurahan');
    }

    public function test_petugas_tetap_bisa_mengubah_namanya(): void
    {
        $petugas = $this->buatUser('petugas', ['name' => 'Nama Lama']);

        $this->actingAs($petugas)->put(route('profile.update'), ['name' => 'Nama Baru', 'email' => $petugas->email])
            ->assertSessionHasNoErrors();

        $this->assertSame('Nama Baru', $petugas->fresh()->name);
    }

    // ---- Perubahan oleh admin lewat Data Penduduk ---------------------------

    private function dataPenduduk(array $ubah = []): array
    {
        return array_merge([
            'nik' => self::NIK, 'nama_lengkap' => 'Rizky Pratama', 'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Poris Jaya Raya No. 24', 'rw' => '005', 'rt' => '004',
            'status_domisili' => 'Tetap', 'is_aktif' => '1',
        ], $ubah);
    }

    public function test_perubahan_nama_dan_rt_di_data_penduduk_ikut_memperbarui_akun(): void
    {
        $warga = $this->buatWarga('005', '004', ['nik' => self::NIK, 'name' => 'Rizky Pratama']);
        $penduduk = Penduduk::where('nik', self::NIK)->first();

        $this->actingAs($this->buatUser('admin'))
            ->put(route('admin.penduduk.update', $penduduk), $this->dataPenduduk(['nama_lengkap' => 'Rizky Pratama Putra', 'rt' => '2']))
            ->assertSessionHasNoErrors();

        $warga->refresh();
        $this->assertSame('Rizky Pratama Putra', $warga->name);
        $this->assertSame('002', $warga->rt);
        $this->assertSame('005', $warga->rw);
    }

    public function test_nik_penduduk_yang_sudah_punya_akun_tidak_bisa_diganti(): void
    {
        $this->buatWarga('005', '004', ['nik' => self::NIK, 'name' => 'Rizky Pratama']);
        $penduduk = Penduduk::where('nik', self::NIK)->first();

        $this->actingAs($this->buatUser('admin'))
            ->put(route('admin.penduduk.update', $penduduk), $this->dataPenduduk(['nik' => '3671031508980002']))
            ->assertSessionHasErrors('nik');

        $this->assertSame(self::NIK, $penduduk->fresh()->nik);
    }
}
