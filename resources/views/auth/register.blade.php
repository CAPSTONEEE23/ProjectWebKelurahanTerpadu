@extends('layouts.guest', ['title' => 'Pendaftaran Akun Warga - Kelurahan Poris Jaya'])

@section('content')
@php
    $hasMasterWilayah = isset($wilayahRw) && $wilayahRw->isNotEmpty();
    $rtMap = [];
    if ($hasMasterWilayah) {
        foreach ($wilayahRw as $rwItem) {
            $rtMap[$rwItem->nomor_rw] = $rwItem->rtList->pluck('nomor_rt')->values()->all();
        }
    }
    $oldRw = old('rw') ? str_pad(preg_replace('/\D/', '', old('rw')) ?: old('rw'), 3, '0', STR_PAD_LEFT) : '';
    $oldRt = old('rt') ? str_pad(preg_replace('/\D/', '', old('rt')) ?: old('rt'), 3, '0', STR_PAD_LEFT) : '';
@endphp

<section class="bg-slate-50/80 border-b border-slate-200/80 py-10 sm:py-14 px-4 min-h-[calc(100vh-72px)] flex items-center justify-center">
    <div class="w-full max-w-2xl mx-auto">

        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-10 shadow-lg space-y-6">

            {{-- Identitas & Judul Halaman --}}
            <div class="text-center space-y-2.5 pb-2">
                <a href="{{ route('home') }}" class="inline-block group" title="Kembali ke Beranda">
                    <img src="{{ asset('images/logo-kota-tangerang.png') }}"
                         alt="Logo Pemerintah Kota Tangerang"
                         class="w-14 h-14 object-contain mx-auto group-hover:scale-105 transition-transform drop-shadow-2xs">
                </a>
                <div>
                    <span class="inline-block px-2.5 py-1 rounded bg-[#008f5d] text-white text-[10px] font-bold uppercase tracking-wider shadow-2xs">
                        Portal Warga
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0a2647] tracking-tight">
                    Pendaftaran Akun Warga
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto leading-relaxed">
                    Lengkapi data identitas kependudukan sesuai KTP-el untuk mulai mengakses layanan administrasi, pengaduan, dan peminjaman fasilitas secara daring.
                </p>
            </div>

            @include('components.alert')

            {{-- Formulir Pendaftaran Akun Warga --}}
            <form id="register-warga-form" method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                {{-- Bagian 1: Identitas Kependudukan --}}
                <div class="space-y-4">
                    <div class="pb-2 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#0a2647] flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#0a2647] text-white flex items-center justify-center text-[10px] font-bold">1</span>
                            Identitas Kependudukan
                        </h2>
                    </div>

                    {{-- NIK --}}
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label for="nik" class="block text-xs font-bold text-slate-700">
                                Nomor Induk Kependudukan (NIK) <span class="text-rose-600">*</span>
                            </label>
                            <span id="nik-counter" class="text-[11px] font-mono font-medium text-slate-400">
                                {{ strlen((string) old('nik')) }}/16 digit
                            </span>
                        </div>
                        <input type="text"
                               id="nik"
                               name="nik"
                               value="{{ old('nik') }}"
                               required
                               inputmode="numeric"
                               maxlength="16"
                               minlength="16"
                               pattern="[0-9]{16}"
                               placeholder="Masukkan 16 digit angka sesuai KTP-el"
                               class="w-full px-4 py-2.5 bg-white border {{ $errors->has('nik') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-xl text-sm font-mono text-slate-800 placeholder:font-sans placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                        @error('nik')
                            <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                        @else
                            <span class="text-[11px] text-slate-500 mt-1 block">
                                Pastikan NIK sesuai KTP-el. NIK akan digunakan sebagai identitas resmi akun Anda.
                            </span>
                        @enderror
                    </div>

                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nama Lengkap (Sesuai KTP-el) <span class="text-rose-600">*</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autocomplete="name"
                               placeholder="Nama lengkap pemohon tanpa gelar atau singkatan"
                               class="w-full px-4 py-2.5 bg-white border {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                        @error('name')
                            <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Bagian 2: Kontak & Wilayah Domisili --}}
                <div class="space-y-4">
                    <div class="pb-2 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#0a2647] flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#0a2647] text-white flex items-center justify-center text-[10px] font-bold">2</span>
                            Kontak &amp; Wilayah Domisili
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Alamat Email Aktif <span class="text-rose-600">*</span>
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="email"
                                   placeholder="nama@email.com"
                                   class="w-full px-4 py-2.5 bg-white border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                            @error('email')
                                <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                            @else
                                <span class="text-[11px] text-slate-500 mt-1 block">Digunakan untuk masuk ke akun dan menerima notifikasi.</span>
                            @enderror
                        </div>

                        {{-- Nomor HP / WhatsApp --}}
                        <div>
                            <label for="no_hp" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nomor HP / WhatsApp Aktif <span class="text-rose-600">*</span>
                            </label>
                            <input type="tel"
                                   id="no_hp"
                                   name="no_hp"
                                   value="{{ old('no_hp') }}"
                                   required
                                   inputmode="tel"
                                   minlength="10"
                                   maxlength="15"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full px-4 py-2.5 bg-white border {{ $errors->has('no_hp') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                            @error('no_hp')
                                <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                            @else
                                <span class="text-[11px] text-slate-500 mt-1 block">Untuk pembaruan status permohonan berkas Anda.</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Wilayah RW & RT --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if($hasMasterWilayah)
                            <div>
                                <label for="rw" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Wilayah RW <span class="text-rose-600">*</span>
                                </label>
                                <select id="rw"
                                        name="rw"
                                        required
                                        class="w-full px-4 py-2.5 bg-white border {{ $errors->has('rw') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 transition shadow-2xs">
                                    <option value="">— Pilih RW —</option>
                                    @foreach($wilayahRw as $rwItem)
                                        <option value="{{ $rwItem->nomor_rw }}" {{ $oldRw === $rwItem->nomor_rw ? 'selected' : '' }}>
                                            RW {{ $rwItem->nomor_rw }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('rw')
                                    <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="rt" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Wilayah RT <span class="text-rose-600">*</span>
                                </label>
                                <select id="rt"
                                        name="rt"
                                        required
                                        class="w-full px-4 py-2.5 bg-white border {{ $errors->has('rt') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 transition shadow-2xs">
                                    <option value="">— Pilih RW terlebih dahulu —</option>
                                </select>
                                @error('rt')
                                    <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        @else
                            <div>
                                <label for="rw" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Nomor RW <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" id="rw" name="rw" value="{{ old('rw') }}" required inputmode="numeric" maxlength="3" placeholder="Contoh: 005"
                                       class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#b58942]/20 focus:border-[#b58942] transition shadow-2xs">
                            </div>

                            <div>
                                <label for="rt" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Nomor RT <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" id="rt" name="rt" value="{{ old('rt') }}" required inputmode="numeric" maxlength="3" placeholder="Contoh: 004"
                                       class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#b58942]/20 focus:border-[#b58942] transition shadow-2xs">
                            </div>
                        @endif
                    </div>

                    {{-- Alamat Lengkap Domisili --}}
                    <div>
                        <label for="alamat" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Alamat Lengkap Domisili <span class="text-rose-600">*</span>
                        </label>
                        <textarea id="alamat"
                                  name="alamat"
                                  rows="2"
                                  required
                                  placeholder="Contoh: Jl. Poris Indah Blok C2 No. 12"
                                  class="w-full px-4 py-2.5 bg-white border {{ $errors->has('alamat') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                        @else
                            <span class="text-[11px] text-slate-500 mt-1 block">
                                Tulis nama jalan, gang, blok, atau nomor rumah di wilayah Kelurahan Poris Jaya.
                            </span>
                        @enderror
                    </div>
                </div>

                {{-- Bagian 3: Keamanan Akun --}}
                <div class="space-y-4">
                    <div class="pb-2 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#0a2647] flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#0a2647] text-white flex items-center justify-center text-[10px] font-bold">3</span>
                            Keamanan Akun
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Kata Sandi --}}
                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Buat Kata Sandi <span class="text-rose-600">*</span>
                            </label>
                            <div class="relative">
                                <input type="password"
                                       id="password"
                                       name="password"
                                       required
                                       minlength="8"
                                       autocomplete="new-password"
                                       placeholder="Minimal 8 karakter"
                                       class="w-full pl-4 pr-11 py-2.5 bg-white border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                                <button type="button"
                                        onclick="toggleRegisterPassword('password', 'reg-eye-open-1', 'reg-eye-closed-1')"
                                        class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-600 flex items-center cursor-pointer"
                                        aria-label="Lihat atau sembunyikan kata sandi">
                                    <svg id="reg-eye-open-1" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg id="reg-eye-closed-1" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Kata Sandi --}}
                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Konfirmasi Kata Sandi <span class="text-rose-600">*</span>
                            </label>
                            <div class="relative">
                                <input type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       required
                                       minlength="8"
                                       autocomplete="new-password"
                                       placeholder="Ulangi kata sandi Anda"
                                       class="w-full pl-4 pr-11 py-2.5 bg-white border border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                                <button type="button"
                                        onclick="toggleRegisterPassword('password_confirmation', 'reg-eye-open-2', 'reg-eye-closed-2')"
                                        class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-600 flex items-center cursor-pointer"
                                        aria-label="Lihat atau sembunyikan konfirmasi kata sandi">
                                    <svg id="reg-eye-open-2" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg id="reg-eye-closed-2" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Informasi Pelindungan Data & Tombol Daftar --}}
                <div class="space-y-4 pt-1">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/90 flex items-start gap-2.5 text-[11px] text-slate-600 leading-relaxed">
                        <svg class="w-4 h-4 text-[#b58942] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span>
                            Data kependudukan Anda dijaga kerahasiaannya dan hanya digunakan untuk keperluan verifikasi pelayanan administrasi resmi di Kelurahan Poris Jaya.
                        </span>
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

                    {{-- Tombol Daftar Sekarang (Selaras dengan Tombol Masuk Sekarang) --}}
                    <button type="submit"
                            class="w-full py-3 sm:py-3.5 px-4 rounded-xl bg-[#b58942] hover:bg-[#a07736] active:bg-[#8f692b] text-white font-bold text-sm shadow-xs transition-colors cursor-pointer tracking-wide">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            {{-- Tautan Masuk --}}
            <div class="pt-5 border-t border-slate-100 text-center text-xs text-slate-600">
                <p>
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="text-[#0a2647] font-bold hover:text-[#b58942] hover:underline ml-1">
                        Masuk ke Akun
                    </a>
                </p>
            </div>

        </div>

    </div>
