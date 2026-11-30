@extends('layouts.petugas', ['title' => 'Kegiatan Masyarakat'])

@section('content')
@php
    $currentSort = $sort ?? 'tanggal_kegiatan';
    $currentDir = $dir ?? 'desc';

    $sortUrl = function (string $col) use ($currentSort, $currentDir, $status, $kategori, $search): string {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('petugas.kegiatan.index', array_filter([
            'status'   => $status,
            'kategori' => $kategori,
            'q'        => $search,
            'sort'     => $col,
            'dir'      => $nextDir,
        ], fn ($v) => $v !== null && $v !== ''));
    };

    $hasActiveFilter = $status !== 'semua' || !empty($kategori) || !empty($search);
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Kegiatan Masyarakat</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Manajemen Kegiatan Masyarakat</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola agenda, jadwal pelaksanaan kegiatan warga, dan publikasi informasi kemasyarakatan Kelurahan Poris Jaya.
            </p>
        </div>

        <a href="{{ route('petugas.kegiatan.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            <svg class="w-3.5 h-3.5 text-[#e2b86b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Agenda</span>
        </a>
    </div>

    {{-- Wadah Kartu Putih Ber-Padding --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Toolbar Filter & Pencarian --}}
        <form method="GET" action="{{ route('petugas.kegiatan.index') }}"
              class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <input type="hidden" name="dir" value="{{ $currentDir }}">

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <select name="status" onchange="this.form.submit()" aria-label="Filter status publikasi"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer">
                        <option value="semua" @selected($status === 'semua')>Semua Status</option>
                        <option value="publikasi" @selected($status === 'publikasi')>Terpublikasi</option>
                        <option value="draft" @selected($status === 'draft')>Draft</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                <div class="relative">
                    <select name="kategori" onchange="this.form.submit()" aria-label="Filter kategori kegiatan"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer max-w-[210px]">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                @if($hasActiveFilter)
                    <a href="{{ route('petugas.kegiatan.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2 w-full xl:w-auto">
                <div class="relative flex-1 xl:w-72">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari nama kegiatan, lokasi, penyelenggara..."
                           class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-300 hover:border-slate-400 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit"
                        class="px-4 py-2 bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs rounded-lg transition-colors cursor-pointer shrink-0">
                    Cari
                </button>
            </div>
        </form>

        {{-- Tabel Terbingkai --}}
        @if($kegiatanList->count() > 0)
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-700 border-b border-slate-200">
                            <th class="py-3.5 px-4 font-bold text-center w-12">#</th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('nama_kegiatan') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Agenda Kegiatan</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'nama_kegiatan' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'nama_kegiatan' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('tanggal_kegiatan') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Tanggal &amp; Waktu</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'tanggal_kegiatan' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'tanggal_kegiatan' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('lokasi') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Lokasi</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'lokasi' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'lokasi' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">Penyelenggara</th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap w-[124px]">
                                <a href="{{ $sortUrl('is_publikasi') }}" class="inline-flex items-center justify-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Publikasi</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'is_publikasi' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'is_publikasi' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap w-[136px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @foreach($kegiatanList as $item)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-400 whitespace-nowrap">
                                    {{ $kegiatanList->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3.5 px-4 min-w-[230px]">
                                    <div class="flex items-center gap-3">
                                        @if($item->foto_kegiatan)
                                            <img src="{{ asset('storage/' . $item->foto_kegiatan) }}" alt="{{ $item->nama_kegiatan }}"
                                                 class="w-11 h-11 rounded-lg object-cover border border-slate-200 shrink-0">
                                        @else
                                            <div class="w-11 h-11 rounded-lg bg-[#0a2647]/5 border border-slate-200 flex items-center justify-center text-[#0a2647] shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('petugas.kegiatan.edit', $item->id) }}"
                                               class="font-semibold text-slate-900 hover:text-[#0a2647] transition-colors line-clamp-1">
                                                {{ $item->nama_kegiatan }}
                                            </a>
                                            <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">
                                                {{ $item->kategori ?: 'Kemasyarakatan' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <p class="font-semibold text-slate-800">{{ $item->tanggal_kegiatan->translatedFormat('d M Y') }}</p>
                                    @if($item->waktu_mulai)
                                        <p class="text-[11px] text-slate-500 mt-0.5">
                                            {{ substr($item->waktu_mulai, 0, 5) }}{{ $item->waktu_selesai ? ' - ' . substr($item->waktu_selesai, 0, 5) : '' }} WIB
                                        </p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-slate-700 max-w-[180px]">
                                    <span class="line-clamp-2" title="{{ $item->lokasi }}">{{ $item->lokasi }}</span>
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 min-w-[130px]">
                                    {{ $item->penyelenggara }}
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center min-w-[84px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $item->is_publikasi ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $item->is_publikasi ? 'Terpublikasi' : 'Draft' }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <a href="{{ route('petugas.kegiatan.edit', $item->id) }}"
                                           class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-xs transition-colors">
                                            Edit
                                        </a>
                                        <form action="{{ route('petugas.kegiatan.destroy', $item->id) }}" method="POST" class="inline"
                                              data-confirm-title="Hapus Agenda Kegiatan?"
                                              data-confirm-message="Agenda '{{ $item->nama_kegiatan }}' akan dihapus dari daftar kegiatan kelurahan."
                                              data-confirm-btn="Ya, Hapus"
                                              data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-rose-200 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-rose-700 font-semibold text-xs transition-colors cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$kegiatanList" label="kegiatan" />
        @else
            <div class="py-12 px-5 text-center rounded-xl border border-dashed border-slate-200 bg-slate-50/50 space-y-2.5">
                <p class="text-sm font-bold text-slate-700">Belum ada agenda kegiatan</p>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    Tambahkan agenda kegiatan warga agar tampil pada jadwal layanan dan portal warga Kelurahan Poris Jaya.
                </p>
                @if($hasActiveFilter)
                    <div class="pt-1">
                        <a href="{{ route('petugas.kegiatan.index') }}"
                           class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                            Reset Filter
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>

</div>
@endsection
