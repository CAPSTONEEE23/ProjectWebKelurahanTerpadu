@extends('layouts.admin', ['title' => 'Berita & Pengumuman'])

@section('content')
@php
    $sortUrl = function (string $col) use ($sort, $dir) {
        $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
        return route('admin.berita.index', array_merge(request()->query(), [
            'sort' => $col,
            'dir'  => $nextDir,
            'page' => null,
        ]));
    };
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Berita & Pengumuman</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Berita & Pengumuman Portal</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Publikasikan artikel kegiatan kemasyarakatan, rilis berita resmi, dan pengumuman ke portal publik kelurahan.
            </p>
        </div>

        <a href="{{ route('admin.berita.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs font-bold shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tulis Berita</span>
        </a>
    </div>

    {{-- 3 Kartu Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Total Artikel</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Terpublikasi</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['publikasi'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Draf / Diarsipkan</p>
            <p class="text-2xl font-bold text-slate-600 mt-1">{{ $stats['draf'] }}</p>
        </div>
    </div>

    {{-- Kartu Filter & Tabel Berita --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">

        <form method="GET" action="{{ route('admin.berita.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="sm:w-52">
                <select name="kategori"
                        onchange="this.form.submit()"
                        class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0d5c9f] focus:ring-2 focus:ring-[#0d5c9f]/15">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari judul berita atau isi konten..."
                       class="w-full h-9 pl-9 pr-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0d5c9f] focus:ring-2 focus:ring-[#0d5c9f]/15">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="submit"
                        class="h-9 px-4 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs font-bold transition-colors cursor-pointer">
                    Cari
                </button>
                @if(request()->hasAny(['search', 'kategori']))
                    <a href="{{ route('admin.berita.index') }}"
                       class="inline-flex items-center justify-center h-9 px-3 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-600 text-xs font-semibold transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Tabel Berbingkai --}}
        <div class="overflow-x-auto rounded-xl border border-slate-200/90">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                        <th class="py-3 px-4 font-bold text-center w-12">#</th>
                        <th class="py-3 px-4 font-bold">
                            <a href="{{ $sortUrl('judul') }}" class="inline-flex items-center gap-1 hover:text-[#0d5c9f]">
                                <span>Judul Artikel</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'judul' && $dir === 'asc' ? 'text-slate-900' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'judul' && $dir === 'desc' ? 'text-slate-900' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">
                            <a href="{{ $sortUrl('kategori') }}" class="inline-flex items-center gap-1 hover:text-[#0d5c9f]">
                                <span>Kategori</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'kategori' && $dir === 'asc' ? 'text-slate-900' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'kategori' && $dir === 'desc' ? 'text-slate-900' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">Penulis</th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">
                            <a href="{{ $sortUrl('published_at') }}" class="inline-flex items-center gap-1 hover:text-[#0d5c9f]">
                                <span>Terbit</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'published_at' && $dir === 'asc' ? 'text-slate-900' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'published_at' && $dir === 'desc' ? 'text-slate-900' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">
                            <a href="{{ $sortUrl('is_publikasi') }}" class="inline-flex items-center gap-1 hover:text-[#0d5c9f]">
                                <span>Status</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'is_publikasi' && $dir === 'asc' ? 'text-slate-900' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'is_publikasi' && $dir === 'desc' ? 'text-slate-900' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    @forelse($beritaList as $idx => $b)
                        <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">
                                {{ ($beritaList->firstItem() ?? 1) + $idx }}
                            </td>
                            <td class="py-3.5 px-4 min-w-[240px] max-w-sm">
                                <p class="font-semibold text-slate-900 line-clamp-1">{{ $b->judul }}</p>
                                @if($b->ringkasan)
                                    <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">{{ $b->ringkasan }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded bg-slate-100 border border-slate-200 text-[11px] font-semibold text-slate-900">
                                    {{ $b->kategori }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                                {{ $b->penulis->name ?? 'Admin Kelurahan' }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                <p>{{ $b->published_at ? $b->published_at->translatedFormat('d M Y') : 'Belum terbit' }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">{{ $b->dilihat }}x dilihat</p>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if($b->is_publikasi)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-600 text-white">
                                        Publikasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-slate-500 text-white">
                                        Draf
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    @if($b->is_publikasi)
                                        <a href="{{ route('berita.detail', $b->slug) }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-600 transition-colors"
                                           title="Lihat di Portal" aria-label="Lihat di Portal">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.berita.edit', $b) }}"
                                       class="inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-300 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-[11px] transition-colors">
                                        Ubah
                                    </a>
                                    <form action="{{ route('admin.berita.destroy', $b) }}" method="POST" class="inline"
                                          data-confirm-title="Hapus Artikel / Pengumuman?"
                                          data-confirm-message="Artikel '{{ $b->judul }}' akan dihapus dari portal berita dan pengumuman kelurahan."
                                          data-confirm-btn="Ya, Hapus Artikel"
                                          data-confirm-type="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer"
                                                title="Hapus Artikel" aria-label="Hapus Artikel">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center text-xs text-slate-500 bg-white">
                                Belum ada artikel berita atau pengumuman yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-1">
            <x-pagination :paginator="$beritaList" label="artikel" />
        </div>
    </section>

</div>
@endsection
