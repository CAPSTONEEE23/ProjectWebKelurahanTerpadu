<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Rules\Turnstile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi login
     */
    public function login(Request $request)
    {
        $rules = [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];

        if (config('services.turnstile.secret_key')) {
            $rules['cf-turnstile-response'] = ['required', new Turnstile];
        }

        $credentials = $request->validate($rules, [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'cf-turnstile-response.required' => 'Verifikasi keamanan (CAPTCHA) wajib diselesaikan.',
        ]);

        $credentials = [
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ];

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (!$user->is_aktif) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda saat ini tidak aktif. Silakan hubungi petugas loket pelayanan Kelurahan Poris Jaya.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            AuditLog::catat(
                'Login ke Sistem',
                'Autentikasi',
                "Pengguna {$user->name} ({$user->email}) berhasil masuk sebagai " . ($user->role->nama_role ?? 'warga')
            );

            return $this->redirectBasedOnRole($user);
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau kata sandi yang Anda masukkan belum sesuai. Silakan periksa kembali.',
        ]);
    }

    /**
     * Logout pengguna
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            AuditLog::catat(
                'Logout dari Sistem',
                'Autentikasi',
                'Pengguna ' . Auth::user()->name . ' keluar dari sesi aplikasi.'
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun layanan.');
    }

    /**
     * Pengalihan halaman berdasarkan role
     */
    protected function redirectBasedOnRole($user)
    {
        if (!$user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return match ($user->role->nama_role ?? 'warga') {
            'admin'   => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'lurah'   => redirect()->route('lurah.dashboard'),
            'rt_rw'   => redirect()->route('rtrw.dashboard'),
            default   => redirect()->route('warga.dashboard'),
        };
    }
}
