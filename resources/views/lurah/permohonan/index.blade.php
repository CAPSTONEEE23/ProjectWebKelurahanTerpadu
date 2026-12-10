@extends('layouts.lurah', ['title' => 'Persetujuan Surat'])

@section('content')
@php
    $currentSort = $sort ?? 'created_at';
    $currentDir = $dir ?? 'asc';

    $sortUrl = function (string $col) use ($currentSort, $currentDir, $status, $layananId, $search): string {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('lurah.permohonan.index', array_filter([
            'status'  => $status,
            'layanan' => $layananId,
            'q'       => $search,
            'sort'    => $col,
            'dir'     => $nextDir,
        ], fn ($v) => $v !== null && $v !== ''));
    };

    $badgeStatusSolid = function (string $st): string {
        return match ($st) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Perlu Perbaikan' => 'bg-orange-600 text-white',
            'Diverifikasi', 'Diproses' => 'bg-blue-600 text-white',
            'Menunggu Persetujuan Lurah' => 'bg-indigo-600 text-white',
            'Disetujui', 'Selesai' => 'bg-emerald-600 text-white',
            'Ditolak' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };

    $hasActiveFilter = $status !== 'menunggu' || !empty($layananId) || !empty($search);
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('lurah.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Persetujuan Surat</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Persetujuan &amp; Monitoring Surat</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Tinjau dan sahkan permohonan surat yang memerlukan otorisasi Lurah serta pantau seluruh pelayanan surat kelurahan.
            </p>
        </div>

        <p class="text-xs font-medium text-slate-500 shrink-0">
            Menampilkan <strong class="text-slate-900">{{ $permohonanList->total() }}</strong> permohonan
        </p>
    </div>

    {{-- Wadah Kartu Putih Ber-Padding --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Toolbar Filter & Pencarian --}}
        <form method="GET" action="{{ route('lurah.permohonan.index') }}"
              class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <input type="hidden" name="dir" value="{{ $currentDir }}">

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <select name="status" onchange="this.form.submit()" aria-label="Filter status permohonan"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition cursor-pointer">
                        <option value="menunggu" @selected($status === 'menunggu')>Menunggu Persetujuan</option>
                        <option value="kewenangan_lurah" @selected($status === 'kewenangan_lurah')>Semua Kewenangan Lurah</option>
                        <option value="Disetujui" @selected($status === 'Disetujui')>Disetujui</option>
                        <option value="Selesai" @selected($status === 'Selesai')>Selesai</option>
                        <option value="Ditolak" @selected($status === 'Ditolak')>Ditolak</option>
                        <option value="semua" @selected($status === 'semua')>Seluruh Permohonan</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                <div class="relative">
                    <select name="layanan" onchange="this.form.submit()" aria-label="Filter jenis surat"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition cursor-pointer max-w-[230px]">
                        <option value="">Semua Jenis Surat</option>
                        @foreach($layananList as $l)
                            <option value="{{ $l->id }}" @selected((string) $layananId === (string) $l->id)>{{ $l->nama_layanan }}</option>
                        @endforeach
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                @if($hasActiveFilter)
                    <a href="{{ route('lurah.permohonan.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2 w-full xl:w-auto">
                <div class="relative flex-1 xl:w-72">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari nomor tiket, pemohon, NIK..."
                           class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-300 hover:border-slate-400 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit"
                        class="px-4 py-2 bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs rounded-lg transition-colors cursor-pointer shrink-0">
                    Cari
                </button>
            </div>
        </form>

        {{-- Tabel Terbingkai --}}
        @if($permohonanList->count() > 0)
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-700 border-b border-slate-200">
                            <th class="py-3.5 px-4 font-bold text-center w-12">#</th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('nomor_tiket') }}" class="inline-flex items-center gap-1.5 hover:text-[#0d5c9f] transition-colors group">
                                    <span>Nomor Tiket</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'nomor_tiket' && $currentDir === 'asc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'nomor_tiket' && $currentDir === 'desc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('pemohon') }}" class="inline-flex items-center gap-1.5 hover:text-[#0d5c9f] transition-colors group">
                                    <span>Pemohon</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'pemohon' && $currentDir === 'asc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'pemohon' && $currentDir === 'desc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('jenis_layanan') }}" class="inline-flex items-center gap-1.5 hover:text-[#0d5c9f] transition-colors group">
                                    <span>Jenis Surat</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'jenis_layanan' && $currentDir === 'asc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'jenis_layanan' && $currentDir === 'desc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('created_at') }}" class="inline-flex items-center gap-1.5 hover:text-[#0d5c9f] transition-colors group">
                                    <span>Tanggal Masuk</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'created_at' && $currentDir === 'asc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'created_at' && $currentDir === 'desc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap w-[150px]">
                                <a href="{{ $sortUrl('status') }}" class="inline-flex items-center justify-center gap-1.5 hover:text-[#0d5c9f] transition-colors group">
                                    <span>Status</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'asc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'desc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap w-[112px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @foreach($permohonanList as $item)
                            @php
                                $menungguLurah = $item->status === 'Menunggu Persetujuan Lurah';
                            @endphp
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-400 whitespace-nowrap">
                                    {{ $permohonanList->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('lurah.permohonan.show', $item->nomor_tiket) }}"
                                       class="font-mono font-bold text-slate-900 hover:text-[#0d5c9f] transition-colors">
                                        {{ $item->nomor_tiket }}
                                    </a>
                                </td>

                                <td class="py-3.5 px-4 min-w-[165px]">
                                    <p class="font-semibold text-slate-900">{{ $item->pemohon->name ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-500 font-mono mt-0.5">
                                        RT {{ $item->pemohon->rt ?? '-' }}/RW {{ $item->pemohon->rw ?? '-' }}
                                    </p>
                                </td>

                                <td class="py-3.5 px-4 min-w-[190px]">
                                    <p class="font-semibold text-slate-800">{{ $item->jenisLayanan->nama_layanan ?? '-' }}</p>
                                    <p class="text-[11px] mt-0.5 {{ ($item->jenisLayanan->perlu_persetujuan_lurah ?? false) ? 'text-[#0d5c9f] font-semibold' : 'text-slate-400' }}">
                                        {{ ($item->jenisLayanan->perlu_persetujuan_lurah ?? false) ? 'Otorisasi Lurah' : 'Verifikasi Loket Petugas' }}
                                    </p>
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                    <p class="font-medium text-slate-700">{{ $item->created_at->translatedFormat('d M Y') }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $item->created_at->format('H:i') }} WIB</p>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center min-w-[92px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $item->dibatalkanPemohon() ? 'bg-slate-500 text-white' : $badgeStatusSolid($item->status) }}">
                                        {{ $item->label_status }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('lurah.permohonan.show', $item->nomor_tiket) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $menungguLurah ? 'bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white' : 'border border-slate-200 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700' }}">
                                        {{ $menungguLurah ? 'Periksa' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$permohonanList" label="permohonan" />
        @else
            <div class="py-12 px-5 text-center rounded-xl border border-dashed border-slate-200 bg-slate-50/50 space-y-2.5">
                <p class="text-sm font-bold text-slate-700">Tidak ada permohonan ditemukan</p>
                <p class="text-xs text-slate-500">Belum ada berkas permohonan surat yang sesuai dengan filter saat ini.</p>
                @if($hasActiveFilter)
                    <div class="pt-1">
                        <a href="{{ route('lurah.permohonan.index') }}"
                           class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold text-xs transition-colors">
                            Reset Filter
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>

</div>
@endsection
