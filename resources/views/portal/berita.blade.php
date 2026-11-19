@extends('layouts.guest', ['title' => 'Berita Terkini — Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Berita Terkini</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Berita &amp; Kegiatan Kelurahan Poris Jaya</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Dokumentasi liputan agenda pemerintahan, program pembangunan lingkungan, serta kegiatan kemasyarakatan di wilayah Kelurahan Poris Jaya.
        </p>
    </div>
</div>

{{-- Filter Kategori Berita --}}
@if(count($kategoriList) > 0)
<div class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center gap-2 overflow-x-auto no-scrollbar">
        <span class="text-xs text-slate-500 mr-1 shrink-0">Kategori:</span>
        <a href="{{ route('berita') }}" 
           class="px-3 py-1 rounded-md text-xs font-semibold transition whitespace-nowrap {{ !request('kategori') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            Semua
        </a>
        @foreach($kategoriList as $kat)
        <a href="{{ route('berita', ['kategori' => $kat]) }}" 
           class="px-3 py-1 rounded-md text-xs font-semibold transition whitespace-nowrap {{ request('kategori') == $kat ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            {{ $kat }}
        </a>
        @endforeach
    </div>
</div>
@endif

{{-- Berita Grid --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($beritaList as $b)
        <a href="{{ route('berita.detail', $b->slug) }}" class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group flex flex-col justify-between">
            <div>
                <div class="h-48 overflow-hidden bg-slate-100 relative border-b border-slate-100">
                    @php
                        $imgPath = $b->gambar 
                            ? (str_starts_with($b->gambar, 'galeri/') ? asset('images/' . $b->gambar) : asset('storage/' . $b->gambar))
                            : asset('images/galeri/pelayanan.jpg');
                    @endphp
                    <img src="{{ $imgPath }}" alt="{{ $b->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                    <div class="absolute top-3 left-3">
                        <span class="px-2.5 py-1 rounded-md text-[10px] font-semibold bg-white/95 text-slate-800 border border-slate-200/80 uppercase tracking-wider">
                            {{ $b->kategori }}
                        </span>
                    </div>
                </div>

                <div class="p-5 space-y-2">
                    <div class="flex items-center gap-2 text-[11px] text-slate-400">
                        <span>{{ $b->published_at ? $b->published_at->translatedFormat('d F Y') : '-' }}</span>
                        <span>&bull;</span>
                        <span>{{ $b->dilihat }} kali dibaca</span>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-[#0a2647] transition-colors leading-snug line-clamp-2">
                        {{ $b->judul }}
                    </h3>
                    <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                        {{ $b->ringkasan ?? Str::limit(strip_tags($b->konten), 120) }}
                    </p>
                </div>
            </div>

            <div class="px-5 pb-5 pt-2 text-xs font-semibold text-slate-700 group-hover:text-[#0a2647] transition-colors">
                Baca Selengkapnya
            </div>
        </a>
        @empty
        <div class="col-span-3 text-center py-16 bg-white rounded-xl border border-slate-200 space-y-2">
            <p class="text-sm font-bold text-slate-900">Belum Ada Publikasi Berita pada Kategori Ini</p>
            <p class="text-xs text-slate-500">Silakan pilih kategori informasi lainnya atau kembali ke daftar semua berita.</p>
        </div>
        @endforelse

    </div>

    @if($beritaList->hasPages())
    <div class="mt-10">
        {{ $beritaList->links() }}
    </div>
    @endif
</section>

@endsection
