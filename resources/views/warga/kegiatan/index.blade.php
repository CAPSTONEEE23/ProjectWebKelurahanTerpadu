@extends('layouts.warga', ['title' => 'Agenda Kegiatan Masyarakat'])

@section('content')
<div class="space-y-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
        <span>/</span>
        <span class="text-slate-700 font-semibold">Agenda Kegiatan Masyarakat</span>
    </nav>

    {{-- Header Banner --}}
    <div class="bg-gradient-to-r from-[#071e3d] via-[#0a2647] to-[#144272] rounded-3xl p-6 sm:p-8 text-white shadow-lg border border-sky-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-sky-500/20 text-sky-300 text-xs font-bold uppercase tracking-wider border border-sky-500/30 mb-2">
                Informasi & Jadwal Warga
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Agenda Kegiatan Warga Poris Jaya
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-2xl leading-relaxed">
                Jadwal kegiatan kemasyarakatan, posyandu, kerja bakti lingkungan, keagamaan, dan sosialisasi resmi dari Kelurahan Poris Jaya.
            </p>
        </div>
        <div class="bg-white/10 backdrop-blur-xs p-4 rounded-2xl border border-white/10 shrink-0 text-center">
            <span class="text-[10px] text-sky-200 uppercase font-bold tracking-wider block">Agenda Mendatang</span>
            <span class="text-2xl font-extrabold text-white">{{ $countMendatang }}</span>
            <span class="text-[10px] text-slate-300 block">Kegiatan Aktif</span>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('warga.kegiatan.index', ['filter' => 'semua']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $filter === 'semua' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua Agenda
                </a>
                <a href="{{ route('warga.kegiatan.index', ['filter' => 'mendatang']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $filter === 'mendatang' ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Akan Datang
                </a>
                <a href="{{ route('warga.kegiatan.index', ['filter' => 'lampau']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $filter === 'lampau' ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Telah Selesai
                </a>
            </div>

            <form method="GET" action="{{ route('warga.kegiatan.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari kegiatan atau lokasi..."
                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-600/30">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                @if($search)
                    <a href="{{ route('warga.kegiatan.index', ['filter' => $filter]) }}" class="text-xs text-rose-600 hover:underline shrink-0">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Grid Kegiatan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($kegiatanList as $item)
            @php
                $isUpcoming = $item->tanggal_kegiatan->isFuture() || $item->tanggal_kegiatan->isToday();
            @endphp
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col hover:shadow-md transition group">
                <div class="relative h-44 bg-slate-100 overflow-hidden">
                    @if($item->foto_kegiatan)
                        <img src="{{ asset('storage/' . $item->foto_kegiatan) }}" alt="{{ $item->nama_kegiatan }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 bg-gradient-to-br from-slate-100 to-slate-200">
                            <span class="text-4xl">📅</span>
                            <span class="text-[11px] font-bold mt-1 text-slate-500">Agenda Warga</span>
                        </div>
                    @endif

                    <div class="absolute top-3 left-3">
                        @if($isUpcoming)
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-600/90 text-white backdrop-blur-xs shadow-xs">
                                Mendatang
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-slate-800/80 text-white backdrop-blur-xs shadow-xs">
                                Selesai
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-[11px] text-slate-400 font-semibold">
                            <span>📅 {{ $item->tanggal_kegiatan->translatedFormat('d F Y') }}</span>
                            @if($item->waktu_mulai)
                                <span>&bull;</span>
                                <span>🕒 {{ substr($item->waktu_mulai, 0, 5) }} WIB</span>
                            @endif
                        </div>

                        <h3 class="text-sm font-extrabold text-[#0a2647] group-hover:text-emerald-700 transition line-clamp-2 leading-snug">
                            {{ $item->nama_kegiatan }}
                        </h3>

                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                            {{ $item->deskripsi }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <div class="text-[11px] text-slate-500 flex items-center gap-1 max-w-[170px] truncate">
                            <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="truncate">{{ $item->lokasi }}</span>
                        </div>
                        <a href="{{ route('warga.kegiatan.show', $item->slug) }}"
                           class="text-xs font-extrabold text-emerald-700 hover:text-emerald-900 inline-flex items-center gap-0.5">
                            Detail &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-3xl border border-slate-200/80 p-12 text-center text-slate-400 space-y-2">
                <span class="text-4xl block">📅</span>
                <h4 class="font-bold text-slate-700 text-sm">Belum Ada Agenda Kegiatan</h4>
                <p class="text-xs text-slate-400">Saat ini belum ada pengumuman kegiatan kemasyarakatan yang dijadwalkan.</p>
            </div>
        @endforelse
    </div>

    @if($kegiatanList->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-slate-200">
            {{ $kegiatanList->links() }}
        </div>
    @endif

</div>
@endsection
