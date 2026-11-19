@extends('layouts.auth', ['title' => 'Masuk Akun'])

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

    {{-- Judul, Keterangan & Navigasi Beranda --}}
    <div class="space-y-2.5">
        <div>
            <span class="inline-block px-2.5 py-1 rounded bg-[#008f5d] text-white text-[10px] font-bold uppercase tracking-wider shadow-2xs">
                Portal Warga
            </span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Masuk Akun</h1>
        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
            Silakan gunakan alamat email dan kata sandi terdaftar Anda untuk mengakses portal.
        </p>
        <div class="pt-0.5">
            <a href="{{ route('home') }}"
               class="inline-block px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-2xs transition-colors">
                Kembali ke Beranda
            </a>
        </div>
    </div>

    {{-- Pesan Status / Notifikasi --}}
    @if (session('success'))
        <div class="flex items-start gap-2.5 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-medium" role="alert">
            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="leading-relaxed">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-start gap-2.5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-medium" role="alert">
            <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="leading-relaxed">{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="flex items-start gap-2.5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-medium" role="alert">
            <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span class="leading-relaxed">{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Formulir Masuk --}}
    @php $prefilledEmail = old('email', session('registered_email')); @endphp
    <form method="POST" action="{{ route('login') }}" class="auth-form-stack">
        @csrf

        {{-- Alamat Email --}}
        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ $prefilledEmail }}"
                   required
                   {{ session('registered_email') ? '' : 'autofocus' }}
                   autocomplete="email"
                   placeholder="Masukkan email terdaftar"
                   class="w-full px-3.5 py-2.5 bg-white border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
        </div>

        {{-- Kata Sandi --}}
        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
            <div class="relative">
                <input type="password"
                       id="password"
                       name="password"
                       required
                       {{ session('registered_email') ? 'autofocus' : '' }}
                       autocomplete="current-password"
                       placeholder="Masukkan kata sandi"
                       class="w-full pl-3.5 pr-11 py-2.5 bg-white border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                <button type="button"
                        onclick="toggleLoginPassword()"
                        class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-600 flex items-center cursor-pointer"
                        aria-label="Tampilkan atau sembunyikan kata sandi">
                    <svg id="login-eye-open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg id="login-eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Ingat Saya & Lupa Sandi --}}
        <div class="flex items-center justify-between gap-2 text-xs pt-0.5">
            <label class="inline-flex items-center gap-2 cursor-pointer text-slate-600 select-none">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-slate-300 text-[#b58942] focus:ring-[#b58942]">
                <span>Ingat Saya</span>
            </label>
            <button type="button"
                    onclick="document.getElementById('forgot-password-help').classList.toggle('hidden')"
                    class="font-semibold text-[#b58942] hover:underline cursor-pointer">
                Lupa password?
            </button>
        </div>

        {{-- Bantuan Lupa Sandi --}}
        <div id="forgot-password-help" class="hidden p-3.5 rounded-lg bg-amber-50/70 border border-amber-200 text-[11px] text-amber-900 leading-relaxed shadow-2xs">
            Silakan datang ke loket pelayanan <strong>Kantor Kelurahan Poris Jaya</strong> pada jam operasional (Senin–Jumat, 08.00–15.30 WIB) dengan membawa KTP-el asli untuk verifikasi pemulihan kata sandi akun Anda.
        </div>

        {{-- Cloudflare Turnstile CAPTCHA --}}
        @if(config('services.turnstile.site_key'))
            <div class="pt-1 flex flex-col items-center justify-center">
                <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light"></div>
                @error('cf-turnstile-response')
                    <p class="text-[11px] text-rose-600 font-medium mt-1 text-center">{{ $message }}</p>
                @enderror
            </div>
        @endif

        {{-- Tombol Masuk Sekarang --}}
        <button type="submit"
                class="w-full py-2.5 sm:py-3 rounded-lg bg-[#b58942] hover:bg-[#a07736] active:bg-[#8f692b] text-white font-bold text-sm shadow-xs transition-colors cursor-pointer tracking-wide">
            Masuk Sekarang
        </button>
    </form>

    {{-- Tautan Registrasi --}}
    <div class="pt-2 text-center">
        <p class="text-xs text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-[#0a2647] hover:underline">
                Daftar Sekarang
            </a>
        </p>
    </div>

</div>

@push('scripts')
<script>
    function toggleLoginPassword() {
        const input = document.getElementById('password');
        const eyeOpen = document.getElementById('login-eye-open');
        const eyeClosed = document.getElementById('login-eye-closed');
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        eyeOpen?.classList.toggle('hidden', isPassword);
        eyeClosed?.classList.toggle('hidden', !isPassword);
    }
</script>
@endpush
@endsection
