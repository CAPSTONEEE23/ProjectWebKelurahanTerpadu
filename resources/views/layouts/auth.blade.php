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

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Cloudflare Turnstile Script --}}
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @stack('styles')
</head>
<body class="h-full bg-white text-slate-800 antialiased" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    <div class="min-h-screen flex flex-col lg:flex-row">

        {{-- Kolom Kiri: Panel Formulir Masuk --}}
        <div class="w-full lg:w-[460px] xl:w-[500px] 2xl:w-[540px] shrink-0 bg-white border-r border-slate-200/80 flex flex-col justify-between px-6 sm:px-12 lg:px-12 xl:px-14 py-8 sm:py-10 min-h-screen">
            <div class="w-full max-w-sm mx-auto my-auto py-4">
                @yield('content')
            </div>

            {{-- Footer Bawah Sisi Kiri --}}
            <div class="w-full max-w-sm mx-auto pt-6 text-center text-[11px] text-slate-400">
                &copy; {{ date('Y') }} Kelurahan Poris Jaya, Kota Tangerang
            </div>
        </div>

        {{-- Kolom Kanan: Ilustrasi Pelayanan Warga (Desktop) --}}
        <div class="hidden lg:flex flex-1 relative bg-white overflow-hidden items-start justify-center pt-6 xl:pt-8 px-6 xl:px-10 pb-6 select-none">
            <div class="relative w-full max-w-5xl">
                <img src="{{ asset('images/login-illustration.jpg') }}?v={{ file_exists(public_path('images/login-illustration.jpg')) ? filemtime(public_path('images/login-illustration.jpg')) : time() }}"
                     alt="Pelayanan Publik Kelurahan Poris Jaya"
                     class="w-full h-auto block select-none">

                {{-- Teks di Area Lengkungan Putih (Diposisikan Presisi di Ruang Kosong Bawah) --}}
                <div class="absolute text-left z-10 pointer-events-none max-w-[280px] sm:max-w-[320px] md:max-w-[360px] xl:max-w-[390px]"
                     style="top: 80%; left: 4%;">
                    {{-- Garis Kuning / Emas Aksen di Atas Teks --}}
                    <div class="w-8 h-1 bg-[#b58942] rounded-full mb-1.5 sm:mb-2"></div>
                    <h2 class="text-base sm:text-lg md:text-xl xl:text-2xl font-extrabold text-[#0a2647] tracking-tight leading-snug">
                        Melayani Sepenuh Hati,<br>Dekat dengan Warga.
                    </h2>
                    <p class="text-[10px] sm:text-[11px] xl:text-xs text-slate-600 leading-relaxed mt-1 sm:mt-1.5">
                        Portal resmi integrasi pelayanan administrasi kependudukan, fasilitas, dan aspirasi masyarakat Kelurahan Poris Jaya.
                    </p>
                </div>
            </div>
        </div>

    </div>

    @include('components.confirm-modal')
    @stack('scripts')
</body>
</html>
