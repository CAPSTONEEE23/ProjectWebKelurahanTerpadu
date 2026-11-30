@extends('layouts.admin', ['title' => 'Kategori & Kamus Dokumen'])

@section('content')
@php
    $tabMeta = [
        'pengaduan' => [
            'label'       => 'Pengaduan',
            'judul'       => 'Kategori Pengaduan Masyarakat',
            'tombol'      => 'Tambah Kategori',
            'storeRoute'  => route('admin.referensi.pengaduan.store'),
            'updateBase'  => url('/admin/referensi/kategori-pengaduan'),
            'count'       => $kategoriPengaduan->count(),
        ],
        'inventaris' => [
            'label'       => 'Inventaris',
            'judul'       => 'Kategori Barang Inventaris',
            'tombol'      => 'Tambah Kategori',
            'storeRoute'  => route('admin.referensi.inventaris.store'),
            'updateBase'  => url('/admin/referensi/kategori-inventaris'),
            'count'       => $kategoriInventaris->count(),
        ],
        'kegiatan' => [
            'label'       => 'Kegiatan',
            'judul'       => 'Kategori Kegiatan Masyarakat',
            'tombol'      => 'Tambah Kategori',
            'storeRoute'  => route('admin.referensi.kegiatan.store'),
            'updateBase'  => url('/admin/referensi/kategori-kegiatan'),
            'count'       => $kategoriKegiatan->count(),
        ],
        'berita' => [
            'label'       => 'Berita',
            'judul'       => 'Kategori Berita & Pengumuman',
            'tombol'      => 'Tambah Kategori',
            'storeRoute'  => route('admin.referensi.berita.store'),
            'updateBase'  => url('/admin/referensi/kategori-berita'),
            'count'       => $kategoriBerita->count(),
        ],
        'dokumen' => [
            'label'       => 'Kamus Dokumen',
            'judul'       => 'Kamus Master Jenis Dokumen',
            'tombol'      => 'Tambah Jenis Dokumen',
            'storeRoute'  => route('admin.referensi.dokumen.store'),
            'updateBase'  => url('/admin/referensi/jenis-dokumen'),
            'count'       => $jenisDokumen->count(),
        ],
    ];

    $aktif = $tabMeta[$tab] ?? $tabMeta['pengaduan'];

    $warnaOptions = [
        'navy'    => 'Navy',
        'gold'    => 'Emas',
        'blue'    => 'Biru',
        'emerald' => 'Hijau',
        'amber'   => 'Kuning',
        'indigo'  => 'Indigo',
        'rose'    => 'Merah',
        'slate'   => 'Abu-abu',
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Kategori & Kamus Dokumen</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Master Kategori & Kamus Dokumen</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola seluruh daftar kategori referensi (pengaduan, inventaris, kegiatan, berita) dan kamus standar dokumen persyaratan dalam satu tempat.
            </p>
        </div>

        <button type="button" id="btnOpenTambahRef"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors cursor-pointer shrink-0 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>{{ $aktif['tombol'] }}</span>
        </button>
    </div>

    {{-- Kartu Utama: Tab + Tabel Penuh --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Navigasi 5 Tab Bersih --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex flex-wrap items-center gap-1.5 p-1 rounded-xl bg-slate-100 border border-slate-200/70">
                @foreach($tabMeta as $key => $meta)
                    <a href="{{ route('admin.referensi.index', ['tab' => $key]) }}"
                       class="px-3.5 py-2 rounded-lg text-xs transition-colors {{ $tab === $key ? 'bg-[#0a2647] text-white font-bold shadow-2xs' : 'text-slate-600 hover:text-[#0a2647] font-semibold' }}">
                        {{ $meta['label'] }} ({{ $meta['count'] }})
                    </a>
                @endforeach
            </div>

            <span class="text-xs font-bold text-[#0a2647] shrink-0">
                {{ $aktif['judul'] }}
            </span>
        </div>

        {{-- ================= TAB 1: KATEGORI PENGADUAN ================= --}}
        @if($tab === 'pengaduan')
            <div class="overflow-x-auto rounded-xl border border-slate-200/90">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold text-center w-12">#</th>
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Kode</th>
                            <th class="py-3 px-4 font-bold">Nama Kategori & Deskripsi</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Target Tindak Lanjut</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Digunakan</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Status</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($kategoriPengaduan as $idx => $item)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">{{ $idx + 1 }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-mono text-[11px] font-bold text-[#0a2647]">
                                        {{ $item->kode_kategori }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 min-w-[220px]">
                                    <p class="font-semibold text-slate-900">{{ $item->nama_kategori }}</p>
                                    @if($item->deskripsi)
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $item->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $item->estimasi_tl_hari }} hari
                                </td>
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $item->pengaduan_count }} aduan
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $item->is_aktif ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                class="btn-edit-ref inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors cursor-pointer"
                                                data-id="{{ $item->id }}"
                                                data-kode="{{ $item->kode_kategori }}"
                                                data-nama="{{ $item->nama_kategori }}"
                                                data-deskripsi="{{ $item->deskripsi }}"
                                                data-estimasi="{{ $item->estimasi_tl_hari }}"
                                                data-aktif="{{ $item->is_aktif ? '1' : '0' }}">
                                            Ubah
                                        </button>
                                        @if($item->pengaduan_count === 0)
                                            <form action="{{ route('admin.referensi.pengaduan.destroy', $item->id) }}" method="POST" class="inline"
                                                  data-confirm-title="Hapus Kategori Pengaduan?"
                                                  data-confirm-message="Kategori '{{ $item->nama_kategori }}' akan dihapus dari master referensi."
                                                  data-confirm-btn="Ya, Hapus"
                                                  data-confirm-type="danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer" title="Hapus" aria-label="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-12 px-4 text-center text-xs text-slate-500">Belum ada kategori pengaduan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        {{-- ================= TAB 2: KATEGORI INVENTARIS ================= --}}
        @elseif($tab === 'inventaris')
            <div class="overflow-x-auto rounded-xl border border-slate-200/90">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold text-center w-12">#</th>
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Kode</th>
                            <th class="py-3 px-4 font-bold">Nama Kategori & Deskripsi</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Digunakan</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Status</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($kategoriInventaris as $idx => $item)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">{{ $idx + 1 }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-mono text-[11px] font-bold text-[#0a2647]">
                                        {{ $item->kode_kategori }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 min-w-[220px]">
                                    <p class="font-semibold text-slate-900">{{ $item->nama_kategori }}</p>
                                    @if($item->deskripsi)
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $item->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $item->barang_count }} item
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $item->is_aktif ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                class="btn-edit-ref inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors cursor-pointer"
                                                data-id="{{ $item->id }}"
                                                data-kode="{{ $item->kode_kategori }}"
                                                data-nama="{{ $item->nama_kategori }}"
                                                data-deskripsi="{{ $item->deskripsi }}"
                                                data-aktif="{{ $item->is_aktif ? '1' : '0' }}">
                                            Ubah
                                        </button>
                                        @if($item->barang_count === 0)
                                            <form action="{{ route('admin.referensi.inventaris.destroy', $item->id) }}" method="POST" class="inline"
                                                  data-confirm-title="Hapus Kategori Inventaris?"
                                                  data-confirm-message="Kategori '{{ $item->nama_kategori }}' akan dihapus dari master referensi."
                                                  data-confirm-btn="Ya, Hapus"
                                                  data-confirm-type="danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer" title="Hapus" aria-label="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-12 px-4 text-center text-xs text-slate-500">Belum ada kategori inventaris.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        {{-- ================= TAB 3: KATEGORI KEGIATAN ================= --}}
        @elseif($tab === 'kegiatan')
            <div class="overflow-x-auto rounded-xl border border-slate-200/90">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold text-center w-12">#</th>
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Kode</th>
                            <th class="py-3 px-4 font-bold">Nama Kategori Kegiatan</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Warna Label</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Digunakan</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Status</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($kategoriKegiatan as $idx => $item)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">{{ $idx + 1 }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-mono text-[11px] font-bold text-[#0a2647]">
                                        {{ $item->kode_kategori }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-900 min-w-[200px]">
                                    {{ $item->nama_kategori }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded bg-slate-100 border border-slate-200 text-[11px] font-semibold text-slate-700 capitalize">
                                        {{ $item->warna_badge ?: 'default' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $item->kegiatan_count }} agenda
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $item->is_aktif ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                class="btn-edit-ref inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors cursor-pointer"
                                                data-id="{{ $item->id }}"
                                                data-kode="{{ $item->kode_kategori }}"
                                                data-nama="{{ $item->nama_kategori }}"
                                                data-warna="{{ $item->warna_badge }}"
                                                data-aktif="{{ $item->is_aktif ? '1' : '0' }}">
                                            Ubah
                                        </button>
                                        @if($item->kegiatan_count === 0)
                                            <form action="{{ route('admin.referensi.kegiatan.destroy', $item->id) }}" method="POST" class="inline"
                                                  data-confirm-title="Hapus Kategori Kegiatan?"
                                                  data-confirm-message="Kategori '{{ $item->nama_kategori }}' akan dihapus dari master referensi."
                                                  data-confirm-btn="Ya, Hapus"
                                                  data-confirm-type="danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer" title="Hapus" aria-label="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-12 px-4 text-center text-xs text-slate-500">Belum ada kategori kegiatan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        {{-- ================= TAB 4: KATEGORI BERITA ================= --}}
        @elseif($tab === 'berita')
            <div class="overflow-x-auto rounded-xl border border-slate-200/90">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold text-center w-12">#</th>
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Kode</th>
                            <th class="py-3 px-4 font-bold">Nama Kategori Berita</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Digunakan</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Status</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($kategoriBerita as $idx => $item)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">{{ $idx + 1 }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-mono text-[11px] font-bold text-[#0a2647]">
                                        {{ $item->kode_kategori }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-900 min-w-[200px]">
                                    {{ $item->nama_kategori }}
                                </td>
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $item->berita_count }} artikel
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $item->is_aktif ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                class="btn-edit-ref inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors cursor-pointer"
                                                data-id="{{ $item->id }}"
                                                data-kode="{{ $item->kode_kategori }}"
                                                data-nama="{{ $item->nama_kategori }}"
                                                data-aktif="{{ $item->is_aktif ? '1' : '0' }}">
                                            Ubah
                                        </button>
                                        @if($item->berita_count === 0)
                                            <form action="{{ route('admin.referensi.berita.destroy', $item->id) }}" method="POST" class="inline"
                                                  data-confirm-title="Hapus Kategori Berita?"
                                                  data-confirm-message="Kategori '{{ $item->nama_kategori }}' akan dihapus dari master referensi."
                                                  data-confirm-btn="Ya, Hapus"
                                                  data-confirm-type="danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer" title="Hapus" aria-label="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-12 px-4 text-center text-xs text-slate-500">Belum ada kategori berita.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        {{-- ================= TAB 5: KAMUS JENIS DOKUMEN ================= --}}
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200/90">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold text-center w-12">#</th>
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Kode</th>
                            <th class="py-3 px-4 font-bold">Nama Dokumen & Deskripsi</th>
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Format & Ukuran Maks.</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Dipakai Layanan</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Status</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($jenisDokumen as $idx => $item)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">{{ $idx + 1 }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-mono text-[11px] font-bold text-[#0a2647]">
                                        {{ $item->kode_dokumen }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 min-w-[220px]">
                                    <p class="font-semibold text-slate-900">{{ $item->nama_dokumen }}</p>
                                    @if($item->deskripsi)
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $item->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-mono text-[11px] text-slate-600 whitespace-nowrap">
                                    <p class="font-semibold text-slate-800">{{ strtoupper($item->tipe_file_default) }}</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Maks. {{ number_format($item->max_size_kb_default / 1024, 1) }} MB ({{ $item->max_size_kb_default }} KB)</p>
                                </td>
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $item->syarat_layanan_count }} syarat
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $item->is_aktif ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                class="btn-edit-ref inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors cursor-pointer"
                                                data-id="{{ $item->id }}"
                                                data-kode="{{ $item->kode_dokumen }}"
                                                data-nama="{{ $item->nama_dokumen }}"
                                                data-deskripsi="{{ $item->deskripsi }}"
                                                data-tipe="{{ $item->tipe_file_default }}"
                                                data-size="{{ $item->max_size_kb_default }}"
                                                data-aktif="{{ $item->is_aktif ? '1' : '0' }}">
                                            Ubah
                                        </button>
                                        @if($item->syarat_layanan_count === 0)
                                            <form action="{{ route('admin.referensi.dokumen.destroy', $item->id) }}" method="POST" class="inline"
                                                  data-confirm-title="Hapus Jenis Dokumen?"
                                                  data-confirm-message="Jenis dokumen '{{ $item->nama_dokumen }}' akan dihapus dari kamus dokumen."
                                                  data-confirm-btn="Ya, Hapus"
                                                  data-confirm-type="danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer" title="Hapus" aria-label="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-12 px-4 text-center text-xs text-slate-500">Belum ada kamus jenis dokumen.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

    </section>

