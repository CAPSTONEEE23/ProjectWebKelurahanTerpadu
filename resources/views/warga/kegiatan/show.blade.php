@extends('layouts.warga', ['title' => 'Detail Kegiatan'])

@section('content')
@php
    $isUpcoming = $kegiatan->tanggal_kegiatan->isFuture() || $kegiatan->tanggal_kegiatan->isToday();
    $waktuPelaksanaan = ($kegiatan->waktu_mulai ? substr($kegiatan->waktu_mulai, 0, 5) : '08:00')
        . ($kegiatan->waktu_selesai ? ' s.d ' . substr($kegiatan->waktu_selesai, 0, 5) : '')
        . ' WIB';
@endphp

<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('warga.kegiatan.index') }}" class="hover:text-[#0a2647] transition-colors">Kegiatan Masyarakat</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Detail</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">
                {{ $kegiatan->nama_kegiatan }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ $kegiatan->kategori ?? 'Kegiatan Kemasyarakatan' }} &middot; {{ $kegiatan->tanggal_kegiatan->translatedFormat('l, d F Y') }}
            </p>
        </div>

        <a href="{{ route('warga.kegiatan.index') }}"
           class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            Kembali
        </a>
    </div>

    {{-- Kartu Utama Informasi Kegiatan --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        @if($kegiatan->foto_kegiatan)
            <div class="w-full h-60 sm:h-72 bg-slate-100 border-b border-slate-200 overflow-hidden">
                <img src="{{ asset('storage/' . $kegiatan->foto_kegiatan) }}"
                     alt="{{ $kegiatan->nama_kegiatan }}"
                     class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-5 sm:p-6 space-y-6">
            <div class="pb-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Informasi Pelaksanaan</p>
                    <h2 class="text-base sm:text-lg font-extrabold text-[#0a2647] leading-snug mt-0.5">
                        {{ $kegiatan->nama_kegiatan }}
                    </h2>
                </div>

                @if($isUpcoming)
                    <span class="inline-flex items-center px-3 py-1 rounded-md text-[11px] font-bold bg-amber-500 text-white shadow-2xs shrink-0">
                        Akan Datang
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-md text-[11px] font-bold bg-emerald-600 text-white shadow-2xs shrink-0">
                        Telah Selesai
                    </span>
                @endif
            </div>

            {{-- Rincian Pelaksanaan --}}
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                <div>
                    <dt class="text-[11px] text-slate-500">Tanggal Pelaksanaan</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">{{ $kegiatan->tanggal_kegiatan->translatedFormat('l, d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Waktu Kegiatan</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">{{ $waktuPelaksanaan }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Penyelenggara</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">{{ $kegiatan->penyelenggara ?? 'Kelurahan Poris Jaya' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Lokasi Pelaksanaan</dt>
                    <dd class="flex flex-wrap items-center gap-2 mt-0.5">
                        <span class="font-semibold text-slate-800">{{ $kegiatan->lokasi }}</span>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($kegiatan->lokasi . ', Poris Jaya, Tangerang') }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors">
                            <span>Google Maps</span>
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </dd>
                </div>

                <div class="sm:col-span-2 pt-2">
                    <dt class="text-[11px] text-slate-500 mb-1.5">Deskripsi &amp; Rangkaian Kegiatan</dt>
                    <dd class="text-slate-800 leading-relaxed whitespace-pre-line p-4 rounded-xl bg-white border border-slate-300">{{ $kegiatan->deskripsi }}</dd>
                </div>
            </dl>

            <div class="pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                <span>Dipublikasikan oleh: <strong class="font-semibold text-slate-700">{{ $kegiatan->penulis->name ?? 'Aparatur Kelurahan Poris Jaya' }}</strong></span>
                <span>Diperbarui {{ $kegiatan->updated_at->translatedFormat('d F Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Agenda Kegiatan Lainnya --}}
    @if($kegiatanTerkait->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs space-y-4">
            <div class="pb-3.5 border-b border-slate-200/80 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Informasi Lainnya</p>
                    <h3 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Agenda Kegiatan Lainnya</h3>
                </div>
                <a href="{{ route('warga.kegiatan.index') }}" class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors">
                    Lihat Semua
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($kegiatanTerkait as $terkait)
                    <a href="{{ route('warga.kegiatan.show', $terkait->slug) }}"
                       class="p-4 rounded-xl border border-slate-200 bg-white hover:border-[#0a2647]/40 hover:shadow-xs transition-all space-y-1.5 block">
                        <span class="text-[11px] text-[#b58942] font-bold block">
                            {{ $terkait->tanggal_kegiatan->translatedFormat('d M Y') }}
                        </span>
                        <h4 class="text-xs font-extrabold text-[#0a2647] line-clamp-2 leading-snug">
                            {{ $terkait->nama_kegiatan }}
                        </h4>
                        <p class="text-[11px] text-slate-500 truncate">{{ $terkait->lokasi }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
