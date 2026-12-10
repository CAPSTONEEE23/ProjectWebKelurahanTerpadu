<?php

namespace Tests\Feature\Alur;

use App\Models\Penduduk;
use App\Models\User;
use App\Models\WilayahRt;
use App\Models\WilayahRw;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

class RegistrasiWargaTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.turnstile.secret_key' => null, 'services.turnstile.site_key' => null]);
        $this->peran('warga');
        Penduduk::create([
            'nik' => '3671034101010001',
            'nama_lengkap' => 'Siti Aminah',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Mawar No. 3, Poris Jaya',
            'rt' => '004',
            'rw' => '005',
            'status_domisili' => 'Tetap',
            'is_aktif' => true,
        ]);
    }

    private function data(array $ubah = []): array
    {
        return array_merge([
            'nik' => '3671034101010001', 'name' => 'Siti Aminah', 'email' => 'siti@uji.test',
            'no_hp' => '081234567890', 'alamat' => 'Jl. Mawar No. 3, Poris Jaya',
            'rw' => '5', 'rt' => '4', 'password' => 'RahasiaKu2026', 'password_confirmation' => 'RahasiaKu2026',
        ], $ubah);
    }

    private function wilayah(): void
    {
        $rw = WilayahRw::create(['nomor_rw' => '005', 'is_aktif' => true]);
        WilayahRt::create(['wilayah_rw_id' => $rw->id, 'nomor_rt' => '004', 'is_aktif' => true]);
        WilayahRt::create(['wilayah_rw_id' => $rw->id, 'nomor_rt' => '009', 'is_aktif' => false]);
    }

    public function test_pendaftaran_dengan_wilayah_terdaftar_tersimpan_seragam_dan_terhubung(): void
    {
        $this->wilayah();

        $this->post(route('register'), $this->data())->assertSessionHasNoErrors()->assertRedirect(route('login'));

        $user = User::where('email', 'siti@uji.test')->firstOrFail();
        $this->assertSame('005', $user->rw);
        $this->assertSame('004', $user->rt);
        $this->assertNotNull($user->wilayah_rw_id);
        $this->assertNotNull($user->wilayah_rt_id);
        $this->assertTrue($user->isWarga());
    }

    public function test_rw_atau_rt_yang_tidak_terdaftar_ditolak(): void
    {
        $this->wilayah();

        $this->post(route('register'), $this->data(['rw' => '099']))->assertSessionHasErrors('rw');
        $this->post(route('register'), $this->data(['rt' => '077']))->assertSessionHasErrors('rt');
        $this->post(route('register'), $this->data(['rt' => '009']))->assertSessionHasErrors('rt'); // RT nonaktif

        $this->assertSame(0, User::where('email', 'siti@uji.test')->count());
    }

    public function test_tanpa_data_master_wilayah_nomor_tetap_diterima_dan_dibakukan(): void
    {
        $this->post(route('register'), $this->data())->assertSessionHasNoErrors();

        $user = User::where('email', 'siti@uji.test')->firstOrFail();
        $this->assertSame('005', $user->rw);
        $this->assertSame('004', $user->rt);
    }

    public function test_kata_sandi_harus_mengandung_huruf_dan_angka(): void
    {
        $this->post(route('register'), $this->data(['password' => 'hanyahuruf', 'password_confirmation' => 'hanyahuruf']))
            ->assertSessionHasErrors('password');
    }
}
