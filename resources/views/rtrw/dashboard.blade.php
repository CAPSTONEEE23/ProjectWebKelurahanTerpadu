@php
    $isRt = !empty($nomorRt);
    $cleanName = trim(preg_replace('/\s*\(.*?\)\s*/', '', $user->name));
    $namaDepan = \Illuminate\Support\Str::of($cleanName)->explode(' ')->first();
    $labelWilayah = $isRt ? "RT {$nomorRt} / RW {$nomorRw}" : "RW {$nomorRw}";
    $filterMenunggu = $isRt ? 'menunggu_rt' : 'menunggu_rw';

    $badgeStatusSolid = function (string $st): string {
        return match ($st) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Perlu Perbaikan' => 'bg-orange-600 text-white',
            'Diverifikasi', 'Diproses', 'Ditindaklanjuti', 'Diteruskan ke Instansi Terkait' => 'bg-blue-600 text-white',
            'Menunggu Persetujuan Lurah' => 'bg-indigo-600 text-white',
            'Disetujui', 'Selesai' => 'bg-emerald-600 text-white',
            'Ditolak' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };

    $badgePengantarSolid = function (?string $rek): string {
        return match ($rek) {
            'Menunggu', 'Menunggu Verifikasi RT', 'Menunggu Verifikasi RW' => 'bg-amber-500 text-white',
            'Disetujui', 'Disetujui RT & RW' => 'bg-emerald-600 text-white',
            'Ditolak RT/RW' => 'bg-rose-600 text-white',
            default => 'bg-slate-500 text-white',
        };
    };

    $kpiList = [
        [
            'label' => $isRt ? 'Perlu Verifikasi RT' : 'Perlu Pengesahan RW',
            'nilai' => $stats['menunggu_rekomendasi'],
            'sub'   => 'Permohonan menunggu pengantar',
            'url'   => route('rtrw.permohonan.index', ['filter' => $filterMenunggu]),
            'dot'   => 'bg-amber-500',
            'aksen' => 'bg-amber-100',
            'warna' => 'text-[#0a2647]',
        ],
        [
            'label' => 'Telah Diverifikasi',
            'nilai' => $stats['sudah_direkomendasi'],
            'sub'   => "Dari {$stats['total_permohonan']} total pengajuan surat",
            'url'   => route('rtrw.permohonan.index', ['filter' => 'selesai']),
            'dot'   => 'bg-emerald-600',
            'aksen' => 'bg-emerald-100',
            'warna' => 'text-emerald-700',
        ],
        [
            'label' => 'Pengaduan Lingkungan',
            'nilai' => $stats['total_pengaduan'],
            'sub'   => "Laporan warga di {$labelWilayah}",
            'url'   => route('rtrw.pengaduan.index'),
            'dot'   => 'bg-rose-600',
            'aksen' => 'bg-rose-100',
            'warna' => 'text-[#0a2647]',
        ],
        [
            'label' => 'Warga Terdaftar',
            'nilai' => $stats['total_warga'],
            'sub'   => $isRt ? "Warga aktif di RT {$nomorRt}" : "Tersebar di {$stats['total_rt']} RT",
            'url'   => route('rtrw.warga.index'),
            'dot'   => 'bg-blue-600',
            'aksen' => 'bg-sky-100',
            'warna' => 'text-[#0a2647]',
        ],
    ];
@endphp
@extends('layouts.rtrw', ['title' => 'Dashboard'])

