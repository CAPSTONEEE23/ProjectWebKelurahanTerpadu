@extends('layouts.petugas', ['title' => 'Manajemen Kegiatan Masyarakat'])

@section('content')
<div class="space-y-6">

    {{-- Breadcrumb & Title --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700 transition">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Kegiatan Masyarakat</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight flex items-center gap-2">
                <span>📅 Manajemen Kegiatan Masyarakat</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola agenda, pengumuman jadwal kegiatan warga, dan publikasi event kemasyarakatan di wilayah Poris Jaya.</p>
        </div>

        <div>
            <a href="{{ route('petugas.kegiatan.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Agenda Baru</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter Bar & Status Tabs --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('petugas.kegiatan.index', ['status' => 'semua']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $status === 'semua' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua Kegiatan
                </a>
                <a href="{{ route('petugas.kegiatan.index', ['status' => 'publikasi']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ $status === 'publikasi' ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    <span>Terpublikasi</span>
                    <span class="px-1.5 py-0.2 rounded text-[10px] {{ $status === 'publikasi' ? 'bg-emerald-800' : 'bg-slate-200' }}">{{ $countPublikasi }}</span>
                </a>
                <a href="{{ route('petugas.kegiatan.index', ['status' => 'draft']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ $status === 'draft' ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    <span>Draft / Arsip</span>
                    <span class="px-1.5 py-0.2 rounded text-[10px] {{ $status === 'draft' ? 'bg-slate-800' : 'bg-slate-200' }}">{{ $countDraft }}</span>
                </a>
            </div>

            <form method="GET" action="{{ route('petugas.kegiatan.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari nama / lokasi kegiatan..."
                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                @if($search)
                    <a href="{{ route('petugas.kegiatan.index', ['status' => $status]) }}" class="text-xs text-rose-600 hover:underline shrink-0">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Tabel Kegiatan --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                        <th class="py-3 px-4 font-bold">Nama Agenda Kegiatan</th>
                        <th class="py-3 px-4 font-bold">Tanggal & Waktu</th>
                        <th class="py-3 px-4 font-bold">Lokasi Pelaksanaan</th>
                        <th class="py-3 px-4 font-bold">Penyelenggara</th>
                        <th class="py-3 px-4 font-bold text-center">Status</th>
                        <th class="py-3 px-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($kegiatanList as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    @if($item->foto_kegiatan)
                                        <img src="{{ asset('storage/' . $item->foto_kegiatan) }}" alt="Foto"
                                             class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-lg shrink-0">
                                            📅
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('petugas.kegiatan.edit', $item->id) }}" class="font-bold text-slate-900 hover:text-teal-700 transition line-clamp-1">
                                            {{ $item->nama_kegiatan }}
                                        </a>
                                        <p class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">{{ Str::limit($item->deskripsi, 60) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700 whitespace-nowrap">
                                <div>{{ $item->tanggal_kegiatan->translatedFormat('d M Y') }}</div>
                                @if($item->waktu_mulai)
                                    <span class="text-[10px] text-slate-400 font-normal">
                                        {{ substr($item->waktu_mulai, 0, 5) }} {{ $item->waktu_selesai ? ' - ' . substr($item->waktu_selesai, 0, 5) : '' }} WIB
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 max-w-xs truncate">
                                {{ $item->lokasi }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">
                                {{ $item->penyelenggara }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($item->is_publikasi)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Terpublikasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('petugas.kegiatan.edit', $item->id) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                                        <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('petugas.kegiatan.destroy', $item->id) }}" method="POST" class="inline"
                                          data-confirm-title="Hapus Agenda Kegiatan?"
                                          data-confirm-message="Agenda kegiatan '{{ $item->nama_kegiatan }}' akan dihapus dari jadwal kegiatan kelurahan."
                                          data-confirm-btn="Ya, Hapus Agenda"
                                          data-confirm-type="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-rose-200 bg-white hover:bg-rose-50 text-rose-700 font-bold text-xs shadow-2xs transition">
                                            <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Belum ada agenda kegiatan yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kegiatanList->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $kegiatanList->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
