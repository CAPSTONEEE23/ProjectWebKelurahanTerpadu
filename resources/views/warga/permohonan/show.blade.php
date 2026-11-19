@extends('layouts.warga', ['title' => 'Detail Pengajuan ' . $permohonan->nomor_tiket])

@section('content')
@php
    $perluRtRw = (bool) ($permohonan->jenisLayanan && $permohonan->jenisLayanan->perlu_pengantar_rt_rw);
    $dokCount = $permohonan->dokumen->count();
    $estimasiHari = $permohonan->jenisLayanan->estimasi_hari ?? 1;
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Page Header Standar --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Riwayat Permohonan', 'url' => route('warga.permohonan.index')],
            ['label' => $permohonan->nomor_tiket],
        ]"
        title="Detail Pengajuan Surat"
        :description="'Nomor Tiket ' . $permohonan->nomor_tiket . ' — ' . ($permohonan->jenisLayanan->nama_layanan ?? 'Pelayanan Kelurahan')"
    >
        <x-slot:actions>
            <a href="{{ route('warga.permohonan.tanda-terima', $permohonan->nomor_tiket) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak Tanda Terima</span>
            </a>
            <a href="{{ route('warga.permohonan.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <span>Kembali</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('components.alert')

    {{-- Pemberitahuan Revisi / Penolakan / Penerbitan Surat --}}
    @if($permohonan->status === 'Perlu Perbaikan')
        <div class="p-4 sm:p-5 rounded-xl bg-orange-50 border border-orange-200 text-orange-950 space-y-1.5">
            <div class="flex items-center gap-2 font-bold text-xs sm:text-sm text-orange-900">
                <svg class="w-5 h-5 text-orange-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>Permohonan Memerlukan Revisi Dokumen</span>
            </div>
            <p class="text-xs text-orange-900 leading-relaxed">
                @if($permohonan->rekomendasi_rt_rw === 'Ditolak RT/RW')
                    Catatan Pengurus RT/RW: <strong>{{ $permohonan->catatan_rt_rw ?? 'Silakan periksa kembali data dan berkas Anda.' }}</strong>
                @else
                    Catatan Petugas: <strong>{{ $permohonan->catatan_petugas ?? 'Silakan periksa kembali kesesuaian dokumen persyaratan yang diunggah.' }}</strong>
                @endif
            </p>
            @include('warga.permohonan._form-perbaikan')
        </div>
    @elseif($permohonan->status === 'Ditolak')
        <div class="p-4 sm:p-5 rounded-xl bg-rose-50 border border-rose-200 text-rose-950 space-y-1.5">
            <div class="flex items-center gap-2 font-bold text-xs sm:text-sm text-rose-900">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Permohonan Ditolak</span>
            </div>
            <p class="text-xs text-rose-900 leading-relaxed">
                Alasan Penolakan: <strong>{{ $permohonan->catatan_lurah ?? $permohonan->catatan_petugas ?? $permohonan->catatan_rt_rw ?? 'Dokumen tidak memenuhi persyaratan pelayanan.' }}</strong>
            </p>
        </div>
    @elseif($permohonan->status === 'Selesai')
        <div class="p-5 rounded-xl bg-emerald-50/80 border border-emerald-200 text-emerald-950 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 font-bold text-sm text-emerald-900">
                        <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Surat Keterangan Resmi Telah Terbit</span>
                    </div>
                    <p class="text-xs text-emerald-800 leading-relaxed">
                        Anda dapat mengunduh dokumen surat resmi ber-QR Code di bawah ini atau mengambil salinan fisik di loket pelayanan Kelurahan Poris Jaya.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('surat.cetak-resmi', $permohonan->nomor_tiket) }}" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        <span>Unduh / Cetak Surat Resmi</span>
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
                <div class="bg-white rounded-lg border border-emerald-200/80 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-emerald-100 text-xs">
                    <div class="p-3.5">
                        <span class="text-[11px] text-slate-500 block">Nomor Surat Resmi</span>
                        <span class="font-bold text-slate-900 mt-0.5 block">{{ $permohonan->arsipSurat->nomor_surat_resmi }}</span>
                    </div>
                    <div class="p-3.5">
                        <span class="text-[11px] text-slate-500 block">Kode Verifikasi</span>
                        <span class="font-bold text-emerald-700 mt-0.5 block">{{ $permohonan->arsipSurat->kode_verifikasi }}</span>
                    </div>
                    <div class="p-3.5">
                        <span class="text-[11px] text-slate-500 block">Pejabat Penandatangan</span>
                        <span class="font-semibold text-slate-900 mt-0.5 block">{{ $permohonan->arsipSurat->pejabat_penandatangan ?? '-' }}</span>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Tahapan Proses Pelayanan --}}
    @php
        $currentStatus = $permohonan->status;
        $rtRwApproved = in_array($permohonan->rekomendasi_rt_rw, ['Disetujui', 'Disetujui RT & RW'], true);

        if ($perluRtRw) {
            $stages = [
                ['label' => 'Pengajuan Dikirim', 'desc' => 'Permohonan tercatat'],
                ['label' => 'Konfirmasi Wilayah', 'desc' => $permohonan->label_pengantar_wilayah],
                ['label' => 'Verifikasi Kelurahan', 'desc' => 'Pemeriksaan berkas'],
                ['label' => 'Pemrosesan Surat', 'desc' => 'Pengesahan pejabat'],
                ['label' => 'Selesai / Terbit', 'desc' => 'Surat siap diunduh'],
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
                ['label' => 'Pengajuan Dikirim', 'desc' => 'Permohonan tercatat'],
                ['label' => 'Verifikasi Kelurahan', 'desc' => 'Pemeriksaan berkas'],
                ['label' => 'Pemrosesan Surat', 'desc' => 'Pengesahan pejabat'],
                ['label' => 'Selesai / Terbit', 'desc' => 'Surat siap diunduh'],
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
    @endphp

    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Tahapan Proses Pelayanan</h2>
        </div>

        <div class="grid grid-cols-1 {{ $perluRtRw ? 'sm:grid-cols-5' : 'sm:grid-cols-4' }} gap-3">
            @foreach($stages as $idx => $stage)
                @php
                    $num = $idx + 1;
                    $isDone = $num <= $doneUpTo;
                    $isActive = $num === $activeStage;
                @endphp
                <div class="p-3.5 rounded-lg border {{ $isDone ? 'border-emerald-200 bg-emerald-50/50' : ($isActive ? 'border-[#144272]/30 bg-slate-50' : 'border-slate-200 bg-white') }} space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center font-bold text-xs {{ $isDone ? 'bg-emerald-600 text-white' : ($isActive ? 'bg-[#0a2647] text-white' : 'bg-slate-200 text-slate-600') }}">
                            {{ $num }}
                        </span>
                        @if($isDone)
                            <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        @endif
                    </div>
                    <p class="text-xs font-bold text-slate-900 pt-0.5">{{ $stage['label'] }}</p>
                    <p class="text-[11px] text-slate-500 leading-snug">{{ $stage['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Rincian Pengajuan & Dokumen Persyaratan --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:items-stretch">

        {{-- Kartu Informasi Pengajuan --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5 sm:p-6 flex flex-col justify-between gap-5">
            <div class="space-y-5">
                <div class="pb-3 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-slate-900">Informasi Pengajuan</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold border {{ $permohonan->status_badge }}">
                        {{ $permohonan->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-500 block">Nomor Tiket</span>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $permohonan->nomor_tiket }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Tanggal Pengajuan</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $permohonan->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Jenis Surat</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $permohonan->jenisLayanan->nama_layanan ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Estimasi Pengerjaan</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $estimasiHari }} Hari Kerja <span class="font-normal text-slate-500">(setelah berkas lengkap)</span></p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Petugas Pemeriksa</span>
                        <p class="text-slate-700 mt-0.5">{{ $permohonan->petugas->name ?? 'Menunggu Pemeriksaan Loket' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Nama Pemohon</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $permohonan->pemohon->name ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">NIK Pemohon</span>
                        <p class="font-semibold text-slate-700 mt-0.5">{{ $permohonan->pemohon->masked_nik ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Nomor HP / WhatsApp</span>
                        <p class="text-slate-700 mt-0.5">{{ $permohonan->pemohon->no_hp ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Email Pemohon</span>
                        <p class="text-slate-700 mt-0.5 truncate">{{ $permohonan->pemohon->email ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Wilayah Domisili</span>
                        <p class="text-slate-700 mt-0.5">RT {{ $permohonan->pemohon->rt ?? '001' }} / RW {{ $permohonan->pemohon->rw ?? '001' }}, Kel. Poris Jaya</p>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-slate-500 block">Alamat Domisili</span>
                        <p class="text-slate-700 mt-0.5">{{ $permohonan->pemohon->alamat ?? '-' }}</p>
                    </div>

                    <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                        <span class="text-slate-500 block mb-1">Keperluan Pengajuan</span>
                        <p class="text-slate-800 leading-relaxed">{{ $permohonan->catatan_pemohon }}</p>
                    </div>

                    @if($perluRtRw)
                        <div class="sm:col-span-2 pt-3 border-t border-slate-100 space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-slate-500">Status Konfirmasi Wilayah</span>
                                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $permohonan->rekomendasi_rt_rw_badge }}">
                                    {{ $permohonan->label_pengantar_wilayah }}
                                </span>
                            </div>
                            @if($permohonan->catatan_rt_rw)
                                <p class="text-slate-700 leading-relaxed">
                                    <span class="font-semibold text-slate-800">Catatan Ketua RT/RW:</span> {{ $permohonan->catatan_rt_rw }}
                                </p>
                            @endif
                        </div>
                    @endif

                    @if($permohonan->catatan_petugas && !in_array($permohonan->status, ['Perlu Perbaikan', 'Ditolak'], true))
                        <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                            <span class="text-slate-500 block mb-1">Catatan Petugas Kelurahan</span>
                            <p class="text-slate-700 leading-relaxed">{{ $permohonan->catatan_petugas }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Keterangan Informasi Layanan di Dasar Kartu --}}
            <div class="pt-3 border-t border-slate-100 flex items-start gap-2 text-[11px] text-slate-500 leading-relaxed">
                <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>
                    Estimasi waktu pengerjaan dihitung setelah seluruh berkas persyaratan dinyatakan lengkap dan valid. Jam pelayanan loket Kelurahan Poris Jaya: Senin–Jumat pukul 08.00–15.30 WIB.
                </span>
            </div>
        </div>

        {{-- Kartu Dokumen Persyaratan --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="pb-3 border-b border-slate-200 flex items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-slate-900">Dokumen Persyaratan</h2>
                    @if($dokCount > 0)
                        <span class="text-xs text-slate-500 font-medium">{{ $dokCount }} berkas</span>
                    @endif
                </div>

                @if($dokCount > 0)
                    <div class="divide-y divide-slate-200">
                        @foreach($permohonan->dokumen as $dok)
                            @php
                                $dokBadge = match($dok->status_validasi) {
                                    'Valid'       => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                    'Tidak Valid' => 'bg-orange-50 text-orange-800 border-orange-200',
                                    default       => 'bg-amber-50 text-amber-800 border-amber-200',
                                };
                                $dokLabel = $dok->status_validasi === 'Tidak Valid' ? 'Perlu Revisi' : $dok->status_validasi;
                            @endphp
                            <div class="py-3.5 first:pt-0 last:pb-0 space-y-2 text-xs">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-semibold text-slate-900 leading-snug">{{ $dok->syarat->nama_syarat ?? 'Dokumen Lampiran' }}</span>
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded border shrink-0 {{ $dokBadge }}">
                                        {{ $dokLabel }}
                                    </span>
                                </div>

                                <p class="text-[11px] text-slate-500 truncate">{{ $dok->nama_file_asli }}</p>

                                @if($dok->status_validasi === 'Tidak Valid' && $dok->catatan_validasi)
                                    <div class="p-2.5 rounded-md bg-orange-50 border border-orange-200 text-orange-900 text-[11px] space-y-0.5">
                                        <span class="font-semibold block">Catatan Petugas:</span>
                                        <p>{{ $dok->catatan_validasi }}</p>
                                    </div>
                                @endif

                                <div class="pt-0.5 flex items-center justify-between text-[11px]">
                                    <span class="text-slate-400">{{ round(($dok->ukuran_file ?? 0) / 1024, 1) }} KB</span>
                                    <a href="{{ route('berkas.permohonan', $dok->id) }}" target="_blank"
                                       class="font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors inline-flex items-center gap-1">
                                        <span>Lihat Dokumen</span>
                                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-6 px-3 text-center space-y-1">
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

    {{-- Riwayat Proses Pelayanan --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4">
        <div class="pb-3 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-900">Riwayat Proses Pelayanan</h2>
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
                        <span class="font-bold text-slate-900">{{ $logTitle }}</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-500 text-[11px]">{{ $log->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        @if($actorName)
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-600 font-medium text-[11px]">{{ $actorName }}</span>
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
