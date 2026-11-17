@extends('layouts.warga', ['title' => 'Kegiatan Masyarakat'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Page Header Standar (Menggantikan Banner Gradient Besar) --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Kegiatan Masyarakat'],
        ]"
        title="Kegiatan Masyarakat"
        description="Informasi jadwal kegiatan kemasyarakatan, posyandu, kerja bakti lingkungan, dan sosialisasi resmi Kelurahan Poris Jaya."
    />

    @include('components.alert')

    {{-- Tab Status Kegiatan & Pencarian --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-4">

        {{-- Tab Semua Agenda, Akan Datang, dan Telah Selesai --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-semibold">
            <a href="{{ route('warga.kegiatan.index', array_filter(['filter' => 'semua', 'q' => $search])) }}"
               class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $filter === 'semua' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Agenda ({{ $counts['semua'] ?? $kegiatanList->total() }})
            </a>
            <a href="{{ route('warga.kegiatan.index', array_filter(['filter' => 'mendatang', 'q' => $search])) }}"
               class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $filter === 'mendatang' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Akan Datang ({{ $counts['mendatang'] ?? $countMendatang }})
            </a>
            <a href="{{ route('warga.kegiatan.index', array_filter(['filter' => 'lampau', 'q' => $search])) }}"
               class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $filter === 'lampau' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Telah Selesai ({{ $counts['lampau'] ?? 0 }})
            </a>
        </div>

        {{-- Form Pencarian Kegiatan --}}
        <form method="GET" action="{{ route('warga.kegiatan.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 pt-3 border-t border-slate-100">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Cari berdasarkan nama kegiatan, lokasi pelaksanaan, atau penyelenggara..."
                       class="w-full pl-9 pr-4 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs rounded-lg transition-colors cursor-pointer">
                    Cari
                </button>
                @if(!empty($search) || $filter !== 'semua')
                    <a href="{{ route('warga.kegiatan.index') }}"
                       class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

    </div>

    {{-- Daftar Kartu Kegiatan Masyarakat --}}
    @if($kegiatanList->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center space-y-2.5 shadow-2xs">
            <div class="w-12 h-12 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-800">Belum ada agenda kegiatan</h3>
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
                <div class="bg-white rounded-xl border border-slate-200 shadow-2xs hover:border-slate-300 transition-colors overflow-hidden flex flex-col justify-between">
                    <div>
                        {{-- Gambar Dokumentasi Kegiatan atau Placeholder Sederhana tanpa Ilustrasi Berulang --}}
                        @if($item->foto_kegiatan)
                            <div class="relative h-40 bg-slate-100 border-b border-slate-200 overflow-hidden">
                                <img src="{{ asset('storage/' . $item->foto_kegiatan) }}"
                                     alt="{{ $item->nama_kegiatan }}"
                                     class="w-full h-full object-cover">
                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                    @if($item->kategori)
                                        <span class="px-2.5 py-0.5 rounded-md bg-white/95 text-slate-700 border border-slate-200 text-[11px] font-semibold truncate">
                                            {{ $item->kategori }}
                                        </span>
                                    @else
                                        <span></span>
                                    @endif

                                    @if($isUpcoming)
                                        <span class="px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-semibold shrink-0">
                                            Akan Datang
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-900 border border-emerald-300 text-[11px] font-semibold shrink-0">
                                            Telah Selesai
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="h-28 p-4 bg-slate-50/80 border-b border-slate-100 flex flex-col justify-between">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-semibold text-slate-600 truncate">
                                        {{ $item->kategori ?? 'Kegiatan Kemasyarakatan' }}
                                    </span>
                                    @if($isUpcoming)
                                        <span class="px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-semibold shrink-0">
                                            Akan Datang
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-900 border border-emerald-300 text-[11px] font-semibold shrink-0">
                                            Telah Selesai
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-baseline justify-between gap-2">
                                    <div>
                                        <span class="text-lg font-bold text-slate-900">{{ $item->tanggal_kegiatan->translatedFormat('d M Y') }}</span>
                                        <span class="text-[11px] text-slate-500 ml-1">{{ $item->tanggal_kegiatan->translatedFormat('l') }}</span>
                                    </div>
                                    <span class="text-[11px] font-medium text-slate-400">Dokumentasi menyusul</span>
                                </div>
                            </div>
                        @endif

                        {{-- Informasi Kegiatan --}}
                        <div class="p-5 space-y-3.5">
                            <div class="space-y-1.5">
                                <h3 class="text-sm font-bold text-slate-900 leading-snug line-clamp-2" title="{{ $item->nama_kegiatan }}">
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
                                    <span>{{ $item->tanggal_kegiatan->translatedFormat('d F Y') }} &bull; {{ $waktuLabel }}</span>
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
                           class="w-full py-2 px-3.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors inline-flex items-center justify-center">
                            Lihat Detail Kegiatan
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="px-5 py-4 bg-white rounded-xl border border-slate-200 shadow-2xs">
            <x-pagination :paginator="$kegiatanList" label="kegiatan" />
        </div>
    @endif

</div>
@endsection
