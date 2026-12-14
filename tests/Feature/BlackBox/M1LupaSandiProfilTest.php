<?php

namespace Tests\Feature\BlackBox;

use App\Models\User;
use App\Notifications\ResetKataSandi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

/** Sheet LUPA SANDI dan PROFIL. */
class M1LupaSandiProfilTest extends BlackBoxTestCase
{
    private const TAUTAN_TIDAK_VALID = 'Tautan pemulihan tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.';

    private function mintaToken(User $user): string
    {
        $this->post(route('password.email'), ['email' => $user->email])->assertRedirect(route('password.sent'));
        $token = null;
        Notification::assertSentTo($user, ResetKataSandi::class, function (ResetKataSandi $n) use (&$token) {
            $token = $n->token;

            return true;
        });

        return $token;
    }

    private function aturUlang(User $user, string $token, string $sandi, ?string $konfirmasi = null)
    {
        return $this->post(route('password.update'), ['token' => $token, 'email' => $user->email, 'password' => $sandi, 'password_confirmation' => $konfirmasi ?? $sandi]);
    }

    // ---- LUPA SANDI -----------------------------------------------------------

    public function test_tc_lps_01(): void
    {
        $user = $this->warga2();
        $this->get('/login')->assertSee(route('password.request'), false);
        $this->get(route('password.request'))->assertOk();

        $token = $this->mintaToken($user);
        $this->get(route('password.sent'))->assertOk()->assertDontSee($user->email);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk()->assertSee('name="password"', false);
        $this->aturUlang($user, $token, 'SandiBaru123')->assertRedirect(route('login'))
            ->assertSessionHas('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.');

        $this->masuk($user->email, 'SandiBaru123')->assertRedirect(route('warga.dashboard'));
    }

    public function test_tc_lps_02(): void
    {
        $this->post(route('password.email'), ['email' => 'takada@contoh.com'])->assertRedirect(route('password.sent'));
        Notification::assertNothingSent();
    }

    public function test_tc_lps_03(): void
    {
        $this->post(route('password.email'), ['email' => 'wargaporisjaya'])
            ->assertSessionHasErrors(['email' => 'Format alamat email tidak valid. Contoh: nama@email.com']);
        Notification::assertNothingSent();
    }

    public function test_tc_lps_04(): void
    {
        $user = $this->warga2();
        $token = $this->mintaToken($user);
        $this->aturUlang($user, $token, 'SandiBaru123')->assertRedirect(route('login'));

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk();
        $this->aturUlang($user, $token, 'SandiLagi456')->assertSessionHasErrors(['email' => self::TAUTAN_TIDAK_VALID]);
        $this->assertTrue(Hash::check('SandiBaru123', $user->fresh()->password));
    }

    public function test_tc_lps_05(): void
    {
        $user = $this->warga2();
        $token = $this->mintaToken($user);

        $this->aturUlang($user, $token, 'Sandi1234', 'Sandi4321')
            ->assertSessionHasErrors(['password' => 'Konfirmasi kata sandi tidak sama dengan kata sandi baru.']);
        $this->assertTrue(Hash::check(self::SANDI_DEMO, $user->fresh()->password));
    }

    // ---- PROFIL -------------------------------------------------------------

    private function isianProfil(User $u, array $ubah = []): array
    {
        return array_merge(['name' => $u->name, 'email' => $u->email, 'no_hp' => $u->no_hp ?: '081234567890', 'alamat' => $u->alamat ?: 'Jl. Poris Indah No. 1', 'rt' => $u->rt, 'rw' => $u->rw], $ubah);
    }

    public function test_tc_prf_01(): void
    {
        $w = $this->warga();
        $this->actingAs($w)->get(route('profile'))->assertOk();
        $this->actingAs($w)->put(route('profile.update'), $this->isianProfil($w, ['no_hp' => '089911112222', 'alamat' => 'Komplek Poris Indah Blok C2 No. 14']))
            ->assertSessionHas('success', 'Profil Anda berhasil diperbarui.');

        $this->assertSame('089911112222', $w->fresh()->no_hp);
        $this->assertSame('Komplek Poris Indah Blok C2 No. 14', $w->fresh()->alamat);
    }

    public function test_tc_prf_02(): void
    {
        $w = $this->warga();
        $this->actingAs($w)->put(route('profile.update'), $this->isianProfil($w, ['alamat' => '']))->assertSessionHasErrors('alamat');
        $this->assertNotEmpty($w->fresh()->alamat);
    }

    public function test_tc_prf_03(): void
    {
        $w = $this->warga();
        $this->actingAs($w)->get(route('profile'))->assertOk()
            ->assertDontSee('name="name"', false)->assertDontSee('name="rt"', false)->assertDontSee('name="rw"', false)
            ->assertSee('Nama dan RT/RW mengikuti data kependudukan Kelurahan Poris Jaya')->assertSee('loket kelurahan');

        $this->actingAs($w)->put(route('profile.update'), $this->isianProfil($w, ['name' => 'Nama Diganti', 'rt' => '002', 'rw' => '005']));
        $w->refresh();
        $this->assertSame('Budi Santoso', $w->name);
        $this->assertSame('004', $w->rt);
        $this->assertSame('005', $w->rw);
    }

    public function test_tc_prf_04(): void
    {
        $w = $this->warga();
        $this->actingAs($w)->put(route('profile.foto.update'), ['foto_profil' => $this->png('foto.png', 300)])
            ->assertSessionHas('success', 'Foto profil Anda berhasil diperbarui.');
        $this->assertNotNull($w->fresh()->foto_profil);
    }

    public function test_tc_prf_05(): void
    {
        $this->actingAs($this->warga())->put(route('profile.foto.update'), ['foto_profil' => $this->png('besar.png', 3 * 1024)])
            ->assertSessionHasErrors(['foto_profil' => 'Ukuran foto profil maksimal 2 MB.']);
    }

    public function test_tc_prf_06(): void
    {
        $w = $this->warga();
        $this->actingAs($w)->put(route('profile.foto.update'), ['foto_profil' => $this->png()]);
        $this->actingAs($w)->delete(route('profile.foto.destroy'))->assertSessionHas('success', 'Foto profil berhasil dihapus.');
        $this->assertNull($w->fresh()->foto_profil);
    }

    public function test_tc_prf_07(): void
    {
        $w = $this->warga2();
        $this->actingAs($w)->put(route('profile.password'), ['current_password' => self::SANDI_DEMO, 'password' => 'SandiBaru123', 'password_confirmation' => 'SandiBaru123'])
            ->assertSessionHas('success', 'Kata sandi Anda berhasil diperbarui.');
        $this->assertTrue(Hash::check('SandiBaru123', $w->fresh()->password));
    }

    public function test_tc_prf_08(): void
    {
        $w = $this->warga2();
        $this->actingAs($w)->put(route('profile.password'), ['current_password' => 'salahsekali1', 'password' => 'SandiBaru123', 'password_confirmation' => 'SandiBaru123'])
            ->assertSessionHasErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        $this->assertTrue(Hash::check(self::SANDI_DEMO, $w->fresh()->password));
    }

    public function test_tc_prf_09(): void
    {
        $p = $this->petugas();
        $this->actingAs($p)->put(route('profile.update'), $this->isianProfil($p, ['name' => 'Ahmad Fauzi, S.Kom']))
            ->assertSessionHas('success', 'Profil Anda berhasil diperbarui.');
        $this->assertSame('Ahmad Fauzi, S.Kom', $p->fresh()->name);
    }
}
