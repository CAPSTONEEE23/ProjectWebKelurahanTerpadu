@extends('layouts.petugas', ['title' => 'Tindak Lanjut Pengaduan'])

@section('content')
@php
    $currentSort = $sort ?? 'created_at';
    $currentDir = $dir ?? 'asc';

    $sortUrl = function (string $col) use ($currentSort, $currentDir, $status, $kategori, $search): string {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('petugas.pengaduan.index', array_filter([
            'status'   => $status,
            'kategori' => $kategori,
            'q'        => $search,
            'sort'     => $col,
            'dir'      => $nextDir,
        ], fn ($v) => $v !== null && $v !== ''));
    };

    $badgeStatusSolid = function (string $st): string {
        return match ($st) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Diverifikasi' => 'bg-blue-600 text-white',
            'Ditindaklanjuti' => 'bg-indigo-600 text-white',
            'Diteruskan ke Instansi Terkait' => 'bg-orange-600 text-white',
            'Selesai' => 'bg-emerald-600 text-white',
            'Ditolak' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };

    $hasActiveFilter = $status !== 'aktif' || !empty($kategori) || !empty($search);
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Tindak Lanjut Pengaduan</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Tindak Lanjut Pengaduan Masyarakat</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Verifikasi laporan lingkungan dan fasilitas umum warga serta catat perkembangan penanganan di lapangan.
            </p>
        </div>

        <a href="{{ route('petugas.pengaduan.gis') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            <svg class="w-4 h-4 text-[#0a2647]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Lihat Peta GIS</span>
        </a>
    </div>

    {{-- Wadah Kartu Putih Ber-Padding dengan Tabel Terbingkai --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Toolbar Filter & Pencarian --}}
        <form method="GET" action="{{ route('petugas.pengaduan.index') }}"
              class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <input type="hidden" name="dir" value="{{ $currentDir }}">

            {{-- Kiri: Dropdown Status & Kategori --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <select id="filter-status" name="status" onchange="this.form.submit()" aria-label="Filter status pengaduan"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer">
                        <option value="aktif" @selected($status === 'aktif')>Perlu Ditangani</option>
                        <option value="Diajukan" @selected($status === 'Diajukan')>Baru Masuk</option>
                        <option value="Diverifikasi" @selected($status === 'Diverifikasi')>Diverifikasi</option>
                        <option value="Ditindaklanjuti" @selected($status === 'Ditindaklanjuti')>Ditindaklanjuti</option>
                        <option value="Diteruskan ke Instansi Terkait" @selected($status === 'Diteruskan ke Instansi Terkait')>Diteruskan ke Instansi</option>
                        <option value="Selesai" @selected($status === 'Selesai')>Selesai</option>
                        <option value="Ditolak" @selected($status === 'Ditolak')>Ditolak</option>
                        <option value="semua" @selected($status === 'semua')>Semua Status</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                <div class="relative">
                    <select id="filter-kategori" name="kategori" onchange="this.form.submit()" aria-label="Filter kategori pengaduan"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer max-w-[220px]">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                @if($hasActiveFilter)
                    <a href="{{ route('petugas.pengaduan.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            {{-- Kanan: Pencarian --}}
            <div class="flex items-center gap-2 w-full xl:w-auto">
                <div class="relative flex-1 xl:w-72">
                    <input type="text" id="search-pengaduan" name="q" value="{{ $search }}"
                           placeholder="Cari nomor aduan, judul, lokasi..."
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
        @if($pengaduanList->count() > 0)
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-700 border-b border-slate-200">
                            <th class="py-3.5 px-4 font-bold text-center w-12">#</th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('nomor_pengaduan') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Nomor Aduan</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'nomor_pengaduan' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'nomor_pengaduan' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('judul_pengaduan') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Judul &amp; Kategori</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'judul_pengaduan' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'judul_pengaduan' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">Pelapor</th>
                            <th class="py-3.5 px-4 font-bold">Lokasi</th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('created_at') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Tanggal Masuk</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'created_at' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'created_at' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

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
                        @foreach($pengaduanList as $aduan)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-400 whitespace-nowrap">
                                    {{ $pengaduanList->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('petugas.pengaduan.show', $aduan->nomor_pengaduan) }}"
                                       class="font-mono font-bold text-[#0a2647] hover:text-[#b58942] transition-colors">
                                        {{ $aduan->nomor_pengaduan }}
                                    </a>
                                    @if($aduan->foto_lampiran)
                                        <span class="block text-[10px] font-medium text-slate-500 mt-0.5">Dengan lampiran foto</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 min-w-[200px]">
                                    <p class="font-semibold text-slate-800 line-clamp-1" title="{{ $aduan->judul_pengaduan }}">{{ $aduan->judul_pengaduan }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $aduan->kategori }}</p>
                                </td>

                                <td class="py-3.5 px-4 min-w-[140px]">
                                    @if($aduan->is_anonim)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-700 text-white text-[10px] font-bold">Anonim</span>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $aduan->pelapor->name ?? 'Warga' }}</p>
                                    @else
                                        <p class="font-semibold text-slate-800">{{ $aduan->pelapor->name ?? '-' }}</p>
                                        <p class="text-[11px] text-slate-500 font-mono mt-0.5">RT {{ $aduan->pelapor->rt ?? '-' }}/RW {{ $aduan->pelapor->rw ?? '-' }}</p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 max-w-[190px]">
                                    <span class="line-clamp-2" title="{{ $aduan->lokasi_kejadian }}">{{ $aduan->lokasi_kejadian }}</span>
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                    <p class="font-medium text-slate-700">{{ $aduan->created_at->translatedFormat('d M Y') }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $aduan->created_at->format('H:i') }} WIB</p>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center min-w-[92px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($aduan->status) }}">
                                        {{ $aduan->status }}
                                    </span>
                                    @if($aduan->tindakLanjut->count() > 0)
                                        <span class="block text-[10px] text-slate-400 mt-1">{{ $aduan->tindakLanjut->count() }} catatan</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('petugas.pengaduan.show', $aduan->nomor_pengaduan) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-xs transition-colors">
                                        Tangani
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$pengaduanList" label="pengaduan" />
        @else
            <div class="py-12 px-5 text-center rounded-xl border border-dashed border-slate-200 bg-slate-50/50 space-y-2.5">
                <p class="text-sm font-bold text-slate-700">Tidak ada pengaduan ditemukan</p>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    Belum ada laporan pengaduan warga yang sesuai dengan filter status, kategori, atau kata kunci pencarian.
                </p>
                @if($hasActiveFilter)
                    <div class="pt-1">
                        <a href="{{ route('petugas.pengaduan.index') }}"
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
