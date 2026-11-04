@extends('layouts.warga', ['title' => $kegiatan->nama_kegiatan])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
        <span>/</span>
        <a href="{{ route('warga.kegiatan.index') }}" class="hover:text-emerald-700 transition">Kegiatan Masyarakat</a>
        <span>/</span>
        <span class="text-slate-700 font-semibold truncate max-w-xs">{{ $kegiatan->nama_kegiatan }}</span>
    </nav>

    {{-- Card Detail Kegiatan --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden space-y-6">
        @if($kegiatan->foto_kegiatan)
            <div class="w-full h-64 sm:h-80 bg-slate-100 overflow-hidden">
                <img src="{{ asset('storage/' . $kegiatan->foto_kegiatan) }}" alt="{{ $kegiatan->nama_kegiatan }}"
                     class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-6 sm:p-8 space-y-6">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                        Agenda Kelurahan
                    </span>
                    @if($kegiatan->tanggal_kegiatan->isFuture() || $kegiatan->tanggal_kegiatan->isToday())
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Akan Datang
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                            Telah Dilaksanakan
                        </span>
                    @endif
                </div>

                <h1 class="text-xl sm:text-3xl font-extrabold text-[#0a2647] tracking-tight leading-snug">
                    {{ $kegiatan->nama_kegiatan }}
                </h1>
            </div>

            {{-- Info Strip --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs">
                <div>
                    <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Tanggal Pelaksanaan</span>
                    <p class="font-bold text-slate-800 mt-0.5">📅 {{ $kegiatan->tanggal_kegiatan->translatedFormat('l, d F Y') }}</p>
                </div>
                <div>
                    <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Waktu Acara</span>
                    <p class="font-bold text-slate-800 mt-0.5">
                        🕒 {{ $kegiatan->waktu_mulai ? substr($kegiatan->waktu_mulai, 0, 5) : '08:00' }} {{ $kegiatan->waktu_selesai ? ' s.d ' . substr($kegiatan->waktu_selesai, 0, 5) : '' }} WIB
                    </p>
                </div>
                <div>
                    <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Penyelenggara</span>
                    <p class="font-bold text-slate-800 mt-0.5">🏛️ {{ $kegiatan->penyelenggara }}</p>
                </div>
            </div>

            {{-- Lokasi Box --}}
            <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200/70 text-xs flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="text-lg">📍</span>
                    <div>
                        <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Tempat / Lokasi</span>
                        <p class="font-bold text-slate-900 text-sm">{{ $kegiatan->lokasi }}</p>
                    </div>
                </div>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($kegiatan->lokasi . ', Poris Jaya, Tangerang') }}"
                   target="_blank"
                   class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-bold text-xs shadow-2xs transition inline-flex items-center gap-1 shrink-0">
                    <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>Cari di Peta</span>
                </a>
            </div>

            {{-- Uraian Lengkap --}}
            <div class="space-y-3 pt-2">
                <h3 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Uraian & Rangkaian Kegiatan</h3>
                <div class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line bg-slate-50/50 p-5 rounded-2xl border border-slate-200/70">
                    {{ $kegiatan->deskripsi }}
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('warga.kegiatan.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                    &larr; Kembali ke Daftar Kegiatan
                </a>
                <span class="text-[11px] text-slate-400">
                    Dipublikasikan oleh: {{ $kegiatan->penulis->name ?? 'Aparatur Kelurahan Poris Jaya' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Kegiatan Terkait / Lainnya --}}
    @if($kegiatanTerkait->isNotEmpty())
        <div class="space-y-4 pt-4">
            <h3 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Agenda Kegiatan Lainnya</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($kegiatanTerkait as $terkait)
                    <a href="{{ route('warga.kegiatan.show', $terkait->slug) }}"
                       class="p-4 rounded-2xl bg-white border border-slate-200 hover:border-emerald-500 shadow-2xs transition space-y-2 block group">
                        <span class="text-[10px] text-slate-400 font-bold block">📅 {{ $terkait->tanggal_kegiatan->translatedFormat('d M Y') }}</span>
                        <h4 class="text-xs font-bold text-slate-900 group-hover:text-emerald-700 transition line-clamp-2">
                            {{ $terkait->nama_kegiatan }}
                        </h4>
                        <p class="text-[11px] text-slate-500 line-clamp-1">📍 {{ $terkait->lokasi }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
