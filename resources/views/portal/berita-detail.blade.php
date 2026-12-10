@extends('layouts.guest', ['title' => $berita->judul])

@section('content')
@php
    $isPengumuman = strtolower((string) $berita->kategori) === 'pengumuman';
    $tanggalPublikasi = $berita->published_at ? $berita->published_at->translatedFormat('l, d F Y') : '-';
    $penulisNama = $berita->penulis->name ?? 'Tim Publikasi Kelurahan';
@endphp

<x-portal-header
    :title="$berita->judul"
    :subtitle="$tanggalPublikasi . ' · Penulis: ' . $penulisNama . ' · Dibaca ' . $berita->dilihat . ' kali'"
    :breadcrumb="[
        ['label' => $isPengumuman ? 'Pengumuman Resmi' : 'Berita Terkini', 'url' => $isPengumuman ? route('pengumuman') : route('berita')],
        ['label' => $berita->kategori],
    ]"
/>

<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            {{-- Isi Artikel Utama (8 Kolom) --}}
            <article class="lg:col-span-8 space-y-7">
                @if($berita->gambar)
                    <figure>
                        <div class="rounded-2xl overflow-hidden bg-slate-100 max-h-[460px] shadow-[0_6px_24px_rgba(15,23,42,0.08)]">
                            @if(str_starts_with($berita->gambar, 'galeri/') || str_starts_with($berita->gambar, 'slider/'))
                                <img src="{{ asset('images/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                    </figure>
                @endif

                @if($berita->ringkasan)
                    <blockquote class="pl-5 py-1 border-l-3 border-[#0d5c9f] text-slate-700 italic text-sm sm:text-base leading-relaxed">
                        {{ $berita->ringkasan }}
                    </blockquote>
                @endif

                <div class="prose prose-slate max-w-none text-slate-700 text-sm sm:text-[15px] leading-[1.85] text-justify space-y-4">
                    {!! \App\Support\HtmlBersih::bersihkan($berita->konten) !!}
                </div>

                {{-- Navigasi Bawah Artikel --}}
                <div class="pt-7 border-t border-slate-200 flex items-center justify-between gap-4">
                    <a href="{{ $isPengumuman ? route('pengumuman') : route('berita') }}"
                       class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#0d5c9f] hover:underline transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        {{ $isPengumuman ? 'Kembali ke Daftar Pengumuman' : 'Kembali ke Daftar Berita' }}
                    </a>
                    <button type="button"
                            onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
                            class="text-xs font-medium text-slate-400 hover:text-[#0d5c9f] transition-colors cursor-pointer">
                        Ke Atas Halaman &uarr;
                    </button>
                </div>
            </article>

            {{-- Sidebar Berita Terkait (4 Kolom) --}}
            <aside class="lg:col-span-4">
                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 space-y-4">
                    <h3 class="text-base font-bold text-[#0d5c9f] pb-3 border-b border-slate-100">
                        Berita &amp; Informasi Lainnya
                    </h3>

                    <div class="divide-y divide-slate-100">
                        @forelse($beritaTerkait as $bt)
                            <a href="{{ route('berita.detail', $bt->slug) }}" class="group block py-3.5 first:pt-0 last:pb-0 space-y-1">
                                <span class="text-[11px] font-semibold text-[#0d5c9f]">{{ $bt->kategori }}</span>
                                <h4 class="text-sm font-semibold text-slate-900 group-hover:text-[#0d5c9f] transition-colors leading-snug line-clamp-2">
                                    {{ $bt->judul }}
                                </h4>
                                <p class="text-[11px] text-slate-400">
                                    {{ $bt->published_at ? $bt->published_at->translatedFormat('d M Y') : '-' }}
                                </p>
                            </a>
                        @empty
                            <p class="text-xs text-slate-400 py-2">Belum ada berita terkait lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </aside>

        </div>
    </div>
</section>

@endsection
