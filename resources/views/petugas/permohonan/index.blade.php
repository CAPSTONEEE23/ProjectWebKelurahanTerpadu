@extends('layouts.petugas', ['title' => 'Verifikasi Permohonan'])

@section('content')
@php
    $currentSort = $sort ?? 'created_at';
    $currentDir = $dir ?? 'asc';

    $sortUrl = function (string $col) use ($currentSort, $currentDir, $status, $layananId, $search): string {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('petugas.permohonan.index', array_filter([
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

    $hasActiveFilter = $status !== 'aktif' || !empty($layananId) || !empty($search);
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Verifikasi Permohonan</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Verifikasi Permohonan Surat</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Periksa kelengkapan berkas persyaratan, validasi dokumen, dan perbarui tahapan pengajuan surat warga.
            </p>
        </div>

        <p class="text-xs font-medium text-slate-500 shrink-0">
            Menampilkan <strong class="text-[#0a2647]">{{ $permohonanList->total() }}</strong> permohonan
        </p>
    </div>

    {{-- Wadah Kartu Putih Ber-Padding dengan Tabel Terbingkai --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Toolbar Filter & Pencarian --}}
        <form method="GET" action="{{ route('petugas.permohonan.index') }}"
              class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <input type="hidden" name="dir" value="{{ $currentDir }}">

            {{-- Kiri: Dropdown Filter Status & Jenis Surat --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <select id="filter-status" name="status" onchange="this.form.submit()" aria-label="Filter status permohonan"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer">
                        <option value="aktif" @selected($status === 'aktif')>Antrean Aktif</option>
                        <option value="Diajukan" @selected($status === 'Diajukan')>Menunggu Verifikasi</option>
                        <option value="Perlu Perbaikan" @selected($status === 'Perlu Perbaikan')>Perlu Perbaikan</option>
                        <option value="Diverifikasi" @selected($status === 'Diverifikasi')>Diverifikasi</option>
                        <option value="Menunggu Persetujuan Lurah" @selected($status === 'Menunggu Persetujuan Lurah')>Menunggu Persetujuan Lurah</option>
                        <option value="Disetujui" @selected($status === 'Disetujui')>Disetujui</option>
                        <option value="Diproses" @selected($status === 'Diproses')>Diproses</option>
                        <option value="Selesai" @selected($status === 'Selesai')>Selesai</option>
                        <option value="Ditolak" @selected($status === 'Ditolak')>Ditolak</option>
                        <option value="semua" @selected($status === 'semua')>Semua Status</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                <div class="relative">
                    <select id="filter-layanan" name="layanan" onchange="this.form.submit()" aria-label="Filter jenis surat"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer max-w-[230px]">
                        <option value="">Semua Jenis Surat</option>
                        @foreach($layananList as $lay)
                            <option value="{{ $lay->id }}" @selected((string) $layananId === (string) $lay->id)>
                                {{ $lay->nama_layanan }}
                            </option>
                        @endforeach
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                @if($hasActiveFilter)
                    <a href="{{ route('petugas.permohonan.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            {{-- Kanan: Pencarian --}}
            <div class="flex items-center gap-2 w-full xl:w-auto">
                <div class="relative flex-1 xl:w-72">
                    <input type="text" id="search-permohonan" name="q" value="{{ $search }}"
                           placeholder="Cari nomor tiket, nama pemohon, NIK..."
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
        @if($permohonanList->count() > 0)
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-700 border-b border-slate-200">
                            <th class="py-3.5 px-4 font-bold text-center w-12">#</th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('nomor_tiket') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Nomor Tiket</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'nomor_tiket' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'nomor_tiket' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('pemohon') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Pemohon</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'pemohon' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'pemohon' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('jenis_layanan') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Jenis Surat</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'jenis_layanan' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'jenis_layanan' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('created_at') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Tanggal Masuk</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'created_at' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'created_at' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap">Berkas</th>

                            <th class="py-3.5 px-4 font-bold text-center w-[150px]">
                                <a href="{{ $sortUrl('status') }}" class="inline-flex items-center justify-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Status</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap w-[100px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @foreach($permohonanList as $item)
                            @php
                                $dokumenTotal = $item->dokumen->count();
                                $dokumenValid = $item->dokumen->where('status_validasi', 'Valid')->count();
                                $dokumenInvalid = $item->dokumen->where('status_validasi', 'Tidak Valid')->count();
                            @endphp
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-400 whitespace-nowrap">
                                    {{ $permohonanList->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('petugas.permohonan.show', $item->nomor_tiket) }}"
                                       class="font-mono font-bold text-[#0a2647] hover:text-[#b58942] transition-colors">
                                        {{ $item->nomor_tiket }}
                                    </a>
                                    @if($item->created_at->diffInDays(now()) >= 2 && in_array($item->status, ['Diajukan', 'Perlu Perbaikan']))
                                        <span class="block text-[10px] font-bold text-amber-700 mt-0.5">
                                            Menunggu {{ $item->created_at->diffForHumans(null, true) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 min-w-[170px]">
                                    <p class="font-semibold text-slate-800">{{ $item->pemohon->name ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-500 font-mono mt-0.5">
                                        RT {{ $item->pemohon->rt ?? '-' }}/RW {{ $item->pemohon->rw ?? '-' }} &middot; {{ $item->pemohon->masked_nik ?? ($item->pemohon->nik ?? '-') }}
                                    </p>
                                </td>

                                <td class="py-3.5 px-4 min-w-[190px]">
                                    <p class="font-semibold text-slate-800">{{ $item->jenisLayanan->nama_layanan ?? '-' }}</p>
                                    @if($item->catatan_pemohon)
                                        <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5" title="{{ $item->catatan_pemohon }}">
                                            {{ $item->catatan_pemohon }}
                                        </p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                    <p class="font-medium text-slate-700">{{ $item->created_at->translatedFormat('d M Y') }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $item->created_at->format('H:i') }} WIB</p>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex flex-col items-center gap-1">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ ($dokumenTotal > 0 && $dokumenValid === $dokumenTotal) ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700' }}">
                                            {{ $dokumenValid }}/{{ $dokumenTotal }} Valid
                                        </span>
                                        @if($dokumenInvalid > 0)
                                            <span class="text-[10px] font-bold text-rose-600">
                                                {{ $dokumenInvalid }} Perlu Revisi
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center min-w-[92px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($item->status) }}">
                                        {{ $item->status }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('petugas.permohonan.show', $item->nomor_tiket) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-xs transition-colors">
                                        Periksa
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
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    Belum ada berkas permohonan yang sesuai dengan filter status, jenis surat, atau kata kunci pencarian.
                </p>
                @if($hasActiveFilter)
                    <div class="pt-1">
                        <a href="{{ route('petugas.permohonan.index') }}"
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
