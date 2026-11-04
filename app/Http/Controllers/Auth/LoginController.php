<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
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
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (!$user->is_aktif) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda berstatus non-aktif. Silakan hubungi pihak kelurahan.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            AuditLog::catat(
                'Login ke Sistem',
                'Autentikasi',
                "Pengguna {$user->name} ({$user->email}) berhasil masuk sebagai " . ($user->role->nama_role ?? 'warga')
            );

            return $this->redirectBasedOnRole($user)
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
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

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar.');
    }

    /**
     * Pengalihan halaman berdasarkan role
     */
    protected function redirectBasedOnRole($user)
    {
        return match ($user->role->nama_role ?? 'warga') {
            'admin'   => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'lurah'   => redirect()->route('lurah.dashboard'),
            'rt_rw'   => redirect()->route('rtrw.dashboard'),
            default   => redirect()->route('warga.dashboard'),
        };
    }
}
