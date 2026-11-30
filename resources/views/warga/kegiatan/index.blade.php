@extends('layouts.warga', ['title' => 'Kegiatan Masyarakat'])

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner) --}}
    <div>
        <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
            <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
            <span>/</span>
            <span class="text-slate-700 font-semibold">Kegiatan Masyarakat</span>
        </nav>
        <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Kegiatan Masyarakat</h1>
        <p class="text-xs text-slate-500 mt-0.5">
            Informasi jadwal kegiatan kemasyarakatan, posyandu, kerja bakti lingkungan, dan sosialisasi resmi Kelurahan Poris Jaya.
        </p>
    </div>

    {{-- Toolbar Filter & Pencarian (Putih Solid) --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-xs">
        <form method="GET" action="{{ route('warga.kegiatan.index') }}"
              class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <label for="filter-agenda" class="text-xs font-semibold text-slate-700">Agenda</label>
                <div class="relative">
                    <select id="filter-agenda" name="filter" onchange="this.form.submit()"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer">
                        <option value="semua" @selected($filter === 'semua')>Semua Agenda</option>
                        <option value="mendatang" @selected($filter === 'mendatang')>Akan Datang</option>
                        <option value="lampau" @selected($filter === 'lampau')>Telah Selesai</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                @if(!empty($search) || $filter !== 'semua')
                    <a href="{{ route('warga.kegiatan.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto">
                <div class="relative flex-1 md:w-72">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari nama kegiatan, lokasi, penyelenggara..."
                           class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-300 hover:border-slate-400 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit"
                        class="px-4 py-2 bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs rounded-lg transition-colors cursor-pointer shrink-0">
                    Cari
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Kartu Kegiatan Masyarakat --}}
    @if($kegiatanList->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-2 shadow-xs">
            <h3 class="text-sm font-bold text-[#0a2647]">Belum ada agenda kegiatan</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">
                @if(!empty($search) || $filter !== 'semua')
                    Tidak ditemukan agenda kegiatan masyarakat yang sesuai dengan filter atau kata kunci pencarian Anda.
                @else
                    Saat ini belum ada pengumuman agenda kegiatan kemasyarakatan yang dipublikasikan.
                @endif
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($kegiatanList as $item)
                @php
                    $isUpcoming = $item->tanggal_kegiatan->isFuture() || $item->tanggal_kegiatan->isToday();
                    $waktuLabel = $item->waktu_mulai
                        ? substr($item->waktu_mulai, 0, 5) . ($item->waktu_selesai ? ' – ' . substr($item->waktu_selesai, 0, 5) : '') . ' WIB'
                        : '08:00 WIB';
                @endphp
                <div class="group bg-white rounded-2xl border border-slate-200 shadow-xs hover:border-[#0a2647]/40 hover:shadow-md transition-all overflow-hidden flex flex-col justify-between">
                    <div>
                        @if($item->foto_kegiatan)
                            <div class="relative h-40 bg-slate-100 border-b border-slate-200 overflow-hidden">
                                <img src="{{ asset('storage/' . $item->foto_kegiatan) }}"
                                     alt="{{ $item->nama_kegiatan }}"
                                     class="w-full h-full object-cover">
                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                    @if($item->kategori)
                                        <span class="px-2.5 py-1 rounded-md bg-white text-[#0a2647] border border-slate-200 text-[10px] font-bold truncate shadow-2xs">
                                            {{ $item->kategori }}
                                        </span>
                                    @else
                                        <span></span>
                                    @endif

                                    @if($isUpcoming)
                                        <span class="px-2.5 py-1 rounded-md bg-amber-500 text-white text-[10px] font-bold shrink-0 shadow-2xs">
                                            Akan Datang
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-md bg-emerald-600 text-white text-[10px] font-bold shrink-0 shadow-2xs">
                                            Telah Selesai
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="p-5 pb-0 flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-11 h-11 rounded-xl bg-[#0a2647] text-white flex flex-col items-center justify-center shrink-0 leading-none">
                                        <span class="text-sm font-extrabold">{{ $item->tanggal_kegiatan->format('d') }}</span>
                                        <span class="text-[9px] font-bold uppercase tracking-wider text-[#e2b86b] mt-0.5">{{ $item->tanggal_kegiatan->translatedFormat('M') }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#b58942] block truncate">
                                            {{ $item->kategori ?? 'Kegiatan Warga' }}
                                        </span>
                                        <span class="text-[11px] font-medium text-slate-500 block">
                                            {{ $item->tanggal_kegiatan->translatedFormat('l, Y') }}
                                        </span>
                                    </div>
                                </div>

                                @if($isUpcoming)
                                    <span class="px-2.5 py-1 rounded-md bg-amber-500 text-white text-[10px] font-bold shrink-0 shadow-2xs">
                                        Akan Datang
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-md bg-emerald-600 text-white text-[10px] font-bold shrink-0 shadow-2xs">
                                        Telah Selesai
                                    </span>
                                @endif
                            </div>
                        @endif

                        {{-- Informasi Kegiatan --}}
                        <div class="p-5 space-y-3.5">
                            <div class="space-y-1.5">
                                <h3 class="text-sm font-extrabold text-[#0a2647] leading-snug line-clamp-2" title="{{ $item->nama_kegiatan }}">
                                    {{ $item->nama_kegiatan }}
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $item->deskripsi }}
                                </p>
                            </div>

                            <div class="pt-3 border-t border-slate-100 space-y-2 text-xs text-slate-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>{{ $item->tanggal_kegiatan->translatedFormat('d F Y') }} &middot; {{ $waktuLabel }}</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="truncate" title="{{ $item->lokasi }}">{{ $item->lokasi }}</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="truncate" title="{{ $item->penyelenggara ?? 'Kelurahan Poris Jaya' }}">
                                        {{ $item->penyelenggara ?? 'Kelurahan Poris Jaya' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer Kartu --}}
                    <div class="px-5 pb-5">
                        <a href="{{ route('warga.kegiatan.show', $item->slug) }}"
                           class="w-full py-2.5 px-4 rounded-lg border border-slate-300 bg-white group-hover:bg-[#0a2647] group-hover:text-white group-hover:border-[#0a2647] text-slate-800 font-bold text-xs transition-colors inline-flex items-center justify-center">
                            Lihat Detail Kegiatan
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="px-5 py-4 bg-white rounded-2xl border border-slate-200 shadow-xs">
            <x-pagination :paginator="$kegiatanList" label="kegiatan" />
        </div>
    @endif

</div>
@endsection
