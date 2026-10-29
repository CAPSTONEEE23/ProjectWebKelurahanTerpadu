@extends('layouts.warga', ['title' => 'Riwayat Peminjaman Fasilitas'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header & Action Buttons --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Peminjaman Fasilitas</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                Peminjaman Fasilitas & Inventaris
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola dan pantau status peminjaman sarana prasarana kelurahan untuk kegiatan warga Poris Jaya.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('warga.peminjaman.katalog') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>Lihat Katalog Fasilitas</span>
            </a>

            <a href="{{ route('warga.peminjaman.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Ajukan Peminjaman</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter Status Tabs & Search Box --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            
            {{-- Status Tabs --}}
            <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
                <a href="{{ route('warga.peminjaman.index', ['status' => 'aktif', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-xl transition flex items-center gap-2 {{ $status === 'aktif' ? 'bg-amber-600 text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Aktif Diproses</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $status === 'aktif' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $counts['aktif'] }}
                    </span>
                </a>

                <a href="{{ route('warga.peminjaman.index', ['status' => 'Diajukan', 'q' => $search]) }}"
                   class="px-3 py-2 rounded-xl transition flex items-center gap-1.5 {{ $status === 'Diajukan' ? 'bg-blue-600 text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Menunggu</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $status === 'Diajukan' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $counts['Diajukan'] }}
                    </span>
                </a>

                <a href="{{ route('warga.peminjaman.index', ['status' => 'Disetujui', 'q' => $search]) }}"
                   class="px-3 py-2 rounded-xl transition flex items-center gap-1.5 {{ $status === 'Disetujui' ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Disetujui</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $status === 'Disetujui' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $counts['Disetujui'] }}
                    </span>
                </a>

                <a href="{{ route('warga.peminjaman.index', ['status' => 'Sedang Dipinjam', 'q' => $search]) }}"
                   class="px-3 py-2 rounded-xl transition flex items-center gap-1.5 {{ $status === 'Sedang Dipinjam' ? 'bg-purple-600 text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Dipakai</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $status === 'Sedang Dipinjam' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $counts['Sedang Dipinjam'] }}
                    </span>
                </a>

                <a href="{{ route('warga.peminjaman.index', ['status' => 'Dikembalikan', 'q' => $search]) }}"
                   class="px-3 py-2 rounded-xl transition flex items-center gap-1.5 {{ $status === 'Dikembalikan' ? 'bg-slate-800 text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Selesai</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $status === 'Dikembalikan' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $counts['Dikembalikan'] }}
                    </span>
                </a>

                <a href="{{ route('warga.peminjaman.index', ['status' => 'semua', 'q' => $search]) }}"
                   class="px-3 py-2 rounded-xl transition flex items-center gap-1.5 {{ $status === 'semua' ? 'bg-[#0a2647] text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Semua</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $status === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $counts['semua'] }}
                    </span>
                </a>
            </div>

            {{-- Search Box --}}
            <form method="GET" action="{{ route('warga.peminjaman.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari nomor / nama barang..."
                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                @if($search)
                    <a href="{{ route('warga.peminjaman.index', ['status' => $status]) }}" class="text-xs text-rose-600 hover:underline">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Content List Cards --}}
    @if($peminjamanList->isEmpty())
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center space-y-4 shadow-xs">
            <div class="w-16 h-16 rounded-3xl bg-amber-50 text-amber-700 flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div class="space-y-1">
                <h3 class="text-base font-extrabold text-[#0a2647]">Belum Ada Pengajuan Peminjaman</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    Anda belum memiliki catatan peminjaman fasilitas atau inventaris pada kategori ini. Silakan telusuri katalog barang untuk mengajukan peminjaman.
                </p>
            </div>
            <div class="flex items-center justify-center gap-3 pt-2">
                <a href="{{ route('warga.peminjaman.katalog') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                    <span>Lihat Katalog Fasilitas</span>
                </a>
                <a href="{{ route('warga.peminjaman.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Ajukan Peminjaman Sekarang</span>
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($peminjamanList as $item)
                <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs hover:border-amber-400 hover:shadow-md transition space-y-4 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono font-bold text-xs text-amber-700 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200/60">
                                {{ $item->nomor_peminjaman }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold border {{ $item->status_badge }}">
                                {{ $item->status }}
                            </span>
                        </div>

                        <div>
                            <h3 class="text-base font-extrabold text-[#0a2647]">
                                {{ $item->barang->nama_barang ?? 'Barang Inventaris' }}
                            </h3>
                            <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-slate-500">
                                <span class="font-semibold text-slate-700">{{ $item->barang->kategori ?? 'Umum' }}</span>
                                <span>&bull;</span>
                                <span class="font-bold text-amber-800 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                                    {{ $item->jumlah_pinjam }} Unit
                                </span>
                            </div>
                        </div>

                        <div class="bg-slate-50 p-3 rounded-2xl border border-slate-200/60 space-y-1.5 text-xs">
                            <div class="flex items-center justify-between text-slate-600">
                                <span class="text-slate-400 text-[11px]">Jadwal Pinjam:</span>
                                <span class="font-bold text-slate-800">
                                    {{ $item->tanggal_mulai->isoFormat('D MMM Y') }} s/d {{ $item->tanggal_selesai_rencana->isoFormat('D MMM Y') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-slate-600">
                                <span class="text-slate-400 text-[11px]">Durasi:</span>
                                <span class="font-bold text-slate-800">{{ $item->durasi_hari }} Hari</span>
                            </div>
                            <div class="pt-1 border-t border-slate-200/60 text-slate-600 text-[11px] line-clamp-2">
                                <strong class="text-slate-700">Tujuan:</strong> {{ $item->tujuan_peminjaman }}
                            </div>
                        </div>

                        @if($item->catatan_petugas)
                            <div class="text-[11px] bg-amber-50/70 p-2.5 rounded-xl border border-amber-200/60 text-amber-900">
                                <strong>Catatan Petugas:</strong> {{ $item->catatan_petugas }}
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-400">
                            Diajukan: {{ $item->created_at->isoFormat('D MMM Y') }}
                        </span>

                        <div class="flex items-center gap-2">
                            @if(in_array($item->status, ['Disetujui', 'Sedang Dipinjam']))
                                <a href="{{ route('warga.peminjaman.tanda-terima', $item->nomor_peminjaman) }}" target="_blank"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs transition"
                                   title="Cetak Bukti Peminjaman">
                                    <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    <span>Cetak</span>
                                </a>
                            @endif

                            <a href="{{ route('warga.peminjaman.show', $item->nomor_peminjaman) }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-xs transition">
                                <span>Detail</span>
                                <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="pt-4">
            {{ $peminjamanList->links() }}
        </div>
    @endif

</div>
@endsection
