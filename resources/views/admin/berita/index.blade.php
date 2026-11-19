@extends('layouts.admin', ['title' => 'CMS Berita & Pengumuman'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">CMS Berita & Pengumuman Portal</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Publikasikan artikel kegiatan kemasyarakatan, rilis berita resmi, dan edaran pengumuman ke portal publik.
            </p>
        </div>

        <a href="{{ route('admin.berita.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tulis Berita Baru</span>
        </a>
    </div>

    @include('components.alert')

    <!-- Mini Stats -->
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Artikel</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Terpublikasi</div>
            <div class="text-2xl font-extrabold text-emerald-800 mt-1">{{ $stats['publikasi'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Draf / Diarsipkan</div>
            <div class="text-2xl font-extrabold text-slate-700 mt-1">{{ $stats['draf'] }}</div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs">
        <form method="GET" action="{{ route('admin.berita.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari judul berita atau isi konten..."
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <div class="sm:w-56">
                <select name="kategori" class="w-full py-2 px-3 text-xs rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 transition">
                    <option value="">Semua Kategori</option>
                    @foreach(['Pelayanan Publik', 'Kemasyarakatan', 'Kesehatan', 'Pembangunan', 'Pengumuman'] as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'kategori']))
                <a href="{{ route('admin.berita.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-medium transition">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- News Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3.5">Judul Berita</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Penulis</th>
                        <th class="px-6 py-3.5">Tanggal Terbit</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($beritaList as $b)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-4 max-w-sm">
                            <div class="font-bold text-slate-900 text-sm line-clamp-1">{{ $b->judul }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5 line-clamp-1">{{ $b->ringkasan }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-[10px] font-bold rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $b->kategori }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ $b->penulis->name ?? 'Admin Kelurahan' }}
                        </td>
                        <td class="px-6 py-4 text-slate-500">
                            {{ $b->published_at ? $b->published_at->translatedFormat('d M Y') : 'Draf' }}
                            <div class="text-[10px] text-slate-400">{{ $b->dilihat }}x dilihat</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($b->is_publikasi)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Publikasi
                            </span>
                            @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                Draf
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-1 whitespace-nowrap">
                            <a href="{{ route('berita.detail', $b->slug) }}" target="_blank" class="p-1.5 text-slate-500 hover:text-teal-700 hover:bg-teal-50 rounded-lg inline-block transition" title="Lihat di Portal">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                            <a href="{{ route('admin.berita.edit', $b) }}" class="p-1.5 text-slate-600 hover:text-teal-700 hover:bg-teal-50 rounded-lg inline-block transition" title="Edit Artikel">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.berita.destroy', $b) }}" method="POST" class="inline"
                                  data-confirm-title="Hapus Artikel / Pengumuman?"
                                  data-confirm-message="Artikel '{{ $b->judul }}' akan dihapus dari portal berita dan pengumuman kelurahan."
                                  data-confirm-btn="Ya, Hapus Artikel"
                                  data-confirm-type="danger">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg inline-block transition" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            Belum ada artikel berita atau pengumuman yang diterbitkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($beritaList->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $beritaList->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
