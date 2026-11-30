@extends('layouts.auth', ['title' => 'Lupa Kata Sandi'])

@section('content')
@php $menit = (int) config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60); @endphp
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
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Lupa Kata Sandi</h1>
        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
            Masukkan email yang terdaftar pada akun Anda. Kami akan mengirimkan tautan aman untuk membuat kata sandi baru.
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
            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Terdaftar</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="email"
                   placeholder="Masukkan email terdaftar Anda"
                   @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                   class="w-full px-3.5 py-2.5 bg-white border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
            @error('email')
                <p id="email-error" class="mt-1.5 text-xs font-medium text-rose-600" role="alert">{{ $message }}</p>
            @enderror
        </div>

        {{-- Cara pemulihan --}}
        <div>
            <p class="text-xs font-bold text-slate-700 mb-1.5">Cara Atur Ulang Kata Sandi</p>
            <div class="flex items-start gap-3 rounded-xl border-2 border-[#b58942] bg-[#b58942]/5 p-3.5">
                <svg class="w-5 h-5 text-[#b58942] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                </svg>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-[#0a2647]">Kirim tautan ke email</p>
                    <p class="text-xs text-slate-600 leading-relaxed mt-0.5">
                        Kami mengirim tautan aman ke kotak masuk Anda. Tautan berlaku {{ $menit }} menit.
                    </p>
                </div>
            </div>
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
            Kirim Tautan ke Email
        </button>
    </form>

    <p class="text-center">
        <a href="{{ route('login') }}" class="text-xs font-medium text-slate-500 hover:text-[#0a2647] hover:underline">
            Kembali ke halaman login
        </a>
    </p>

</div>
@endsection
