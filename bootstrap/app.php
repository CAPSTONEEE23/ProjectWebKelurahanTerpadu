<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'penduduk.aktif' => \App\Http\Middleware\PastikanPendudukAktif::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Pesan ramah saat percobaan dibatasi (bukan halaman "429 Too Many Requests" bawaan).
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            $detik = (int) ($e->getHeaders()['Retry-After'] ?? 60);
            $menit = max(1, (int) ceil($detik / 60));
            $pesan = "Terlalu banyak percobaan. Demi keamanan, silakan coba lagi dalam {$menit} menit.";

            if ($request->isMethod('POST') && $request->is('login', 'register', 'lupa-sandi', 'atur-ulang-sandi')) {
                return back()->withInput($request->except(['password', 'password_confirmation']))
                    ->withErrors(['email' => $pesan]);
            }

            return response($pesan, 429, ['Retry-After' => $detik]);
        });
    })->create();
