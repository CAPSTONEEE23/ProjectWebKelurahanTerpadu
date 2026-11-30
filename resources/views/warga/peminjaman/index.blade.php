@extends('layouts.warga', ['title' => 'Peminjaman Fasilitas'])

@section('content')
@php
    $currentSort = $sort ?? 'created_at';
    $currentDir = $dir ?? 'desc';

    $sortUrl = function (string $col) use ($currentSort, $currentDir, $status, $search): string {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('warga.peminjaman.index', [
            'status' => $status,
            'q'      => $search,
            'sort'   => $col,
            'dir'    => $nextDir,
        ]);
    };

    $badgeStatusSolid = function (string $st): string {
        return match ($st) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Disetujui' => 'bg-blue-600 text-white',
            'Sedang Dipinjam' => 'bg-indigo-600 text-white',
            'Dikembalikan' => 'bg-emerald-600 text-white',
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
                <span class="text-slate-700 font-semibold">Peminjaman Fasilitas</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Riwayat Peminjaman Fasilitas</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pantau status persetujuan, jadwal pemakaian, dan pengembalian sarana prasarana kelurahan Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0 self-start sm:self-auto">
            <a href="{{ route('warga.peminjaman.katalog') }}"
               class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Katalog &amp; Jadwal
            </a>
            <a href="{{ route('warga.peminjaman.create') }}"
               class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-2xs transition-colors">
                <svg class="w-3.5 h-3.5 text-[#e2b86b] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Ajukan Peminjaman</span>
            </a>
        </div>
    </div>

    {{-- Navigasi Pembeda Riwayat Peminjaman vs Katalog Fasilitas --}}
    <div class="border-b border-slate-200 flex items-center gap-6 text-xs font-bold">
        <a href="{{ route('warga.peminjaman.index') }}"
           class="pb-3 border-b-2 border-[#0a2647] text-[#0a2647]">
            Riwayat Peminjaman Saya
        </a>
        <a href="{{ route('warga.peminjaman.katalog') }}"
           class="pb-3 border-b-2 border-transparent text-slate-500 hover:text-[#0a2647] transition-colors">
            Katalog &amp; Jadwal Fasilitas
        </a>
    </div>

    {{-- Wadah Kartu Putih Ber-Padding dengan Tabel Terbingkai --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Toolbar Filter & Pencarian --}}
        <form method="GET" action="{{ route('warga.peminjaman.index') }}"
              class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <input type="hidden" name="dir" value="{{ $currentDir }}">

            {{-- Kiri: Dropdown Filter Status (Tanpa Angka) --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <label for="filter-status" class="text-xs font-semibold text-slate-700">Status</label>
                <div class="relative">
                    <select id="filter-status" name="status" onchange="this.form.submit()"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer">
                        <option value="semua" @selected($status === 'semua')>Semua Status</option>
                        <option value="aktif" @selected($status === 'aktif')>Sedang Aktif</option>
                        <option value="Diajukan" @selected($status === 'Diajukan')>Menunggu Verifikasi</option>
                        <option value="Disetujui" @selected($status === 'Disetujui')>Disetujui</option>
                        <option value="Sedang Dipinjam" @selected($status === 'Sedang Dipinjam')>Sedang Dipinjam</option>
                        <option value="Dikembalikan" @selected($status === 'Dikembalikan')>Dikembalikan</option>
                        <option value="Ditolak" @selected($status === 'Ditolak')>Ditolak / Dibatalkan</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                @if(!empty($search) || $status !== 'semua')
                    <a href="{{ route('warga.peminjaman.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            {{-- Kanan: Pencarian --}}
            <div class="flex items-center gap-2 w-full md:w-auto">
                <div class="relative flex-1 md:w-72">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari nomor pinjam, fasilitas, tujuan..."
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
                                <a href="{{ $sortUrl('barang') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Fasilitas &amp; Tujuan</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'barang' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'barang' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('tanggal_mulai') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Jadwal Pemakaian</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'tanggal_mulai' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'tanggal_mulai' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center w-[155px]">
                                <a href="{{ $sortUrl('status') }}" class="inline-flex items-center justify-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Status</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center w-[145px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @foreach($peminjamanList as $item)
                            @php
                                $rowNumber = ($peminjamanList->firstItem() ?? 1) + $loop->index;
                            @endphp
                            <tr class="odd:bg-white even:bg-slate-50/50 hover:bg-slate-100/60 transition-colors">
                                <td class="py-4 px-4 text-center font-semibold text-slate-500 align-middle">
                                    {{ $rowNumber }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap align-middle">
                                    <span class="font-mono font-bold text-[#0a2647]">{{ $item->nomor_peminjaman }}</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">
                                        {{ $item->jumlah_pinjam }} unit &middot; {{ $item->durasi_hari }} hari
                                    </span>
                                </td>
                                <td class="py-4 px-4 min-w-[230px] max-w-md align-middle">
                                    <p class="font-bold text-slate-900">{{ $item->barang->nama_barang ?? 'Fasilitas Kelurahan' }}</p>
                                    <p class="text-[11px] text-slate-600 line-clamp-1 mt-0.5" title="{{ $item->tujuan_peminjaman }}">
                                        {{ $item->tujuan_peminjaman }}
                                    </p>
                                </td>
                                <td class="py-4 px-4 text-slate-700 whitespace-nowrap align-middle">
                                    <p class="font-semibold text-slate-800">
                                        {{ $item->tanggal_mulai->translatedFormat('d M Y') }} – {{ $item->tanggal_selesai_rencana->translatedFormat('d M Y') }}
                                    </p>
                                    <p class="text-[11px] text-slate-500">
                                        Diajukan {{ $item->created_at->translatedFormat('d M Y') }}
                                    </p>
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap align-middle">
                                    <span class="inline-flex items-center justify-center min-w-[104px] px-3 py-1.5 rounded-md text-[11px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($item->status) }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap align-middle">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        @if(in_array($item->status, ['Disetujui', 'Sedang Dipinjam'], true))
                                            <a href="{{ route('warga.peminjaman.tanda-terima', $item->nomor_peminjaman) }}" target="_blank"
                                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#b58942] hover:bg-[#9e7636] text-white shadow-2xs transition-colors"
                                               title="Cetak Bukti Tanda Terima"
                                               aria-label="Cetak Bukti Tanda Terima">
                                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                                </svg>
                                            </a>
                                        @endif
                                        <a href="{{ route('warga.peminjaman.show', $item->nomor_peminjaman) }}"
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
                <x-pagination :paginator="$peminjamanList" label="peminjaman" />
            </div>
        @else
            <div class="py-12 px-5 text-center space-y-2.5 rounded-xl border border-dashed border-slate-300 bg-slate-50/70">
                <p class="text-sm font-bold text-[#0a2647]">Belum ada riwayat peminjaman</p>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    @if(!empty($search) || $status !== 'semua')
                        Tidak ditemukan data peminjaman fasilitas yang sesuai dengan filter atau kata kunci pencarian Anda.
                    @else
                        Anda belum pernah mengajukan peminjaman fasilitas kelurahan. Periksa ketersediaan sarana pada katalog terlebih dahulu.
                    @endif
                </p>
                @if(empty($search) && $status === 'semua')
                    <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                        <a href="{{ route('warga.peminjaman.katalog') }}"
                           class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                            Lihat Katalog
                        </a>
                        <a href="{{ route('warga.peminjaman.create') }}"
                           class="inline-flex items-center px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs transition-colors">
                            Ajukan Peminjaman
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>

</div>
@endsection
