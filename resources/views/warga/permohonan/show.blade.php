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
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('warga.permohonan.index') }}" class="hover:text-[#0d5c9f] transition-colors">Riwayat Permohonan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $permohonan->nomor_tiket }}</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">
                {{ $permohonan->jenisLayanan->nama_layanan ?? 'Detail Pengajuan Surat' }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Nomor Tiket <strong class="font-mono text-slate-700">{{ $permohonan->nomor_tiket }}</strong> &middot; Diajukan {{ $permohonan->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if(in_array($permohonan->status, ['Diajukan', 'Perlu Perbaikan'], true))
                <form action="{{ route('warga.permohonan.batal', $permohonan->nomor_tiket) }}"
                      method="POST"
                      class="inline"
                      data-confirm-title="Batalkan Pengajuan Surat?"
                      data-confirm-message="Permohonan {{ $permohonan->nomor_tiket }} akan dibatalkan dan tidak dapat dilanjutkan kembali. Yakin ingin membatalkan?"
                      data-confirm-btn="Ya, Batalkan"
                      data-confirm-type="danger">
                    @csrf
                    @method('PUT')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs shadow-2xs transition-colors cursor-pointer">
                        <span>Batalkan Pengajuan</span>
                    </button>
                </form>
            @endif
            <button type="button"
                    id="btn-open-riwayat-warga"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors cursor-pointer"
                    title="Lihat riwayat proses pelayanan">
                <svg class="w-4 h-4 text-slate-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Proses</span>
                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold leading-none">{{ $permohonan->riwayatStatus->count() }}</span>
            </button>
            @if(!$permohonan->dibatalkanPemohon() && $permohonan->status !== 'Ditolak')
                <a href="{{ route('warga.permohonan.tanda-terima', $permohonan->nomor_tiket) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                    <svg class="w-4 h-4 text-slate-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Tanda Terima</span>
                </a>
            @endif
            <a href="{{ route('warga.permohonan.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- Banner Status Kontekstual (Revisi / Ditolak / Selesai) --}}
    @if($permohonan->status === 'Perlu Perbaikan')
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-3">
            <div class="space-y-1">
                <h2 class="text-sm font-bold text-slate-900">Permohonan Memerlukan Revisi Dokumen</h2>
                <p class="text-xs text-slate-600 leading-relaxed">
                    @if($permohonan->rekomendasi_rt_rw === 'Ditolak RT/RW')
                        Catatan Pengurus RT/RW: <strong class="text-slate-900">{{ $permohonan->catatan_rt_rw ?? 'Silakan periksa kembali data dan berkas Anda.' }}</strong>
                    @else
                        Catatan Petugas: <strong class="text-slate-900">{{ $permohonan->catatan_petugas ?? 'Silakan periksa kembali kesesuaian dokumen persyaratan yang diunggah.' }}</strong>
                    @endif
                </p>
            </div>
            @include('warga.permohonan._form-perbaikan')
        </div>
    @elseif(in_array($permohonan->status, ['Ditolak', 'Dibatalkan'], true))
        @php
            $dibatalkanMandiri = $permohonan->dibatalkanPemohon();
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-1">
            <h2 class="text-sm font-bold text-slate-900">{{ $dibatalkanMandiri ? 'Permohonan Dibatalkan' : 'Permohonan Ditolak' }}</h2>
            <p class="text-xs text-slate-600 leading-relaxed">
                {{ $dibatalkanMandiri ? 'Keterangan:' : 'Alasan Penolakan:' }} <strong class="text-slate-900">{{ $permohonan->catatan_lurah ?? $permohonan->catatan_petugas ?? $permohonan->catatan_rt_rw ?? 'Dokumen tidak memenuhi persyaratan pelayanan.' }}</strong>
            </p>
        </div>
    @elseif($permohonan->status === 'Selesai')
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-0.5">
                    <h2 class="text-sm font-bold text-slate-900">Surat Keterangan Resmi Telah Terbit</h2>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Unduh dokumen surat resmi ber-QR Code di bawah ini atau ambil salinan fisik di loket pelayanan Kelurahan Poris Jaya.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('surat.cetak-resmi', $permohonan->nomor_tiket) }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs shadow-2xs transition-colors">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        <span>Unduh / Cetak Surat</span>
                    </a>
                    @if($permohonan->arsipSurat)
                        <a href="{{ route('verifikasi.surat', $permohonan->arsipSurat->kode_verifikasi) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold text-xs transition-colors">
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
                        <span class="font-mono font-bold text-slate-900 mt-0.5 block">{{ $permohonan->arsipSurat->nomor_surat_resmi }}</span>
                    </div>
                    <div class="p-3.5">
                        <span class="text-[11px] text-slate-500 block">Kode Verifikasi</span>
                        <span class="font-mono font-bold text-slate-900 mt-0.5 block">{{ $permohonan->arsipSurat->kode_verifikasi }}</span>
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
        $perluLurah = (bool) ($permohonan->jenisLayanan && $permohonan->jenisLayanan->perlu_persetujuan_lurah);

        $verifikasiDesc = match($currentStatus) {
            'Perlu Perbaikan' => 'Perlu perbaikan berkas',
            'Diverifikasi', 'Menunggu Persetujuan Lurah', 'Disetujui', 'Diproses', 'Selesai' => 'Berkas lengkap & valid',
            'Ditolak' => 'Permohonan ditolak',
            'Dibatalkan' => 'Dibatalkan oleh pemohon',
            default => 'Pemeriksaan loket',
        };

        $pengesahanLabel = $perluLurah ? 'Persetujuan Lurah' : 'Penerbitan Surat';
        $pengesahanDesc = $perluLurah
            ? match($currentStatus) {
                'Menunggu Persetujuan Lurah' => 'Menunggu pengesahan',
                'Disetujui', 'Diproses'      => 'Disetujui, sedang diterbitkan',
                'Selesai'                    => 'Telah disahkan Lurah',
                default                      => 'Pengesahan pimpinan',
            }
            : match($currentStatus) {
                'Disetujui', 'Diproses'      => 'Sedang diterbitkan',
                'Selesai'                    => 'Nomor surat diterbitkan',
                default                      => 'Pembuatan & penomoran',
            };

        $selesaiDesc = in_array($currentStatus, ['Disetujui', 'Diproses'], true)
            ? 'Sedang diterbitkan loket'
            : 'Surat siap diunduh / diambil';

        if ($perluRtRw) {
            $stages = [
                ['label' => 'Diajukan', 'desc' => 'Tercatat di sistem'],
                ['label' => 'Pengantar RT/RW', 'desc' => $permohonan->label_pengantar_wilayah],
                ['label' => 'Verifikasi Berkas', 'desc' => $verifikasiDesc],
                ['label' => $pengesahanLabel, 'desc' => $pengesahanDesc],
                ['label' => 'Selesai', 'desc' => $selesaiDesc],
            ];

            $doneUpTo = match($currentStatus) {
                'Ditolak', 'Dibatalkan'                       => 0,
                'Diajukan', 'Perlu Perbaikan'                 => $rtRwApproved ? 2 : 1,
                'Diverifikasi', 'Menunggu Persetujuan Lurah'  => 3,
                'Disetujui', 'Diproses'                       => 4,
                'Selesai'                                     => 5,
                default                                       => 1,
            };
        } else {
            $stages = [
                ['label' => 'Diajukan', 'desc' => 'Tercatat di sistem'],
                ['label' => 'Verifikasi Berkas', 'desc' => $verifikasiDesc],
                ['label' => $pengesahanLabel, 'desc' => $pengesahanDesc],
                ['label' => 'Selesai', 'desc' => $selesaiDesc],
            ];

            $doneUpTo = match($currentStatus) {
                'Ditolak', 'Dibatalkan'                       => 0,
                'Diajukan', 'Perlu Perbaikan'                 => 1,
                'Diverifikasi', 'Menunggu Persetujuan Lurah'  => 2,
                'Disetujui', 'Diproses'                       => 3,
                'Selesai'                                     => 4,
                default                                       => 1,
            };
        }

        $activeStage = $permohonan->sudahBerakhir() ? 0 : ($doneUpTo + 1);
        $totalStages = count($stages);
    @endphp

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs px-5 py-4 space-y-3.5">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-xs sm:text-sm font-bold text-slate-900">Tahapan Proses Pelayanan</h2>
            <span class="text-[11px] font-semibold text-slate-500">
                @if($currentStatus === 'Selesai')
                    Semua tahap selesai
                @elseif($currentStatus === 'Dibatalkan')
                    Dibatalkan oleh pemohon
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
                    <h2 class="text-[15px] font-bold text-slate-900">Informasi Pengajuan</h2>
                </div>

                {{-- Sub-bagian 1: Rincian Layanan & Keperluan --}}
                <div class="space-y-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Rincian Layanan</p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Nomor Tiket</dt>
                            <dd class="font-mono text-[13px] font-semibold text-slate-900 mt-1">{{ $permohonan->nomor_tiket }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Tanggal Pengajuan</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Jenis Surat</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->jenisLayanan->nama_layanan ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Estimasi Pengerjaan</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">
                                {{ $estimasiHari }} Hari Kerja <span class="font-normal text-slate-500">(setelah berkas lengkap)</span>
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-normal text-slate-500">Posisi Berkas Saat Ini</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->posisi_berkas }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-normal text-slate-500">Keperluan Pengajuan</dt>
                            <dd class="text-[13px] font-normal text-slate-800 mt-1.5 leading-relaxed px-3.5 py-2.5 rounded-lg bg-slate-50/70 border border-slate-200">{{ $permohonan->catatan_pemohon }}</dd>
                        </div>
                        @if(!empty($permohonan->data_tambahan['nama_usaha']))
                            <div>
                                <dt class="text-xs font-normal text-slate-500">Nama Usaha</dt>
                                <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->data_tambahan['nama_usaha'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-normal text-slate-500">Jenis / Bidang Usaha</dt>
                                <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->data_tambahan['jenis_usaha'] ?? '-' }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-normal text-slate-500">Alamat Lokasi Usaha</dt>
                                <dd class="text-[13px] font-medium text-slate-900 mt-1 leading-relaxed">{{ $permohonan->data_tambahan['alamat_usaha'] ?? '-' }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if($perluRtRw && ($permohonan->catatan_rt_rw || $permohonan->pengantarRtRwSelesai()))
                        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1 min-w-0">
                                <span class="text-xs font-normal text-slate-500 block">Pengantar Wilayah RT/RW</span>
                                <p class="text-[13px] font-medium text-slate-900 leading-relaxed">
                                    {{ $permohonan->catatan_rt_rw ?: 'Pengantar wilayah RT/RW telah disahkan.' }}
                                </p>
                            </div>
                            @if($permohonan->pengantarRtRwSelesai() && !$permohonan->dibatalkanPemohon())
                                <a href="{{ route('surat.pengantar-rtrw', $permohonan->nomor_tiket) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-xs transition-colors shrink-0 self-start sm:self-center">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span>Surat Pengantar RT/RW</span>
                                </a>
                            @endif
                        </div>
                    @endif

                    @if($permohonan->catatan_petugas && !in_array($permohonan->status, ['Perlu Perbaikan', 'Ditolak', 'Dibatalkan'], true))
                        <div class="pt-1 space-y-1">
                            <span class="text-xs font-normal text-slate-500 block">Catatan Petugas Kelurahan</span>
                            <p class="text-[13px] font-medium text-slate-900 leading-relaxed">{{ $permohonan->catatan_petugas }}</p>
                        </div>
                    @endif

                    @if($permohonan->catatan_lurah && !in_array($permohonan->status, ['Ditolak', 'Dibatalkan'], true))
                        <div class="pt-1 space-y-1">
                            <span class="text-xs font-normal text-slate-500 block">Catatan Lurah Poris Jaya</span>
                            <p class="text-[13px] font-medium text-slate-900 leading-relaxed">{{ $permohonan->catatan_lurah }}</p>
                        </div>
                    @endif
                </div>

                {{-- Sub-bagian 2: Data Pemohon --}}
                <div class="pt-5 border-t border-slate-200/80 space-y-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Data Pemohon</p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Nama Lengkap</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->pemohon->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">NIK Pemohon</dt>
                            <dd class="font-mono text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->pemohon->nik ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Nomor HP / WhatsApp</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->pemohon->no_hp ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Email</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1 truncate">{{ $permohonan->pemohon->email ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Wilayah Domisili</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">RT {{ $permohonan->pemohon->rt ?? '001' }} / RW {{ $permohonan->pemohon->rw ?? '001' }}, Kel. Poris Jaya</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Alamat Domisili</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1 leading-relaxed">{{ $permohonan->pemohon->alamat ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Info Jam Layanan Loket --}}
            <div class="pt-3.5 border-t border-slate-100 flex items-start gap-2 text-xs text-slate-500 leading-relaxed">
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
                    <h2 class="text-[15px] font-bold text-slate-900">Dokumen Persyaratan</h2>
                    @if($dokCount > 0)
                        <span class="text-xs text-slate-500 font-medium">{{ $dokCount }} berkas</span>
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
                            <div class="p-3.5 rounded-xl border border-slate-200/90 bg-white space-y-2.5">
                                <div class="flex items-start gap-3">
                                    {{-- Ikon Berkas Dokumen (Seragam dengan Form Pengajuan) --}}
                                    <div class="w-8 h-10 shrink-0 {{ $isPdf ? 'text-slate-900' : 'text-[#0d5c9f]' }}">
                                        <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.4"/>
                                            <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V19H2V14Z" fill="currentColor"/>
                                            <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                                            <path d="M13 30H35M13 38H35M13 45H25" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                                        </svg>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-2">
                                            <span class="text-[13px] font-semibold text-slate-900 leading-snug">{{ $dok->syarat->nama_syarat ?? 'Dokumen Lampiran' }}</span>
                                            <span class="px-2 py-0.5 text-[10px] font-bold rounded shrink-0 leading-tight {{ $dokBadge }}">
                                                {{ $dokLabel }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-500 truncate mt-0.5">{{ $dok->nama_file_asli }}</p>
                                    </div>
                                </div>

                                @if($dok->status_validasi === 'Tidak Valid' && $dok->catatan_validasi)
                                    <div class="p-2.5 rounded-lg bg-orange-50 border border-orange-200 text-orange-900 text-xs space-y-0.5">
                                        <span class="font-semibold block">Catatan Petugas:</span>
                                        <p>{{ $dok->catatan_validasi }}</p>
                                    </div>
                                @endif

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <span class="text-slate-500">{{ round(($dok->ukuran_file ?? 0) / 1024, 1) }} KB</span>
                                    <a href="{{ route('berkas.permohonan', $dok->id) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-slate-300 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-xs transition-colors">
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
                        <p class="text-[13px] font-semibold text-slate-700">Dokumen belum diunggah</p>
                        <p class="text-xs text-slate-500">Belum terdapat lampiran dokumen persyaratan pada pengajuan ini.</p>
                    </div>
                @endif
            </div>

            @if($dokCount > 0)
                <div class="pt-3 border-t border-slate-100 text-xs text-slate-500 leading-relaxed">
                    Pastikan dokumen terunggah dapat terbaca jelas untuk kelancaran verifikasi berkas.
                </div>
            @endif
        </div>

    </div>

</div>

{{-- ========== MODAL POP-UP RIWAYAT PROSES PELAYANAN ========== --}}
<div id="modal-riwayat-warga"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-riwayat-warga-title"
     class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[1px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[82vh] flex flex-col overflow-hidden">
        {{-- Header Modal --}}
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#0d5c9f]">Jejak Aktivitas</p>
                <h3 id="modal-riwayat-warga-title" class="text-sm sm:text-base font-bold text-slate-900 mt-0.5">
                    Riwayat Proses Pelayanan
                </h3>
            </div>
            <button type="button"
                    id="btn-close-riwayat-warga"
                    aria-label="Tutup riwayat proses pelayanan"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Isi Modal (Scrollable) --}}
        <div class="p-5 overflow-y-auto flex-1">
            @if($permohonan->riwayatStatus->isNotEmpty())
                <div class="relative pl-6 space-y-4 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @foreach($permohonan->riwayatStatus as $log)
                        @php
                            $rawKet = trim((string) $log->keterangan);
                            $logTitle = $log->status_baru;
                            $logBody = $rawKet;
                            $actorRoleLabel = match (true) {
                                $log->user?->isLurah() => 'Lurah Poris Jaya',
                                $log->user?->isRtRw() => 'Pengurus RT/RW',
                                $log->user?->isPetugas() || $log->user?->isAdmin() => 'Petugas Kelurahan',
                                $log->user?->isWarga() => 'Pemohon',
                                default => null,
                            };

                            if (preg_match('/^\[([^\]]+)\]\s*(.*)$/s', $rawKet, $matches)) {
                                $logTitle = trim($matches[1]);
                                $logBody = trim($matches[2]);
                            }
                        @endphp
                        <div class="relative space-y-1.5">
                            <span class="absolute -left-[22px] top-1.5 w-3 h-3 rounded-full bg-[#0d5c9f] ring-4 ring-white"></span>
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                                <span class="font-bold text-slate-900">{{ $logTitle }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500">
                                {{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB
                                @if($actorRoleLabel)
                                    &middot; <strong class="text-slate-700">{{ $actorRoleLabel }}</strong>
                                @endif
                            </p>
                            @if($logBody !== '')
                                <p class="text-xs text-slate-600 leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-200/80">
                                    {{ $logBody }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 text-center py-8">Belum terdapat catatan riwayat proses pelayanan.</p>
            @endif
        </div>

        {{-- Footer Modal --}}
        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/70 flex justify-end shrink-0">
            <button type="button"
                    id="btn-tutup-riwayat-warga"
                    class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modal-riwayat-warga');
        const openBtn = document.getElementById('btn-open-riwayat-warga');
        const closeBtn = document.getElementById('btn-close-riwayat-warga');
        const tutupBtn = document.getElementById('btn-tutup-riwayat-warga');

        function openModal() {
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        openBtn?.addEventListener('click', openModal);
        closeBtn?.addEventListener('click', closeModal);
        tutupBtn?.addEventListener('click', closeModal);

        modal?.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    });
</script>
@endsection