@section('content')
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
                    Portal Kewilayahan &middot; Kelurahan Poris Jaya
                </p>
                <h1 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold text-[#0a2647] tracking-tight">
                    Selamat Bertugas, {{ $namaDepan }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Kelola verifikasi surat pengantar warga, pantau pengaduan lingkungan, dan direktori kependudukan di wilayah {{ $labelWilayah }}.
                </p>
            </div>
        </div>

        <div class="border-t border-slate-100 bg-slate-50/80 px-5 sm:px-6 py-3 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-2.5 py-1 rounded-md bg-[#0a2647] text-[#e2b86b] text-[10px] font-extrabold uppercase tracking-wider">Wilayah Kerja</span>
                <span class="text-xs sm:text-sm font-bold text-slate-800">
                    {{ $isRt ? "RT {$nomorRt} / RW {$nomorRw}" : "RW {$nomorRw} ({$stats['total_rt']} RT)" }}
                </span>
                <span class="hidden sm:inline text-slate-300">|</span>
                <span class="text-xs font-medium text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('rtrw.permohonan.index', ['filter' => $filterMenunggu]) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors">
                    <svg class="w-3.5 h-3.5 text-[#e2b86b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Verifikasi Pengantar
                </a>
                <a href="{{ route('rtrw.pengaduan.index') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Pengaduan Lingkungan
                </a>
                <a href="{{ route('rtrw.warga.index') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Data Warga
                </a>
            </div>
        </div>
    </section>

    {{-- ========== 2. EMPAT KARTU KPI KEWILAYAHAN ========== --}}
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

    {{-- ========== 3. PERMOHONAN SURAT WILAYAH (8) & PENGADUAN LINGKUNGAN (4) ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

        {{-- Kolom Kiri (8): Permohonan Surat Wilayah Terbaru --}}
        <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col gap-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Pengantar Wilayah</p>
                    <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Permohonan Surat Terbaru</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pengajuan administrasi surat dari warga {{ $labelWilayah }}.</p>
                </div>
                <a href="{{ route('rtrw.permohonan.index') }}"
                   class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0 mt-1">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto rounded-xl border border-slate-200/90 flex-1">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Nomor Tiket</th>
                            <th class="py-3 px-4 font-bold">Jenis Surat &amp; Pemohon</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Pengantar</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap w-[96px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($permohonanTerbaru as $item)
                            @php
                                $butuhAksi = $isRt
                                    ? in_array($item->rekomendasi_rt_rw, ['Menunggu', 'Menunggu Verifikasi RT'], true)
                                    : $item->rekomendasi_rt_rw === 'Menunggu Verifikasi RW';
                            @endphp
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('rtrw.permohonan.show', $item->nomor_tiket) }}"
                                       class="font-mono font-bold text-[#0a2647] hover:text-[#b58942] transition-colors">
                                        {{ $item->nomor_tiket }}
                                    </a>
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $item->created_at->translatedFormat('d M Y') }}</p>
                                </td>
                                <td class="py-3.5 px-4 min-w-[200px]">
                                    <p class="font-semibold text-slate-800">{{ $item->jenisLayanan->nama_layanan ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        {{ trim(preg_replace('/\s*\(.*?\)\s*/', '', $item->pemohon->name ?? '-')) }} &middot; RT {{ $item->pemohon->rt ?? '-' }}/RW {{ $item->pemohon->rw ?? '-' }}
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgePengantarSolid($item->rekomendasi_rt_rw) }}">
                                        {{ $item->label_pengantar_wilayah }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('rtrw.permohonan.show', $item->nomor_tiket) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $butuhAksi ? 'bg-[#0a2647] hover:bg-[#144272] text-white' : 'border border-slate-200 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700' }}">
                                        {{ $butuhAksi ? 'Periksa' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 px-4 text-center text-xs text-slate-500 bg-white">
                                    Belum ada permohonan surat dari warga di wilayah ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Kolom Kanan (4): Pengaduan Lingkungan Terbaru --}}
        <section class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-2">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Aspirasi Warga</p>
                    <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Pengaduan Lingkungan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Laporan warga di wilayah {{ $labelWilayah }}.</p>
                </div>
                <a href="{{ route('rtrw.pengaduan.index') }}"
                   class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0 mt-1">
                    Lihat Semua
                </a>
            </div>

            @if($pengaduanWilayah->isNotEmpty())
                <div class="divide-y divide-slate-100 flex-1">
                    @foreach($pengaduanWilayah as $aduan)
                        <a href="{{ route('rtrw.pengaduan.index') }}"
                           class="block px-5 sm:px-6 py-4 hover:bg-slate-50/80 transition-colors space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[11px] font-bold text-[#0a2647]">{{ $aduan->nomor_pengaduan }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold leading-none shrink-0 {{ $badgeStatusSolid($aduan->status) }}">
                                    {{ $aduan->status }}
                                </span>
                            </div>
                            <p class="text-xs font-bold text-slate-800 line-clamp-1">{{ $aduan->judul_pengaduan }}</p>
                            <p class="text-[11px] text-slate-500 line-clamp-1">{{ $aduan->lokasi_kejadian }}</p>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center p-8 text-center">
                    <p class="text-xs font-semibold text-slate-600">Belum ada pengaduan lingkungan</p>
                    <p class="text-[11px] text-slate-400 mt-1">Laporan warga di {{ $labelWilayah }} akan tampil di sini.</p>
                </div>
            @endif
        </section>

    </div>

</div>
@endsection