</div>

{{-- ================= MODAL TAMBAH REFERENSI (DINAMIS PER TAB) ================= --}}
<div id="modalTambahRef" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Master Referensi</p>
                <h3 class="text-sm font-extrabold text-[#0a2647] mt-0.5">{{ $aktif['tombol'] }}</h3>
            </div>
            <button type="button" data-close-modal="modalTambahRef" class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ $aktif['storeRoute'] }}" method="POST" class="p-5 space-y-4 text-xs">
            @csrf

            @if($tab === 'dokumen')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kode Dokumen <span class="text-rose-500">*</span></label>
                    <input type="text" name="kode_dokumen" required maxlength="30" placeholder="Misal: DOK-KTP"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono uppercase focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Dokumen <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_dokumen" required maxlength="150" placeholder="Misal: KTP Pemohon (Asli / Fotokopi)"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Deskripsi</label>
                    <input type="text" name="deskripsi" maxlength="255" placeholder="Keterangan singkat dokumen..."
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Format Default <span class="text-rose-500">*</span></label>
                        <input type="text" name="tipe_file_default" value="pdf,jpg,jpeg,png" required
                               class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Ukuran Maks (KB) <span class="text-rose-500">*</span></label>
                        <input type="number" name="max_size_kb_default" value="2048" min="256" max="10240" required
                               class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                </div>
            @else
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kode Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="kode_kategori" required maxlength="30" placeholder="Misal: KAT-UMUM"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono uppercase focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_kategori" required maxlength="100" placeholder="Nama kategori..."
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                @if(in_array($tab, ['pengaduan', 'inventaris'], true))
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Deskripsi</label>
                        <input type="text" name="deskripsi" maxlength="255" placeholder="Penjelasan singkat kategori..."
                               class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                @endif
                @if($tab === 'pengaduan')
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Target Tindak Lanjut (Hari) <span class="text-rose-500">*</span></label>
                        <input type="number" name="estimasi_tl_hari" value="3" min="1" max="30" required
                               class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                @endif
                @if($tab === 'kegiatan')
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Warna Label</label>
                        <select name="warna_badge" class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                            @foreach($warnaOptions as $val => $lbl)
                                <option value="{{ $val }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            @endif

            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_aktif" value="1" checked class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647]">
                    <span class="font-bold text-slate-700">Status Aktif</span>
                </label>
                <div class="flex items-center gap-2">
                    <button type="button" data-close-modal="modalTambahRef" class="px-4 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold cursor-pointer">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL EDIT REFERENSI (DINAMIS PER TAB) ================= --}}
