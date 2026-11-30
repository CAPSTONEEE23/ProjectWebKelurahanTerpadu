@extends('layouts.admin', ['title' => 'Dashboard'])

@section('content')
@php
    $user = auth()->user();

    $kpiList = [
        [
            'label' => 'Akun Terdaftar',
            'nilai' => $totalPengguna,
            'sub'   => "{$penggunaAktif} aktif · {$totalWarga} warga · {$totalPetugas} petugas",
            'url'   => route('admin.users.index'),
            'dot'   => 'bg-[#0a2647]',
            'aksen' => 'bg-slate-200/80',
            'warna' => 'text-[#0a2647]',
        ],
        [
            'label' => 'Pelayanan Surat',
            'nilai' => $totalPermohonan,
            'sub'   => "{$permohonanMenunggu} menunggu · {$permohonanSelesai} selesai",
            'url'   => route('admin.laporan.permohonan'),
            'dot'   => 'bg-emerald-600',
            'aksen' => 'bg-emerald-100',
            'warna' => 'text-emerald-700',
        ],
        [
            'label' => 'Pengaduan Warga',
            'nilai' => $totalPengaduan,
            'sub'   => "{$pengaduanMasuk} masuk · {$pengaduanSelesai} selesai",
            'url'   => route('admin.laporan.pengaduan'),
            'dot'   => 'bg-amber-500',
            'aksen' => 'bg-amber-100',
            'warna' => 'text-[#0a2647]',
        ],
        [
            'label' => 'Peminjaman Aset',
            'nilai' => $totalPeminjaman,
            'sub'   => "{$peminjamanAktif} jadwal aktif · {$totalInventaris} item master",
            'url'   => route('admin.laporan.peminjaman'),
            'dot'   => 'bg-blue-600',
            'aksen' => 'bg-sky-100',
            'warna' => 'text-[#0a2647]',
        ],
    ];

    $maksNilai = collect($trenBulanan)->flatMap(fn ($b) => [$b['permohonan'], $b['pengaduan'], $b['peminjaman']])->max() ?? 0;
    $skalaMaks = max(4, (int) (ceil($maksNilai / 4) * 4));
    $ticksY = [$skalaMaks, (int) ($skalaMaks * 0.75), (int) ($skalaMaks * 0.5), (int) ($skalaMaks * 0.25), 0];

    $total6BulanPermohonan = collect($trenBulanan)->sum('permohonan');
    $total6BulanPengaduan  = collect($trenBulanan)->sum('pengaduan');
    $total6BulanPeminjaman = collect($trenBulanan)->sum('peminjaman');

    $maksPeran = max(1, (int) collect($komposisiPeran)->max('jumlah'));

    $badgeSurat = fn ($status) => match ($status) {
        'Diajukan'        => 'bg-amber-500 text-white',
        'Perlu Perbaikan' => 'bg-orange-600 text-white',
        'Diverifikasi'    => 'bg-blue-600 text-white',
        'Diproses'        => 'bg-indigo-600 text-white',
        'Selesai'         => 'bg-emerald-600 text-white',
        'Ditolak'         => 'bg-rose-600 text-white',
        default           => 'bg-slate-600 text-white',
    };

    $badgePengaduan = fn ($status) => match ($status) {
        'Diajukan'        => 'bg-amber-500 text-white',
        'Diverifikasi'    => 'bg-blue-600 text-white',
        'Sedang Diproses' => 'bg-indigo-600 text-white',
        'Diproses'        => 'bg-indigo-600 text-white',
        'Selesai'         => 'bg-emerald-600 text-white',
        'Ditolak'         => 'bg-rose-600 text-white',
        default           => 'bg-slate-600 text-white',
    };

    $masterShortcuts = [
        [
            'label' => 'Layanan Aktif',
            'nilai' => $totalJenisLayanan,
            'url'   => route('admin.layanan.index'),
        ],
        [
            'label' => 'Item Inventaris',
            'nilai' => $totalInventaris,
            'url'   => route('admin.laporan.peminjaman'),
        ],
        [
            'label' => 'Berita & Info',
            'nilai' => $totalBerita,
            'url'   => route('admin.berita.index'),
        ],
        [
            'label' => 'Pengaturan',
            'nilai' => 'Kelurahan',
            'url'   => route('admin.pengaturan.index'),
        ],
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- ========== 1. BANNER SAMBUTAN PUTIH 2-BAND ========== --}}
    <section class="overflow-hidden rounded-2xl bg-white border border-slate-200/80 shadow-xs">
        <div class="relative overflow-hidden px-5 sm:px-6 py-6 md:py-7 flex items-center">
            <svg class="pointer-events-none select-none hidden md:block absolute right-0 top-0 h-full w-auto text-[#0a2647]"
                 viewBox="0 0 380 180" fill="none" aria-hidden="true">
                <circle cx="320" cy="90" r="110" fill="#0a2647" fill-opacity="0.035"/>
                <circle cx="320" cy="90" r="76" stroke="#b58942" stroke-opacity="0.24" stroke-width="1.5" stroke-dasharray="4 4"/>
                <circle cx="320" cy="90" r="44" fill="#0a2647" fill-opacity="0.05"/>
                <rect x="298" y="68" width="44" height="44" rx="12" fill="#0a2647" fill-opacity="0.08"/>
                <path d="M311 96v-6m6 6v-12m6 12v-9" stroke="#b58942" stroke-width="2.6" stroke-linecap="round"/>
                <circle cx="215" cy="40" r="5" fill="#e2b86b" fill-opacity="0.55"/>
                <circle cx="196" cy="142" r="3.5" fill="#0a2647" fill-opacity="0.16"/>
            </svg>

            <div class="relative z-10 space-y-1.5 max-w-2xl">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#b58942]">
                    Pusat Kendali Sistem &middot; Kelurahan Poris Jaya
                </p>
                <h1 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold text-[#0a2647] tracking-tight">
                    Selamat Datang, {{ $user->name }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Pantau statistik layanan lintas modul, komposisi akun pengguna, konfigurasi master data, serta jejak audit aktivitas sistem secara terpadu.
                </p>
            </div>
        </div>

        <div class="border-t border-slate-100 bg-slate-50/80 px-5 sm:px-6 py-3 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-2.5 py-1 rounded-md bg-[#0a2647] text-[#e2b86b] text-[10px] font-extrabold uppercase tracking-wider">Hari ini</span>
                <span class="text-xs sm:text-sm font-bold text-slate-800">{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="hidden sm:inline text-slate-300">|</span>
                <span class="text-xs font-medium text-slate-500">Administrator Utama</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors">
                    Tambah Pengguna
                </a>
                <a href="{{ route('admin.laporan.index') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Laporan Rekapitulasi
                </a>
            </div>
        </div>
    </section>

    {{-- ========== 2. EMPAT KARTU KPI LINTAS MODUL ========== --}}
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

    {{-- ========== 3. ANALITIK SISTEM & DISTRIBUSI DATA (GRID 7 + 5) ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

        {{-- Kolom Kiri (7): Grafik Tren Aktivitas Layanan 6 Bulan Terakhir --}}
        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Statistik Lintas Modul</p>
                    <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Tren Aktivitas Layanan 6 Bulan Terakhir</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Perbandingan volume bulanan permohonan surat, pengaduan masyarakat, dan peminjaman aset.</p>
                </div>
                <a href="{{ route('admin.laporan.index') }}"
                   class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0 mt-0.5">
                    Buka Laporan
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-4 text-[11px] font-semibold text-slate-600">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-xs bg-[#0a2647]"></span>
                    Permohonan Surat ({{ $total6BulanPermohonan }})
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-xs bg-[#b58942]"></span>
                    Pengaduan Warga ({{ $total6BulanPengaduan }})
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-xs bg-emerald-600"></span>
                    Peminjaman Aset ({{ $total6BulanPeminjaman }})
                </span>
            </div>

            <div class="relative pt-2" id="chart-admin-wrapper">
                <div id="chart-tooltip"
                     class="hidden pointer-events-none absolute z-20 -top-2 left-1/2 -translate-x-1/2 bg-[#0a2647] text-white rounded-xl px-3 py-2 text-[11px] shadow-lg whitespace-nowrap">
                    <p class="font-bold text-[#e2b86b] mb-1" id="tt-bulan"></p>
                    <div class="flex items-center gap-3">
                        <span>Surat: <strong id="tt-surat">0</strong></span>
                        <span>Aduan: <strong id="tt-aduan">0</strong></span>
                        <span>Pinjam: <strong id="tt-pinjam">0</strong></span>
                    </div>
                </div>

                <div class="flex items-stretch gap-3">
                    <div class="flex flex-col justify-between text-[10px] font-semibold text-slate-400 text-right pr-1 pb-6 w-7 shrink-0 select-none">
                        @foreach($ticksY as $tick)
                            <span>{{ $tick }}</span>
                        @endforeach
                    </div>

                    <div class="flex-1 relative">
                        <div class="pointer-events-none absolute inset-x-0 top-0 bottom-6 flex flex-col justify-between">
                            @foreach($ticksY as $idx => $tick)
                                <div class="border-t {{ $idx === count($ticksY) - 1 ? 'border-slate-300' : 'border-dashed border-slate-200/80' }}"></div>
                            @endforeach
                        </div>

                        <div class="relative z-10 grid grid-cols-6 gap-2 sm:gap-3 h-52 items-end pb-6 pt-1">
                            @foreach($trenBulanan as $item)
                                @php
                                    $hSurat  = $item['permohonan'] > 0 ? max(8, round(($item['permohonan'] / $skalaMaks) * 100)) : 2;
                                    $hAduan  = $item['pengaduan'] > 0 ? max(8, round(($item['pengaduan'] / $skalaMaks) * 100)) : 2;
                                    $hPinjam = $item['peminjaman'] > 0 ? max(8, round(($item['peminjaman'] / $skalaMaks) * 100)) : 2;
                                @endphp
                                <div class="chart-bar-group group relative h-full flex flex-col justify-end items-center cursor-pointer"
                                     data-bulan="{{ $item['bulan_penuh'] }}"
                                     data-surat="{{ $item['permohonan'] }}"
                                     data-aduan="{{ $item['pengaduan'] }}"
                                     data-pinjam="{{ $item['peminjaman'] }}">
                                    <div class="w-full h-full flex items-end justify-center gap-1 sm:gap-1.5 px-1 rounded-lg group-hover:bg-slate-100/70 transition-colors">
                                        <div class="w-2.5 sm:w-3.5 rounded-t-md transition-all {{ $item['permohonan'] > 0 ? 'bg-[#0a2647] group-hover:bg-[#144272]' : 'bg-slate-200' }}"
                                             style="height: {{ $hSurat }}%;"></div>
                                        <div class="w-2.5 sm:w-3.5 rounded-t-md transition-all {{ $item['pengaduan'] > 0 ? 'bg-[#b58942] group-hover:bg-amber-600' : 'bg-slate-200' }}"
                                             style="height: {{ $hAduan }}%;"></div>
                                        <div class="w-2.5 sm:w-3.5 rounded-t-md transition-all {{ $item['peminjaman'] > 0 ? 'bg-emerald-600 group-hover:bg-emerald-500' : 'bg-slate-200' }}"
                                             style="height: {{ $hPinjam }}%;"></div>
                                    </div>
                                    <span class="absolute -bottom-5 text-[11px] font-semibold text-slate-500 group-hover:text-[#0a2647] transition-colors">
                                        {{ $item['label'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Kolom Kanan (5): Donut Chart Distribusi Jenis Surat & Tab Komposisi Akun --}}
        @php
            $radius = 64;
            $keliling = 2 * M_PI * $radius;
            $offsetSaatIni = 0;
            $segmenDonut = [];
            foreach ($distribusiLayanan as $idx => $dl) {
                $panjang = $totalDistribusiLayanan > 0 ? ($dl['jumlah'] / $totalDistribusiLayanan) * $keliling : 0;
                $segmenDonut[] = [
                    'index'     => $idx,
                    'label'     => $dl['label'],
                    'jumlah'    => $dl['jumlah'],
                    'persen'    => $dl['persen'],
                    'warna'     => $dl['warna'],
                    'dasharray' => sprintf('%.2f %.2f', $panjang, $keliling),
                    'offset'    => sprintf('%.2f', -$offsetSaatIni),
                ];
                $offsetSaatIni += $panjang;
            }
        @endphp

        <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Proporsi Layanan</p>
                    <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5" id="right-panel-title">Distribusi Jenis Surat</h2>
                </div>

                <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200/70 shrink-0">
                    <button type="button"
                            data-dist-target="layanan"
                            class="dist-tab-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#0a2647] text-white transition-colors cursor-pointer">
                        Jenis Surat
                    </button>
                    <button type="button"
                            data-dist-target="akun"
                            class="dist-tab-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold text-slate-600 hover:text-[#0a2647] transition-colors cursor-pointer">
                        Komposisi Akun
                    </button>
                </div>
            </div>

            {{-- Tab 1: Donut Chart Jenis Surat --}}
            <div data-dist-panel="layanan" class="flex-1 flex flex-col justify-between gap-4">
                @if($totalDistribusiLayanan > 0)
                    <div class="flex flex-col sm:flex-row items-center gap-5 my-auto">
                        {{-- SVG Donut --}}
                        <div class="relative w-40 h-40 shrink-0">
                            <svg viewBox="0 0 180 180" class="w-full h-full -rotate-90" role="img" aria-label="Diagram lingkaran distribusi jenis layanan surat">
                                <circle cx="90" cy="90" r="{{ $radius }}" fill="none" stroke="#f1f5f9" stroke-width="24" />
                                @foreach($segmenDonut as $seg)
                                    <circle cx="90" cy="90" r="{{ $radius }}"
                                            fill="none"
                                            stroke="{{ $seg['warna'] }}"
                                            stroke-width="24"
                                            stroke-dasharray="{{ $seg['dasharray'] }}"
                                            stroke-dashoffset="{{ $seg['offset'] }}"
                                            class="donut-segment transition-all duration-200 cursor-pointer"
                                            data-index="{{ $seg['index'] }}"
                                            data-label="{{ $seg['label'] }}"
                                            data-jumlah="{{ $seg['jumlah'] }}"
                                            data-persen="{{ $seg['persen'] }}" />
                                @endforeach
                            </svg>

                            <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center px-5">
                                <span id="donut-center-value" class="text-2xl font-extrabold text-[#0a2647] leading-none">
                                    {{ $totalDistribusiLayanan }}
                                </span>
                                <span id="donut-center-label" class="text-[10px] font-bold text-slate-500 mt-1 line-clamp-1 max-w-[92px]">
                                    Total Surat
                                </span>
                                <span id="donut-center-sub" class="text-[10px] font-semibold text-[#b58942] mt-0.5">
                                    100%
                                </span>
                            </div>
                        </div>

                        {{-- Daftar Keterangan Segmen --}}
                        <div class="flex-1 w-full space-y-2 min-w-0">
                            @foreach($segmenDonut as $seg)
                                <div class="donut-legend-item flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg hover:bg-slate-50 transition-colors cursor-pointer"
                                     data-index="{{ $seg['index'] }}"
                                     data-label="{{ $seg['label'] }}"
                                     data-jumlah="{{ $seg['jumlah'] }}"
                                     data-persen="{{ $seg['persen'] }}">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-2.5 h-2.5 rounded-xs shrink-0" style="background-color: {{ $seg['warna'] }};"></span>
                                        <span class="text-xs font-semibold text-slate-700 truncate" title="{{ $seg['label'] }}">
                                            {{ $seg['label'] }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0 text-[11px]">
                                        <span class="font-extrabold text-[#0a2647]">{{ $seg['jumlah'] }}</span>
                                        <span class="text-slate-400 font-semibold w-10 text-right">{{ $seg['persen'] }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="flex-1 flex items-center justify-center py-10 text-center text-xs text-slate-500">
                        Belum ada data permohonan surat untuk ditampilkan.
                    </div>
                @endif

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                    <span class="text-slate-500">Arahkan kursor ke segmen untuk detail</span>
                    <a href="{{ route('admin.layanan.index') }}" class="font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors">
                        Master Layanan
                    </a>
                </div>
            </div>

            {{-- Tab 2: Komposisi Akun & Ringkasan Master Data --}}
            <div data-dist-panel="akun" class="hidden flex-1 flex-col justify-between gap-4">
                <div class="space-y-2.5">
                    @foreach($komposisiPeran as $peran)
                        @php
                            $persenBar = $peran['jumlah'] > 0 ? max(8, round(($peran['jumlah'] / $maksPeran) * 100)) : 0;
                        @endphp
                        <div class="space-y-1">
                            <div class="flex items-center justify-between gap-2 text-[11px]">
                                <span class="font-semibold text-slate-700">{{ $peran['label'] }}</span>
                                <span class="font-bold text-[#0a2647]">{{ $peran['jumlah'] }}</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full {{ $peran['warna'] }}" style="width: {{ $persenBar }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-2 pt-3 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-extrabold text-[#0a2647]">Ringkasan Master Data</p>
                        <a href="{{ route('admin.users.index') }}" class="text-[11px] font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors">
                            Kelola Akun
                        </a>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($masterShortcuts as $ms)
                            <a href="{{ $ms['url'] }}"
                               class="p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100/80 border border-slate-200/80 hover:border-[#0a2647]/30 transition-colors">
                                <p class="text-[11px] font-medium text-slate-500 truncate">{{ $ms['label'] }}</p>
                                <p class="text-sm font-extrabold text-[#0a2647] mt-0.5 truncate">{{ $ms['nilai'] }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

    </div>

    {{-- ========== 4. PEMANTAUAN TRANSAKSI & AUDIT LOG (GRID 7 + 5) ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

        {{-- Kolom Kiri (7): Transaksi Layanan Terbaru (Tab Instan) --}}
        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col gap-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Aktivitas Layanan</p>
                    <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Transaksi Terbaru</h2>
                </div>

                <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200/70 self-start sm:self-auto">
                    <button type="button"
                            data-tab-target="surat"
                            class="admin-tab-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#0a2647] text-white transition-colors cursor-pointer">
                        Permohonan Surat
                    </button>
                    <button type="button"
                            data-tab-target="pengaduan"
                            class="admin-tab-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#0a2647] transition-colors cursor-pointer">
                        Pengaduan Warga
                    </button>
                </div>
            </div>

            {{-- Tab Panel: Permohonan Surat --}}
            <div data-tab-panel="surat" class="flex-1 flex flex-col justify-between gap-3">
                <div class="overflow-x-auto rounded-xl border border-slate-200/90">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                                <th class="py-2.5 px-3.5 font-bold whitespace-nowrap">Nomor Tiket</th>
                                <th class="py-2.5 px-3.5 font-bold">Layanan & Pemohon</th>
                                <th class="py-2.5 px-3.5 font-bold text-center whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/70">
                            @forelse($permohonanTerbaru as $p)
                                <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                    <td class="py-3 px-3.5 whitespace-nowrap">
                                        <p class="font-mono font-bold text-[#0a2647]">{{ $p->nomor_tiket }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $p->created_at->diffForHumans() }}</p>
                                    </td>
                                    <td class="py-3 px-3.5 min-w-[180px]">
                                        <p class="font-semibold text-slate-900 truncate max-w-[260px]">{{ $p->jenisLayanan->nama_layanan ?? '-' }}</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5 truncate">{{ $p->pemohon->name ?? '-' }}</p>
                                    </td>
                                    <td class="py-3 px-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $badgeSurat($p->status) }}">
                                            {{ $p->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-8 px-4 text-center text-xs text-slate-500 bg-white">
                                        Belum ada transaksi permohonan surat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="text-right">
                    <a href="{{ route('admin.laporan.permohonan') }}"
                       class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors">
                        Lihat Rekap Permohonan Surat
                    </a>
                </div>
            </div>

            {{-- Tab Panel: Pengaduan Warga --}}
            <div data-tab-panel="pengaduan" class="hidden flex-1 flex-col justify-between gap-3">
                <div class="overflow-x-auto rounded-xl border border-slate-200/90">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                                <th class="py-2.5 px-3.5 font-bold whitespace-nowrap">Nomor Aduan</th>
                                <th class="py-2.5 px-3.5 font-bold">Judul & Pelapor</th>
                                <th class="py-2.5 px-3.5 font-bold text-center whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/70">
                            @forelse($pengaduanTerbaru as $ad)
                                <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                    <td class="py-3 px-3.5 whitespace-nowrap">
                                        <p class="font-mono font-bold text-[#0a2647]">{{ $ad->nomor_pengaduan }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $ad->created_at->diffForHumans() }}</p>
                                    </td>
                                    <td class="py-3 px-3.5 min-w-[180px]">
                                        <p class="font-semibold text-slate-900 truncate max-w-[260px]">{{ $ad->judul_pengaduan ?? $ad->judul ?? '-' }}</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5 truncate">{{ $ad->is_anonim ? 'Pelapor Anonim' : ($ad->pelapor->name ?? '-') }}</p>
                                    </td>
                                    <td class="py-3 px-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $badgePengaduan($ad->status) }}">
                                            {{ $ad->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-8 px-4 text-center text-xs text-slate-500 bg-white">
                                        Belum ada pengaduan masyarakat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="text-right">
                    <a href="{{ route('admin.laporan.pengaduan') }}"
                       class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors">
                        Lihat Rekap Pengaduan Warga
                    </a>
                </div>
            </div>
        </section>

        {{-- Kolom Kanan (5): Audit Log Aktivitas Sistem Terbaru --}}
        <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Keamanan & Jejak Sistem</p>
                        <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Audit Log Terbaru</h2>
                    </div>
                    <a href="{{ route('admin.audit-log.index') }}"
                       class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0 mt-1">
                        Lihat Semua
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($auditTerbaru as $log)
                        <div class="py-2.5 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                            <div class="min-w-0 space-y-0.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 text-[10px] font-bold text-[#0a2647]">
                                        {{ $log->modul ?? 'Sistem' }}
                                    </span>
                                    <span class="text-xs font-bold text-slate-800 truncate">
                                        {{ $log->aktivitas }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-600 line-clamp-1">
                                    {{ $log->deskripsi ?: '-' }}
                                </p>
                                <p class="text-[10px] text-slate-400">
                                    {{ $log->user->name ?? 'Sistem' }}
                                </p>
                            </div>
                            <span class="text-[10px] font-medium text-slate-400 shrink-0 whitespace-nowrap mt-0.5">
                                {{ $log->created_at->diffForHumans() }}
                            </span>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-slate-500">
                            Belum ada catatan aktivitas pada audit log.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tooltip interaktif grafik 6 bulan
        const barGroups = document.querySelectorAll('.chart-bar-group');
        const tooltip = document.getElementById('chart-tooltip');
        const ttBulan = document.getElementById('tt-bulan');
        const ttSurat = document.getElementById('tt-surat');
        const ttAduan = document.getElementById('tt-aduan');
        const ttPinjam = document.getElementById('tt-pinjam');

        barGroups.forEach(function (group) {
            group.addEventListener('mouseenter', function () {
                if (!tooltip) return;
                ttBulan.textContent = group.dataset.bulan || '';
                ttSurat.textContent = group.dataset.surat || '0';
                ttAduan.textContent = group.dataset.aduan || '0';
                ttPinjam.textContent = group.dataset.pinjam || '0';
                tooltip.classList.remove('hidden');
            });

            group.addEventListener('mouseleave', function () {
                tooltip?.classList.add('hidden');
            });
        });

        // Switcher tab transaksi terbaru
        const tabBtns = document.querySelectorAll('.admin-tab-btn');
        const tabPanels = document.querySelectorAll('[data-tab-panel]');

        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = btn.dataset.tabTarget;

                tabBtns.forEach(function (b) {
                    const active = b.dataset.tabTarget === target;
                    b.classList.toggle('bg-[#0a2647]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('font-bold', active);
                    b.classList.toggle('text-slate-600', !active);
                    b.classList.toggle('font-semibold', !active);
                });

                tabPanels.forEach(function (panel) {
                    const show = panel.dataset.tabPanel === target;
                    panel.classList.toggle('hidden', !show);
                    panel.classList.toggle('flex', show);
                });
            });
        });

        // Switcher tab kartu kanan (Distribusi Jenis Surat vs Komposisi Akun)
        const distBtns = document.querySelectorAll('.dist-tab-btn');
        const distPanels = document.querySelectorAll('[data-dist-panel]');
        const rightTitle = document.getElementById('right-panel-title');

        distBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = btn.dataset.distTarget;

                distBtns.forEach(function (b) {
                    const active = b.dataset.distTarget === target;
                    b.classList.toggle('bg-[#0a2647]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('font-bold', active);
                    b.classList.toggle('text-slate-600', !active);
                    b.classList.toggle('font-semibold', !active);
                });

                distPanels.forEach(function (panel) {
                    const show = panel.dataset.distPanel === target;
                    panel.classList.toggle('hidden', !show);
                    panel.classList.toggle('flex', show);
                });

                if (rightTitle) {
                    rightTitle.textContent = target === 'layanan' ? 'Distribusi Jenis Surat' : 'Komposisi Pengguna';
                }
            });
        });

        // Interaksi hover Donut Chart & Legenda
        const donutValue = document.getElementById('donut-center-value');
        const donutLabel = document.getElementById('donut-center-label');
        const donutSub = document.getElementById('donut-center-sub');
        const donutSegments = document.querySelectorAll('.donut-segment');
        const donutLegendItems = document.querySelectorAll('.donut-legend-item');

        const defaultVal = donutValue ? donutValue.textContent.trim() : '0';
        const defaultLbl = donutLabel ? donutLabel.textContent.trim() : 'Total Surat';
        const defaultSub = donutSub ? donutSub.textContent.trim() : '100%';

        function highlightDonut(index, label, jumlah, persen) {
            if (donutValue) donutValue.textContent = jumlah;
            if (donutLabel) donutLabel.textContent = label;
            if (donutSub) donutSub.textContent = persen + '%';

            donutSegments.forEach(function (seg) {
                const match = seg.dataset.index === index;
                seg.style.opacity = match ? '1' : '0.35';
                seg.setAttribute('stroke-width', match ? '27' : '24');
            });

            donutLegendItems.forEach(function (item) {
                item.classList.toggle('bg-slate-100/90', item.dataset.index === index);
            });
        }

        function resetDonut() {
            if (donutValue) donutValue.textContent = defaultVal;
            if (donutLabel) donutLabel.textContent = defaultLbl;
            if (donutSub) donutSub.textContent = defaultSub;

            donutSegments.forEach(function (seg) {
                seg.style.opacity = '1';
                seg.setAttribute('stroke-width', '24');
            });

            donutLegendItems.forEach(function (item) {
                item.classList.remove('bg-slate-100/90');
            });
        }

        [...donutSegments, ...donutLegendItems].forEach(function (el) {
            el.addEventListener('mouseenter', function () {
                highlightDonut(el.dataset.index, el.dataset.label, el.dataset.jumlah, el.dataset.persen);
            });
            el.addEventListener('mouseleave', resetDonut);
        });
    });
</script>
@endsection
