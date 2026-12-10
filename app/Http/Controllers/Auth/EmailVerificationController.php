<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PengaturanKelurahan;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Pengelolaan verifikasi alamat email warga setelah mendaftar.
 */
class EmailVerificationController extends Controller
{
    /**
     * Tampilkan halaman instruksi verifikasi email beserta tombol kirim ulang.
     */
    public function notice(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->redirectDashboardPerPeran($user);
        }

        return view('auth.verifikasi-email', [
            'user'       => $user,
            'pengaturan' => PengaturanKelurahan::getAktif(),
        ]);
    }

    /**
     * Proses klik tautan verifikasi bertanda tangan dari email.
     * Tetap berfungsi meski dibuka dari perangkat/browser lain (belum login).
     */
    public function verify(Request $request, string $id, string $hash)
    {
        $user = User::with('role')->findOrFail($id);

        if (!hash_equals(sha1($user->getEmailForVerification()), (string) $hash)) {
            abort(403, 'Tautan verifikasi email tidak valid.');
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));

            AuditLog::catat(
                'Verifikasi Email Berhasil',
                'Autentikasi',
                "Alamat email {$user->email} berhasil diverifikasi.",
                $user->id
            );
        }

        if (Auth::check() && (int) Auth::id() === (int) $user->id) {
            return $this->redirectDashboardPerPeran($user)
                ->with('success', 'Email Anda berhasil diverifikasi! Selamat datang di Portal Layanan Kelurahan Poris Jaya.');
        }

        return redirect()->route('login')
            ->with('success', 'Email Anda berhasil diverifikasi! Silakan masuk menggunakan email dan kata sandi Anda.')
            ->with('registered_email', $user->email);
    }

    /**
     * Kirim ulang email tautan verifikasi ke pengguna yang sedang masuk.
     */
    public function resend(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->redirectDashboardPerPeran($user);
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim ulang email verifikasi', [
                'user_id' => $user->id,
                'email'   => $user->email,
                'pesan'   => $e->getMessage(),
            ]);

            return back()->with('error', 'Email verifikasi belum berhasil dikirim karena gangguan koneksi mail server. Silakan coba lagi sebentar lagi.');
        }

        return back()->with('success', 'Tautan verifikasi baru telah dikirim ke alamat email Anda. Silakan periksa Kotak Masuk atau folder Spam.');
    }

    private function redirectDashboardPerPeran(User $user)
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
