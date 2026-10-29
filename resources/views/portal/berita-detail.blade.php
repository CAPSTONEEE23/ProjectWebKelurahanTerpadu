@extends('layouts.guest', ['title' => $berita->judul])

@section('content')

{{-- Breadcrumb Header --}}
<div class="bg-[#0a2647] border-b border-blue-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <nav class="flex items-center gap-2 text-xs text-gray-400 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>&rsaquo;</span>
            <a href="{{ route('berita') }}" class="hover:text-white transition">Berita</a>
            <span>&rsaquo;</span>
            <span class="text-teal-300 font-semibold truncate max-w-xs">{{ $berita->kategori }}</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight max-w-4xl">
            {{ $berita->judul }}
        </h1>
        <div class="flex flex-wrap items-center gap-4 mt-4 text-xs text-gray-300">
            <span class="px-2.5 py-1 rounded-full bg-teal-500/20 text-teal-300 font-bold border border-teal-500/30 uppercase tracking-wider text-[10px]">
                {{ $berita->kategori }}
            </span>
            <span>&bull;</span>
            <span>{{ $berita->published_at ? $berita->published_at->translatedFormat('l, d F Y') : '-' }}</span>
            <span>&bull;</span>
            <span>Oleh: <strong class="text-white">{{ $berita->penulis->name ?? 'Admin Kelurahan' }}</strong></span>
            <span>&bull;</span>
            <span>Dibaca: {{ $berita->dilihat }} kali</span>
        </div>
    </div>
</div>

{{-- Main Article Content & Sidebar --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

        <!-- Article Body -->
        <article class="lg:col-span-2 space-y-8 bg-white p-6 sm:p-10 rounded-3xl border border-gray-100 shadow-xs">
            @if($berita->gambar)
            <div class="rounded-2xl overflow-hidden shadow-md max-h-[460px]">
                @if(str_starts_with($berita->gambar, 'galeri/'))
                <img src="{{ asset('images/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                @else
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                @endif
            </div>
            @endif

            @if($berita->ringkasan)
            <div class="p-4 rounded-2xl bg-slate-50 border-l-4 border-teal-600 text-slate-700 italic text-sm font-medium leading-relaxed">
                "{{ $berita->ringkasan }}"
            </div>
            @endif

            <div class="prose prose-slate max-w-none text-slate-700 text-sm sm:text-base leading-relaxed space-y-4">
                {!! $berita->konten !!}
            </div>

            <!-- Footer Article Navigation -->
            <div class="pt-6 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('berita') }}" class="inline-flex items-center gap-2 text-xs font-bold text-teal-700 hover:text-teal-800 transition">
                    &larr; Kembali ke Daftar Berita
                </a>
                <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="text-xs font-semibold text-gray-400 hover:text-gray-600">
                    Kembali ke Atas &uarr;
                </button>
            </div>
        </article>

        <!-- Sidebar / Berita Terkait -->
        <aside class="space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs space-y-4">
                <h3 class="text-sm font-extrabold text-gray-900 uppercase tracking-wider pb-2 border-b border-gray-100">
                    Berita Lainnya
                </h3>

                <div class="space-y-4">
                    @forelse($beritaTerkait as $bt)
                    <a href="{{ route('berita.detail', $bt->slug) }}" class="group block space-y-1">
                        <span class="text-[10px] font-bold text-teal-700 uppercase">{{ $bt->kategori }}</span>
                        <h4 class="text-xs font-bold text-gray-800 group-hover:text-teal-700 transition leading-snug line-clamp-2">
                            {{ $bt->judul }}
                        </h4>
                        <div class="text-[10px] text-gray-400">
                            {{ $bt->published_at ? $bt->published_at->translatedFormat('d M Y') : '-' }}
                        </div>
                    </a>
                    @empty
                    <p class="text-xs text-gray-400">Belum ada berita lainnya.</p>
                    @endforelse
                </div>
            </div>

            <!-- Hotline Kelurahan Box -->
            <div class="bg-gradient-to-br from-[#0a2647] to-teal-900 text-white p-6 rounded-3xl shadow-md space-y-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-teal-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <h4 class="text-sm font-extrabold text-white">Layanan Mandiri Warga</h4>
                <p class="text-xs text-gray-300 leading-relaxed">
                    Ajukan permohonan surat keterangan, pinjam aset kelurahan, dan laporkan aduan lingkungan secara online.
                </p>
                <div class="pt-2">
                    <a href="{{ route('login') }}" class="inline-block w-full py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-[#0a2647] text-center text-xs font-bold transition shadow-sm">
                        Masuk ke Portal Warga
                    </a>
                </div>
            </div>
        </aside>

    </div>
</div>

@endsection