<div id="modalEditRef" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Master Referensi</p>
                <h3 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Ubah {{ $aktif['judul'] }}</h3>
            </div>
            <button type="button" data-close-modal="modalEditRef" class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="formEditRef" method="POST" action="" class="p-5 space-y-4 text-xs">
            @csrf
            @method('PUT')

            @if($tab === 'dokumen')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kode Dokumen <span class="text-rose-500">*</span></label>
                    <input type="text" id="editRefKode" name="kode_dokumen" required maxlength="30"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono uppercase focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Dokumen <span class="text-rose-500">*</span></label>
                    <input type="text" id="editRefNama" name="nama_dokumen" required maxlength="150"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Deskripsi</label>
                    <input type="text" id="editRefDeskripsi" name="deskripsi" maxlength="255"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Format Default <span class="text-rose-500">*</span></label>
                        <input type="text" id="editRefTipe" name="tipe_file_default" required
                               class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Ukuran Maks (KB) <span class="text-rose-500">*</span></label>
                        <input type="number" id="editRefSize" name="max_size_kb_default" min="256" max="10240" required
                               class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                </div>
            @else
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kode Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" id="editRefKode" name="kode_kategori" required maxlength="30"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono uppercase focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" id="editRefNama" name="nama_kategori" required maxlength="100"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                @if(in_array($tab, ['pengaduan', 'inventaris'], true))
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Deskripsi</label>
                        <input type="text" id="editRefDeskripsi" name="deskripsi" maxlength="255"
                               class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                @endif
                @if($tab === 'pengaduan')
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Target Tindak Lanjut (Hari) <span class="text-rose-500">*</span></label>
                        <input type="number" id="editRefEstimasi" name="estimasi_tl_hari" min="1" max="30" required
                               class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                @endif
                @if($tab === 'kegiatan')
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Warna Label</label>
                        <select id="editRefWarna" name="warna_badge" class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                            @foreach($warnaOptions as $val => $lbl)
                                <option value="{{ $val }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            @endif

            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="editRefAktif" name="is_aktif" value="1" class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647]">
                    <span class="font-bold text-slate-700">Status Aktif</span>
                </label>
                <div class="flex items-center gap-2">
                    <button type="button" data-close-modal="modalEditRef" class="px-4 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold cursor-pointer">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const updateBase = @json($aktif['updateBase']);
    const modalIds = ['modalTambahRef', 'modalEditRef'];

    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    document.getElementById('btnOpenTambahRef')?.addEventListener('click', () => openModal('modalTambahRef'));

    document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
        btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
    });

    modalIds.forEach(function (id) {
        const el = document.getElementById(id);
        el?.addEventListener('click', function (e) {
            if (e.target === el) closeModal(id);
        });
    });

    document.querySelectorAll('.btn-edit-ref').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formEditRef').action = updateBase + '/' + encodeURIComponent(btn.dataset.id);
            const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val ?? ''; };
            setVal('editRefKode', btn.dataset.kode);
            setVal('editRefNama', btn.dataset.nama);
            setVal('editRefDeskripsi', btn.dataset.deskripsi);
            setVal('editRefEstimasi', btn.dataset.estimasi);
            setVal('editRefWarna', btn.dataset.warna || 'navy');
            setVal('editRefTipe', btn.dataset.tipe);
            setVal('editRefSize', btn.dataset.size);
            const aktifEl = document.getElementById('editRefAktif');
            if (aktifEl) aktifEl.checked = btn.dataset.aktif === '1';
            openModal('modalEditRef');
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            modalIds.forEach(closeModal);
        }
    });
});
</script>
@endsection
