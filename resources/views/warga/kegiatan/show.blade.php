@extends('layouts.warga', ['title' => $kegiatan->nama_kegiatan])

@section('content')
@php
    $isUpcoming = $kegiatan->tanggal_kegiatan->isFuture() || $kegiatan->tanggal_kegiatan->isToday();
    $waktuPelaksanaan = ($kegiatan->waktu_mulai ? substr($kegiatan->waktu_mulai, 0, 5) : '08:00')
        . ($kegiatan->waktu_selesai ? ' s.d ' . substr($kegiatan->waktu_selesai, 0, 5) : '')
        . ' WIB';
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Page Header Standar (Tombol Kembali Seragam Tanpa Panah) --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Kegiatan Masyarakat', 'url' => route('warga.kegiatan.index')],
            ['label' => $kegiatan->nama_kegiatan],
        ]"
        title="Detail Kegiatan Masyarakat"
        :description="$kegiatan->nama_kegiatan"
    >
        <x-slot:actions>
            <a href="{{ route('warga.kegiatan.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <span>Kembali</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('components.alert')

    {{-- Kartu Utama Informasi Kegiatan --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        @if($kegiatan->foto_kegiatan)
            <div class="w-full h-60 sm:h-72 bg-slate-100 border-b border-slate-200 overflow-hidden">
                <img src="{{ asset('storage/' . $kegiatan->foto_kegiatan) }}"
                     alt="{{ $kegiatan->nama_kegiatan }}"
                     class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-5 sm:p-6 space-y-5">
            <div class="pb-4 border-b border-slate-200 flex flex-wrap items-start justify-between gap-3">
                <div class="space-y-1">
                    @if($kegiatan->kategori)
                        <span class="text-xs font-semibold text-[#b58942] block">{{ $kegiatan->kategori }}</span>
                    @endif
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 leading-snug">
                        {{ $kegiatan->nama_kegiatan }}
                    </h2>
                </div>

                @if($isUpcoming)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 shrink-0">
                        Akan Datang
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-900 border border-emerald-300 shrink-0">
                        Telah Selesai
                    </span>
                @endif
            </div>

            {{-- Rincian Pelaksanaan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-slate-500 block">Tanggal Pelaksanaan</span>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $kegiatan->tanggal_kegiatan->translatedFormat('l, d F Y') }}</p>
                </div>
                <div>
                    <span class="text-slate-500 block">Waktu Kegiatan</span>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $waktuPelaksanaan }}</p>
                </div>
                <div>
                    <span class="text-slate-500 block">Penyelenggara</span>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $kegiatan->penyelenggara ?? 'Kelurahan Poris Jaya' }}</p>
                </div>
                <div>
                    <span class="text-slate-500 block">Lokasi Pelaksanaan</span>
                    <div class="flex flex-wrap items-center gap-2 mt-0.5">
                        <span class="font-semibold text-slate-800">{{ $kegiatan->lokasi }}</span>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($kegiatan->lokasi . ', Poris Jaya, Tangerang') }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#144272] hover:underline">
                            <span>Google Maps</span>
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                    <span class="text-slate-500 block mb-1.5">Deskripsi &amp; Rangkaian Kegiatan</span>
                    <div class="text-slate-800 leading-relaxed whitespace-pre-line">
                        {{ $kegiatan->deskripsi }}
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                <span>Dipublikasikan oleh: {{ $kegiatan->penulis->name ?? 'Aparatur Kelurahan Poris Jaya' }}</span>
                <span> diperbarui {{ $kegiatan->updated_at->translatedFormat('d F Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Agenda Kegiatan Lainnya --}}
    @if($kegiatanTerkait->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-2xs space-y-4">
            <div class="pb-3 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-[#0a2647]">Agenda Kegiatan Lainnya</h3>
                <a href="{{ route('warga.kegiatan.index') }}" class="text-xs font-semibold text-[#144272] hover:underline">
                    Lihat Semua
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($kegiatanTerkait as $terkait)
                    <a href="{{ route('warga.kegiatan.show', $terkait->slug) }}"
                       class="p-4 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50/50 transition-colors space-y-1.5 block">
                        <span class="text-[11px] text-slate-500 font-medium block">
                            {{ $terkait->tanggal_kegiatan->translatedFormat('d M Y') }}
                        </span>
                        <h4 class="text-xs font-bold text-[#0a2647] line-clamp-2 leading-snug">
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
