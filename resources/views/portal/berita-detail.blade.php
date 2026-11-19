@extends('layouts.guest', ['title' => $berita->judul . ' — Kelurahan Poris Jaya'])

@section('content')

{{-- Breadcrumb & Article Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-9 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span class="text-slate-500">/</span>
            <a href="{{ route('berita') }}" class="hover:text-white transition-colors">Berita</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium truncate max-w-xs">{{ $berita->kategori }}</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight leading-tight max-w-4xl">
            {{ $berita->judul }}
        </h1>
        <div class="flex flex-wrap items-center gap-3 sm:gap-4 mt-4 text-xs text-slate-300">
            <span class="px-2.5 py-0.5 rounded bg-white/15 text-white font-medium text-[11px]">
                {{ $berita->kategori }}
            </span>
            <span class="text-slate-500">&bull;</span>
            <span>{{ $berita->published_at ? $berita->published_at->translatedFormat('l, d F Y') : '-' }}</span>
            <span class="text-slate-500">&bull;</span>
            <span>Penulis: <strong class="text-white">{{ $berita->penulis->name ?? 'Tim Publikasi Kelurahan' }}</strong></span>
            <span class="text-slate-500">&bull;</span>
            <span>Dibaca {{ $berita->dilihat }} kali</span>
        </div>
    </div>
</div>

{{-- Main Article Content & Sidebar --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Article Body -->
        <article class="lg:col-span-2 space-y-6 bg-white p-6 sm:p-9 rounded-xl border border-slate-200">
            @if($berita->gambar)
            <div class="rounded-lg overflow-hidden border border-slate-200 max-h-[440px] bg-slate-100">
                @if(str_starts_with($berita->gambar, 'galeri/'))
                <img src="{{ asset('images/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                @else
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                @endif
            </div>
            @endif

            @if($berita->ringkasan)
            <div class="p-4 rounded-lg bg-slate-50 border-l-4 border-slate-400 text-slate-700 italic text-sm leading-relaxed">
                "{{ $berita->ringkasan }}"
            </div>
            @endif

            <div class="prose prose-slate max-w-none text-slate-700 text-sm sm:text-base leading-relaxed space-y-4">
                {!! \App\Support\HtmlBersih::bersihkan($berita->konten) !!}
            </div>

            <!-- Footer Article Navigation -->
            <div class="pt-6 border-t border-slate-200 flex items-center justify-between">
                <a href="{{ route('berita') }}" class="text-xs font-semibold text-slate-700 hover:text-[#0a2647] transition-colors">
                    Kembali ke Daftar Berita
                </a>
                <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="text-xs font-medium text-slate-400 hover:text-slate-700 transition-colors cursor-pointer">
                    Ke Atas Halaman
                </button>
            </div>
        </article>

        <!-- Sidebar / Berita Terkait -->
        <aside class="space-y-6">
            <div class="bg-white p-6 rounded-xl border border-slate-200 space-y-4">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900">
                        Berita &amp; Informasi Lainnya
                    </h3>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($beritaTerkait as $bt)
                    <a href="{{ route('berita.detail', $bt->slug) }}" class="group block py-3 first:pt-0 last:pb-0 space-y-1">
                        <span class="text-[10px] font-semibold text-slate-500 uppercase">{{ $bt->kategori }}</span>
                        <h4 class="text-xs font-bold text-slate-800 group-hover:text-[#0a2647] transition-colors leading-snug line-clamp-2">
                            {{ $bt->judul }}
                        </h4>
                        <div class="text-[10px] text-slate-400">
                            {{ $bt->published_at ? $bt->published_at->translatedFormat('d M Y') : '-' }}
                        </div>
                    </a>
                    @empty
                    <p class="text-xs text-slate-400 py-2">Belum ada berita terkait lainnya.</p>
                    @endforelse
                </div>
            </div>
        </aside>

    </div>
</div>

@endsection
