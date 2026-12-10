<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Notifikasi;
use App\Models\PengaturanKelurahan;
use App\Models\User;
use App\Rules\Turnstile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as AturanSandi;

/**
 * Pemulihan kata sandi lewat tautan email sekali pakai.
 */
class PasswordResetController extends Controller
{
    private const PESAN_TAUTAN_TIDAK_VALID = 'Tautan pemulihan tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.';

    /** Formulir permintaan tautan. */
    public function showRequestForm()
    {
        return view('auth.lupa-sandi');
    }

    /**
     * Kirim tautan pemulihan. Respons selalu sama, ada atau tidaknya email terdaftar,
     * agar alamat email warga tidak bisa ditebak lewat formulir ini.
     */
    public function sendLink(Request $request)
    {
        $rules = ['email' => ['required', 'string', 'email', 'max:255']];

        if (config('services.turnstile.secret_key')) {
            $rules['cf-turnstile-response'] = ['required', new Turnstile];
        }

        $request->validate($rules, [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid. Contoh: nama@email.com',
            'cf-turnstile-response.required' => 'Verifikasi keamanan (CAPTCHA) wajib diselesaikan.',
        ]);

        $email = Str::lower(trim($request->input('email')));
        $user = $this->cariAkunAktif($email);

        if ($user) {
            try {
                // Hasilnya (termasuk "terlalu sering diminta") sengaja tidak ditampilkan.
                Password::broker()->sendResetLink(['email' => $user->email]);

                AuditLog::catat(
                    'Permintaan Pemulihan Kata Sandi',
                    'Autentikasi',
                    "Tautan pemulihan kata sandi dikirim ke {$email}.",
                    $user->id
                );
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email pemulihan kata sandi: ' . $e->getMessage(), [
                    'user_id' => $user->id,
                    'email' => $email,
                ]);
            }
        }

        return redirect()->route('password.sent')->with('email_pemulihan', $this->samarkan($email));
    }

    /** Halaman konfirmasi "periksa email Anda". */
    public function sent()
    {
        return view('auth.lupa-sandi-terkirim', [
            'emailSamaran' => session('email_pemulihan'),
            'pengaturan' => PengaturanKelurahan::getAktif(),
        ]);
    }

    /** Formulir kata sandi baru (dibuka dari tautan di email). */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.atur-ulang-sandi', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    /** Simpan kata sandi baru. */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'confirmed', AturanSandi::min(8)->letters()->numbers()],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama dengan kata sandi baru.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.letters' => 'Kata sandi harus mengandung huruf.',
            'password.numbers' => 'Kata sandi harus mengandung angka.',
        ]);

        $email = Str::lower(trim($request->input('email')));

        // Akun nonaktif tidak boleh dipulihkan, termasuk dengan tautan lama.
        $akun = $this->cariAkunAktif($email);
        if (!$akun) {
            return $this->gagal($email, self::PESAN_TAUTAN_TIDAK_VALID);
        }

        $status = Password::broker()->reset(
            ['email' => $akun->email, 'password' => $request->input('password'), 'password_confirmation' => $request->input('password_confirmation'), 'token' => $request->input('token')],
            function (User $user, string $kataSandi) {
                $user->forceFill([
                    'password' => $kataSandi,
                    'remember_token' => Str::random(60),
                ])->save();

                $this->keluarkanDariSemuaPerangkat($user);

                AuditLog::catat(
                    'Pemulihan Kata Sandi Berhasil',
                    'Autentikasi',
                    "Kata sandi akun {$user->email} diatur ulang lewat tautan pemulihan.",
                    $user->id
                );

                Notifikasi::kirim(
                    $user->id,
                    'Kata sandi akun Anda diubah',
                    'Kata sandi akun Anda baru saja diubah melalui fitur pemulihan. Jika ini bukan Anda, segera hubungi petugas loket kelurahan.',
                    route('profile'),
                    'warning'
                );
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return $this->gagal($email, self::PESAN_TAUTAN_TIDAK_VALID);
        }

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.')
            ->with('registered_email', $email);
    }

    /** Cari akun aktif berdasarkan email tanpa membedakan huruf besar/kecil. */
    private function cariAkunAktif(string $email): ?User
    {
        return User::whereRaw('LOWER(email) = ?', [Str::lower($email)])->where('is_aktif', true)->first();
    }

    private function gagal(string $email, string $pesan)
    {
        return back()->withInput(['email' => $email])->withErrors(['email' => $pesan]);
    }

    /** Akhiri semua sesi aktif akun (di semua perangkat) setelah kata sandi diganti. */
    private function keluarkanDariSemuaPerangkat(User $user): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
    }

    /** si***@gmail.com */
    private function samarkan(string $email): string
    {
        [$nama, $domain] = array_pad(explode('@', $email, 2), 2, '');

        return Str::substr($nama, 0, 1) . str_repeat('*', max(2, min(5, Str::length($nama) - 1))) . '@' . $domain;
    }
}
