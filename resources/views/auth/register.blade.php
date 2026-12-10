@extends('layouts.guest', ['title' => 'Pendaftaran Akun Warga'])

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

<section class="bg-white py-10 sm:py-14 px-4 min-h-[calc(100vh-72px)] flex items-center justify-center">
    <div class="w-full max-w-2xl mx-auto">

        <div class="bg-white rounded-2xl border border-slate-100 p-6 sm:p-10 shadow-[0_6px_28px_rgba(15,23,42,0.07)] space-y-6">

            {{-- Identitas & Judul Halaman --}}
            <div class="text-center space-y-2.5 pb-2">
                <a href="{{ route('home') }}" class="inline-block group" title="Kembali ke Beranda">
                    <img src="{{ asset('images/logo-kota-tangerang.png') }}"
                         alt="Logo Pemerintah Kota Tangerang"
                         class="w-14 h-14 object-contain mx-auto group-hover:scale-105 transition-transform drop-shadow-2xs">
                </a>
                <div>
                    <span class="inline-block px-2.5 py-1 rounded bg-[#0d5c9f] text-white text-[10px] font-semibold uppercase tracking-wider">
                        Portal Warga
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
                    Pendaftaran Akun Warga
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto leading-relaxed">
                    Lengkapi data identitas kependudukan sesuai KTP-el untuk mulai mengakses layanan administrasi, pengaduan, dan peminjaman fasilitas secara daring.
                </p>
            </div>

            @include('components.alert')

            {{-- Formulir Pendaftaran Akun Warga --}}
            <form id="register-warga-form" method="POST" action="{{ route('register') }}" novalidate data-no-confirm="true" class="space-y-6">
                @csrf

                {{-- Bagian 1: Identitas Kependudukan --}}
                <div class="space-y-4">
                    <div class="pb-2 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#0d5c9f] text-white flex items-center justify-center text-[10px] font-semibold">1</span>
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
                        <div class="flex gap-2">
                            <input type="text"
                                   id="nik"
                                   name="nik"
                                   value="{{ old('nik') }}"
                                   required
                                   inputmode="numeric"
                                   maxlength="16"
                                   minlength="16"
                                   pattern="[0-9]{16}"
                                   placeholder="Masukkan 16 digit NIK sesuai KTP-el (mis. 367103...)"
                                   class="flex-1 min-w-0 px-4 py-2.5 bg-white border border-slate-300 focus:border-[#0d5c9f] focus:ring-[#0d5c9f]/15 rounded-xl text-sm font-mono text-slate-800 placeholder:font-sans placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                            <button type="button"
                                    id="btn-cek-nik"
                                    class="px-4 py-2.5 rounded-xl border border-[#0d5c9f] bg-white hover:bg-[#0d5c9f] text-[#0d5c9f] hover:text-white text-xs font-semibold transition-colors shrink-0 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                Cek NIK
                            </button>
                        </div>
                        <div id="nik-verify-box" class="hidden mt-2 p-3 rounded-xl text-xs leading-relaxed"></div>
                        <p id="error-nik" data-error-for="nik" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('nik') ? '' : 'hidden' }}">{{ $errors->first('nik') }}</p>
                        <span id="hint-nik" data-hint-for="nik" class="text-[11px] text-slate-500 mt-1 {{ $errors->has('nik') ? 'hidden' : 'block' }}">
                            NIK divalidasi berdasarkan format resmi Kemendagri (kode wilayah Kecamatan Batuceper <strong class="font-mono text-slate-700">367103</strong>) dan data kependudukan Kelurahan Poris Jaya.
                        </span>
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
                               class="w-full px-4 py-2.5 bg-white border border-slate-300 focus:border-[#0d5c9f] focus:ring-[#0d5c9f]/15 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                        <p id="error-name" data-error-for="name" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('name') ? '' : 'hidden' }}">{{ $errors->first('name') }}</p>
                    </div>
                </div>

                {{-- Bagian 2: Kontak & Wilayah Domisili --}}
                <div class="space-y-4">
                    <div class="pb-2 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#0d5c9f] text-white flex items-center justify-center text-[10px] font-semibold">2</span>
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
                                   class="w-full px-4 py-2.5 bg-white border border-slate-300 focus:border-[#0d5c9f] focus:ring-[#0d5c9f]/15 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                            <p id="error-email" data-error-for="email" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('email') ? '' : 'hidden' }}">{{ $errors->first('email') }}</p>
                            <span id="hint-email" data-hint-for="email" class="text-[11px] text-slate-500 mt-1 {{ $errors->has('email') ? 'hidden' : 'block' }}">Gunakan email aktif (mis. Gmail). Tautan verifikasi aktivasi akun akan dikirim ke email ini.</span>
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
                                   maxlength="16"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full px-4 py-2.5 bg-white border border-slate-300 focus:border-[#0d5c9f] focus:ring-[#0d5c9f]/15 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                            <p id="error-no_hp" data-error-for="no_hp" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('no_hp') ? '' : 'hidden' }}">{{ $errors->first('no_hp') }}</p>
                            <span id="hint-no_hp" data-hint-for="no_hp" class="text-[11px] text-slate-500 mt-1 {{ $errors->has('no_hp') ? 'hidden' : 'block' }}">Untuk pembaruan status permohonan berkas Anda.</span>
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
                                        class="w-full px-4 py-2.5 bg-white border border-slate-300 focus:border-[#0d5c9f] focus:ring-[#0d5c9f]/15 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 transition shadow-2xs">
                                    <option value="">— Pilih RW —</option>
                                    @foreach($wilayahRw as $rwItem)
                                        <option value="{{ $rwItem->nomor_rw }}" {{ $oldRw === $rwItem->nomor_rw ? 'selected' : '' }}>
                                            RW {{ $rwItem->nomor_rw }}
                                        </option>
                                    @endforeach
                                </select>
                                <p id="error-rw" data-error-for="rw" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('rw') ? '' : 'hidden' }}">{{ $errors->first('rw') }}</p>
                            </div>

                            <div>
                                <label for="rt" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Wilayah RT <span class="text-rose-600">*</span>
                                </label>
                                <select id="rt"
                                        name="rt"
                                        required
                                        {{ $oldRw ? '' : 'disabled' }}
                                        class="w-full px-4 py-2.5 bg-white border border-slate-300 focus:border-[#0d5c9f] focus:ring-[#0d5c9f]/15 rounded-xl text-sm text-slate-800 disabled:bg-slate-50 disabled:text-slate-400 disabled:cursor-not-allowed focus:outline-none focus:ring-2 transition shadow-2xs">
                                    <option value="">— Pilih RW terlebih dahulu —</option>
                                </select>
                                <p id="error-rt" data-error-for="rt" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('rt') ? '' : 'hidden' }}">{{ $errors->first('rt') }}</p>
                            </div>
                        @else
                            <div>
                                <label for="rw" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Nomor RW <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" id="rw" name="rw" value="{{ old('rw') }}" required inputmode="numeric" maxlength="3" placeholder="Contoh: 005"
                                       class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition shadow-2xs">
                                <p id="error-rw" data-error-for="rw" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('rw') ? '' : 'hidden' }}">{{ $errors->first('rw') }}</p>
                            </div>

                            <div>
                                <label for="rt" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Nomor RT <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" id="rt" name="rt" value="{{ old('rt') }}" required inputmode="numeric" maxlength="3" placeholder="Contoh: 004"
                                       class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition shadow-2xs">
                                <p id="error-rt" data-error-for="rt" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('rt') ? '' : 'hidden' }}">{{ $errors->first('rt') }}</p>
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
                                  maxlength="500"
                                  placeholder="Contoh: Jl. Poris Indah Blok C2 No. 12"
                                  class="w-full px-4 py-2.5 bg-white border border-slate-300 focus:border-[#0d5c9f] focus:ring-[#0d5c9f]/15 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">{{ old('alamat') }}</textarea>
                        <p id="error-alamat" data-error-for="alamat" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('alamat') ? '' : 'hidden' }}">{{ $errors->first('alamat') }}</p>
                        <span id="hint-alamat" data-hint-for="alamat" class="text-[11px] text-slate-500 mt-1 {{ $errors->has('alamat') ? 'hidden' : 'block' }}">
                            Tulis nama jalan, gang, blok, atau nomor rumah di wilayah Kelurahan Poris Jaya.
                        </span>
                    </div>
                </div>

                {{-- Bagian 3: Keamanan Akun --}}
                <div class="space-y-4">
                    <div class="pb-2 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#0d5c9f] text-white flex items-center justify-center text-[10px] font-semibold">3</span>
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
                                       placeholder="Minimal 8 karakter (huruf & angka)"
                                       class="w-full pl-4 pr-11 py-2.5 bg-white border border-slate-300 focus:border-[#0d5c9f] focus:ring-[#0d5c9f]/15 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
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
                            <p id="error-password" data-error-for="password" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('password') ? '' : 'hidden' }}">{{ $errors->first('password') }}</p>

                            {{-- Panduan Syarat Kata Sandi (Live) --}}
                            <ul id="password-rules" class="mt-2 space-y-1 text-[11px] text-slate-400">
                                <li id="rule-length" class="flex items-center gap-1.5 transition-colors">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Minimal 8 karakter</span>
                                </li>
                                <li id="rule-letter" class="flex items-center gap-1.5 transition-colors">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Mengandung huruf (a–z)</span>
                                </li>
                                <li id="rule-number" class="flex items-center gap-1.5 transition-colors">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Mengandung angka (0–9)</span>
                                </li>
                            </ul>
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
                                       class="w-full pl-4 pr-11 py-2.5 bg-white border border-slate-300 focus:border-[#0d5c9f] focus:ring-[#0d5c9f]/15 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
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
                            <p id="error-password_confirmation" data-error-for="password_confirmation" class="text-[11px] text-rose-600 font-medium mt-1 {{ $errors->has('password_confirmation') ? '' : 'hidden' }}">{{ $errors->first('password_confirmation') }}</p>
                            <p id="password-match-ok" class="text-[11px] text-emerald-600 font-medium mt-1 hidden">Kata sandi sudah sesuai.</p>
                        </div>
                    </div>
                </div>

                {{-- Informasi Pelindungan Data & Tombol Daftar --}}
                <div class="space-y-4 pt-1">
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 flex items-start gap-2.5 text-[11px] text-slate-600 leading-relaxed">
                        <svg class="w-4 h-4 text-[#0d5c9f] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span>
                            Data kependudukan Anda dijaga kerahasiaannya dan hanya digunakan untuk keperluan verifikasi pelayanan administrasi resmi di Kelurahan Poris Jaya.
                        </span>
                    </div>

                    {{-- Cloudflare Turnstile CAPTCHA --}}
                    @if(config('services.turnstile.site_key'))
                        <div class="pt-1 flex flex-col items-center justify-center">
                            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light" data-callback="onRegisterTurnstileSuccess"></div>
                            <p id="error-cf-turnstile-response" data-error-for="cf-turnstile-response" class="text-[11px] text-rose-600 font-medium mt-1 text-center {{ $errors->has('cf-turnstile-response') ? '' : 'hidden' }}">{{ $errors->first('cf-turnstile-response') }}</p>
                        </div>
                    @endif

                    {{-- Tombol Daftar Sekarang (Selaras dengan Tombol Masuk Sekarang) --}}
                    <button type="submit"
                            id="register-submit-btn"
                            class="w-full py-3 sm:py-3.5 px-4 rounded-xl bg-[#0d5c9f] hover:bg-[#0b4f8a] active:bg-[#093e6e] disabled:opacity-70 disabled:cursor-not-allowed text-white font-semibold text-sm shadow-xs transition-colors cursor-pointer flex items-center justify-center gap-2">
                        <svg id="register-submit-spinner" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="register-submit-label">Daftar Sekarang</span>
                    </button>
                </div>
            </form>

            {{-- Tautan Masuk --}}
            <div class="pt-5 border-t border-slate-100 text-center text-xs text-slate-600">
                <p>
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="text-[#0d5c9f] font-semibold hover:underline ml-1">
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
        const form = document.getElementById('register-warga-form');
        const submitBtn = document.getElementById('register-submit-btn');
        const submitSpinner = document.getElementById('register-submit-spinner');
        const submitLabel = document.getElementById('register-submit-label');
        const nikInput = document.getElementById('nik');
        const nikCounter = document.getElementById('nik-counter');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('no_hp');
        const rwField = document.getElementById('rw');
        const rtField = document.getElementById('rt');
        const alamatInput = document.getElementById('alamat');
        const pwd = document.getElementById('password');
        const pwdConfirm = document.getElementById('password_confirmation');
        const pwdMatchOk = document.getElementById('password-match-ok');
        const ruleLength = document.getElementById('rule-length');
        const ruleLetter = document.getElementById('rule-letter');
        const ruleNumber = document.getElementById('rule-number');

        let hasAttemptedSubmit = false;
        let isSubmitting = false;

        function setFieldError(fieldName, message) {
            const errEl = document.querySelector('[data-error-for="' + fieldName + '"]');
            const hintEl = document.querySelector('[data-hint-for="' + fieldName + '"]');
            const inputEl = document.getElementById(fieldName);

            if (errEl) {
                if (message) {
                    errEl.textContent = message;
                    errEl.classList.remove('hidden');
                } else {
                    errEl.textContent = '';
                    errEl.classList.add('hidden');
                }
            }

            if (hintEl) {
                if (message) {
                    hintEl.classList.add('hidden');
                    hintEl.classList.remove('block');
                } else {
                    hintEl.classList.remove('hidden');
                    hintEl.classList.add('block');
                }
            }

            if (inputEl) {
                inputEl.setAttribute('aria-invalid', message ? 'true' : 'false');
            }
        }

        function setRuleState(el, passed) {
            if (!el) return;
            el.classList.toggle('text-emerald-600', passed);
            el.classList.toggle('font-medium', passed);
            el.classList.toggle('text-slate-400', !passed);
        }

        function updatePasswordChecklist() {
            const val = pwd ? pwd.value : '';
            setRuleState(ruleLength, val.length >= 8);
            setRuleState(ruleLetter, /[a-zA-Z]/.test(val));
            setRuleState(ruleNumber, /[0-9]/.test(val));
        }

        function updatePasswordMatchHint() {
            if (!pwd || !pwdConfirm || !pwdMatchOk) return;
            if (pwdConfirm.value !== '' && pwd.value !== '' && pwd.value === pwdConfirm.value) {
                pwdMatchOk.classList.remove('hidden');
            } else {
                pwdMatchOk.classList.add('hidden');
            }
        }

        function validateField(fieldName) {
            switch (fieldName) {
                case 'nik': {
                    const val = (nikInput?.value || '').trim();
                    if (!val) return 'NIK wajib diisi.';
                    if (!/^[0-9]{16}$/.test(val)) return 'NIK harus terdiri dari 16 digit angka sesuai KTP-el.';
                    const prov = parseInt(val.slice(0, 2), 10);
                    const kab = parseInt(val.slice(2, 4), 10);
                    const kec = parseInt(val.slice(4, 6), 10);
                    if (prov < 1 || kab < 1 || kec < 1) return 'Kode wilayah pada 6 digit awal NIK tidak valid.';
                    const ddRaw = parseInt(val.slice(6, 8), 10);
                    const mm = parseInt(val.slice(8, 10), 10);
                    const validDay = (ddRaw >= 1 && ddRaw <= 31) || (ddRaw >= 41 && ddRaw <= 71);
                    if (!validDay || mm < 1 || mm > 12) return 'Format tanggal lahir pada NIK (digit ke-7 s.d. ke-12) tidak valid.';
                    if (val.slice(12, 16) === '0000') return 'Nomor urut pada 4 digit terakhir NIK tidak valid.';
                    return '';
                }
                case 'name': {
                    const val = (nameInput?.value || '').trim();
                    if (!val) return 'Nama lengkap sesuai KTP-el wajib diisi.';
                    return '';
                }
                case 'email': {
                    const val = (emailInput?.value || '').trim();
                    if (!val) return 'Alamat email wajib diisi.';
                    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) return 'Format alamat email tidak valid.';
                    return '';
                }
                case 'no_hp': {
                    const val = (phoneInput?.value || '').trim();
                    if (!val) return 'Nomor HP atau WhatsApp aktif wajib diisi.';
                    if (val.length < 10) return 'Nomor HP minimal terdiri dari 10 digit angka.';
                    if (val.length > 16 || !/^[0-9+\-\s]{10,16}$/.test(val)) {
                        return 'Format nomor HP tidak valid. Gunakan angka saja, contoh: 081234567890.';
                    }
                    return '';
                }
                case 'rw': {
                    const val = (rwField?.value || '').trim();
                    if (!val) return 'Nomor RW wajib dipilih atau diisi.';
                    if (!/^[0-9]{1,3}$/.test(val)) return 'Nomor RW hanya berisi angka, contoh: 005.';
                    return '';
                }
                case 'rt': {
                    const val = (rtField?.value || '').trim();
                    if (!val) {
                        if (rwField && !rwField.value.trim() && rtField?.tagName === 'SELECT') {
                            return 'Pilih RW terlebih dahulu, lalu pilih nomor RT.';
                        }
                        return 'Nomor RT wajib dipilih atau diisi.';
                    }
                    if (!/^[0-9]{1,3}$/.test(val)) return 'Nomor RT hanya berisi angka, contoh: 004.';
                    return '';
                }
                case 'alamat': {
                    const val = (alamatInput?.value || '').trim();
                    if (!val) return 'Alamat lengkap domisili wajib diisi.';
                    if (val.length > 500) return 'Alamat lengkap maksimal 500 karakter.';
                    return '';
                }
                case 'password': {
                    const val = pwd?.value || '';
                    if (!val) return 'Kata sandi wajib diisi.';
                    if (val.length < 8) return 'Kata sandi minimal terdiri dari 8 karakter.';
                    if (!/[a-zA-Z]/.test(val)) return 'Kata sandi harus mengandung huruf.';
                    if (!/[0-9]/.test(val)) return 'Kata sandi harus mengandung angka.';
                    return '';
                }
                case 'password_confirmation': {
                    const val = pwdConfirm?.value || '';
                    if (!val) return 'Konfirmasi kata sandi wajib diisi.';
                    if (val !== (pwd?.value || '')) return 'Konfirmasi kata sandi tidak sama dengan kata sandi yang dibuat.';
                    return '';
                }
                case 'cf-turnstile-response': {
                    const widget = form?.querySelector('.cf-turnstile');
                    if (!widget) return '';
                    const tokenInput = form?.querySelector('input[name="cf-turnstile-response"]');
                    if (!tokenInput || !tokenInput.value.trim()) {
                        return 'Verifikasi keamanan (CAPTCHA) wajib diselesaikan.';
                    }
                    return '';
                }
                default:
                    return '';
            }
        }

        function checkAndDisplayField(fieldName) {
            const msg = validateField(fieldName);
            setFieldError(fieldName, msg);
            if (fieldName === 'password_confirmation') {
                updatePasswordMatchHint();
            }
            return !msg;
        }

        // 1. Filter angka & penghitung 16 digit NIK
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

        nikInput?.addEventListener('input', function() {
            updateNikState();
            const verifyBox = document.getElementById('nik-verify-box');
            if (verifyBox) {
                verifyBox.classList.add('hidden');
                verifyBox.textContent = '';
            }
            if (hasAttemptedSubmit || !document.getElementById('error-nik')?.classList.contains('hidden')) {
                checkAndDisplayField('nik');
            }
        });
        nikInput?.addEventListener('blur', function() {
            if (this.value.trim() !== '' || hasAttemptedSubmit) {
                checkAndDisplayField('nik');
            }
        });
        updateNikState();

        // 1b. Tombol Cek NIK real-time ke data kependudukan Kelurahan Poris Jaya
        const btnCekNik = document.getElementById('btn-cek-nik');
        const nikVerifyBox = document.getElementById('nik-verify-box');
        const cekNikUrl = @json(route('register.cek-nik'));

        async function jalankanCekNik() {
            if (!nikInput || !btnCekNik || !nikVerifyBox) return;
            const localErr = validateField('nik');
            if (localErr) {
                setFieldError('nik', localErr);
                nikVerifyBox.classList.add('hidden');
                return;
            }

            setFieldError('nik', '');
            btnCekNik.disabled = true;
            const originalLabel = btnCekNik.textContent;
            btnCekNik.textContent = 'Memeriksa...';
            nikVerifyBox.classList.add('hidden');

            try {
                const res = await fetch(cekNikUrl + '?nik=' + encodeURIComponent(nikInput.value.trim()), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const payload = await res.json();

                if (res.ok && payload.valid && payload.data) {
                    const d = payload.data;
                    nikVerifyBox.className = 'mt-2 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 leading-relaxed';
                    nikVerifyBox.innerHTML =
                        '<strong class="font-bold text-emerald-800">NIK Terverifikasi:</strong> ' +
                        'Tercatat atas nama <strong class="font-semibold">' + d.nama_tersamar + '</strong> ' +
                        '(RT ' + d.rt + ' / RW ' + d.rw + ', Domisili ' + d.status_domisili + '). ' +
                        'Wilayah RW &amp; RT telah disesuaikan otomatis.';

                    if (rwField) {
                        rwField.value = d.rw;
                        if (typeof renderRtOptions === 'function') {
                            renderRtOptions(d.rw, d.rt);
                        } else if (rtField) {
                            rtField.value = d.rt;
                        }
                        setFieldError('rw', '');
                        setFieldError('rt', '');
                    }
                } else {
                    const msg = payload.message || 'NIK tidak terdaftar dalam data kependudukan Kelurahan Poris Jaya.';
                    setFieldError('nik', msg);
                    nikVerifyBox.classList.add('hidden');
                }
            } catch (err) {
                nikVerifyBox.className = 'mt-2 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed';
                nikVerifyBox.textContent = 'Gagal menghubungi layanan pengecekan NIK. Anda tetap dapat menekan Daftar Sekarang untuk validasi saat pengiriman.';
            } finally {
                btnCekNik.disabled = false;
                btnCekNik.textContent = originalLabel;
            }
        }

        btnCekNik?.addEventListener('click', jalankanCekNik);

        // 2. Filter nomor HP agar hanya angka & tanda + di awal
        phoneInput?.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9+]/g, '');
            if (hasAttemptedSubmit || !document.getElementById('error-no_hp')?.classList.contains('hidden')) {
                checkAndDisplayField('no_hp');
            }
        });
        phoneInput?.addEventListener('blur', function() {
            if (this.value.trim() !== '' || hasAttemptedSubmit) {
                checkAndDisplayField('no_hp');
            }
        });

        // 3. Validasi inline real-time untuk Nama, Email, Alamat
        [
            ['name', nameInput],
            ['email', emailInput],
            ['alamat', alamatInput],
        ].forEach(function([fieldName, el]) {
            el?.addEventListener('input', function() {
                if (hasAttemptedSubmit || !document.getElementById('error-' + fieldName)?.classList.contains('hidden')) {
                    checkAndDisplayField(fieldName);
                }
            });
            el?.addEventListener('blur', function() {
                if (this.value.trim() !== '' || hasAttemptedSubmit) {
                    checkAndDisplayField(fieldName);
                }
            });
        });

        // 4. Checklist syarat kata sandi & kecocokan konfirmasi kata sandi secara live
        pwd?.addEventListener('input', function() {
            updatePasswordChecklist();
            if (hasAttemptedSubmit || !document.getElementById('error-password')?.classList.contains('hidden')) {
                checkAndDisplayField('password');
            }
            if (pwdConfirm && pwdConfirm.value !== '') {
                checkAndDisplayField('password_confirmation');
            } else {
                updatePasswordMatchHint();
            }
        });
        pwd?.addEventListener('blur', function() {
            if (this.value !== '' || hasAttemptedSubmit) {
                checkAndDisplayField('password');
            }
        });

        pwdConfirm?.addEventListener('input', function() {
            if (this.value !== '' || hasAttemptedSubmit) {
                checkAndDisplayField('password_confirmation');
            } else {
                setFieldError('password_confirmation', '');
                updatePasswordMatchHint();
            }
        });
        pwdConfirm?.addEventListener('blur', function() {
            if (this.value !== '' || hasAttemptedSubmit) {
                checkAndDisplayField('password_confirmation');
            }
        });
        updatePasswordChecklist();

        // 5. Dropdown berjenjang Wilayah RW -> RT
        @if($hasMasterWilayah)
        const rtMap = @json($rtMap);
        const initialRt = @json($oldRt);

        function renderRtOptions(selectedRw, preselectedRt) {
            if (!rtField) return;
            rtField.innerHTML = '';

            const rtList = rtMap[selectedRw] || [];
            if (!selectedRw || rtList.length === 0) {
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = selectedRw
                    ? '— Belum ada RT aktif di RW ini —'
                    : '— Pilih RW terlebih dahulu —';
                rtField.appendChild(placeholder);
                rtField.disabled = true;
                return;
            }

            rtField.disabled = false;

            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = '— Pilih RT —';
            rtField.appendChild(defaultOpt);

            rtList.forEach(function(nomorRt) {
                const opt = document.createElement('option');
                opt.value = nomorRt;
                opt.textContent = 'RT ' + nomorRt;
                if (preselectedRt && preselectedRt === nomorRt) {
                    opt.selected = true;
                }
                rtField.appendChild(opt);
            });
        }

        rwField?.addEventListener('change', function() {
            renderRtOptions(this.value, '');
            if (hasAttemptedSubmit || !document.getElementById('error-rw')?.classList.contains('hidden')) {
                checkAndDisplayField('rw');
            }
            if (!document.getElementById('error-rt')?.classList.contains('hidden')) {
                setFieldError('rt', '');
            }
        });

        rtField?.addEventListener('change', function() {
            if (hasAttemptedSubmit || !document.getElementById('error-rt')?.classList.contains('hidden')) {
                checkAndDisplayField('rt');
            }
        });

        if (rwField && rwField.value) {
            renderRtOptions(rwField.value, initialRt);
        }
        @else
        [
            ['rw', rwField],
            ['rt', rtField],
        ].forEach(function([fieldName, el]) {
            el?.addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 3);
                if (hasAttemptedSubmit || !document.getElementById('error-' + fieldName)?.classList.contains('hidden')) {
                    checkAndDisplayField(fieldName);
                }
            });
            el?.addEventListener('blur', function() {
                if (this.value.trim() !== '' || hasAttemptedSubmit) {
                    checkAndDisplayField(fieldName);
                }
            });
        });
        @endif

        // 6. Validasi menyeluruh saat klik Daftar Sekarang & pencegahan double-submit
        function resetSubmitButton() {
            isSubmitting = false;
            if (submitBtn) submitBtn.disabled = false;
            submitSpinner?.classList.add('hidden');
            if (submitLabel) submitLabel.textContent = 'Daftar Sekarang';
        }

        form?.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }

            hasAttemptedSubmit = true;
            const fieldsToValidate = [
                'nik',
                'name',
                'email',
                'no_hp',
                'rw',
                'rt',
                'alamat',
                'password',
                'password_confirmation',
                'cf-turnstile-response',
            ];

            let firstInvalidField = null;
            fieldsToValidate.forEach(function(fieldName) {
                const valid = checkAndDisplayField(fieldName);
                if (!valid && !firstInvalidField) {
                    firstInvalidField = fieldName;
                }
            });

            if (firstInvalidField) {
                e.preventDefault();
                const focusTarget = firstInvalidField === 'cf-turnstile-response'
                    ? form.querySelector('.cf-turnstile')
                    : document.getElementById(firstInvalidField);

                if (focusTarget) {
                    focusTarget.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (typeof focusTarget.focus === 'function' && !focusTarget.disabled) {
                        focusTarget.focus({ preventScroll: true });
                    }
                }
                return;
            }

            isSubmitting = true;
            if (submitBtn) submitBtn.disabled = true;
            submitSpinner?.classList.remove('hidden');
            if (submitLabel) submitLabel.textContent = 'Memproses Pendaftaran...';
        });

        window.onRegisterTurnstileSuccess = function() {
            setFieldError('cf-turnstile-response', '');
        };

        window.addEventListener('pageshow', function(e) {
            if (e.persisted) {
                resetSubmitButton();
            }
        });
    })();
</script>
@endsection

@push('scripts')
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endpush
