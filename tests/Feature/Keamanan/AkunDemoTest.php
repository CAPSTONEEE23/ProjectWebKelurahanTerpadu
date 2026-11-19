<?php

namespace Tests\Feature\Keamanan;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Akun demo berkata sandi bawaan tidak boleh ikut terbuat di produksi,
 * dan admin pertama dibuat lewat perintah dengan kata sandi yang kuat.
 */
class AkunDemoTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    public function test_seeder_pengguna_dilewati_di_produksi(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->artisan('db:seed', ['--class' => UserSeeder::class, '--force' => true])->assertSuccessful();

        $this->assertNull(User::where('email', 'admin@porisjaya.go.id')->first());
    }

    public function test_seeder_pengguna_berjalan_di_lingkungan_lokal(): void
    {
        foreach (['admin', 'petugas', 'warga', 'lurah', 'rt_rw'] as $i => $nama) {
            $this->peran($nama);
        }

        $this->artisan('db:seed', ['--class' => UserSeeder::class])->assertSuccessful();

        $this->assertNotNull(User::where('email', 'admin@porisjaya.go.id')->first());
    }

    public function test_perintah_buat_admin_membuat_akun_dengan_kata_sandi_kuat(): void
    {
        $this->artisan('pengguna:buat-admin', ['email' => 'admin.baru@kelurahan.test', '--nama' => 'Admin Baru', '--password' => 'SandiKuat2026'])
            ->assertSuccessful();

        $admin = User::where('email', 'admin.baru@kelurahan.test')->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->is_aktif);
        $this->assertTrue(Hash::check('SandiKuat2026', $admin->password));
    }

    public function test_perintah_buat_admin_menolak_kata_sandi_lemah_dan_email_ganda(): void
    {
        $this->artisan('pengguna:buat-admin', ['email' => 'lemah@kelurahan.test', '--password' => '12345678'])->assertFailed();
        $this->assertNull(User::where('email', 'lemah@kelurahan.test')->first());

        $ada = $this->buatUser('admin', ['email' => 'ada@kelurahan.test']);
        $this->artisan('pengguna:buat-admin', ['email' => $ada->email, '--password' => 'SandiKuat2026'])->assertFailed();
    }
}
