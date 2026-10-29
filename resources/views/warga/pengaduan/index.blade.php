@extends('layouts.warga', ['title' => 'Riwayat Pengaduan Warga'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Riwayat Pengaduan</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                Riwayat Pengaduan Masyarakat
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pantau status penanganan seluruh laporan pengaduan yang pernah Anda sampaikan.
            </p>
        </div>
        <a href="{{ route('warga.pengaduan.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Buat Pengaduan Baru</span>
        </a>
    </div>

    @include('components.alert')

    {{-- Tab Filter --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-2 shadow-xs overflow-x-auto scrollbar-none">
        <div class="flex items-center gap-1 min-w-max">
            @php
                $tabs = [
                    'semua' => 'Semua Laporan',
                    'aktif' => 'Dalam Proses',
                    'Selesai' => 'Selesai',
                    'Ditolak' => 'Ditolak',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                @php $isActive = $statusFilter === $key; @endphp
                <a href="{{ route('warga.pengaduan.index', ['status' => $key]) }}"
                   class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ $isActive ? 'bg-[#0a2647] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <span>{{ $label }}</span>
                    @if(isset($counts[$key]) && $counts[$key] > 0)
                        <span class="px-1.5 rounded-md text-[10px] font-extrabold {{ $isActive ? 'bg-emerald-500/20 text-emerald-300' : 'bg-slate-200 text-slate-700' }}">
                            {{ $counts[$key] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    {{-- Search --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('warga.pengaduan.index') }}" class="flex items-center gap-3">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Cari nomor aduan, judul, atau lokasi kejadian..."
                       class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-600">
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-xs transition">
                Cari
            </button>
        </form>
    </div>

    {{-- Daftar Pengaduan --}}
    <div class="space-y-4">
        @forelse($pengaduanList as $aduan)
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:border-slate-300 transition">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                    <div class="space-y-2 flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono text-[11px] font-bold text-[#0a2647] bg-slate-100 px-2 py-0.5 rounded-md border border-slate-200">
                                {{ $aduan->nomor_pengaduan }}
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-extrabold border {{ $aduan->status_badge }}">
                                {{ $aduan->status }}
                            </span>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                {{ $aduan->kategori }}
                            </span>
                        </div>

                        <a href="{{ route('warga.pengaduan.show', $aduan->nomor_pengaduan) }}"
                           class="text-sm font-extrabold text-[#0a2647] hover:text-emerald-700 transition block">
                            {{ $aduan->judul_pengaduan }}
                        </a>

                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                            {{ Str::limit($aduan->isi_laporan, 150) }}
                        </p>

                        <div class="flex items-center gap-3 text-[11px] text-slate-400 pt-1">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ Str::limit($aduan->lokasi_kejadian, 50) }}
                            </span>
                            <span>&bull;</span>
                            <span>{{ $aduan->created_at->isoFormat('D MMM Y, HH:mm') }} WIB</span>
                            @if($aduan->tindakLanjut->count() > 0)
                                <span>&bull;</span>
                                <span class="font-semibold text-emerald-700">{{ $aduan->tindakLanjut->count() }} Tindak Lanjut</span>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('warga.pengaduan.show', $aduan->nomor_pengaduan) }}"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-xs transition shrink-0">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Lihat Detail</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-xs">
                <div class="w-14 h-14 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-700 mb-1">Belum Ada Pengaduan</h3>
                <p class="text-xs text-slate-400 mb-4">Anda belum pernah mengirimkan laporan pengaduan kepada kelurahan.</p>
                <a href="{{ route('warga.pengaduan.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Buat Pengaduan Pertama
                </a>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($pengaduanList->hasPages())
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
            {{ $pengaduanList->links() }}
        </div>
    @endif
</div>
@endsection
