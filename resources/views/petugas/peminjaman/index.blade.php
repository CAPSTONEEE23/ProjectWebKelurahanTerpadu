@extends('layouts.petugas', ['title' => 'Peminjaman Fasilitas'])

@section('content')
@php
    $currentSort = $sort ?? 'tanggal_mulai';
    $currentDir = $dir ?? 'asc';

    $sortUrl = function (string $col) use ($currentSort, $currentDir, $status, $barangId, $search): string {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('petugas.peminjaman.index', array_filter([
            'status'    => $status,
            'barang_id' => $barangId,
            'q'         => $search,
            'sort'      => $col,
            'dir'       => $nextDir,
        ], fn ($v) => $v !== null && $v !== ''));
    };

    $badgeStatusSolid = function (string $st): string {
        return match ($st) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Disetujui' => 'bg-emerald-600 text-white',
            'Sedang Dipinjam' => 'bg-blue-600 text-white',
            'Dikembalikan' => 'bg-emerald-700 text-white',
            'Ditolak', 'Dibatalkan' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };

    $hasActiveFilter = $status !== 'aktif' || !empty($barangId) || !empty($search);
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Peminjaman Fasilitas</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Peminjaman Fasilitas &amp; Inventaris</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola persetujuan, penyerahan, dan pengembalian fasilitas serta sarana prasarana kelurahan.
            </p>
        </div>

        <a href="{{ route('petugas.peminjaman.inventaris') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            <svg class="w-4 h-4 text-[#b58942]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
            <span>Master Inventaris</span>
        </a>
    </div>

    {{-- Wadah Kartu Putih Ber-Padding dengan Tabel Terbingkai --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Toolbar Filter & Pencarian --}}
        <form method="GET" action="{{ route('petugas.peminjaman.index') }}"
              class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <input type="hidden" name="dir" value="{{ $currentDir }}">

            {{-- Kiri: Dropdown Status & Fasilitas --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <select id="filter-status" name="status" onchange="this.form.submit()" aria-label="Filter status peminjaman"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer">
                        <option value="aktif" @selected($status === 'aktif')>Antrean Aktif</option>
                        <option value="Diajukan" @selected($status === 'Diajukan')>Menunggu Persetujuan</option>
                        <option value="Disetujui" @selected($status === 'Disetujui')>Disetujui</option>
                        <option value="Sedang Dipinjam" @selected($status === 'Sedang Dipinjam')>Sedang Dipinjam</option>
                        <option value="Dikembalikan" @selected($status === 'Dikembalikan')>Dikembalikan</option>
                        <option value="Ditolak" @selected($status === 'Ditolak')>Ditolak</option>
                        <option value="Dibatalkan" @selected($status === 'Dibatalkan')>Dibatalkan</option>
                        <option value="semua" @selected($status === 'semua')>Semua Status</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                <div class="relative">
                    <select id="filter-barang" name="barang_id" onchange="this.form.submit()" aria-label="Filter fasilitas"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer max-w-[230px]">
                        <option value="">Semua Fasilitas</option>
                        @foreach($daftarBarang as $b)
                            <option value="{{ $b->id }}" @selected((string) $barangId === (string) $b->id)>{{ $b->nama_barang }}</option>
                        @endforeach
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                @if($hasActiveFilter)
                    <a href="{{ route('petugas.peminjaman.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            {{-- Kanan: Pencarian --}}
            <div class="flex items-center gap-2 w-full xl:w-auto">
                <div class="relative flex-1 xl:w-72">
                    <input type="text" id="search-peminjaman" name="q" value="{{ $search }}"
                           placeholder="Cari nomor pinjam, warga, fasilitas..."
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
        @if($peminjamanList->count() > 0)
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-700 border-b border-slate-200">
                            <th class="py-3.5 px-4 font-bold text-center w-12">#</th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('nomor_peminjaman') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Nomor Peminjaman</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'nomor_peminjaman' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'nomor_peminjaman' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('peminjam') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Peminjam</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'peminjam' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'peminjam' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('barang') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Fasilitas / Barang</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'barang' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'barang' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('tanggal_mulai') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Jadwal Pinjam</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'tanggal_mulai' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'tanggal_mulai' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center w-[140px]">
                                <a href="{{ $sortUrl('status') }}" class="inline-flex items-center justify-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Status</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap w-[132px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @foreach($peminjamanList as $p)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-400 whitespace-nowrap">
                                    {{ $peminjamanList->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('petugas.peminjaman.show', $p->nomor_peminjaman) }}"
                                       class="font-mono font-bold text-[#0a2647] hover:text-[#b58942] transition-colors">
                                        {{ $p->nomor_peminjaman }}
                                    </a>
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</p>
                                </td>

                                <td class="py-3.5 px-4 min-w-[160px]">
                                    <p class="font-semibold text-slate-800">{{ $p->peminjam->name ?? 'Warga' }}</p>
                                    <p class="text-[11px] text-slate-500 font-mono mt-0.5">RT {{ $p->peminjam->rt ?? '-' }}/RW {{ $p->peminjam->rw ?? '-' }}</p>
                                </td>

                                <td class="py-3.5 px-4 min-w-[190px]">
                                    <p class="font-semibold text-slate-800">
                                        {{ $p->barang->nama_barang ?? '-' }}
                                        <span class="font-normal text-slate-500">({{ $p->jumlah_pinjam }} Unit)</span>
                                    </p>
                                    <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5" title="{{ $p->tujuan_peminjaman }}">
                                        {{ $p->tujuan_peminjaman }}
                                    </p>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <p class="font-semibold text-slate-800">
                                        {{ $p->tanggal_mulai->translatedFormat('d M') }} &ndash; {{ $p->tanggal_selesai_rencana->translatedFormat('d M Y') }}
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $p->durasi_hari }} Hari</p>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center min-w-[92px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($p->status) }}">
                                        {{ $p->status }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        @if(in_array($p->status, ['Disetujui', 'Sedang Dipinjam', 'Dikembalikan'], true))
                                            <a href="{{ route('petugas.peminjaman.tanda-terima', $p->nomor_peminjaman) }}" target="_blank"
                                               title="Cetak Tanda Terima"
                                               aria-label="Cetak Tanda Terima"
                                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#b58942] hover:bg-[#9e7636] text-white transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                                </svg>
                                            </a>
                                        @endif
                                        <a href="{{ route('petugas.peminjaman.show', $p->nomor_peminjaman) }}"
                                           class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-xs transition-colors">
                                            Verifikasi
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$peminjamanList" label="peminjaman" />
        @else
            <div class="py-12 px-5 text-center rounded-xl border border-dashed border-slate-200 bg-slate-50/50 space-y-2.5">
                <p class="text-sm font-bold text-slate-700">Tidak ada peminjaman ditemukan</p>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    Belum ada permohonan peminjaman fasilitas yang sesuai dengan filter atau kata kunci pencarian.
                </p>
                @if($hasActiveFilter)
                    <div class="pt-1">
                        <a href="{{ route('petugas.peminjaman.index') }}"
                           class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                            Kembali ke Antrean Aktif
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>

</div>
@endsection
