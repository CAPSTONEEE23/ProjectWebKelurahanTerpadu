@extends('layouts.lurah', ['title' => 'Dashboard'])

@section('content')
@php
    $user = auth()->user();

    $kpiList = [
        [
            'label' => 'Menunggu Persetujuan',
            'nilai' => $stats['menunggu_lurah'],
            'sub'   => 'Berkas siap disahkan Lurah',
            'url'   => route('lurah.permohonan.index', ['status' => 'menunggu']),
            'dot'   => 'bg-amber-500',
            'aksen' => 'bg-amber-100',
            'warna' => 'text-[#0a2647]',
        ],
        [
            'label' => 'Total Layanan Surat',
            'nilai' => $stats['total_permohonan'],
            'sub'   => "{$stats['surat_selesai']} surat telah selesai terbit",
            'url'   => route('lurah.permohonan.index', ['status' => 'semua']),
            'dot'   => 'bg-emerald-600',
            'aksen' => 'bg-emerald-100',
            'warna' => 'text-emerald-700',
        ],
        [
            'label' => 'Pengaduan Masyarakat',
            'nilai' => $stats['total_pengaduan'],
            'sub'   => "{$stats['pengaduan_selesai']} selesai · {$stats['pengaduan_aktif']} ditangani",
            'url'   => route('admin.laporan.pengaduan'),
            'dot'   => 'bg-rose-600',
            'aksen' => 'bg-rose-100',
            'warna' => 'text-[#0a2647]',
        ],
        [
            'label' => 'Peminjaman Fasilitas',
            'nilai' => $stats['total_peminjaman'],
            'sub'   => "{$stats['peminjaman_aktif']} jadwal aktif berjalan",
            'url'   => route('admin.laporan.peminjaman'),
            'dot'   => 'bg-blue-600',
            'aksen' => 'bg-sky-100',
            'warna' => 'text-[#0a2647]',
        ],
    ];

    $maksNilai = collect($trenBulanan)->flatMap(fn ($b) => [$b['permohonan'], $b['pengaduan'], $b['peminjaman']])->max() ?? 0;
    $skalaMaks = max(4, (int) (ceil($maksNilai / 4) * 4));
    $ticksY = [$skalaMaks, (int) ($skalaMaks * 0.75), (int) ($skalaMaks * 0.5), (int) ($skalaMaks * 0.25), 0];

    $maksRekap = max(1, (int) ($rekapLayanan->max('total') ?? 1));
    $total6BulanPermohonan = collect($trenBulanan)->sum('permohonan');
    $total6BulanPengaduan  = collect($trenBulanan)->sum('pengaduan');
    $total6BulanPeminjaman = collect($trenBulanan)->sum('peminjaman');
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
                <path d="M312 90l5.5 5.5L329 84" stroke="#b58942" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="215" cy="40" r="5" fill="#e2b86b" fill-opacity="0.55"/>
                <circle cx="196" cy="142" r="3.5" fill="#0a2647" fill-opacity="0.16"/>
            </svg>

            <div class="relative z-10 space-y-1.5 max-w-xl">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#b58942]">
                    Meja Eksekutif Pimpinan &middot; Kelurahan Poris Jaya
                </p>
                <h1 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold text-[#0a2647] tracking-tight">
                    Selamat Datang, {{ $user->name }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Pantau kinerja pelayanan kelurahan, evaluasi tren laporan masyarakat, dan berikan pengesahan atas permohonan surat yang memerlukan otorisasi Lurah.
                </p>
            </div>
        </div>

        <div class="border-t border-slate-100 bg-slate-50/80 px-5 sm:px-6 py-3 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-2.5 py-1 rounded-md bg-[#0a2647] text-[#e2b86b] text-[10px] font-extrabold uppercase tracking-wider">Hari ini</span>
                <span class="text-xs sm:text-sm font-bold text-slate-800">{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="hidden sm:inline text-slate-300">|</span>
                <span class="text-xs font-medium text-slate-500">Lurah Poris Jaya</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('lurah.permohonan.index', ['status' => 'menunggu']) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors">
                    <span>Persetujuan Surat</span>
                    @if($stats['menunggu_lurah'] > 0)
                        <span class="px-1.5 py-0.5 rounded bg-[#e2b86b] text-[#0a2647] text-[10px] font-extrabold leading-none">
                            {{ $stats['menunggu_lurah'] }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.laporan.index') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Laporan Rekapitulasi
                </a>
            </div>
        </div>
    </section>

    {{-- ========== 2. EMPAT KARTU KPI EKSEKUTIF ========== --}}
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

    {{-- ========== 3. ANALITIK KINERJA KELURAHAN (GRID 8 + 4) ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

        {{-- Kolom Kiri (8): Grafik Tren Pelayanan 6 Bulan Terakhir --}}
        <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Analitik Eksekutif</p>
                    <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Tren Pelayanan 6 Bulan Terakhir</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Ringkasan bulanan permohonan surat, pengaduan masyarakat, dan peminjaman fasilitas.</p>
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
                    Peminjaman Fasilitas ({{ $total6BulanPeminjaman }})
                </span>
            </div>

            <div class="relative pt-2" id="chart-lurah-wrapper">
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

                        <div class="relative z-10 grid grid-cols-6 gap-2 sm:gap-4 h-48 items-end pb-6 pt-1">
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

        {{-- Kolom Kanan (4): Rasio Kinerja & Distribusi Jenis Surat --}}
        <section class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-5">
            <div class="space-y-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Kinerja Pelayanan</p>
                    <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Rasio Penyelesaian</h2>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 space-y-2.5">
                    <div class="flex items-end justify-between gap-2">
                        <div>
                            <span class="text-2xl font-extrabold text-[#0a2647]">{{ $ringkasanKinerja['persen_selesai'] }}%</span>
                            <span class="text-[11px] font-semibold text-slate-500 ml-1">tuntas</span>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-600">
                            {{ $ringkasanKinerja['selesai'] }} / {{ $ringkasanKinerja['total'] }} layanan
                        </span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-200 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-600" style="width: {{ min(100, $ringkasanKinerja['persen_selesai']) }}%;"></div>
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-slate-500">
                        <span>Selesai: <strong class="text-emerald-700">{{ $ringkasanKinerja['selesai'] }}</strong></span>
                        <span>Berjalan: <strong class="text-amber-600">{{ $ringkasanKinerja['berjalan'] }}</strong></span>
                    </div>
                </div>
            </div>

            <div class="space-y-3 pt-1 border-t border-slate-100">
                <p class="text-xs font-extrabold text-[#0a2647]">Distribusi Jenis Surat</p>
                @forelse($rekapLayanan as $idx => $rl)
                    @php
                        $persenBar = max(10, round(($rl->total / $maksRekap) * 100));
                        $warnaBar = $idx === 0 ? 'bg-[#0a2647]' : ($idx === 1 ? 'bg-[#b58942]' : 'bg-slate-400');
                    @endphp
                    <div class="space-y-1">
                        <div class="flex items-center justify-between gap-2 text-[11px]">
                            <span class="font-semibold text-slate-700 truncate" title="{{ $rl->jenisLayanan->nama_layanan ?? '-' }}">
                                {{ $rl->jenisLayanan->nama_layanan ?? '-' }}
                            </span>
                            <span class="font-bold text-[#0a2647] shrink-0">{{ $rl->total }}</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full {{ $warnaBar }}" style="width: {{ $persenBar }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada data permohonan surat.</p>
                @endforelse
            </div>
        </section>

    </div>

    {{-- ========== 4. ANTREAN BERKAS MENUNGGU PERSETUJUAN LURAH ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Otorisasi Pimpinan</p>
                <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Antrean Berkas Menunggu Persetujuan Lurah</h2>
                <p class="text-xs text-slate-500 mt-0.5">Berkas yang telah lolos verifikasi petugas dan menunggu pengesahan Lurah Poris Jaya.</p>
            </div>
            <a href="{{ route('lurah.permohonan.index') }}"
               class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0 mt-1">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200/90">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                        <th class="py-3 px-4 font-bold whitespace-nowrap">Nomor Tiket</th>
                        <th class="py-3 px-4 font-bold">Pemohon</th>
                        <th class="py-3 px-4 font-bold">Jenis Surat</th>
                        <th class="py-3 px-4 font-bold">Petugas Verifikator</th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap w-[124px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    @forelse($antreanPersetujuan as $item)
                        <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <a href="{{ route('lurah.permohonan.show', $item->nomor_tiket) }}"
                                   class="font-mono font-bold text-[#0a2647] hover:text-[#b58942] transition-colors">
                                    {{ $item->nomor_tiket }}
                                </a>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $item->created_at->translatedFormat('d M Y') }}</p>
                            </td>
                            <td class="py-3.5 px-4 min-w-[170px]">
                                <p class="font-semibold text-slate-900">{{ $item->pemohon->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500 font-mono mt-0.5">RT {{ $item->pemohon->rt ?? '-' }}/RW {{ $item->pemohon->rw ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800 min-w-[190px]">
                                {{ $item->jenisLayanan->nama_layanan ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $item->petugas->name ?? 'Petugas Pelayanan' }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <a href="{{ route('lurah.permohonan.show', $item->nomor_tiket) }}"
                                   class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                                    Periksa
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 px-4 text-center text-xs text-slate-500 bg-white">
                                Tidak ada berkas yang sedang menunggu persetujuan Lurah saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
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
    });
</script>
@endsection
