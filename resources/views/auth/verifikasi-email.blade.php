@extends('layouts.auth', ['title' => 'Verifikasi Alamat Email'])

@section('content')
<div class="auth-stack">

    {{-- Identitas Instansi --}}
    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
        <img src="{{ asset('images/logo-kota-tangerang.png') }}"
             alt="Logo Pemerintah Kota Tangerang"
             class="w-11 h-11 object-contain shrink-0 group-hover:scale-105 transition-transform drop-shadow-2xs">
        <div class="leading-tight">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pemerintah Kota Tangerang</p>
            <p class="text-base font-bold text-slate-900">Kelurahan Poris Jaya</p>
        </div>
    </a>

    {{-- Judul & Penjelasan --}}
    <div class="space-y-2.5">
        <div>
            <span class="inline-block px-2.5 py-1 rounded bg-[#0d5c9f] text-white text-[10px] font-semibold uppercase tracking-wider">
                Verifikasi Akun
            </span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Verifikasi Email Anda</h1>
        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
            Sebelum menggunakan layanan, kami perlu memastikan alamat email
            <strong class="text-slate-800">{{ $user->email }}</strong> benar aktif dan milik Anda.
        </p>
    </div>

    {{-- Pesan Status / Error --}}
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

    {{-- Langkah Aktivasi --}}
    <ol class="space-y-3">
        @foreach ([
            'Buka Kotak Masuk atau folder Spam pada email Anda.',
            'Cari email berjudul "Verifikasi Alamat Email — Kelurahan Poris Jaya".',
            'Klik tombol "Verifikasi Email Saya" di dalam email (berlaku 60 menit).',
        ] as $i => $langkah)
            <li class="flex items-start gap-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                <span class="w-6 h-6 rounded-full bg-[#0d5c9f] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-px">{{ $i + 1 }}</span>
                <span>{{ $langkah }}</span>
            </li>
        @endforeach
    </ol>

    {{-- Info Jam Layanan --}}
    <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3.5 text-xs leading-relaxed text-amber-900">
        <p class="font-bold">Belum menerima email verifikasi?</p>
        <p class="mt-1">
            Tunggu 1–2 menit lalu tekan tombol di bawah untuk mengirim ulang tautan baru. Jika masih terkendala, hubungi loket Kelurahan Poris Jaya
            ({{ $pengaturan->jam_pelayanan ?? 'Senin – Jumat: 08.00 – 15.30 WIB' }}).
        </p>
    </div>

    {{-- Tombol Aksi --}}
    <div class="space-y-2.5">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                    class="w-full py-2.5 sm:py-3 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold text-sm shadow-xs transition-colors cursor-pointer">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                Keluar / Masuk dengan Akun Lain
            </button>
        </form>
    </div>

</div>
@endsection
