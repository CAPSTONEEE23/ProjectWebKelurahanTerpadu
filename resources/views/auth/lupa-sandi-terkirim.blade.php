@extends('layouts.auth', ['title' => 'Periksa Email Anda'])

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
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700" aria-hidden="true">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
            </svg>
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Periksa Email Anda</h1>
        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
            @if($emailSamaran)
                Jika <strong class="text-slate-700">{{ $emailSamaran }}</strong> terdaftar pada akun kami, tautan untuk membuat kata sandi baru telah dikirim.
            @else
                Jika alamat email Anda terdaftar pada akun kami, tautan untuk membuat kata sandi baru telah dikirim.
            @endif
        </p>
    </div>

    {{-- Langkah selanjutnya --}}
    <ol class="space-y-3">
        @foreach ([
            'Buka email dari Kelurahan Poris Jaya.',
            'Klik tombol "Atur Ulang Kata Sandi" di dalam email. Tautan berlaku 60 menit.',
            'Buat kata sandi baru, lalu masuk kembali ke akun Anda.',
        ] as $i => $langkah)
            <li class="flex items-start gap-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                <span class="w-6 h-6 rounded-full bg-[#0a2647] text-white text-[11px] font-bold flex items-center justify-center shrink-0 mt-px">{{ $i + 1 }}</span>
                <span>{{ $langkah }}</span>
            </li>
        @endforeach
    </ol>

    {{-- Bantuan jika email tidak ditemukan --}}
    <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3.5 text-xs leading-relaxed text-amber-900 space-y-1.5">
        <p class="font-bold">Email belum masuk?</p>
        <ul class="list-disc pl-4 space-y-0.5">
            <li>Periksa folder <strong>Spam</strong> atau <strong>Promosi</strong>.</li>
            <li>Pastikan alamat email yang dimasukkan sudah benar.</li>
            <li>Tunggu beberapa menit, lalu <a href="{{ route('password.request') }}" class="font-bold underline">kirim ulang tautan</a>.</li>
        </ul>
        <p class="pt-1">
            Masih bermasalah? Datang ke loket kelurahan dengan membawa KTP-el asli
            ({{ $pengaturan->jam_pelayanan ?? 'Senin – Jumat: 08.00 – 15.30 WIB' }}).
        </p>
    </div>

    <a href="{{ route('login') }}"
       class="block w-full text-center py-2.5 sm:py-3 rounded-lg bg-[#b58942] hover:bg-[#a07736] active:bg-[#8f692b] text-white font-bold text-sm shadow-xs transition-colors tracking-wide">
        Kembali ke Halaman Masuk
    </a>

</div>
@endsection
