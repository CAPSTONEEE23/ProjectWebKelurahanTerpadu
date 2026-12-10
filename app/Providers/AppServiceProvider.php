<?php

namespace App\Providers;

use App\Models\PengaturanKelurahan;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->aturPembatasanPermintaan();

        View::composer('layouts.guest', function ($view) {
            if (!array_key_exists('pengaturan', $view->getData()) || !$view->getData()['pengaturan']) {
                try {
                    $view->with('pengaturan', PengaturanKelurahan::getAktif());
                } catch (\Throwable $e) {
                    // Abaikan bila tabel belum dimigrasikan
                }
            }
        });
    }

    /**
     * Pembatasan percobaan untuk melindungi dari tebak kata sandi dan pencacahan data.
     * Kunci menyertakan alamat IP agar satu pihak tidak mengunci akun orang lain dari jauh.
     */
    protected function aturPembatasanPermintaan(): void
    {
        // Login: 5 percobaan/menit per kombinasi email + IP, dan 30/menit per IP.
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by('login|' . Str::lower((string) $request->input('email')) . '|' . $request->ip()),
            Limit::perMinute(30)->by('login-ip|' . $request->ip()),
        ]);

        // Pendaftaran akun: 5 percobaan/menit per IP.
        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(5)->by('register|' . $request->ip()));

        // Pemulihan kata sandi: 5/menit per IP dan 3 permintaan per 15 menit untuk setiap alamat email.
        RateLimiter::for('lupa-sandi', fn (Request $request) => [
            Limit::perMinute(5)->by('lupa-sandi-ip|' . $request->ip()),
            Limit::perMinutes(15, 3)->by('lupa-sandi|' . Str::lower((string) $request->input('email')) . '|' . $request->ip()),
        ]);

        // Pencarian publik (tracking, verifikasi surat): 30/menit per IP.
        RateLimiter::for('publik', fn (Request $request) => Limit::perMinute(30)->by('publik|' . $request->ip()));
    }
}
