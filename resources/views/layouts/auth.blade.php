<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Masuk' }} — Kelurahan Poris Jaya</title>
    <meta name="description" content="Portal Layanan Warga Kelurahan Poris Jaya, Kota Tangerang.">

    {{-- Favicon Resmi --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @php
        $berkasIlustrasi = public_path('images/login-illustration.jpg');
        $urlIlustrasi = asset('images/login-illustration.jpg') . '?v=' . (file_exists($berkasIlustrasi) ? filemtime($berkasIlustrasi) : 1);
    @endphp
    {{-- Muat ilustrasi lebih awal agar tidak muncul terlambat (penyebab layar "berkedip") --}}
    <link rel="preload" as="image" href="{{ $urlIlustrasi }}" fetchpriority="high">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Cloudflare Turnstile Script --}}
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    {{-- Jarak antar elemen form dirapatkan (bukan dikecilkan) saat layar desktop pendek, agar tetap pas tanpa scroll --}}
    <style>
        /* Perpindahan antar halaman masuk/pemulihan dibuat halus: ilustrasi tetap diam, hanya formulir yang memudar. */
        @media (prefers-reduced-motion: no-preference) {
            @view-transition { navigation: auto; }
            ::view-transition-old(root), ::view-transition-new(root) { animation-duration: .18s; }
            ::view-transition-group(auth-ilustrasi),
            ::view-transition-old(auth-ilustrasi),
            ::view-transition-new(auth-ilustrasi) { animation: none; }
            .auth-ilustrasi { view-transition-name: auth-ilustrasi; }
        }
        .auth-stack { display: flex; flex-direction: column; gap: 1.5rem; }
        .auth-form-stack { display: flex; flex-direction: column; gap: 1rem; }
        @media (min-width: 1024px) and (max-height: 860px) {
            .auth-stack { gap: 1.125rem; }
            .auth-form-stack { gap: .875rem; }
        }
        @media (min-width: 1024px) and (max-height: 760px) {
            .auth-stack { gap: .875rem; }
            .auth-form-stack { gap: .625rem; }
        }
        /* Cadangan untuk layar sangat pendek: sedikit mengecil, tetap terbaca */
        @media (min-width: 1024px) and (max-height: 680px) { .auth-scale { zoom: .92; } }
        @media (min-width: 1024px) and (max-height: 620px) { .auth-scale { zoom: .84; } }
    </style>
    @stack('styles')
</head>
<body class="h-full bg-white text-slate-800 antialiased" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    <div class="min-h-screen flex flex-col lg:flex-row lg:h-screen lg:overflow-hidden">

        {{-- Kolom Kiri: Panel Formulir Masuk --}}
        <div class="w-full lg:w-[460px] xl:w-[500px] 2xl:w-[540px] shrink-0 bg-white border-r border-slate-200/80 flex flex-col px-6 sm:px-12 lg:px-12 xl:px-14 py-8 sm:py-10 lg:py-5 min-h-screen lg:min-h-0 lg:h-screen lg:overflow-y-auto">
            <div class="auth-scale w-full max-w-sm mx-auto my-auto py-4 lg:py-0">
                @yield('content')
            </div>
        </div>

        {{-- Kolom Kanan: Ilustrasi Pelayanan Warga (Desktop) --}}
        <div class="hidden lg:flex flex-1 relative bg-white overflow-hidden items-start justify-center pt-6 xl:pt-8 px-6 xl:px-10 pb-6 select-none">
            <div class="auth-ilustrasi relative w-full max-w-5xl">
                <img src="{{ $urlIlustrasi }}"
                     alt="Pelayanan Publik Kelurahan Poris Jaya"
                     width="1024" height="571"
                     fetchpriority="high" decoding="sync"
                     class="w-full h-auto block select-none">

                {{-- Teks di area lengkungan putih bawah ilustrasi --}}
                <div class="absolute z-10 pointer-events-none w-[52%] max-w-[480px]" style="top: 83%; left: 4%;">
                    <div class="w-10 h-1 bg-[#b58942] rounded-full mb-2 xl:mb-3"></div>
                    <h2 class="text-xl xl:text-[1.75rem] font-extrabold text-[#0a2647] tracking-tight leading-tight">
                        Melayani Sepenuh Hati,<br>Dekat dengan Warga
                    </h2>
                    <p class="text-xs xl:text-sm text-slate-600 leading-relaxed mt-2 xl:mt-2.5">
                        Portal resmi layanan administrasi kependudukan, fasilitas, dan aspirasi masyarakat Kelurahan Poris Jaya.
                    </p>
                </div>
            </div>
        </div>

    </div>

    @include('components.confirm-modal')
    @stack('scripts')
</body>
</html>
