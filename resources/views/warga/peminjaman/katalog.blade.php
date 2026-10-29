@extends('layouts.warga', ['title' => 'Katalog Fasilitas & Inventaris'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Breadcrumb & Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('warga.peminjaman.index') }}" class="hover:text-emerald-700 transition">Peminjaman Fasilitas</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Katalog Inventaris</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                Katalog Sarana & Prasarana Kelurahan
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pilih fasilitas atau inventaris milik kelurahan untuk mendukung kegiatan warga, posyandu, RT/RW, dan sosial kemasyarakatan.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('warga.peminjaman.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Riwayat Peminjaman Saya</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter Kategori & Search --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            
            {{-- Kategori Pills --}}
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <a href="{{ route('warga.peminjaman.katalog', ['q' => $search]) }}"
                   class="px-3.5 py-1.5 rounded-xl transition {{ empty($kategori) ? 'bg-[#0a2647] text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua Kategori
                </a>

                @foreach($kategoriList as $kat)
                    <a href="{{ route('warga.peminjaman.katalog', ['kategori' => $kat, 'q' => $search]) }}"
                       class="px-3.5 py-1.5 rounded-xl transition {{ $kategori === $kat ? 'bg-amber-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $kat }}
                    </a>
                @endforeach
            </div>

            {{-- Search Bar --}}
            <form method="GET" action="{{ route('warga.peminjaman.katalog') }}" class="flex items-center gap-2">
                @if($kategori)
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                @endif
                <div class="relative w-full sm:w-64">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari fasilitas / barang..."
                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                @if($search || $kategori)
                    <a href="{{ route('warga.peminjaman.katalog') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Grid Barang Inventaris --}}
    @if($barangList->isEmpty())
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center space-y-3 shadow-xs">
            <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <h3 class="text-base font-bold text-slate-800">Fasilitas Tidak Ditemukan</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">
                Tidak ada fasilitas atau barang inventaris yang cocok dengan kriteria pencarian Anda.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($barangList as $item)
                <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs hover:border-amber-400 hover:shadow-md transition flex flex-col justify-between group">
                    
                    <div>
                        {{-- Header / Image Placeholder with Category Icon --}}
                        <div class="bg-gradient-to-br from-slate-800 to-[#0a2647] p-5 text-white flex items-center justify-between relative overflow-hidden">
                            <div class="relative z-10">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-white/20 text-white uppercase tracking-wider">
                                    {{ $item->kategori }}
                                </span>
                                <p class="text-[11px] font-mono text-slate-300 mt-1.5">{{ $item->kode_barang }}</p>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center shrink-0 relative z-10 text-amber-400">
                                @if(str_contains(strtolower($item->kategori), 'tenda'))
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11m16-11v11"/></svg>
                                @elseif(str_contains(strtolower($item->kategori), 'kursi') || str_contains(strtolower($item->kategori), 'mebel'))
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12v7m14-7v7m-7-7v7"/></svg>
                                @elseif(str_contains(strtolower($item->kategori), 'audio') || str_contains(strtolower($item->kategori), 'sound') || str_contains(strtolower($item->kategori), 'elektronik'))
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                @elseif(str_contains(strtolower($item->kategori), 'ruang') || str_contains(strtolower($item->kategori), 'aula'))
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                @else
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                @endif
                            </div>
                            <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/5 rounded-full blur-xl pointer-events-none"></div>
                        </div>

                        {{-- Item Body --}}
                        <div class="p-5 space-y-3">
                            <h3 class="font-extrabold text-[#0a2647] text-base group-hover:text-amber-700 transition line-clamp-1" title="{{ $item->nama_barang }}">
                                {{ $item->nama_barang }}
                            </h3>

                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                {{ $item->deskripsi ?? 'Fasilitas inventaris kelurahan siap pakai untuk kebutuhan kegiatan warga.' }}
                            </p>

                            <div class="pt-2 border-t border-slate-100 space-y-2 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400 text-[11px]">Kondisi Fisik:</span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $item->kondisi_badge }}">
                                        {{ $item->kondisi }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400 text-[11px]">Ketersediaan Stok:</span>
                                    <span class="font-bold text-xs {{ $item->jumlah_tersedia > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $item->jumlah_tersedia }} dari {{ $item->jumlah_total }} Unit
                                    </span>
                                </div>

                                @if($item->lokasi_penyimpanan)
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-500 pt-1">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span class="truncate">{{ $item->lokasi_penyimpanan }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Action Button --}}
                    <div class="p-5 pt-0">
                        @if($item->jumlah_tersedia > 0)
                            <a href="{{ route('warga.peminjaman.create', ['barang_id' => $item->id]) }}"
                               class="w-full py-2.5 px-4 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-xs transition flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Ajukan Pinjam Barang Ini</span>
                            </a>
                        @else
                            <button disabled
                                    class="w-full py-2.5 px-4 rounded-xl bg-slate-100 text-slate-400 font-bold text-xs border border-slate-200 cursor-not-allowed">
                                Stok Sedang Kosong
                            </button>
                        @endif
                    </div>

                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="pt-4">
            {{ $barangList->links() }}
        </div>
    @endif

</div>
@endsection
