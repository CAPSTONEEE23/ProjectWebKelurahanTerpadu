@extends('layouts.warga', ['title' => 'Detail Pengajuan'])

@section('content')
@php
    $perluRtRw = (bool) ($permohonan->jenisLayanan && $permohonan->jenisLayanan->perlu_pengantar_rt_rw);
    $dokCount = $permohonan->dokumen->count();
    $estimasiHari = $permohonan->jenisLayanan->estimasi_hari ?? 1;

    $badgeRtRwSolid = match ($permohonan->rekomendasi_rt_rw) {
        'Menunggu', 'Menunggu Verifikasi RT', 'Menunggu Verifikasi RW' => 'bg-amber-500 text-white',
        'Disetujui', 'Disetujui RT & RW' => 'bg-emerald-600 text-white',
        'Catatan Khusus' => 'bg-orange-600 text-white',
        'Ditolak RT/RW' => 'bg-rose-600 text-white',
        default => 'bg-slate-600 text-white',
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
                <a href="{{ route('warga.permohonan.index') }}" class="hover:text-[#0a2647] transition-colors">Riwayat Permohonan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $permohonan->nomor_tiket }}</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">
                {{ $permohonan->jenisLayanan->nama_layanan ?? 'Detail Pengajuan Surat' }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Nomor Tiket <strong class="font-mono text-slate-700">{{ $permohonan->nomor_tiket }}</strong> &middot; Diajukan {{ $permohonan->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('warga.permohonan.tanda-terima', $permohonan->nomor_tiket) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                <svg class="w-4 h-4 text-[#0a2647] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Tanda Terima</span>
            </a>
            <a href="{{ route('warga.permohonan.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- Banner Status Kontekstual (Revisi / Ditolak / Selesai) --}}
    @if($permohonan->status === 'Perlu Perbaikan')
        <div class="bg-white rounded-2xl border border-orange-200 shadow-xs p-5 sm:p-6 space-y-3">
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-lg bg-orange-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </span>
                <div class="space-y-1">
                    <h2 class="text-sm font-extrabold text-orange-900">Permohonan Memerlukan Revisi Dokumen</h2>
                    <p class="text-xs text-slate-700 leading-relaxed">
                        @if($permohonan->rekomendasi_rt_rw === 'Ditolak RT/RW')
                            Catatan Pengurus RT/RW: <strong class="text-slate-900">{{ $permohonan->catatan_rt_rw ?? 'Silakan periksa kembali data dan berkas Anda.' }}</strong>
                        @else
                            Catatan Petugas: <strong class="text-slate-900">{{ $permohonan->catatan_petugas ?? 'Silakan periksa kembali kesesuaian dokumen persyaratan yang diunggah.' }}</strong>
                        @endif
                    </p>
                </div>
            </div>
            @include('warga.permohonan._form-perbaikan')
        </div>
    @elseif($permohonan->status === 'Ditolak')
        <div class="bg-white rounded-2xl border border-rose-200 shadow-xs p-5 sm:p-6 flex items-start gap-3">
            <span class="w-9 h-9 rounded-lg bg-rose-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <div class="space-y-1">
                <h2 class="text-sm font-extrabold text-rose-900">Permohonan Ditolak</h2>
                <p class="text-xs text-slate-700 leading-relaxed">
                    Alasan Penolakan: <strong class="text-slate-900">{{ $permohonan->catatan_lurah ?? $permohonan->catatan_petugas ?? $permohonan->catatan_rt_rw ?? 'Dokumen tidak memenuhi persyaratan pelayanan.' }}</strong>
                </p>
            </div>
        </div>
    @elseif($permohonan->status === 'Selesai')
        <div class="bg-white rounded-2xl border border-emerald-200 shadow-xs p-5 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <div class="space-y-0.5">
                        <h2 class="text-sm font-extrabold text-emerald-900">Surat Keterangan Resmi Telah Terbit</h2>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Unduh dokumen surat resmi ber-QR Code di bawah ini atau ambil salinan fisik di loket pelayanan Kelurahan Poris Jaya.
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('surat.cetak-resmi', $permohonan->nomor_tiket) }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#b58942] hover:bg-[#9e7636] text-white font-bold text-xs shadow-2xs transition-colors">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        <span>Unduh / Cetak Surat</span>
                    </a>
                    @if($permohonan->arsipSurat)
                        <a href="{{ route('verifikasi.surat', $permohonan->arsipSurat->kode_verifikasi) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white hover:bg-emerald-50 border border-emerald-300 text-emerald-900 font-semibold text-xs transition-colors">
                            <span>Verifikasi QR</span>
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            @if($permohonan->arsipSurat)
                <div class="bg-white rounded-xl border border-slate-200 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 text-xs">
                    <div class="p-3.5">
                        <span class="text-[11px] text-slate-500 block">Nomor Surat Resmi</span>
                        <span class="font-mono font-bold text-[#0a2647] mt-0.5 block">{{ $permohonan->arsipSurat->nomor_surat_resmi }}</span>
                    </div>
                    <div class="p-3.5">
                        <span class="text-[11px] text-slate-500 block">Kode Verifikasi</span>
                        <span class="font-mono font-bold text-emerald-700 mt-0.5 block">{{ $permohonan->arsipSurat->kode_verifikasi }}</span>
                    </div>
                    <div class="p-3.5">
                        <span class="text-[11px] text-slate-500 block">Penandatangan Surat</span>
                        <span class="font-semibold text-slate-900 mt-0.5 block">{{ $permohonan->arsipSurat->pejabat_penandatangan ?? '-' }}</span>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- ========== TAHAPAN PROSES PELAYANAN (CONNECTED HORIZONTAL STEPPER) ========== --}}
    @php
        $currentStatus = $permohonan->status;
        $rtRwApproved = in_array($permohonan->rekomendasi_rt_rw, ['Disetujui', 'Disetujui RT & RW'], true);
        $penerbitanDesc = ($permohonan->jenisLayanan && $permohonan->jenisLayanan->perlu_persetujuan_lurah)
            ? 'Persetujuan & penomoran'
            : 'Pembuatan & penomoran';

        if ($perluRtRw) {
            $stages = [
                ['label' => 'Pengajuan Terkirim', 'desc' => 'Permohonan diterima'],
                ['label' => 'Pengantar RT/RW', 'desc' => $permohonan->label_pengantar_wilayah],
                ['label' => 'Verifikasi Berkas', 'desc' => 'Pemeriksaan kelengkapan'],
                ['label' => 'Penerbitan Surat', 'desc' => $penerbitanDesc],
                ['label' => 'Surat Selesai', 'desc' => 'Siap diunduh / diambil'],
            ];

            $doneUpTo = match($currentStatus) {
                'Ditolak'                     => 0,
                'Diajukan', 'Perlu Perbaikan' => $rtRwApproved ? 2 : 1,
                'Diverifikasi'                => 3,
                'Menunggu Persetujuan Lurah', 'Disetujui', 'Diproses' => 3,
                'Selesai'                     => 5,
                default                       => 1,
            };
        } else {
            $stages = [
                ['label' => 'Pengajuan Terkirim', 'desc' => 'Permohonan diterima'],
                ['label' => 'Verifikasi Berkas', 'desc' => 'Pemeriksaan kelengkapan'],
                ['label' => 'Penerbitan Surat', 'desc' => $penerbitanDesc],
                ['label' => 'Surat Selesai', 'desc' => 'Siap diunduh / diambil'],
            ];

            $doneUpTo = match($currentStatus) {
                'Ditolak'                     => 0,
                'Diajukan', 'Perlu Perbaikan' => 1,
                'Diverifikasi'                => 2,
                'Menunggu Persetujuan Lurah', 'Disetujui', 'Diproses' => 2,
                'Selesai'                     => 4,
                default                       => 1,
            };
        }

        $activeStage = ($currentStatus === 'Selesai' || $currentStatus === 'Ditolak') ? 0 : ($doneUpTo + 1);
        $totalStages = count($stages);
    @endphp

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs px-5 py-4 space-y-3.5">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-xs sm:text-sm font-extrabold text-slate-800">Tahapan Proses Pelayanan</h2>
            <span class="text-[11px] font-semibold text-slate-500">
                @if($currentStatus === 'Selesai')
                    Semua tahap selesai
                @elseif($currentStatus === 'Ditolak')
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
                    {{-- Garis penghubung ke langkah berikutnya --}}
                    @if(!$isLast)
                        <div class="absolute top-3.5 left-[calc(50%+18px)] right-[calc(-50%+18px)] h-[2px] {{ $lineDone ? 'bg-emerald-600' : 'bg-slate-200' }}"></div>
                    @endif

                    {{-- Lingkaran Nomor / Centang --}}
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

                    {{-- Label & Deskripsi --}}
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

    {{-- ========== RINCIAN PENGAJUAN (8) & DOKUMEN PERSYARATAN (4) ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:items-stretch">

        {{-- Kartu Informasi Pengajuan (Dikelompokkan: Rincian Layanan & Data Pemohon) --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-6">
            <div class="space-y-6">
                <div class="pb-3.5 border-b border-slate-200/80">
                    <h2 class="text-sm font-extrabold text-[#0a2647]">Informasi Pengajuan</h2>
                </div>

                {{-- Sub-bagian 1: Rincian Layanan & Keperluan --}}
                <div class="space-y-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Rincian Layanan</p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                        <div>
                            <dt class="text-[11px] text-slate-500">Nomor Tiket</dt>
                            <dd class="font-mono font-bold text-[#0a2647] mt-0.5">{{ $permohonan->nomor_tiket }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Tanggal Pengajuan</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $permohonan->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Jenis Surat</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $permohonan->jenisLayanan->nama_layanan ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Estimasi Pengerjaan</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $estimasiHari }} Hari Kerja <span class="font-normal text-slate-500">(setelah berkas lengkap)</span></dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] text-slate-500">Petugas Pemeriksa</dt>
                            <dd class="font-medium text-slate-800 mt-0.5">{{ $permohonan->petugas->name ?? 'Menunggu Pemeriksaan Loket' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] text-slate-500">Keperluan Pengajuan</dt>
                            <dd class="text-slate-800 mt-1 leading-relaxed p-3 rounded-lg bg-white border border-slate-300">{{ $permohonan->catatan_pemohon }}</dd>
                        </div>
                    </dl>

                    @if($perluRtRw)
                        <div class="pt-2 space-y-2 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] text-slate-500 font-medium">Status Konfirmasi Wilayah</span>
                                <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold leading-none shadow-2xs {{ $badgeRtRwSolid }}">
                                    {{ $permohonan->label_pengantar_wilayah }}
                                </span>
                            </div>
                            @if($permohonan->catatan_rt_rw)
                                <p class="text-slate-700 leading-relaxed">
                                    <span class="font-bold text-slate-800">Catatan Ketua RT/RW:</span> {{ $permohonan->catatan_rt_rw }}
                                </p>
                            @endif
                        </div>
                    @endif

                    @if($permohonan->catatan_petugas && !in_array($permohonan->status, ['Perlu Perbaikan', 'Ditolak'], true))
                        <div class="pt-1 text-xs">
                            <span class="text-[11px] text-slate-500 block mb-1">Catatan Petugas Kelurahan</span>
                            <p class="text-slate-700 leading-relaxed">{{ $permohonan->catatan_petugas }}</p>
                        </div>
                    @endif

                    @if($permohonan->catatan_lurah && $permohonan->status !== 'Ditolak')
                        <div class="pt-1 text-xs">
                            <span class="text-[11px] text-slate-500 block mb-1">Catatan Lurah Poris Jaya</span>
                            <p class="text-slate-700 leading-relaxed">{{ $permohonan->catatan_lurah }}</p>
                        </div>
                    @endif
                </div>

                {{-- Sub-bagian 2: Data Pemohon --}}
                <div class="pt-5 border-t border-slate-200/80 space-y-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Data Pemohon</p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                        <div>
                            <dt class="text-[11px] text-slate-500">Nama Lengkap</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $permohonan->pemohon->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">NIK Pemohon</dt>
                            <dd class="font-mono font-semibold text-slate-800 mt-0.5">{{ $permohonan->pemohon->masked_nik ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Nomor HP / WhatsApp</dt>
                            <dd class="text-slate-700 mt-0.5">{{ $permohonan->pemohon->no_hp ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Email</dt>
                            <dd class="text-slate-700 mt-0.5 truncate">{{ $permohonan->pemohon->email ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Wilayah Domisili</dt>
                            <dd class="text-slate-700 mt-0.5">RT {{ $permohonan->pemohon->rt ?? '001' }} / RW {{ $permohonan->pemohon->rw ?? '001' }}, Kel. Poris Jaya</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Alamat Domisili</dt>
                            <dd class="text-slate-700 mt-0.5 leading-relaxed">{{ $permohonan->pemohon->alamat ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Info Jam Layanan Loket --}}
            <div class="pt-3.5 border-t border-slate-100 flex items-start gap-2 text-[11px] text-slate-500 leading-relaxed">
                <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>
                    Jam pelayanan loket Kelurahan Poris Jaya: Senin–Jumat pukul 08.00–15.30 WIB.
                </span>
            </div>
        </div>

        {{-- Kartu Dokumen Persyaratan (Dengan Ikon Berkas & Tombol Lihat Rapi) --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="pb-3.5 border-b border-slate-200/80 flex items-center justify-between gap-2">
                    <h2 class="text-sm font-extrabold text-[#0a2647]">Dokumen Persyaratan</h2>
                    @if($dokCount > 0)
                        <span class="text-[11px] text-slate-500 font-semibold">{{ $dokCount }} berkas</span>
                    @endif
                </div>

                @if($dokCount > 0)
                    <div class="space-y-3">
                        @foreach($permohonan->dokumen as $dok)
                            @php
                                $dokBadge = match($dok->status_validasi) {
                                    'Valid'       => 'bg-emerald-600 text-white',
                                    'Tidak Valid' => 'bg-orange-600 text-white',
                                    default       => 'bg-amber-500 text-white',
                                };
                                $dokLabel = $dok->status_validasi === 'Tidak Valid' ? 'Perlu Revisi' : $dok->status_validasi;
                                $ext = strtoupper(pathinfo((string) $dok->nama_file_asli, PATHINFO_EXTENSION) ?: 'FILE');
                                $isPdf = $ext === 'PDF';
                            @endphp
                            <div class="p-3.5 rounded-xl border border-slate-200/90 bg-white space-y-2.5 text-xs">
                                <div class="flex items-start gap-2.5">
                                    {{-- Ikon Berkas Mini Solid --}}
                                    <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 text-[10px] font-extrabold shadow-2xs {{ $isPdf ? 'bg-rose-600 text-white' : 'bg-sky-600 text-white' }}">
                                        {{ $isPdf ? 'PDF' : 'IMG' }}
                                    </span>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-2">
                                            <span class="font-bold text-slate-900 leading-snug">{{ $dok->syarat->nama_syarat ?? 'Dokumen Lampiran' }}</span>
                                            <span class="px-2 py-0.5 text-[10px] font-bold rounded shrink-0 leading-tight {{ $dokBadge }}">
                                                {{ $dokLabel }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ $dok->nama_file_asli }}</p>
                                    </div>
                                </div>

                                @if($dok->status_validasi === 'Tidak Valid' && $dok->catatan_validasi)
                                    <div class="p-2.5 rounded-lg bg-orange-50 border border-orange-200 text-orange-900 text-[11px] space-y-0.5">
                                        <span class="font-bold block">Catatan Petugas:</span>
                                        <p>{{ $dok->catatan_validasi }}</p>
                                    </div>
                                @endif

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                    <span class="text-slate-500">{{ round(($dok->ukuran_file ?? 0) / 1024, 1) }} KB</span>
                                    <a href="{{ route('berkas.permohonan', $dok->id) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors">
                                        <span>Lihat</span>
                                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 px-3 text-center space-y-1 rounded-xl border border-dashed border-slate-300 bg-slate-50/70">
                        <p class="text-xs font-semibold text-slate-700">Dokumen belum diunggah</p>
                        <p class="text-[11px] text-slate-500">Belum terdapat lampiran dokumen persyaratan pada pengajuan ini.</p>
                    </div>
                @endif
            </div>

            @if($dokCount > 0)
                <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 leading-relaxed">
                    Pastikan dokumen terunggah dapat terbaca jelas untuk kelancaran verifikasi berkas.
                </div>
            @endif
        </div>

    </div>

    {{-- ========== RIWAYAT PROSES PELAYANAN ========== --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="pb-3.5 border-b border-slate-200/80">
            <h2 class="text-sm font-extrabold text-[#0a2647]">Riwayat Proses Pelayanan</h2>
        </div>

        <div class="relative pl-6 space-y-5 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-px before:bg-slate-200">
            @forelse($permohonan->riwayatStatus as $log)
                @php
                    $rawKet = trim((string) $log->keterangan);
                    $logTitle = $log->status_baru;
                    $logBody = $rawKet;
                    $actorName = $log->user?->name;

                    if (preg_match('/^\[([^\]]+)\]\s*(.*)$/s', $rawKet, $matches)) {
                        $logTitle = trim($matches[1]);
                        $logBody = trim($matches[2]);
                    }
                @endphp
                <div class="relative space-y-1">
                    <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                        <span class="font-bold text-[#0a2647]">{{ $logTitle }}</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-500 text-[11px]">{{ $log->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        @if($actorName)
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-600 font-semibold text-[11px]">{{ $actorName }}</span>
                        @endif
                    </div>
                    @if($logBody !== '')
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $logBody }}</p>
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum terdapat catatan riwayat proses pelayanan.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
