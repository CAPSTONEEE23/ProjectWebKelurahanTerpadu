@extends('layouts.warga', ['title' => 'Lacak Tiket ' . $permohonan->nomor_tiket])

@section('content')
<div class="max-w-5xl mx-auto space-y-6 sm:space-y-8">

    {{-- Breadcrumb & Header --}}
    <div>
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ route('warga.dashboard') }}" class="hover:text-[#144272] transition">Dashboard</a>
            <span>/</span>
            <a href="{{ route('warga.permohonan.index') }}" class="hover:text-[#144272] transition">Riwayat Permohonan</a>
            <span>/</span>
            <span class="text-[#0a2647] font-semibold">{{ $permohonan->nomor_tiket }}</span>
        </nav>
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-2">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] font-mono tracking-tight">{{ $permohonan->nomor_tiket }}</h2>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $permohonan->status_badge }}">
                        {{ $permohonan->status }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    {{ $permohonan->jenisLayanan->nama_layanan ?? 'Pelayanan Kelurahan' }} &bull; Diajukan pada {{ $permohonan->created_at->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>
            
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('warga.permohonan.tanda-terima', $permohonan->nomor_tiket) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white border border-slate-300 hover:border-[#144272] text-slate-700 hover:text-[#144272] font-bold text-xs shadow-xs transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Tanda Terima</span>
                </a>
                <a href="{{ route('warga.permohonan.index') }}"
                   class="inline-flex items-center gap-1 px-4 py-2.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-xs transition">
                    &larr; Riwayat
                </a>
            </div>
        </div>
    </div>

    @include('components.alert')

    {{-- Alert Catatan Revisi Petugas (jika Perlu Perbaikan atau Ditolak) --}}
    @if($permohonan->status === 'Perlu Perbaikan')
        <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 space-y-2">
            <div class="flex items-center gap-2 font-bold text-xs sm:text-sm">
                <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Perhatian: Permohonan Anda Memerlukan Perbaikan Berkas</span>
            </div>
            <p class="text-xs text-amber-800 leading-relaxed">
                Catatan Petugas Kelurahan: <strong>"{{ $permohonan->catatan_petugas ?? 'Harap periksa kembali berkas yang Anda unggah.' }}"</strong>
            </p>
        </div>
    @elseif($permohonan->status === 'Ditolak')
        <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 space-y-2">
            <div class="flex items-center gap-2 font-bold text-xs sm:text-sm">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Permohonan Ditolak</span>
            </div>
            <p class="text-xs text-rose-800 leading-relaxed">
                Alasan Penolakan: <strong>"{{ $permohonan->catatan_petugas ?? 'Dokumen tidak memenuhi persyaratan yang ditentukan.' }}"</strong>
            </p>
        </div>
    @elseif($permohonan->status === 'Selesai')
        <div class="p-5 sm:p-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 space-y-4 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 font-extrabold text-sm text-emerald-900">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Selamat! Dokumen Surat Keterangan Resmi Anda Telah Terbit</span>
                    </div>
                    <p class="text-xs text-emerald-800 leading-relaxed">
                        Anda dapat langsung mengunduh atau mencetak <strong>Surat Keterangan Resmi Ber-QR Code</strong> di bawah ini, atau mengambil salinan fisik berstempel basah di Loket Pelayanan Kantor Kelurahan Poris Jaya.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('surat.cetak-resmi', $permohonan->nomor_tiket) }}" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak / Unduh Surat Resmi (PDF)</span>
                    </a>
                    @if($permohonan->arsipSurat)
                        <a href="{{ route('verifikasi.surat', $permohonan->arsipSurat->kode_verifikasi) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-emerald-100/60 border border-emerald-300 text-emerald-800 font-bold text-xs transition">
                            <span>Cek Keaslian QR</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            @if($permohonan->arsipSurat)
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-emerald-200/80 text-xs">
                    <div class="bg-white/80 p-3 rounded-xl border border-emerald-200/70">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block">Nomor Register Surat Resmi</span>
                        <span class="font-mono font-extrabold text-slate-900 mt-0.5 block">{{ $permohonan->arsipSurat->nomor_surat_resmi }}</span>
                    </div>
                    <div class="bg-white/80 p-3 rounded-xl border border-emerald-200/70">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block">Kode Verifikasi Elektronik</span>
                        <span class="font-mono font-extrabold text-emerald-800 mt-0.5 block">{{ $permohonan->arsipSurat->kode_verifikasi }}</span>
                    </div>
                    <div class="bg-white/80 p-3 rounded-xl border border-emerald-200/70">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block">Pejabat Penandatangan</span>
                        <span class="font-bold text-slate-900 mt-0.5 block">{{ $permohonan->arsipSurat->penandatangan_nama }}</span>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Stepper Progress Pelacakan Berkas --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4">
        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0a2647] flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            Tahapan Proses Permohonan Surat
        </h3>
        
        @php
            $currentStatus = $permohonan->status;
            $stepIndex = match($currentStatus) {
                'Diajukan' => 1,
                'Perlu Perbaikan' => 1,
                'Diverifikasi' => 2,
                'Menunggu Persetujuan Lurah' => 3,
                'Disetujui' => 3,
                'Diproses' => 3,
                'Selesai' => 4,
                'Ditolak' => 0,
                default => 1,
            };
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 pt-2">
            
            {{-- Step 1 --}}
            <div class="p-4 rounded-xl border {{ $stepIndex >= 1 ? 'border-emerald-300 bg-emerald-50/40' : 'border-slate-200 bg-slate-50' }} space-y-1">
                <div class="flex items-center justify-between">
                    <span class="w-6 h-6 rounded-full {{ $stepIndex >= 1 ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700' }} flex items-center justify-center font-bold text-xs">1</span>
                    @if($stepIndex >= 1)
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    @endif
                </div>
                <h4 class="text-xs font-bold text-slate-900 mt-2">Pengajuan Terkirim</h4>
                <p class="text-[10px] text-slate-500">Warga mengirimkan berkas</p>
            </div>

            {{-- Step 2 --}}
            <div class="p-4 rounded-xl border {{ $stepIndex >= 2 ? 'border-emerald-300 bg-emerald-50/40' : ($stepIndex === 1 && $currentStatus !== 'Perlu Perbaikan' ? 'border-blue-300 bg-blue-50/40' : 'border-slate-200 bg-slate-50') }} space-y-1">
                <div class="flex items-center justify-between">
                    <span class="w-6 h-6 rounded-full {{ $stepIndex >= 2 ? 'bg-emerald-600 text-white' : ($stepIndex === 1 ? 'bg-blue-600 text-white' : 'bg-slate-300 text-slate-700') }} flex items-center justify-center font-bold text-xs">2</span>
                    @if($stepIndex >= 2)
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    @endif
                </div>
                <h4 class="text-xs font-bold text-slate-900 mt-2">Verifikasi Dokumen</h4>
                <p class="text-[10px] text-slate-500">Pemeriksaan syarat oleh petugas</p>
            </div>

            {{-- Step 3 --}}
            <div class="p-4 rounded-xl border {{ $stepIndex >= 3 ? 'border-emerald-300 bg-emerald-50/40' : ($stepIndex === 2 ? 'border-blue-300 bg-blue-50/40' : 'border-slate-200 bg-slate-50') }} space-y-1">
                <div class="flex items-center justify-between">
                    <span class="w-6 h-6 rounded-full {{ $stepIndex >= 3 ? 'bg-emerald-600 text-white' : ($stepIndex === 2 ? 'bg-blue-600 text-white' : 'bg-slate-300 text-slate-700') }} flex items-center justify-center font-bold text-xs">3</span>
                    @if($stepIndex >= 3)
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    @endif
                </div>
                <h4 class="text-xs font-bold text-slate-900 mt-2">Pemrosesan Surat</h4>
                <p class="text-[10px] text-slate-500">Penomoran & penandatanganan</p>
            </div>

            {{-- Step 4 --}}
            <div class="p-4 rounded-xl border {{ $stepIndex >= 4 ? 'border-emerald-400 bg-emerald-50' : 'border-slate-200 bg-slate-50' }} space-y-1">
                <div class="flex items-center justify-between">
                    <span class="w-6 h-6 rounded-full {{ $stepIndex >= 4 ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700' }} flex items-center justify-center font-bold text-xs">4</span>
                    @if($stepIndex >= 4)
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    @endif
                </div>
                <h4 class="text-xs font-bold text-slate-900 mt-2">Selesai & Terbit</h4>
                <p class="text-[10px] text-slate-500">Siap diambil di kantor</p>
            </div>

        </div>
    </div>

    {{-- Detail Data Pemohon & Keperluan --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Data Informasi --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0a2647] flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#144272]"></span>
                Rincian Permohonan Surat
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Nama Pemohon:</span>
                    <p class="font-bold text-slate-800 mt-0.5">{{ $permohonan->pemohon->name ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">NIK Kependudukan:</span>
                    <p class="font-mono font-bold text-[#144272] mt-0.5">{{ $permohonan->pemohon->nik ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Nomor HP / WhatsApp:</span>
                    <p class="font-medium text-slate-700 mt-0.5">{{ $permohonan->pemohon->no_hp ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Wilayah RT / RW:</span>
                    <p class="font-medium text-slate-700 mt-0.5">RT {{ $permohonan->pemohon->rt ?? '001' }} / RW {{ $permohonan->pemohon->rw ?? '001' }}</p>
                </div>
                <div class="sm:col-span-2">
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Alamat Domisili:</span>
                    <p class="font-medium text-slate-700 mt-0.5">{{ $permohonan->pemohon->alamat ?? '-' }}</p>
                </div>
                <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Maksud / Keperluan Surat:</span>
                    <p class="text-slate-800 bg-slate-50 p-3 rounded-xl border border-slate-200 mt-1 leading-relaxed">{{ $permohonan->catatan_pemohon }}</p>
                </div>

                @if(($permohonan->rekomendasi_rt_rw && $permohonan->rekomendasi_rt_rw !== 'Tidak Diperlukan') || $permohonan->catatan_rt_rw)
                    <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Tahap Pengantar Lingkungan (RT &rarr; RW):</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $permohonan->rekomendasi_rt_rw_badge }}">
                                {{ $permohonan->label_pengantar_wilayah }}
                            </span>
                        </div>
                        @if($permohonan->catatan_rt_rw)
                            <p class="text-slate-700 bg-teal-50/60 p-3 rounded-xl border border-teal-200/70 leading-relaxed">
                                <span class="font-bold text-teal-900">Catatan Ketua RT/RW:</span> "{{ $permohonan->catatan_rt_rw }}"
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- Berkas Lampiran --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0a2647] flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Dokumen Terlampir ({{ $permohonan->dokumen->count() }})
            </h3>
            
            <div class="space-y-3">
                @forelse($permohonan->dokumen as $dok)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <span class="font-bold text-slate-800 text-[11px]">{{ $dok->syarat->nama_syarat ?? 'Dokumen' }}</span>
                            <span class="px-1.5 py-0.5 text-[9px] font-bold rounded 
                                {{ $dok->status_validasi === 'Valid' ? 'bg-emerald-100 text-emerald-800' : ($dok->status_validasi === 'Tidak Valid' ? 'bg-rose-100 text-rose-800' : 'bg-slate-200 text-slate-700') }}">
                                {{ $dok->status_validasi }}
                            </span>
                        </div>
                        <p class="text-[10px] text-slate-400 truncate">{{ $dok->nama_file_asli }}</p>
                        @if($dok->status_validasi === 'Tidak Valid' && $dok->catatan_validasi)
                            <div class="p-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 text-[11px] space-y-0.5">
                                <span class="font-bold text-[9px] uppercase tracking-wider text-rose-700 block">Catatan Petugas:</span>
                                <p>{{ $dok->catatan_validasi }}</p>
                            </div>
                        @endif
                        <div class="pt-1 flex items-center justify-between">
                            <span class="text-[9px] text-slate-400 font-mono">{{ round(($dok->ukuran_file ?? 0) / 1024, 1) }} KB</span>
                            <a href="{{ asset('storage/' . $dok->path_file) }}" target="_blank" class="text-[10px] font-bold text-[#144272] hover:underline flex items-center gap-1">
                                <span>Lihat Berkas</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic">Tidak ada dokumen yang diunggah.</p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Riwayat Catatan Aktivitas Sistem --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4">
        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0a2647] flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-[#144272]"></span>
            Log Riwayat Perubahan Status
        </h3>

        <div class="relative pl-6 space-y-5 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
            @forelse($permohonan->riwayatStatus as $log)
                <div class="relative space-y-1">
                    <span class="absolute -left-[27px] top-1 w-3.5 h-3.5 rounded-full bg-[#144272] ring-4 ring-white"></span>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-extrabold text-[#0a2647]">{{ $log->status_baru }}</span>
                        <span class="text-slate-400">&bull;</span>
                        <span class="text-slate-400 text-[11px]">{{ $log->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        @if($log->user)
                            <span class="text-slate-400">&bull;</span>
                            <span class="text-slate-500 font-semibold text-[11px]">Oleh: {{ $log->user->name }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $log->keterangan }}</p>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic">Belum ada riwayat aktivitas.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
