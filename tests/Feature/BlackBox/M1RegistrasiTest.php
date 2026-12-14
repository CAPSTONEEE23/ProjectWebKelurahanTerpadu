<?php

namespace Tests\Feature\BlackBox;

use App\Models\User;
use App\Notifications\VerifikasiEmailWarga;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

/** Sheet REGISTRASI — Registrasi Warga. */
class M1RegistrasiTest extends BlackBoxTestCase
{
    private const NIK_RIZKY = '3671031508980001';

    private function isian(array $ubah = []): array
    {
        return array_merge([
            'nik' => self::NIK_RIZKY, 'name' => 'Rizky Pratama', 'email' => 'rizky.baru@contoh.test', 'no_hp' => '081234567890',
            'alamat' => 'Jl. Poris Jaya Raya No. 24', 'rw' => '005', 'rt' => '004',
            'password' => 'Sandi1234', 'password_confirmation' => 'Sandi1234',
        ], $ubah);
    }

    private function daftarGagal(array $ubah, string $kolom, string $pesan): void
    {
        $this->post('/register', $this->isian($ubah))->assertSessionHasErrors([$kolom => $pesan]);
        $this->assertDatabaseMissing('m_users', ['email' => $ubah['email'] ?? 'rizky.baru@contoh.test', 'nik' => $ubah['nik'] ?? self::NIK_RIZKY]);
    }

    public function test_tc_reg_01(): void
    {
        $this->get('/register')->assertOk()->assertSee('name="nik"', false);

        $this->post('/register', $this->isian())
            ->assertRedirect(route('login'))
            ->assertSessionHas('success', fn ($p) => str_starts_with($p, 'Pendaftaran akun berhasil! Kami telah mengirimkan tautan verifikasi ke email Anda.'));

        $user = User::where('email', 'rizky.baru@contoh.test')->firstOrFail();
        Notification::assertSentTo($user, VerifikasiEmailWarga::class);
        $this->assertFalse($user->hasVerifiedEmail());

        $tautan = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), ['id' => $user->id, 'hash' => sha1($user->email)]);
        $this->get($tautan);
        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        $this->post('/logout');
        $this->post('/login', ['email' => 'rizky.baru@contoh.test', 'password' => 'Sandi1234'])->assertRedirect(route('warga.dashboard'));
        $this->get(route('warga.dashboard'))->assertOk();
    }

    public function test_tc_reg_02(): void
    {
        $this->daftarGagal(['nik' => '80000'], 'nik', 'NIK harus terdiri dari 16 digit angka sesuai KTP-el.');
    }

    public function test_tc_reg_03(): void
    {
        $this->daftarGagal(['nik' => '36710315089800011'], 'nik', 'NIK harus terdiri dari 16 digit angka sesuai KTP-el.');
    }

    public function test_tc_reg_04(): void
    {
        $this->post('/register', $this->isian(['nik' => $this->warga()->nik, 'name' => 'Budi Santoso']))
            ->assertSessionHasErrors(['nik' => 'NIK ini sudah terdaftar. Silakan masuk ke akun Anda atau hubungi petugas loket kelurahan.']);
        $this->assertSame(1, User::where('nik', $this->warga()->nik)->count());
    }

    public function test_tc_reg_05(): void
    {
        $this->post('/register', $this->isian(['email' => 'warga@porisjaya.go.id']))
            ->assertSessionHasErrors(['email' => 'Alamat email ini sudah digunakan pada akun lain.']);
        $this->assertDatabaseMissing('m_users', ['nik' => self::NIK_RIZKY]);
    }

    public function test_tc_reg_06(): void
    {
        $this->daftarGagal(['no_hp' => '081234567'], 'no_hp', 'Nomor HP minimal terdiri dari 10 digit angka.');
    }

    public function test_tc_reg_07(): void
    {
        $this->daftarGagal(['password' => 'Sandi12', 'password_confirmation' => 'Sandi12'], 'password', 'Kata sandi minimal terdiri dari 8 karakter.');
    }

    public function test_tc_reg_08(): void
    {
        $this->daftarGagal(['password' => 'SandiSaja', 'password_confirmation' => 'SandiSaja'], 'password', 'Kata sandi harus mengandung angka.');
    }

    public function test_tc_reg_09(): void
    {
        $this->daftarGagal(['password' => 'Sandi1234', 'password_confirmation' => 'Sandi4321'], 'password', 'Konfirmasi kata sandi tidak sama dengan kata sandi yang dibuat.');
    }

    public function test_tc_reg_10(): void
    {
        $this->post('/register', $this->isian(['nik' => '3671031508989999']))
            ->assertSessionHasErrors(['nik' => 'NIK berada di wilayah Kecamatan Batuceper (367103), namun belum terdaftar dalam data kependudukan Kelurahan Poris Jaya. Silakan melapor ke Ketua RT/RW atau loket kelurahan untuk pemutakhiran data.']);
        $this->assertDatabaseMissing('m_users', ['nik' => '3671031508989999']);
    }

    public function test_tc_reg_11(): void
    {
        $this->daftarGagal(['name' => 'Budi Hartono'], 'name', 'Nama lengkap tidak sesuai dengan data kependudukan untuk NIK tersebut. Tulis nama persis seperti pada KTP-el.');
    }

    public function test_tc_reg_12(): void
    {
        $this->post('/register', $this->isian(['name' => '  rizky   PRATAMA ']))->assertSessionHasNoErrors()->assertRedirect(route('login'));

        $this->assertSame('Rizky Pratama', User::where('nik', self::NIK_RIZKY)->value('name'));
    }

    public function test_tc_reg_13(): void
    {
        $pesan = 'Wilayah RT/RW tidak sesuai dengan data kependudukan untuk NIK tersebut. Pilih RT/RW sesuai Kartu Keluarga Anda.';
        $this->post('/register', $this->isian(['rt' => '002']))->assertSessionHasErrors(['rw' => $pesan]);

        $semuaPesan = implode(' ', session('errors')->all());
        $this->assertStringNotContainsString('004', $semuaPesan);
        $this->assertDatabaseMissing('m_users', ['nik' => self::NIK_RIZKY]);
    }

    public function test_tc_reg_14(): void
    {
        $respons = $this->getJson(route('register.cek-nik', ['nik' => self::NIK_RIZKY]))->assertOk()
            ->assertJson(['valid' => true])
            ->assertJsonMissingPath('data');

        $this->assertStringStartsWith('NIK terdaftar dalam data kependudukan Kelurahan Poris Jaya.', $respons->json('message'));
        $this->assertStringNotContainsString('Rizky', $respons->getContent());
        $this->assertStringNotContainsString('004', $respons->getContent());
    }

    public function test_tc_reg_15(): void
    {
        $this->post('/register', $this->isian(['nik' => '3671031001900009', 'name' => 'Slamet Riyadi', 'rw' => '001', 'rt' => '001']))
            ->assertSessionHasErrors(['nik' => 'Status kependudukan untuk NIK ini tercatat tidak aktif di Kelurahan Poris Jaya. Silakan hubungi loket kelurahan untuk klarifikasi.']);
        $this->assertDatabaseMissing('m_users', ['nik' => '3671031001900009']);
    }
}
