@extends('layouts.guest')

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <p class="text-emerald-400 text-[11px] font-bold uppercase tracking-[0.2em]">Informasi & Publikasi</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Berita Kelurahan Poris Jaya</h1>
        <p class="text-sm text-gray-300 mt-2">Menyajikan informasi terbaru tentang peristiwa, agenda resmi, pembangunan, dan kegiatan kemasyarakatan</p>
    </div>
</div>

{{-- Category Filter Bar --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center gap-2">
        <a href="{{ route('berita') }}" 
           class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ !request('kategori') ? 'bg-[#0a2647] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Semua Kategori
        </a>
        @foreach($kategoriList as $kat)
        <a href="{{ route('berita', ['kategori' => $kat]) }}" 
           class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ request('kategori') == $kat ? 'bg-[#0a2647] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            {{ $kat }}
        </a>
        @endforeach
    </div>
</div>

{{-- Berita Grid --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($beritaList as $b)
        <a href="{{ route('berita.detail', $b->slug) }}" class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 group flex flex-col justify-between">
            <div>
                <div class="h-48 overflow-hidden bg-slate-100 relative">
                    @php
                        $imgPath = $b->gambar 
                            ? (str_starts_with($b->gambar, 'galeri/') ? asset('images/' . $b->gambar) : asset('storage/' . $b->gambar))
                            : asset('images/galeri/pelayanan.jpg');
                    @endphp
                    <img src="{{ $imgPath }}" alt="{{ $b->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                    <div class="absolute top-3 left-3">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#0a2647]/90 text-teal-300 backdrop-blur-xs uppercase tracking-wider">
                            {{ $b->kategori }}
                        </span>
                    </div>
                </div>

                <div class="p-5 space-y-2">
                    <div class="flex items-center gap-2 text-[10px] text-gray-400">
                        <span>{{ $b->published_at ? $b->published_at->translatedFormat('d F Y') : '-' }}</span>
                        <span>&bull;</span>
                        <span>{{ $b->dilihat }}x dibaca</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-teal-700 transition leading-snug line-clamp-2">
                        {{ $b->judul }}
                    </h3>
                    <p class="text-xs text-gray-500 line-clamp-3 leading-relaxed">
                        {{ $b->ringkasan ?? Str::limit(strip_tags($b->konten), 120) }}
                    </p>
                </div>
            </div>

            <div class="px-5 pb-5 pt-2 flex items-center justify-between text-xs font-bold text-teal-700 group-hover:text-teal-800">
                <span>Baca Selengkapnya &rarr;</span>
            </div>
        </a>
        @empty
        <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-gray-100 space-y-2">
            <svg class="w-12 h-12 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            <p class="text-sm font-bold text-gray-700">Belum ada berita pada kategori ini</p>
            <p class="text-xs text-gray-400">Silakan pilih kategori lain atau kembali ke semua berita.</p>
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
