<?php

namespace Tests\Feature\Keamanan;

use App\Models\AuditLog;
use App\Models\Penduduk;
use App\Models\User;
use App\Models\WilayahRt;
use App\Models\WilayahRw;
use App\Notifications\VerifikasiEmailWarga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

class VerifikasiEmailTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('services.turnstile.secret_key', null);
    }

    private function buatWilayahAktif(string $rw = '001', string $rt = '001'): array
    {
        $wilayahRw = WilayahRw::create([
            'nomor_rw' => $rw,
            'nama_ketua_rw' => 'Ketua RW ' . $rw,
            'is_aktif' => true,
        ]);

        $wilayahRt = WilayahRt::create([
            'wilayah_rw_id' => $wilayahRw->id,
            'nomor_rt' => $rt,
            'nama_ketua_rt' => 'Ketua RT ' . $rt,
            'is_aktif' => true,
        ]);

        return [$wilayahRw, $wilayahRt];
    }

    public function test_pendaftaran_warga_mengirim_email_verifikasi_dan_akun_belum_terverifikasi(): void
    {
        Notification::fake();
        $this->peran('warga');
        $this->buatWilayahAktif('002', '003');
        Penduduk::create([
            'nik' => '3671035205960001',
            'nama_lengkap' => 'Siti Aminah',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Poris Indah No. 12',
            'rt' => '003',
            'rw' => '002',
            'status_domisili' => 'Tetap',
            'is_aktif' => true,
        ]);

        $response = $this->post(route('register'), [
            'name' => 'Siti Aminah',
            'nik' => '3671035205960001',
            'email' => 'siti.aminah@contoh.test',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Poris Indah No. 12',
            'rt' => '003',
            'rw' => '002',
            'password' => 'SandiAman123',
            'password_confirmation' => 'SandiAman123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('registered_email', 'siti.aminah@contoh.test');

        $user = User::where('email', 'siti.aminah@contoh.test')->firstOrFail();
        $this->assertFalse($user->hasVerifiedEmail());

        Notification::assertSentTo($user, VerifikasiEmailWarga::class, function (VerifikasiEmailWarga $notif) use ($user) {
            $mail = $notif->toMail($user);
            $html = (string) $mail->render();

            $this->assertStringContainsString('Verifikasi Alamat Email', $mail->subject);
            $this->assertStringContainsString('Siti Aminah', $html);
            $this->assertStringContainsString('Verifikasi Email Saya', $html);
            $this->assertStringContainsString('Kelurahan Poris Jaya', $html);
            $this->assertStringContainsString('/verifikasi-email/' . $user->id . '/', $mail->actionUrl);

            return true;
        });
    }

    public function test_akun_belum_terverifikasi_dialihkan_ke_halaman_pemberitahuan_saat_login_dan_akses_dashboard(): void
    {
        $warga = $this->buatUser('warga', [
            'email' => 'belum.verif@contoh.test',
            'email_verified_at' => null,
        ]);

        $this->post(route('login'), [
            'email' => 'belum.verif@contoh.test',
            'password' => 'KataSandiUji123',
        ])->assertRedirect(route('verification.notice'));

        $this->assertAuthenticatedAs($warga);

        $this->get(route('warga.dashboard'))
            ->assertRedirect(route('verification.notice'));

        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Verifikasi Alamat Email')
            ->assertSee('Kirim Ulang Email Verifikasi');
    }

    public function test_tautan_verifikasi_resmi_mengaktifkan_akun_saat_sudah_login(): void
    {
        $warga = $this->buatUser('warga', [
            'email' => 'verif.login@contoh.test',
            'email_verified_at' => null,
        ]);

        $signedUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $warga->id, 'hash' => sha1($warga->getEmailForVerification())]
        );

        $this->actingAs($warga)
            ->get($signedUrl)
            ->assertRedirect(route('warga.dashboard'))
            ->assertSessionHas('success');

        $this->assertTrue($warga->fresh()->hasVerifiedEmail());
        $this->assertDatabaseHas('t_audit_logs', [
            'aktivitas' => 'Verifikasi Email Berhasil',
            'user_id' => $warga->id,
        ]);
    }

    public function test_tautan_verifikasi_resmi_berfungsi_meski_dibuka_dari_perangkat_lain_tanpa_sesi(): void
    {
        $warga = $this->buatUser('warga', [
            'email' => 'verif.tamu@contoh.test',
            'email_verified_at' => null,
        ]);

        $signedUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $warga->id, 'hash' => sha1($warga->getEmailForVerification())]
        );

        $this->get($signedUrl)
            ->assertRedirect(route('login'))
            ->assertSessionHas('registered_email', 'verif.tamu@contoh.test');

        $this->assertTrue($warga->fresh()->hasVerifiedEmail());
    }

    public function test_tautan_verifikasi_dengan_hash_atau_tanda_tangan_tidak_valid_ditolak(): void
    {
        $warga = $this->buatUser('warga', [
            'email' => 'hash.salah@contoh.test',
            'email_verified_at' => null,
        ]);

        $urlHashSalah = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $warga->id, 'hash' => sha1('bukan.email@contoh.test')]
        );

        $this->get($urlHashSalah)->assertForbidden();
        $this->assertFalse($warga->fresh()->hasVerifiedEmail());

        $this->get(route('verification.verify', [
            'id' => $warga->id,
            'hash' => sha1($warga->getEmailForVerification()),
        ]))->assertForbidden();
    }

    public function test_pengiriman_ulang_email_verifikasi_berjalan_dan_dibatasi_rate_limit(): void
    {
        Notification::fake();

        $warga = $this->buatUser('warga', [
            'email' => 'kirim.ulang@contoh.test',
            'email_verified_at' => null,
        ]);

        $this->actingAs($warga)
            ->from(route('verification.notice'))
            ->post(route('verification.send'))
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('success');

        Notification::assertSentToTimes($warga, VerifikasiEmailWarga::class, 1);

        // 5 permintaan tambahan masih diizinkan (total 6 per menit), ke-7 ditolak 429
        for ($i = 0; $i < 5; $i++) {
            $this->actingAs($warga)->post(route('verification.send'))->assertRedirect();
        }

        $this->actingAs($warga)->post(route('verification.send'))->assertStatus(429);
    }

    public function test_akun_dibuat_admin_otomatis_terverifikasi(): void
    {
        $admin = $this->buatUser('admin');
        $peranPetugas = $this->peran('petugas');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Petugas Baru',
                'nik' => '3671019999990001',
                'email' => 'petugas.baru@contoh.test',
                'role_id' => $peranPetugas->id,
                'password' => 'PetugasAman123',
                'password_confirmation' => 'PetugasAman123',
                'is_aktif' => 1,
            ])
            ->assertRedirect(route('admin.users.index'));

        $petugas = User::where('email', 'petugas.baru@contoh.test')->firstOrFail();
        $this->assertTrue($petugas->hasVerifiedEmail());
    }
}