</section>

<script>
    function toggleRegisterPassword(inputId, openIconId, closedIconId) {
        const input = document.getElementById(inputId);
        const eyeOpen = document.getElementById(openIconId);
        const eyeClosed = document.getElementById(closedIconId);
        if (!input) return;

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        eyeOpen?.classList.toggle('hidden', isPassword);
        eyeClosed?.classList.toggle('hidden', !isPassword);
    }

    (function() {
        // 1. Filter angka & penghitung 16 digit NIK
        const nikInput = document.getElementById('nik');
        const nikCounter = document.getElementById('nik-counter');

        function updateNikState() {
            if (!nikInput) return;
            const digitsOnly = nikInput.value.replace(/\D/g, '').slice(0, 16);
            if (nikInput.value !== digitsOnly) {
                nikInput.value = digitsOnly;
            }
            if (nikCounter) {
                nikCounter.textContent = digitsOnly.length + '/16 digit';
                nikCounter.className = 'text-[11px] font-mono font-medium ' +
                    (digitsOnly.length === 16 ? 'text-teal-700' : 'text-slate-400');
            }
        }

        nikInput?.addEventListener('input', updateNikState);
        updateNikState();

        // 2. Filter nomor HP agar hanya angka & tanda + di awal
        const phoneInput = document.getElementById('no_hp');
        phoneInput?.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9+]/g, '');
        });

        // 3. Validasi kesamaan konfirmasi kata sandi sebelum pop-up konfirmasi muncul
        const pwd = document.getElementById('password');
        const pwdConfirm = document.getElementById('password_confirmation');

        function syncPasswordMatch() {
            if (!pwd || !pwdConfirm) return;
            if (pwdConfirm.value !== '' && pwd.value !== pwdConfirm.value) {
                pwdConfirm.setCustomValidity('Konfirmasi kata sandi belum sama dengan kata sandi yang dibuat.');
            } else {
                pwdConfirm.setCustomValidity('');
            }
        }

        pwd?.addEventListener('input', syncPasswordMatch);
        pwdConfirm?.addEventListener('input', syncPasswordMatch);

        // 4. Dropdown berjenjang Wilayah RW -> RT
        @if($hasMasterWilayah)
        const rtMap = @json($rtMap);
        const initialRt = @json($oldRt);
        const rwSelect = document.getElementById('rw');
        const rtSelect = document.getElementById('rt');

        function renderRtOptions(selectedRw, preselectedRt) {
            if (!rtSelect) return;
            rtSelect.innerHTML = '';

            const rtList = rtMap[selectedRw] || [];
            if (!selectedRw || rtList.length === 0) {
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = '— Pilih RW terlebih dahulu —';
                rtSelect.appendChild(placeholder);
                return;
            }

            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = '— Pilih RT —';
            rtSelect.appendChild(defaultOpt);

            rtList.forEach(function(nomorRt) {
                const opt = document.createElement('option');
                opt.value = nomorRt;
                opt.textContent = 'RT ' + nomorRt;
                if (preselectedRt && preselectedRt === nomorRt) {
                    opt.selected = true;
                }
                rtSelect.appendChild(opt);
            });
        }

        rwSelect?.addEventListener('change', function() {
            renderRtOptions(this.value, '');
        });

        if (rwSelect && rwSelect.value) {
            renderRtOptions(rwSelect.value, initialRt);
        }
        @endif
    })();
</script>
@endsection

@push('scripts')
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endpush
