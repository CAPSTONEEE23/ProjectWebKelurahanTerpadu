@extends('layouts.petugas', ['title' => 'Dashboard'])

@section('content')
@php
    $user = auth()->user();
    $namaDepan = \Illuminate\Support\Str::of($user->name)->explode(' ')->first();

    // Gaya badge status solid tegas konsisten di seluruh portal
    $badgeStatusSolid = function (string $status): string {
        return match ($status) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Perlu Perbaikan' => 'bg-orange-600 text-white',
            'Diverifikasi', 'Diproses', 'Ditindaklanjuti', 'Diteruskan ke Instansi Terkait', 'Sedang Dipinjam' => 'bg-blue-600 text-white',
            'Menunggu Persetujuan Lurah' => 'bg-indigo-600 text-white',
            'Disetujui', 'Selesai', 'Dikembalikan' => 'bg-emerald-600 text-white',
            'Ditolak', 'Dibatalkan' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };

    $kpiList = [
        [
            'label' => 'Menunggu Verifikasi',
            'nilai' => $perluDiperiksa,
            'sub'   => "Dari {$totalPermohonan} total permohonan",
            'url'   => route('petugas.permohonan.index', ['status' => 'Diajukan']),
            'dot'   => 'bg-amber-500',
            'aksen' => 'bg-amber-100',
            'warna' => 'text-[#0a2647]',
        ],
        [
            'label' => 'Sedang Diproses',
            'nilai' => $sedangDiproses,
            'sub'   => "{$permohonanSelesai} surat telah selesai terbit",
            'url'   => route('petugas.permohonan.index', ['status' => 'aktif']),
            'dot'   => 'bg-blue-600',
            'aksen' => 'bg-sky-100',
            'warna' => 'text-[#0a2647]',
        ],
        [
            'label' => 'Pengaduan Perlu Tindakan',
            'nilai' => $pengaduanBaru,
            'sub'   => "Dari {$totalPengaduan} total laporan warga",
            'url'   => route('petugas.pengaduan.index'),
            'dot'   => 'bg-rose-600',
            'aksen' => 'bg-rose-100',
            'warna' => 'text-[#0a2647]',
        ],
        [
            'label' => 'Peminjaman Aktif',
            'nilai' => $peminjamanAktif,
            'sub'   => "Dari {$totalPeminjaman} total peminjaman",
            'url'   => route('petugas.peminjaman.index'),
            'dot'   => 'bg-emerald-600',
            'aksen' => 'bg-emerald-100',
            'warna' => 'text-emerald-700',
        ],
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    {{-- Alert Notifikasi Sistem --}}
    @include('components.alert')

    {{-- ========== 1. BANNER SAMBUTAN PUTIH 2-BAND ========== --}}
    <section class="overflow-hidden rounded-2xl bg-white border border-slate-200/80 shadow-xs">
        <div class="relative overflow-hidden px-5 sm:px-6 py-6 md:py-7 flex items-center">
            {{-- Aksen Geometris Navy-Gold Halus Kanan --}}
            <svg class="pointer-events-none select-none hidden md:block absolute right-0 top-0 h-full w-auto text-[#0a2647]"
                 viewBox="0 0 380 180" fill="none" aria-hidden="true">
                <circle cx="320" cy="90" r="110" fill="#0a2647" fill-opacity="0.035"/>
                <circle cx="320" cy="90" r="76" stroke="#b58942" stroke-opacity="0.24" stroke-width="1.5" stroke-dasharray="4 4"/>
                <circle cx="320" cy="90" r="44" fill="#0a2647" fill-opacity="0.05"/>
                <rect x="298" y="68" width="44" height="44" rx="12" fill="#0a2647" fill-opacity="0.08"/>
                <path d="M312 90l5.5 5.5L329 84" stroke="#b58942" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="215" cy="40" r="5" fill="#e2b86b" fill-opacity="0.55"/>
                <circle cx="196" cy="142" r="3.5" fill="#0a2647" fill-opacity="0.16"/>
                <path d="M236 132h42M248 144h30" stroke="#0a2647" stroke-opacity="0.12" stroke-width="2" stroke-linecap="round"/>
            </svg>

            <div class="relative z-10 space-y-1.5 max-w-xl">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#b58942]">
                    Meja Kerja Operasional &middot; Kelurahan Poris Jaya
                </p>
                <h1 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold text-[#0a2647] tracking-tight">
                    Selamat Bertugas, {{ $namaDepan }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Kelola verifikasi permohonan surat, tindak lanjut pengaduan masyarakat, dan peminjaman fasilitas kelurahan secara cepat dan terukur.
                </p>
            </div>
        </div>

        <div class="border-t border-slate-100 bg-slate-50/80 px-5 sm:px-6 py-3 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-2.5 py-1 rounded-md bg-[#0a2647] text-[#e2b86b] text-[10px] font-extrabold uppercase tracking-wider">Hari ini</span>
                <span class="text-xs sm:text-sm font-bold text-slate-800">{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="hidden sm:inline text-slate-300">|</span>
                <span class="text-xs font-medium text-slate-500">Loket Pelayanan Terpadu</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('petugas.permohonan.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors">
                    <svg class="w-3.5 h-3.5 text-[#e2b86b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Verifikasi Surat
                </a>
                <a href="{{ route('petugas.pengaduan.gis') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Peta GIS Pengaduan
                </a>
                <a href="{{ route('petugas.peminjaman.inventaris') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Kelola Inventaris
                </a>
            </div>
        </div>
    </section>

    {{-- ========== 2. EMPAT KARTU KPI OPERASIONAL ========== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($kpiList as $kpi)
            <a href="{{ $kpi['url'] }}"
               class="group relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all">
                <span class="pointer-events-none absolute -bottom-8 -right-8 w-24 h-24 rounded-full {{ $kpi['aksen'] }} opacity-70 group-hover:scale-110 transition-transform"></span>
                <div class="relative space-y-2.5">
                    <p class="text-xs font-semibold text-slate-500">{{ $kpi['label'] }}</p>
                    <p class="text-3xl font-extrabold {{ $kpi['warna'] }}">{{ $kpi['nilai'] }}</p>
                    <p class="flex items-center gap-1.5 text-[11px] text-slate-500">
                        <span class="w-1.5 h-1.5 rounded-full {{ $kpi['dot'] }} shrink-0"></span>
                        <span class="truncate">{{ $kpi['sub'] }}</span>
                    </p>
                </div>
            </a>
        @endforeach
    </div>

    {{-- ========== 3. ANTREAN KERJA PRIORITAS 3-TAB (8) & AGENDA KEGIATAN TERDEKAT (4) ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

        {{-- Kolom Kiri (8): 1 Kartu Antrean Kerja Prioritas (3 Tab) --}}
        <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col gap-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Meja Kerja Harian</p>
                    <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Antrean Kerja Prioritas</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih jenis layanan di bawah untuk langsung memeriksa antrean terbaru yang perlu ditindaklanjuti.</p>
                </div>
                <a id="antrean-lihat-semua"
                   href="{{ route('petugas.permohonan.index') }}"
                   class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0 mt-1">
                    Lihat Semua
                </a>
            </div>

            {{-- Tab Switcher 3 Layanan --}}
            <div class="flex flex-wrap gap-2" id="tab-antrean-petugas">
                <button type="button"
                        data-tab="permohonan"
                        data-url="{{ route('petugas.permohonan.index') }}"
                        class="antrean-tab px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors cursor-pointer bg-[#0a2647] text-white border-[#0a2647]">
                    Permohonan Surat ({{ $totalAntreanPermohonan }})
                </button>
                <button type="button"
                        data-tab="pengaduan"
                        data-url="{{ route('petugas.pengaduan.index') }}"
                        class="antrean-tab px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors cursor-pointer bg-white text-slate-600 border-slate-200 hover:bg-slate-50">
                    Pengaduan Warga ({{ $totalAntreanPengaduan }})
                </button>
                <button type="button"
                        data-tab="peminjaman"
                        data-url="{{ route('petugas.peminjaman.index') }}"
                        class="antrean-tab px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors cursor-pointer bg-white text-slate-600 border-slate-200 hover:bg-slate-50">
                    Peminjaman Fasilitas ({{ $totalAntreanPeminjaman }})
                </button>
            </div>

            {{-- TAB 1: PERMOHONAN SURAT --}}
            <div data-tab-panel="permohonan" class="overflow-x-auto rounded-xl border border-slate-200/90 flex-1">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Nomor Tiket</th>
                            <th class="py-3 px-4 font-bold">Jenis Surat &amp; Pemohon</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap w-[124px]">Status</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap w-[96px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($antreanPermohonan as $p)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('petugas.permohonan.show', $p->nomor_tiket) }}"
                                       class="font-mono font-bold text-[#0a2647] hover:text-[#b58942] transition-colors">
                                        {{ $p->nomor_tiket }}
                                    </a>
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</p>
                                </td>
                                <td class="py-3.5 px-4 min-w-[200px]">
                                    <p class="font-semibold text-slate-800">{{ $p->jenisLayanan->nama_layanan ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $p->pemohon->name ?? '-' }} &middot; RT {{ $p->pemohon->rt ?? '-' }}/RW {{ $p->pemohon->rw ?? '-' }}
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center min-w-[88px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($p->status) }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('petugas.permohonan.show', $p->nomor_tiket) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-xs transition-colors">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 px-4 text-center text-xs text-slate-500 bg-white">
                                    Tidak ada antrean permohonan surat yang menunggu verifikasi saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- TAB 2: PENGADUAN MASYARAKAT --}}
            <div data-tab-panel="pengaduan" class="hidden overflow-x-auto rounded-xl border border-slate-200/90 flex-1">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Nomor Aduan</th>
                            <th class="py-3 px-4 font-bold">Laporan &amp; Lokasi</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap w-[124px]">Status</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap w-[96px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($antreanPengaduan as $aduan)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('petugas.pengaduan.show', $aduan->nomor_pengaduan) }}"
                                       class="font-mono font-bold text-[#0a2647] hover:text-[#b58942] transition-colors">
                                        {{ $aduan->nomor_pengaduan }}
                                    </a>
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $aduan->created_at->translatedFormat('d M Y, H:i') }}</p>
                                </td>
                                <td class="py-3.5 px-4 min-w-[200px]">
                                    <div class="flex items-center gap-1.5">
                                        <p class="font-semibold text-slate-800 line-clamp-1">{{ $aduan->judul_pengaduan }}</p>
                                        @if($aduan->is_anonim)
                                            <span class="px-1.5 py-0.5 rounded bg-slate-700 text-white text-[9px] font-bold shrink-0">Anonim</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">
                                        {{ $aduan->kategori }} &middot; {{ $aduan->lokasi_kejadian }}
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center min-w-[88px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($aduan->status) }}">
                                        {{ $aduan->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('petugas.pengaduan.show', $aduan->nomor_pengaduan) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-xs transition-colors">
                                        Tangani
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 px-4 text-center text-xs text-slate-500 bg-white">
                                    Tidak ada antrean pengaduan masyarakat yang perlu ditindaklanjuti saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- TAB 3: PEMINJAMAN FASILITAS --}}
            <div data-tab-panel="peminjaman" class="hidden overflow-x-auto rounded-xl border border-slate-200/90 flex-1">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Nomor Pinjam</th>
                            <th class="py-3 px-4 font-bold">Fasilitas, Peminjam &amp; Jadwal</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap w-[124px]">Status</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap w-[96px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($antreanPeminjaman as $pinjam)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('petugas.peminjaman.show', $pinjam->nomor_peminjaman) }}"
                                       class="font-mono font-bold text-[#0a2647] hover:text-[#b58942] transition-colors">
                                        {{ $pinjam->nomor_peminjaman }}
                                    </a>
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        {{ $pinjam->tanggal_mulai->translatedFormat('d M') }} &ndash; {{ $pinjam->tanggal_selesai_rencana->translatedFormat('d M Y') }}
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 min-w-[200px]">
                                    <p class="font-semibold text-slate-800">
                                        {{ $pinjam->barang->nama_barang ?? '-' }}
                                        <span class="font-normal text-slate-500">({{ $pinjam->jumlah_pinjam }} Unit)</span>
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">
                                        {{ $pinjam->peminjam->name ?? 'Warga' }} &middot; {{ $pinjam->tujuan_peminjaman }}
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center min-w-[88px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($pinjam->status) }}">
                                        {{ $pinjam->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('petugas.peminjaman.show', $pinjam->nomor_peminjaman) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-xs transition-colors">
                                        Verifikasi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 px-4 text-center text-xs text-slate-500 bg-white">
                                    Tidak ada antrean peminjaman fasilitas kelurahan saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Kolom Kanan (4): Agenda Kegiatan Masyarakat Terdekat --}}
        <section class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-2">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Agenda Kelurahan</p>
                    <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Kegiatan Masyarakat</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Jadwal kegiatan warga yang perlu dipantau loket.</p>
                </div>
                <a href="{{ route('petugas.kegiatan.index') }}"
                   class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0 mt-1">
                    Kelola
                </a>
            </div>

            @if($kegiatanTerdekat->isNotEmpty())
                <div class="p-4 sm:p-5 space-y-3 flex-1">
                    @foreach($kegiatanTerdekat as $kegiatan)
                        @php
                            $mendatang = $kegiatan->tanggal_kegiatan && $kegiatan->tanggal_kegiatan->gte(now()->startOfDay());
                        @endphp
                        <a href="{{ route('petugas.kegiatan.edit', $kegiatan->id) }}"
                           class="group flex items-start gap-3 p-3 rounded-xl border border-slate-200/80 hover:border-[#0a2647]/30 hover:bg-slate-50/80 transition-colors">
                            <div class="w-12 h-12 rounded-xl flex flex-col items-center justify-center shrink-0 {{ $mendatang ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600' }}">
                                <span class="text-sm font-extrabold leading-none">{{ $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('d') : '--' }}</span>
                                <span class="text-[9px] font-bold uppercase tracking-wider mt-0.5 {{ $mendatang ? 'text-[#e2b86b]' : 'text-slate-500' }}">
                                    {{ $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->translatedFormat('M') : '-' }}
                                </span>
                            </div>

                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold {{ $mendatang ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white' }}">
                                        {{ $mendatang ? 'Akan Datang' : 'Telah Selesai' }}
                                    </span>
                                    @if($kegiatan->kategori)
                                        <span class="text-[10px] font-semibold text-slate-500 truncate">{{ $kegiatan->kategori }}</span>
                                    @endif
                                </div>
                                <p class="text-xs font-bold text-slate-800 group-hover:text-[#0a2647] line-clamp-2 leading-snug">
                                    {{ $kegiatan->nama_kegiatan }}
                                </p>
                                <div class="flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-[11px] text-slate-500">
                                    @if($kegiatan->waktu_mulai)
                                        <span>{{ substr($kegiatan->waktu_mulai, 0, 5) }} WIB</span>
                                    @endif
                                    @if($kegiatan->lokasi)
                                        <span class="truncate">{{ $kegiatan->lokasi }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/70">
                    <a href="{{ route('petugas.kegiatan.create') }}"
                       class="w-full inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-xs transition-colors">
                        Tambah Agenda Kegiatan
                    </a>
                </div>
            @else
                <div class="m-5 py-10 px-5 text-center space-y-3 rounded-xl border border-dashed border-slate-200 bg-slate-50/50 flex-1 flex flex-col justify-center items-center">
                    <p class="text-xs font-semibold text-slate-700">Belum ada agenda kegiatan</p>
                    <p class="text-[11px] text-slate-500">Tambahkan jadwal kegiatan warga agar tampil di dashboard dan portal warga.</p>
                    <a href="{{ route('petugas.kegiatan.create') }}"
                       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                        Tambah Agenda Kegiatan
                    </a>
                </div>
            @endif
        </section>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('#tab-antrean-petugas .antrean-tab');
        const panels = document.querySelectorAll('[data-tab-panel]');
        const lihatSemuaLink = document.getElementById('antrean-lihat-semua');
        const kelasAktif = ['bg-[#0a2647]', 'text-white', 'border-[#0a2647]'];
        const kelasPasif = ['bg-white', 'text-slate-600', 'border-slate-200', 'hover:bg-slate-50'];

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                const target = tab.dataset.tab;

                tabs.forEach(function (t) {
                    t.classList.remove(...kelasAktif, ...kelasPasif);
                    t.classList.add(...(t === tab ? kelasAktif : kelasPasif));
                });

                panels.forEach(function (panel) {
                    panel.classList.toggle('hidden', panel.dataset.tabPanel !== target);
                });

                if (lihatSemuaLink && tab.dataset.url) {
                    lihatSemuaLink.setAttribute('href', tab.dataset.url);
                }
            });
        });
    });
</script>
@endsection
