@extends('layouts.warga', ['title' => 'Detail Pengaduan'])

@if($pengaduan->latitude && $pengaduan->longitude)
    @push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    <style>
        #warga-detail-map { z-index: 1; }
    </style>
    @endpush
@endif

@section('content')
@php
    $latestTindakLanjut = $pengaduan->tindakLanjut->first();

    $badgeStatusSolid = function (string $status): string {
        return match ($status) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Diverifikasi', 'Ditindaklanjuti', 'Diteruskan ke Instansi Terkait' => 'bg-blue-600 text-white',
            'Selesai' => 'bg-emerald-600 text-white',
            'Ditolak' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };
@endphp

<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner & Tanpa Duplikasi Badge Status) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('warga.pengaduan.index') }}" class="hover:text-[#0a2647] transition-colors">Riwayat Pengaduan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $pengaduan->nomor_pengaduan }}</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">
                {{ $pengaduan->judul_pengaduan }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Nomor Pengaduan <strong class="font-mono text-slate-700">{{ $pengaduan->nomor_pengaduan }}</strong> &middot; Dilaporkan {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>

        <a href="{{ route('warga.pengaduan.index') }}"
           class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            Kembali
        </a>
    </div>

    {{-- Banner Status Kontekstual (Hanya Muncul Jika Selesai / Ditolak) --}}
    @if($pengaduan->status === 'Ditolak')
        <div class="bg-white rounded-2xl border border-rose-200 shadow-xs p-5 sm:p-6 flex items-start gap-3">
            <span class="w-9 h-9 rounded-lg bg-rose-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <div class="space-y-1">
                <h2 class="text-sm font-extrabold text-rose-900">Laporan Pengaduan Ditolak</h2>
                <p class="text-xs text-slate-700 leading-relaxed">
                    Keterangan Petugas: <strong class="text-slate-900">{{ $latestTindakLanjut->keterangan ?? 'Laporan tidak dapat ditindaklanjuti karena data atau bukti tidak sesuai ketentuan.' }}</strong>
                </p>
            </div>
        </div>
    @elseif($pengaduan->status === 'Selesai')
        <div class="bg-white rounded-2xl border border-emerald-200 shadow-xs p-5 sm:p-6 flex items-start gap-3">
            <span class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <div class="space-y-1">
                <h2 class="text-sm font-extrabold text-emerald-900">Penanganan Pengaduan Telah Selesai</h2>
                @if($latestTindakLanjut?->keterangan)
                    <p class="text-xs text-slate-700 leading-relaxed">
                        Hasil Penanganan: <strong class="text-slate-900">{{ $latestTindakLanjut->keterangan }}</strong>
                    </p>
                @else
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Laporan pengaduan Anda telah selesai ditangani oleh petugas Kelurahan Poris Jaya.
                    </p>
                @endif
            </div>
        </div>
    @endif

    {{-- ========== TAHAPAN PENANGANAN PENGADUAN (CONNECTED HORIZONTAL STEPPER) ========== --}}
    @php
        $stages = [
            ['label' => 'Laporan Terkirim', 'desc' => 'Pengaduan diterima'],
            ['label' => 'Verifikasi Laporan', 'desc' => 'Pemeriksaan data & lokasi'],
            ['label' => 'Tindak Lanjut', 'desc' => 'Penanganan lapangan'],
            ['label' => 'Penanganan Selesai', 'desc' => 'Laporan telah tuntas'],
        ];

        $doneUpTo = match($pengaduan->status) {
            'Ditolak'                                           => 0,
            'Diajukan'                                          => 1,
            'Diverifikasi'                                      => 2,
            'Ditindaklanjuti', 'Diteruskan ke Instansi Terkait' => 2,
            'Selesai'                                           => 4,
            default                                             => 1,
        };

        $activeStage = ($pengaduan->status === 'Selesai' || $pengaduan->status === 'Ditolak') ? 0 : ($doneUpTo + 1);
        $totalStages = count($stages);
    @endphp

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs px-5 py-4 space-y-3.5">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-xs sm:text-sm font-extrabold text-slate-800">Tahapan Penanganan Pengaduan</h2>
            <span class="text-[11px] font-semibold text-slate-500">
                @if($pengaduan->status === 'Selesai')
                    Semua tahap selesai
                @elseif($pengaduan->status === 'Ditolak')
                    Proses dihentikan
                @else
                    Tahap {{ min($activeStage, $totalStages) }} dari {{ $totalStages }}
                @endif
            </span>
        </div>

        {{-- Stepper Desktop (Ringkas & Menyambung) --}}
        <div class="hidden sm:flex items-start justify-between">
            @foreach($stages as $idx => $stage)
                @php
                    $num = $idx + 1;
                    $isDone = $num <= $doneUpTo;
                    $isActive = $num === $activeStage;
                    $isLast = $num === $totalStages;
                    $lineDone = $num <= $doneUpTo && !$isLast;
                @endphp
                <div class="relative flex-1 flex flex-col items-center text-center px-2">
                    @if(!$isLast)
                        <div class="absolute top-3.5 left-[calc(50%+18px)] right-[calc(-50%+18px)] h-[2px] {{ $lineDone ? 'bg-emerald-600' : 'bg-slate-200' }}"></div>
                    @endif

                    <div class="relative z-10 w-7 h-7 rounded-full flex items-center justify-center font-bold text-[11px] transition-all
                        {{ $isDone ? 'bg-emerald-600 text-white' : ($isActive ? 'bg-amber-500 text-white ring-4 ring-amber-100' : 'bg-white border-2 border-slate-300 text-slate-400') }}">
                        @if($isDone)
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        @else
                            {{ $num }}
                        @endif
                    </div>

                    <p class="mt-1.5 text-xs font-bold {{ $isDone ? 'text-emerald-700' : ($isActive ? 'text-amber-700' : 'text-slate-500') }}">
                        {{ $stage['label'] }}
                    </p>
                    <p class="text-[11px] {{ $isActive ? 'text-slate-600' : 'text-slate-400' }} leading-snug max-w-[160px]">
                        {{ $stage['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Stepper Mobile (Vertikal Menyambung) --}}
        <div class="sm:hidden space-y-3.5">
            @foreach($stages as $idx => $stage)
                @php
                    $num = $idx + 1;
                    $isDone = $num <= $doneUpTo;
                    $isActive = $num === $activeStage;
                    $isLast = $num === $totalStages;
                @endphp
                <div class="relative flex items-start gap-3">
                    @if(!$isLast)
                        <span class="absolute left-[13px] top-7 bottom-[-14px] w-[2px] {{ $isDone ? 'bg-emerald-600' : 'bg-slate-200' }}"></span>
                    @endif
                    <span class="relative z-10 w-7 h-7 rounded-full flex items-center justify-center font-bold text-[11px] shrink-0
                        {{ $isDone ? 'bg-emerald-600 text-white' : ($isActive ? 'bg-amber-500 text-white ring-4 ring-amber-100' : 'bg-white border-2 border-slate-300 text-slate-400') }}">
                        @if($isDone)
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        @else
                            {{ $num }}
                        @endif
                    </span>
                    <div class="pt-0.5">
                        <p class="text-xs font-bold {{ $isDone ? 'text-emerald-700' : ($isActive ? 'text-amber-700' : 'text-slate-500') }}">{{ $stage['label'] }}</p>
                        <p class="text-[11px] text-slate-500">{{ $stage['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ========== INFORMASI PENGADUAN (8) & BUKTI LOKASI (4) ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:items-stretch">

        {{-- Kartu Informasi Pengaduan --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-6">
            <div class="space-y-6">
                <div class="pb-3.5 border-b border-slate-200/80">
                    <h2 class="text-sm font-extrabold text-[#0a2647]">Informasi Pengaduan</h2>
                </div>

                {{-- Sub-bagian 1: Rincian Laporan --}}
                <div class="space-y-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Rincian Laporan</p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                        <div>
                            <dt class="text-[11px] text-slate-500">Nomor Pengaduan</dt>
                            <dd class="font-mono font-bold text-[#0a2647] mt-0.5">{{ $pengaduan->nomor_pengaduan }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Tanggal Pelaporan</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Kategori Permasalahan</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $pengaduan->kategori }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Privasi Pelapor</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">
                                {{ $pengaduan->is_anonim ? 'Laporan Anonim (Identitas Disembunyikan)' : 'Standar (Terlindungi pada Publik)' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Petugas Penanganan</dt>
                            <dd class="font-medium text-slate-800 mt-0.5">{{ $latestTindakLanjut?->petugas?->name ?? 'Menunggu Pemeriksaan Petugas' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Pembaruan Terakhir</dt>
                            <dd class="text-slate-700 mt-0.5">{{ $pengaduan->updated_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] text-slate-500">Lokasi Kejadian</dt>
                            <dd class="text-slate-800 font-medium mt-0.5 leading-relaxed">{{ $pengaduan->lokasi_kejadian }}</dd>
                            @if($pengaduan->latitude && $pengaduan->longitude)
                                <dd class="text-[11px] font-mono text-slate-500 mt-1">
                                    Koordinat: {{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}
                                </dd>
                            @endif
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] text-slate-500">Uraian Permasalahan</dt>
                            <dd class="text-slate-800 mt-1 leading-relaxed whitespace-pre-line p-3 rounded-lg bg-white border border-slate-300">{{ $pengaduan->isi_laporan }}</dd>
                        </div>
                    </dl>

                    @if($latestTindakLanjut && !in_array($pengaduan->status, ['Ditolak', 'Selesai'], true))
                        <div class="pt-1 text-xs">
                            <span class="text-[11px] text-slate-500 block mb-1">Catatan Petugas Terbaru ({{ $latestTindakLanjut->tindakan }})</span>
                            <p class="text-slate-800 leading-relaxed p-3 rounded-lg bg-white border border-slate-300">
                                {{ $latestTindakLanjut->keterangan }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Sub-bagian 2: Data Pelapor --}}
                <div class="pt-5 border-t border-slate-200/80 space-y-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Data Pelapor</p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                        <div>
                            <dt class="text-[11px] text-slate-500">Nama Pelapor</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $pengaduan->pelapor->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">NIK Pelapor</dt>
                            <dd class="font-mono font-semibold text-slate-800 mt-0.5">{{ $pengaduan->pelapor?->masked_nik ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Nomor HP / WhatsApp</dt>
                            <dd class="text-slate-700 mt-0.5">{{ $pengaduan->pelapor->no_hp ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Wilayah Domisili</dt>
                            <dd class="text-slate-700 mt-0.5">RT {{ $pengaduan->pelapor->rt ?? '001' }} / RW {{ $pengaduan->pelapor->rw ?? '001' }}, Kel. Poris Jaya</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="pt-3.5 border-t border-slate-100 flex items-start gap-2 text-[11px] text-slate-500 leading-relaxed">
                <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>
                    Setiap perkembangan verifikasi dan tindak lanjut petugas tercatat secara kronologis pada riwayat di bawah ini.
                </span>
            </div>
        </div>

        {{-- Kartu Bukti Pendukung & Peta Lokasi --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="pb-3.5 border-b border-slate-200/80 flex items-center justify-between gap-2">
                    <h2 class="text-sm font-extrabold text-[#0a2647]">Bukti &amp; Lokasi</h2>
                    @if($pengaduan->foto_lampiran)
                        <span class="text-[11px] text-slate-500 font-semibold">1 foto</span>
                    @endif
                </div>

                {{-- Foto Bukti Pendukung --}}
                <div class="space-y-2.5 text-xs">
                    <span class="text-[11px] text-slate-500 font-semibold block">Foto Bukti Lapangan</span>
                    @if($pengaduan->foto_lampiran)
                        <div class="space-y-2.5">
                            <div class="rounded-xl border border-slate-200 overflow-hidden bg-white">
                                <img src="{{ route('berkas.pengaduan', $pengaduan->nomor_pengaduan) }}"
                                     alt="Bukti Foto Pengaduan {{ $pengaduan->nomor_pengaduan }}"
                                     class="w-full h-44 object-cover">
                            </div>
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-slate-500">Lampiran foto awal</span>
                                <a href="{{ route('berkas.pengaduan', $pengaduan->nomor_pengaduan) }}" target="_blank"
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors">
                                    <span>Lihat Foto</span>
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="py-5 px-3 text-center rounded-xl border border-dashed border-slate-300 bg-white space-y-1">
                            <p class="text-xs font-semibold text-slate-700">Foto bukti tidak dilampirkan</p>
                            <p class="text-[11px] text-slate-500">Laporan dikirim tanpa unggahan foto pendukung.</p>
                        </div>
                    @endif
                </div>

                {{-- Peta Titik Lokasi Kejadian --}}
                <div class="space-y-2.5 text-xs pt-3.5 border-t border-slate-100">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-500 font-semibold">Titik Lokasi Peta</span>
                        @if($pengaduan->latitude && $pengaduan->longitude)
                            <a href="https://www.google.com/maps?q={{ $pengaduan->latitude }},{{ $pengaduan->longitude }}" target="_blank" rel="noopener"
                               class="text-[11px] font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors inline-flex items-center gap-1">
                                <span>Google Maps</span>
                                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        @endif
                    </div>

                    @if($pengaduan->latitude && $pengaduan->longitude)
                        <div id="warga-detail-map" class="w-full h-44 rounded-xl border border-slate-300 overflow-hidden"></div>
                    @else
                        <div class="py-5 px-3 text-center rounded-xl border border-dashed border-slate-300 bg-white space-y-1">
                            <p class="text-xs font-semibold text-slate-700">Titik peta tidak ditandai</p>
                            <p class="text-[11px] text-slate-500">Petugas merujuk pada alamat lokasi kejadian tertulis.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 leading-relaxed">
                Identitas pelapor dilindungi dan tidak ditampilkan pada halaman pelacakan publik.
            </div>
        </div>

    </div>

    {{-- ========== RIWAYAT TINDAK LANJUT PETUGAS ========== --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="pb-3.5 border-b border-slate-200/80">
            <h2 class="text-sm font-extrabold text-[#0a2647]">Riwayat Tindak Lanjut Petugas</h2>
        </div>

        <div class="relative pl-6 space-y-5 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-px before:bg-slate-200">
            @foreach($pengaduan->tindakLanjut as $tl)
                <div class="relative space-y-1.5">
                    <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs">
                        <span class="font-bold text-[#0a2647]">{{ $tl->tindakan }}</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold leading-tight shadow-2xs {{ $badgeStatusSolid($tl->status_pengaduan) }}">
                            {{ $tl->status_pengaduan }}
                        </span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-500 text-[11px]">{{ $tl->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        @if($tl->petugas)
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-600 font-semibold text-[11px]">{{ $tl->petugas->name }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $tl->keterangan }}</p>
                    @if($tl->foto_bukti_tindak_lanjut)
                        <div class="pt-0.5">
                            <a href="{{ route('berkas.tindak-lanjut', $tl->id) }}" target="_blank"
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors">
                                <span>Lihat Foto Bukti Penanganan</span>
                                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach

            {{-- Entri Awal Pengiriman Laporan --}}
            <div class="relative space-y-1">
                <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                    <span class="font-bold text-[#0a2647]">Laporan Terkirim</span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-slate-500 text-[11px]">{{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                    @if(!$pengaduan->is_anonim && $pengaduan->pelapor)
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-600 font-semibold text-[11px]">{{ $pengaduan->pelapor->name }}</span>
                    @endif
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Laporan pengaduan berhasil dikirim dan diterima pada sistem pelayanan Kelurahan Poris Jaya.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection

@if($pengaduan->latitude && $pengaduan->longitude)
@push('scripts')
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = {{ (float) $pengaduan->latitude }};
    const lng = {{ (float) $pengaduan->longitude }};
    const gisConfig = @json($gisConfig ?? \App\Support\WilayahPorisJaya::leafletConfig());

    const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    });

    const satelitLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri'
    });

    const map = L.map('warga-detail-map', {
        layers: [osmLayer],
        minZoom: 14,
        maxZoom: 19
    }).setView([lat, lng], 16);

    L.control.layers(
        { 'Peta Jalan': osmLayer, 'Citra Satelit': satelitLayer },
        null,
        { position: 'topright' }
    ).addTo(map);

    L.geoJSON(gisConfig.geojson, {
        interactive: false,
        style: {
            color: '#0a2647',
            weight: 2,
            dashArray: '5, 5',
            fillColor: '#0a2647',
            fillOpacity: 0.06
        }
    }).addTo(map);

    L.marker([lat, lng]).addTo(map).bindPopup('Titik Lokasi Kejadian').openPopup();

    setTimeout(function () { map.invalidateSize(); }, 300);
});
</script>
@endpush
@endif
