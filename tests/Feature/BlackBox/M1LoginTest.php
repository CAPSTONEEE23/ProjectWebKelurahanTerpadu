<?php

namespace Tests\Feature\BlackBox;

/** Sheet LOGIN — Login & Logout. */
class M1LoginTest extends BlackBoxTestCase
{
    private const GAGAL = 'Email atau kata sandi yang Anda masukkan belum sesuai. Silakan periksa kembali.';

    public function test_tc_log_01(): void
    {
        $this->get('/login')->assertOk()->assertSee('name="email"', false)->assertSee('name="password"', false);
        $this->masuk('admin@porisjaya.go.id')->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin());
    }

    public function test_tc_log_02(): void
    {
        foreach ([
            'petugas@porisjaya.go.id' => 'petugas.dashboard',
            'warga@porisjaya.go.id'   => 'warga.dashboard',
            'lurah@porisjaya.go.id'   => 'lurah.dashboard',
            'rt@porisjaya.go.id'      => 'rtrw.dashboard',
        ] as $email => $dashboard) {
            $this->masuk($email)->assertRedirect(route($dashboard));
            $this->get(route($dashboard))->assertOk();
            $this->post('/logout');
        }
    }

    public function test_tc_log_03(): void
    {
        $html = $this->get('/login')->getContent();
        // Peramban menahan kiriman karena kedua kolom bertanda required.
        $this->assertMatchesRegularExpression('/<input[^>]*name="email"[^>]*required|<input[^>]*required[^>]*name="email"/s', $html);
        $this->assertMatchesRegularExpression('/<input[^>]*name="password"[^>]*required|<input[^>]*required[^>]*name="password"/s', $html);
        // Bila tetap terkirim (mis. atribut dihapus), server juga menolak.
        $this->post('/login', ['email' => '', 'password' => ''])->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_tc_log_04(): void
    {
        $this->masuk('takada@contoh.com', 'apapun123')->assertSessionHasErrors(['email' => self::GAGAL]);
        $this->assertGuest();
    }

    public function test_tc_log_05(): void
    {
        $this->masuk('warga@porisjaya.go.id', 'salahsekali99')->assertSessionHasErrors(['email' => self::GAGAL]);
        $this->assertGuest();
    }

    public function test_tc_log_06(): void
    {
        $this->warga2()->update(['is_aktif' => false]);

        $this->masuk('warga2@porisjaya.go.id')
            ->assertSessionHasErrors(['email' => 'Akun Anda saat ini tidak aktif. Silakan hubungi petugas loket pelayanan Kelurahan Poris Jaya.']);
        $this->assertGuest();
    }

    public function test_tc_log_07(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->masuk('warga@porisjaya.go.id', "salah{$i}xx")->assertSessionHasErrors(['email' => self::GAGAL]);
        }

        $this->masuk('warga@porisjaya.go.id', 'salah6xx')
            ->assertSessionHasErrors(['email' => 'Terlalu banyak percobaan. Demi keamanan, silakan coba lagi dalam 1 menit.']);
    }

    public function test_tc_log_08(): void
    {
        $this->masuk('warga@porisjaya.go.id');

        $this->post('/logout')->assertRedirect(route('home'))->assertSessionHas('success', 'Anda telah keluar dari akun layanan.');
        $this->assertGuest();
        $this->get(route('warga.dashboard'))->assertRedirect(route('login'));
    }
}
