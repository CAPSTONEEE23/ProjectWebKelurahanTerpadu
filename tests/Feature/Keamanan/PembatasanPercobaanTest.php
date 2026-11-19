<?php

namespace Tests\Feature\Keamanan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Login, pendaftaran, dan pencarian publik dibatasi agar tidak bisa ditebak/dibombardir.
 */
class PembatasanPercobaanTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    protected function setUp(): void
    {
        parent::setUp();
        // Tes tidak boleh bergantung pada kunci Turnstile di file .env lokal.
        config(['services.turnstile.secret_key' => null, 'services.turnstile.site_key' => null]);
    }

    public function test_login_salah_berulang_diblokir_sementara_dengan_pesan_ramah(): void
    {
        $user = $this->buatWarga();

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('login'), ['email' => $user->email, 'password' => 'salah'])
                ->assertSessionHasErrors('email');
        }

        $respons = $this->post(route('login'), ['email' => $user->email, 'password' => 'salah']);
        $respons->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
    }

    public function test_setelah_diblokir_kata_sandi_benar_pun_tidak_diterima(): void
    {
        $user = $this->buatWarga();

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('login'), ['email' => $user->email, 'password' => 'salah']);
        }

        $this->post(route('login'), ['email' => $user->email, 'password' => 'KataSandiUji123']);
        $this->assertGuest();
    }

    public function test_pemblokiran_satu_email_tidak_menghalangi_email_lain(): void
    {
        $a = $this->buatWarga();
        $b = $this->buatWarga();

        for ($i = 1; $i <= 6; $i++) {
            $this->post(route('login'), ['email' => $a->email, 'password' => 'salah']);
        }

        $this->post(route('login'), ['email' => $b->email, 'password' => 'KataSandiUji123']);
        $this->assertAuthenticatedAs($b);
    }

    public function test_login_normal_tetap_berhasil(): void
    {
        $user = $this->buatWarga();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'KataSandiUji123'])
            ->assertRedirect(route('warga.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_pendaftaran_dibatasi_per_alamat_ip(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('register'), ['name' => 'X']); // gagal validasi, tetap dihitung
        }

        $this->post(route('register'), ['name' => 'X'])->assertSessionHasErrors();
        $this->assertStringContainsString('Terlalu banyak percobaan', collect(session('errors')->all())->implode(' '));
    }

    public function test_pencarian_publik_dibatasi_agar_nomor_tiket_tidak_bisa_diurutkan(): void
    {
        for ($i = 1; $i <= 30; $i++) {
            $this->get(route('tracking', ['nomor_tiket' => "PJ-SRV-202611-{$i}"]))->assertOk();
        }

        $this->get(route('tracking', ['nomor_tiket' => 'PJ-SRV-202611-31']))->assertStatus(429);
        $this->get(route('verifikasi.surat', ['kode' => 'ABC']))->assertStatus(429);
    }
}
