<?php

namespace Tests\Feature\Keamanan;

use App\Models\AuditLog;
use App\Models\Notifikasi;
use App\Models\User;
use App\Notifications\ResetKataSandi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Pemulihan kata sandi lewat tautan email: respons seragam, tautan sekali pakai,
 * akun nonaktif tidak dipulihkan, dan semua tercatat.
 */
class PemulihanKataSandiTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.turnstile.secret_key' => null, 'services.turnstile.site_key' => null]);
        $this->withoutVite();
    }

    private function minta(string $email)
    {
        return $this->post(route('password.email'), ['email' => $email]);
    }

    private function tautan(User $user): string
    {
        return Password::broker()->createToken($user);
    }

    // ---- Halaman -------------------------------------------------------------

    public function test_halaman_pemulihan_dapat_dibuka_tamu_dan_mengarahkan_pengguna_yang_sudah_masuk(): void
    {
        $this->get(route('password.request'))->assertOk()->assertSee('Lupa Kata Sandi')->assertSee('Cara Atur Ulang Kata Sandi')->assertSee('Kirim Tautan ke Email')->assertDontSee('Tidak bisa mengakses email Anda?');
        $this->get(route('password.sent'))->assertOk()->assertSee('Periksa Email Anda');
        $this->get(route('password.reset', ['token' => 'abc', 'email' => 'a@b.test']))->assertOk()->assertSee('Buat Kata Sandi Baru');

        $this->actingAs($this->buatWarga())->get(route('password.request'))->assertRedirect();
    }

    public function test_login_menautkan_ke_halaman_pemulihan(): void
    {
        $this->get(route('login'))->assertOk()->assertSee(route('password.request'), false)->assertSee('Lupa kata sandi?');
    }

    // ---- Permintaan tautan ---------------------------------------------------

    public function test_tautan_dikirim_untuk_email_terdaftar_dan_tercatat(): void
    {
        Notification::fake();
        $warga = $this->buatWarga(atribut: ['email' => 'siti@uji.test']);

        $this->minta('  SITI@uji.test ')->assertRedirect(route('password.sent'));

        Notification::assertSentTo($warga, ResetKataSandi::class);
        $this->assertTrue(AuditLog::where('aktivitas', 'Permintaan Pemulihan Kata Sandi')->where('user_id', $warga->id)->exists());
    }

    public function test_respons_sama_untuk_email_tidak_terdaftar_dan_tidak_ada_yang_dikirim(): void
    {
        Notification::fake();
        $this->buatWarga(atribut: ['email' => 'ada@uji.test']);

        $ada = $this->minta('ada@uji.test');
        $tidakAda = $this->minta('tidak-ada@uji.test');

        $ada->assertRedirect(route('password.sent'));
        $tidakAda->assertRedirect(route('password.sent'));
        Notification::assertSentTimes(ResetKataSandi::class, 1);
    }

    public function test_akun_nonaktif_tidak_menerima_tautan(): void
    {
        Notification::fake();
        $this->buatWarga(atribut: ['email' => 'mati@uji.test', 'is_aktif' => false]);

        $this->minta('mati@uji.test')->assertRedirect(route('password.sent'));

        Notification::assertNothingSent();
    }

    public function test_email_wajib_dan_berformat_benar(): void
    {
        $this->minta('')->assertSessionHasErrors('email');
        $this->minta('bukan-email')->assertSessionHasErrors('email');
    }

    public function test_halaman_terkirim_menampilkan_email_tersamarkan(): void
    {
        $this->buatWarga(atribut: ['email' => 'siti@uji.test']);

        $this->followingRedirects()->minta('siti@uji.test')->assertOk()->assertSee('s***@uji.test')->assertDontSee('siti@uji.test');
    }

    public function test_isi_email_berbahasa_indonesia_dengan_tautan_yang_benar(): void
    {
        $warga = $this->buatWarga(atribut: ['email' => 'siti@uji.test']);

        $surat = (new ResetKataSandi('token-uji'))->toMail($warga);

        $this->assertSame('Pemulihan Kata Sandi — Kelurahan Poris Jaya', $surat->subject);
        $this->assertSame('Atur Ulang Kata Sandi', $surat->actionText);
        $this->assertStringContainsString('/atur-ulang-sandi/token-uji', $surat->actionUrl);
        $this->assertStringContainsString('siti%40uji.test', $surat->actionUrl);
    }

    // ---- Pengaturan kata sandi baru -----------------------------------------

    public function test_kata_sandi_berhasil_diatur_ulang_dengan_tautan_valid(): void
    {
        $warga = $this->buatWarga();
        $token = $this->tautan($warga);

        $this->post(route('password.update'), [
            'token' => $token, 'email' => $warga->email, 'password' => 'SandiBaru2026', 'password_confirmation' => 'SandiBaru2026',
        ])->assertRedirect(route('login'))->assertSessionHas('success');

        $this->assertTrue(Hash::check('SandiBaru2026', $warga->fresh()->password));
        $this->assertTrue(AuditLog::where('aktivitas', 'Pemulihan Kata Sandi Berhasil')->where('user_id', $warga->id)->exists());
        $this->assertSame(1, Notifikasi::where('user_id', $warga->id)->where('judul', 'Kata sandi akun Anda diubah')->count());

        // Setelah itu dapat masuk dengan kata sandi baru.
        $this->post(route('login'), ['email' => $warga->email, 'password' => 'SandiBaru2026'])->assertRedirect(route('warga.dashboard'));
    }

    public function test_tautan_hanya_dapat_dipakai_sekali(): void
    {
        $warga = $this->buatWarga();
        $token = $this->tautan($warga);
        $data = ['token' => $token, 'email' => $warga->email, 'password' => 'SandiBaru2026', 'password_confirmation' => 'SandiBaru2026'];

        $this->post(route('password.update'), $data)->assertRedirect(route('login'));
        $this->post(route('password.update'), array_merge($data, ['password' => 'LainLagi2026', 'password_confirmation' => 'LainLagi2026']))
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('SandiBaru2026', $warga->fresh()->password));
    }

    public function test_token_salah_atau_kedaluwarsa_ditolak_tanpa_mengubah_kata_sandi(): void
    {
        $warga = $this->buatWarga();
        $this->tautan($warga);

        $this->post(route('password.update'), [
            'token' => 'token-asal-asalan', 'email' => $warga->email, 'password' => 'SandiBaru2026', 'password_confirmation' => 'SandiBaru2026',
        ])->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('KataSandiUji123', $warga->fresh()->password));

        $this->travel(2)->hours(); // melewati batas 60 menit
        $tokenLama = $this->tautan($warga);
        $this->travel(2)->hours();
        $this->post(route('password.update'), [
            'token' => $tokenLama, 'email' => $warga->email, 'password' => 'SandiBaru2026', 'password_confirmation' => 'SandiBaru2026',
        ])->assertSessionHasErrors('email');
    }

    public function test_kata_sandi_lemah_atau_tidak_sama_ditolak(): void
    {
        $warga = $this->buatWarga();
        $token = $this->tautan($warga);

        $this->post(route('password.update'), ['token' => $token, 'email' => $warga->email, 'password' => '12345678', 'password_confirmation' => '12345678'])
            ->assertSessionHasErrors('password');
        $this->post(route('password.update'), ['token' => $token, 'email' => $warga->email, 'password' => 'SandiBaru2026', 'password_confirmation' => 'Berbeda2026'])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('KataSandiUji123', $warga->fresh()->password));
    }

    public function test_akun_yang_dinonaktifkan_setelah_tautan_dikirim_tidak_bisa_dipulihkan(): void
    {
        $warga = $this->buatWarga();
        $token = $this->tautan($warga);
        $warga->update(['is_aktif' => false]);

        $this->post(route('password.update'), [
            'token' => $token, 'email' => $warga->email, 'password' => 'SandiBaru2026', 'password_confirmation' => 'SandiBaru2026',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('KataSandiUji123', $warga->fresh()->password));
    }

    // ---- Pembatasan ----------------------------------------------------------

    public function test_permintaan_tautan_dibatasi_per_email_dengan_pesan_ramah(): void
    {
        Notification::fake();
        $warga = $this->buatWarga(atribut: ['email' => 'siti@uji.test']);

        for ($i = 1; $i <= 3; $i++) {
            $this->minta('siti@uji.test')->assertRedirect(route('password.sent'));
        }

        $this->minta('siti@uji.test')->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
    }
}
