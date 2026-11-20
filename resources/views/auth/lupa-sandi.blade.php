@extends('layouts.auth', ['title' => 'Lupa Kata Sandi'])

@section('content')
<div class="auth-stack">

    {{-- Identitas Instansi --}}
    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
        <img src="{{ asset('images/logo-kota-tangerang.png') }}"
             alt="Logo Pemerintah Kota Tangerang"
             class="w-11 h-11 object-contain shrink-0 group-hover:scale-105 transition-transform drop-shadow-2xs">
        <div class="leading-tight">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pemerintah Kota Tangerang</p>
            <p class="text-base font-extrabold text-[#0a2647] tracking-tight">Kelurahan Poris Jaya</p>
        </div>
    </a>

    {{-- Judul --}}
    <div class="space-y-2.5">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[#b58942]/10 text-[#b58942]" aria-hidden="true">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/>
            </svg>
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Lupa Kata Sandi?</h1>
        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
            Masukkan alamat email yang terdaftar pada akun Anda. Kami akan mengirimkan tautan untuk membuat kata sandi baru.
        </p>
    </div>

    {{-- Pesan Kesalahan --}}
    @if (session('error'))
        <div class="flex items-start gap-2.5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-medium" role="alert">
            <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="leading-relaxed">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Formulir --}}
    <form method="POST" action="{{ route('password.email') }}" class="auth-form-stack">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="email"
                   placeholder="Masukkan email terdaftar"
                   @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                   class="w-full px-3.5 py-2.5 bg-white border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
            @error('email')
                <p id="email-error" class="mt-1.5 text-xs font-medium text-rose-600" role="alert">{{ $message }}</p>
            @enderror
        </div>

        {{-- Cloudflare Turnstile CAPTCHA --}}
        @if(config('services.turnstile.site_key'))
            <div class="flex flex-col items-center justify-center">
                <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light"></div>
                @error('cf-turnstile-response')
                    <p class="text-[11px] text-rose-600 font-medium mt-1 text-center">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <button type="submit"
                class="w-full py-2.5 sm:py-3 rounded-lg bg-[#b58942] hover:bg-[#a07736] active:bg-[#8f692b] text-white font-bold text-sm shadow-xs transition-colors cursor-pointer tracking-wide">
            Kirim Tautan Pemulihan
        </button>
    </form>

    {{-- Jalur cadangan: loket kelurahan --}}
    <div class="rounded-xl border border-slate-200 bg-[#f4f7fb] p-3.5 flex gap-3">
        <span class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-[#0a2647] flex items-center justify-center shrink-0" aria-hidden="true">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        </span>
        <div class="text-xs leading-relaxed text-slate-600">
            <p class="font-bold text-[#0a2647]">Tidak bisa mengakses email Anda?</p>
            <p class="mt-0.5">
                Datang ke loket <strong>Kantor Kelurahan Poris Jaya</strong> dengan membawa KTP-el asli.
                Petugas akan membantu mengatur ulang kata sandi Anda.
            </p>
            <p class="mt-1 text-slate-500">{{ $pengaturan->jam_pelayanan ?? 'Senin – Jumat: 08.00 – 15.30 WIB' }}</p>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0a2647] hover:underline">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke halaman masuk
        </a>
    </div>

</div>
@endsection
