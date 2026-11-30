<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_halaman_publik_utama_dapat_dibuka(): void
    {
        foreach (['login', 'register', 'layanan.index', 'berita', 'pengumuman', 'kontak', 'tracking', 'verifikasi.surat'] as $nama) {
            $this->get(route($nama))->assertOk();
        }
    }

    public function test_halaman_dashboard_mewajibkan_login(): void
    {
        foreach (['warga.dashboard', 'petugas.dashboard', 'rtrw.dashboard', 'lurah.dashboard', 'admin.dashboard'] as $nama) {
            $this->get(route($nama))->assertRedirect(route('login'));
        }
    }
}
