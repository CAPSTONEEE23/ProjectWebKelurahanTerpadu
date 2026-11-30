@extends('layouts.warga', ['title' => 'Riwayat Permohonan'])

@section('content')
@php
    $currentSort = $sort ?? 'created_at';
    $currentDir = $dir ?? 'desc';

    // Helper URL sorting per kolom
    $sortUrl = function (string $col) use ($currentSort, $currentDir, $statusFilter, $search): string {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('warga.permohonan.index', [
            'status' => $statusFilter,
            'q'      => $search,
            'sort'   => $col,
            'dir'    => $nextDir,
        ]);
    };

    // Gaya badge status solid tegas ala portal pemerintahan
    $badgeStatusSolid = function (string $status): string {
        return match ($status) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Perlu Perbaikan' => 'bg-orange-600 text-white',
            'Diverifikasi', 'Menunggu Persetujuan Lurah', 'Diproses' => 'bg-blue-600 text-white',
            'Disetujui', 'Selesai' => 'bg-emerald-600 text-white',
            'Ditolak' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Riwayat Permohonan</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Riwayat Permohonan Surat</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pantau tahapan verifikasi berkas dan status penerbitan surat keterangan yang telah Anda ajukan.
            </p>
        </div>

        <a href="{{ route('warga.permohonan.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            <svg class="w-3.5 h-3.5 text-[#e2b86b] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Ajukan Surat Baru</span>
        </a>
    </div>

    {{-- Wadah Kartu Putih Ber-Padding dengan Tabel Terbingkai di Dalamnya --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Toolbar Filter & Pencarian (Input Putih Solid Bertepi Jelas) --}}
        <form method="GET" action="{{ route('warga.permohonan.index') }}"
              class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <input type="hidden" name="dir" value="{{ $currentDir }}">

            {{-- Kiri: Dropdown Filter Status --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <label for="filter-status" class="text-xs font-semibold text-slate-700">Status</label>
                <div class="relative">
                    <select id="filter-status" name="status" onchange="this.form.submit()"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer">
                        <option value="semua" @selected($statusFilter === 'semua')>Semua Status</option>
                        <option value="Diajukan" @selected($statusFilter === 'Diajukan')>Menunggu Verifikasi</option>
                        <option value="Diproses" @selected($statusFilter === 'Diproses')>Sedang Diproses</option>
                        <option value="Selesai" @selected($statusFilter === 'Selesai')>Selesai / Terbit</option>
                        <option value="Perlu Perbaikan" @selected($statusFilter === 'Perlu Perbaikan')>Perlu Perbaikan</option>
                        <option value="Ditolak" @selected($statusFilter === 'Ditolak')>Ditolak</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                @if(!empty($search) || $statusFilter !== 'semua')
                    <a href="{{ route('warga.permohonan.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            {{-- Kanan: Pencarian --}}
            <div class="flex items-center gap-2 w-full md:w-auto">
                <div class="relative flex-1 md:w-72">
                    <input type="text" id="search-permohonan" name="q" value="{{ $search }}"
                           placeholder="Cari nomor tiket, jenis surat..."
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

        {{-- Tabel Terbingkai dengan Header Abu-Abu Lembut & Ikon Sortir Aktif --}}
        @if($permohonanList->count() > 0)
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-700 border-b border-slate-200">
                            <th class="py-3.5 px-4 font-bold text-center w-12">#</th>

                            {{-- Sortable: Nomor Tiket --}}
                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('nomor_tiket') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Nomor Tiket</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'nomor_tiket' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'nomor_tiket' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            {{-- Sortable: Jenis Surat & Keperluan --}}
                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('jenis_layanan') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Jenis Surat &amp; Keperluan</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'jenis_layanan' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'jenis_layanan' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            {{-- Sortable: Tanggal Pengajuan --}}
                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('created_at') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Tanggal Pengajuan</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'created_at' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'created_at' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            {{-- Sortable: Status --}}
                            <th class="py-3.5 px-4 font-bold text-center w-[150px]">
                                <a href="{{ $sortUrl('status') }}" class="inline-flex items-center justify-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Status</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center w-[165px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @foreach($permohonanList as $item)
                            @php
                                $dokCount = $item->dokumen->count();
                                $rowNumber = ($permohonanList->firstItem() ?? 1) + $loop->index;
                            @endphp
                            <tr class="odd:bg-white even:bg-slate-50/50 hover:bg-slate-100/60 transition-colors">
                                <td class="py-4 px-4 text-center font-semibold text-slate-500 align-middle">
                                    {{ $rowNumber }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap align-middle">
                                    <span class="font-mono font-bold text-[#0a2647]">{{ $item->nomor_tiket }}</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">
                                        {{ $dokCount > 0 ? $dokCount . ' berkas' : 'Tanpa berkas' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 min-w-[230px] max-w-md align-middle">
                                    <p class="font-bold text-slate-900">{{ $item->jenisLayanan->nama_layanan ?? '-' }}</p>
                                    @if($item->catatan_pemohon)
                                        <p class="text-[11px] text-slate-600 line-clamp-1 mt-0.5">{{ $item->catatan_pemohon }}</p>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-700 whitespace-nowrap align-middle">
                                    <p class="font-semibold text-slate-800">{{ $item->created_at->translatedFormat('d M Y') }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $item->created_at->format('H:i') }} WIB</p>
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap align-middle">
                                    <span class="inline-flex items-center justify-center min-w-[92px] px-3 py-1.5 rounded-md text-[11px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($item->status) }}">
                                        {{ $item->status }}
                                    </span>
                                    @if($item->status === 'Perlu Perbaikan')
                                        <p class="text-[10px] text-orange-700 font-semibold mt-1">Lihat catatan revisi</p>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap align-middle">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        @if($item->status === 'Selesai')
                                            <a href="{{ route('surat.cetak-resmi', $item->nomor_tiket) }}" target="_blank"
                                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#b58942] hover:bg-[#9e7636] text-white shadow-2xs transition-colors"
                                               title="Unduh / Cetak Surat Resmi"
                                               aria-label="Unduh atau Cetak Surat Resmi">
                                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                                </svg>
                                            </a>
                                        @endif
                                        <a href="{{ route('warga.permohonan.show', $item->nomor_tiket) }}"
                                           class="inline-flex items-center justify-center h-8 px-3.5 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-1">
                <x-pagination :paginator="$permohonanList" label="pengajuan" />
            </div>
        @else
            <div class="py-12 px-5 text-center space-y-2.5 rounded-xl border border-dashed border-slate-300 bg-slate-50/70">
                <p class="text-sm font-bold text-[#0a2647]">Belum ada data permohonan</p>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    @if(!empty($search) || $statusFilter !== 'semua')
                        Tidak ditemukan permohonan surat yang sesuai dengan filter atau kata kunci pencarian Anda.
                    @else
                        Anda belum memiliki riwayat pengajuan surat keterangan.
                    @endif
                </p>
                @if(empty($search) && $statusFilter === 'semua')
                    <div class="pt-1">
                        <a href="{{ route('warga.permohonan.create') }}"
                           class="inline-flex items-center px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs transition-colors">
                            Ajukan Surat Pertama
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>

</div>
@endsection
