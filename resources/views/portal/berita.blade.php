@extends('layouts.guest', ['title' => 'Berita Terkini'])

@section('content')

<x-portal-header
    title="Berita & Kegiatan Kelurahan Poris Jaya"
    subtitle="Dokumentasi liputan agenda pemerintahan, program pembangunan lingkungan, serta kegiatan kemasyarakatan di wilayah Kelurahan Poris Jaya."
    breadcrumb="Berita Terkini"
/>

<section class="bg-white py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        {{-- Filter Kategori Berita (Tab Garis Bawah Bersih) --}}
        @if(count($kategoriList) > 0)
            <div class="flex items-center gap-6 overflow-x-auto no-scrollbar border-b border-slate-200">
                <a href="{{ route('berita') }}"
                   class="pb-3.5 text-xs sm:text-sm whitespace-nowrap border-b-2 -mb-px transition-colors {{ !request('kategori') ? 'border-[#0d5c9f] text-[#0d5c9f] font-semibold' : 'border-transparent text-slate-500 hover:text-[#0d5c9f] font-normal' }}">
                    Semua Berita
                </a>
                @foreach($kategoriList as $kat)
                    <a href="{{ route('berita', ['kategori' => $kat]) }}"
                       class="pb-3.5 text-xs sm:text-sm whitespace-nowrap border-b-2 -mb-px transition-colors {{ request('kategori') == $kat ? 'border-[#0d5c9f] text-[#0d5c9f] font-semibold' : 'border-transparent text-slate-500 hover:text-[#0d5c9f] font-normal' }}">
                        {{ $kat }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Grid Berita di Atas Putih Murni --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($beritaList as $b)
                @php
                    $imgPath = $b->gambar
                        ? ((str_starts_with($b->gambar, 'galeri/') || str_starts_with($b->gambar, 'slider/')) ? asset('images/' . $b->gambar) : asset('storage/' . $b->gambar))
                        : asset('images/galeri/pelayanan.jpg');
                @endphp
                <article class="bg-white rounded-2xl overflow-hidden shadow-[0_4px_24px_rgba(15,23,42,0.06)] hover:shadow-[0_10px_30px_rgba(13,92,159,0.12)] border border-slate-100 transition-all group flex flex-col">
                    <a href="{{ route('berita.detail', $b->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden shrink-0">
                        <img src="{{ $imgPath }}"
                             alt="{{ $b->judul }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </a>

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2 text-xs">
                                <span class="font-semibold text-[#0d5c9f]">{{ $b->kategori }}</span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="text-slate-500">{{ $b->published_at ? $b->published_at->translatedFormat('d F Y') : '-' }}</span>
                            </div>

                            <h2 class="text-[15px] sm:text-base font-bold text-slate-900 group-hover:text-[#0d5c9f] transition-colors leading-snug line-clamp-2">
                                <a href="{{ route('berita.detail', $b->slug) }}">
                                    {{ $b->judul }}
                                </a>
                            </h2>

                            <p class="text-[13px] text-slate-600 line-clamp-3 leading-relaxed">
                                {{ $b->ringkasan ?? Str::limit(strip_tags($b->konten), 125) }}
                            </p>
                        </div>

                        <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-400">{{ $b->dilihat }} kali dibaca</span>
                            <a href="{{ route('berita.detail', $b->slug) }}"
                               class="inline-flex items-center gap-1 font-semibold text-[#0d5c9f] hover:underline transition-colors">
                                Selengkapnya
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-16 border-t border-b border-slate-200 space-y-1.5">
                    <p class="text-sm font-semibold text-[#0d5c9f]">Belum Ada Publikasi Berita pada Kategori Ini</p>
                    <p class="text-xs text-slate-500">Silakan pilih kategori informasi lainnya atau kembali ke daftar semua berita.</p>
                </div>
            @endforelse
        </div>

        <div class="pt-4">
            <x-pagination :paginator="$beritaList" label="berita" />
        </div>

    </div>
</section>

@endsection
