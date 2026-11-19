@php
    $isRt = !empty($nomorRt);
    $tahapRtSelesai = in_array($permohonan->rekomendasi_rt_rw, ['Menunggu Verifikasi RW', 'Disetujui', 'Disetujui RT & RW']);
    $tahapRwSelesai = in_array($permohonan->rekomendasi_rt_rw, ['Disetujui', 'Disetujui RT & RW']);
@endphp
@extends('layouts.rtrw', ['title' => 'Detail Permohonan — ' . $permohonan->nomor_tiket])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-sm text-slate-400 mb-1">
                <a href="{{ route('rtrw.dashboard') }}" class="hover:text-navy-900 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('rtrw.permohonan.index') }}" class="hover:text-navy-900 transition">Verifikasi Permohonan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $permohonan->nomor_tiket }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    {{ $permohonan->jenisLayanan->nama_layanan ?? 'Detail Permohonan Surat' }}
                </h1>
                <span class="px-3 py-1 rounded-full text-sm font-extrabold border {{ $permohonan->rekomendasi_rt_rw_badge }}">
                    {{ $permohonan->label_pengantar_wilayah }}
                </span>
                <span class="px-3 py-1 rounded-full text-sm font-extrabold border {{ $permohonan->status_badge }}">
                    Status Kelurahan: {{ $permohonan->status }}
                </span>
            </div>
        </div>

        <a href="{{ route('rtrw.permohonan.index') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-sm shadow-2xs transition self-start">
            <span>&larr; Kembali</span>
        </a>
    </div>

    @include('components.alert')

    {{-- Tahapan Proses Pengantar --}}
    @if($permohonan->rekomendasi_rt_rw !== 'Tidak Diperlukan')
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-2xs">
            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-3">
                Tahapan Verifikasi Berjenjang
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                <div class="p-3.5 rounded-2xl border {{ $tahapRtSelesai ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-200 text-amber-900' }} flex items-center gap-3">
                    <span class="w-7 h-7 rounded-xl {{ $tahapRtSelesai ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-slate-950' }} flex items-center justify-center font-extrabold shrink-0">
                        {{ $tahapRtSelesai ? '✓' : '1' }}
                    </span>
                    <div>
                        <span class="font-extrabold block">1. Verifikasi Tingkat RT</span>
                        <span class="text-xs opacity-80">{{ $tahapRtSelesai ? 'Telah diverifikasi pengurus RT' : 'Menunggu pemeriksaan pengurus RT' }}</span>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl border {{ $tahapRwSelesai ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : ($tahapRtSelesai ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-slate-50 border-slate-200 text-slate-500') }} flex items-center gap-3">
                    <span class="w-7 h-7 rounded-xl {{ $tahapRwSelesai ? 'bg-emerald-600 text-white' : ($tahapRtSelesai ? 'bg-amber-500 text-slate-950' : 'bg-slate-200 text-slate-600') }} flex items-center justify-center font-extrabold shrink-0">
                        {{ $tahapRwSelesai ? '✓' : '2' }}
                    </span>
                    <div>
                        <span class="font-extrabold block">2. Pengesahan Tingkat RW</span>
                        <span class="text-xs opacity-80">{{ $tahapRwSelesai ? 'Telah disahkan pengurus RW' : ($tahapRtSelesai ? 'Menunggu pengesahan pengurus RW' : 'Menunggu verifikasi RT selesai') }}</span>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl border {{ $permohonan->status === 'Selesai' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-slate-50 border-slate-200 text-slate-600' }} flex items-center gap-3">
                    <span class="w-7 h-7 rounded-xl {{ $permohonan->status === 'Selesai' ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700' }} flex items-center justify-center font-extrabold shrink-0">
                        3
                    </span>
                    <div>
                        <span class="font-extrabold block">3. Penerbitan Kelurahan</span>
                        <span class="text-xs opacity-80">Status: {{ $permohonan->status }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Kolom Kiri (8 Cols): Identitas Pemohon, Dokumen, & Riwayat --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- Identitas Pemohon --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-navy-900"></span>
                        <h2 class="text-[0.9375rem] font-extrabold text-slate-900 uppercase tracking-wider">Identitas Pemohon</h2>
                    </div>
                    <span class="text-xs font-mono text-slate-400">Tiket #{{ $permohonan->nomor_tiket }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-xs font-bold uppercase tracking-wider block">Nama Lengkap</span>
                        <p class="font-bold text-slate-900 text-[0.9375rem] mt-0.5">{{ trim(preg_replace('/\s*\(.*?\)\s*/', '', $permohonan->pemohon->name ?? '-')) }}</p>
                    </div>
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-xs font-bold uppercase tracking-wider block">NIK</span>
                        <p class="font-mono font-bold text-navy-900 text-[0.9375rem] mt-0.5">{{ $permohonan->pemohon->nik ?? '-' }}</p>
                    </div>
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-xs font-bold uppercase tracking-wider block">Wilayah RT / RW</span>
                        <p class="font-bold text-slate-800 mt-0.5">RT {{ $permohonan->pemohon->rt ?? '-' }} / RW {{ $permohonan->pemohon->rw ?? '-' }}</p>
                    </div>
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-xs font-bold uppercase tracking-wider block">Nomor Telepon / WhatsApp</span>
                        <p class="font-bold text-slate-800 mt-0.5">{{ $permohonan->pemohon->no_hp ?? '-' }}</p>
                    </div>
                    <div class="sm:col-span-2 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-xs font-bold uppercase tracking-wider block">Alamat Domisili</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $permohonan->pemohon->alamat ?? '-' }}</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-blue-50/50 border border-blue-200/70 text-sm">
                    <span class="text-navy-900 text-xs font-extrabold uppercase tracking-wider block">Keperluan Pengajuan Surat</span>
                    <p class="text-slate-800 mt-1 leading-relaxed">{{ $permohonan->catatan_pemohon }}</p>
                </div>
            </div>

            {{-- Dokumen Persyaratan --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-navy-700"></span>
                        <h2 class="text-[0.9375rem] font-extrabold text-slate-900 uppercase tracking-wider">Dokumen Persyaratan</h2>
                    </div>
                    <span class="text-sm font-bold text-slate-500">{{ $permohonan->dokumen->count() }} Berkas</span>
                </div>

                <div class="space-y-3">
                    @forelse($permohonan->dokumen as $dok)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                            <div class="space-y-1">
                                <span class="font-extrabold text-slate-900 block">{{ $dok->syarat->nama_syarat ?? 'Dokumen Lampiran' }}</span>
                                <p class="text-xs text-slate-400 font-mono">{{ $dok->nama_file_asli }}</p>
                            </div>
                            <a href="{{ asset('storage/' . $dok->path_file) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-navy-900 font-bold text-sm shadow-2xs transition shrink-0">
                                <span>Lihat Berkas</span>
                            </a>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-4">Tidak ada berkas yang dilampirkan.</p>
                    @endforelse
                </div>
            </div>

            {{-- Riwayat Proses --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                <h2 class="text-[0.9375rem] font-extrabold text-slate-900 uppercase tracking-wider">Riwayat Proses</h2>
                <div class="relative pl-6 space-y-4 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @forelse($permohonan->riwayatStatus as $log)
                        <div class="relative space-y-1 text-sm">
                            <span class="absolute -left-[27px] top-1 w-3.5 h-3.5 rounded-full bg-navy-700 ring-4 ring-white"></span>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-extrabold text-slate-900">{{ $log->status_baru }}</span>
                                <span class="text-slate-400 text-xs">{{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                @if($log->user)
                                    <span class="text-[#144272] font-bold text-xs">&bull; {{ trim(preg_replace('/\s*\(.*?\)\s*/', '', $log->user->name)) }}</span>
                                @endif
                            </div>
                            <p class="text-slate-600 bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">{{ $log->keterangan }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Permohonan baru diajukan oleh pemohon.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- Kolom Kanan (4 Cols): Form Verifikasi Pengantar --}}
        <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-5">
                <div class="pb-3 border-b border-slate-100">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600 block">
                        {{ $isRt ? 'Verifikasi Tingkat RT' : 'Pengesahan Tingkat RW' }}
                    </span>
                    <h2 class="text-[0.9375rem] font-extrabold text-navy-900 uppercase tracking-wider mt-0.5">
                        Form Keputusan Verifikasi
                    </h2>
                </div>

                @if($permohonan->catatan_rt_rw)
                    <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm space-y-1">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-800 block">
                            Status Saat Ini: {{ $permohonan->label_pengantar_wilayah }}
                        </span>
                        <p class="text-emerald-950 font-medium leading-relaxed">{{ $permohonan->catatan_rt_rw }}</p>
                        @if($permohonan->verifikatorRtRw)
                            <p class="text-xs text-emerald-700 pt-1">
                                Diproses oleh: <strong>{{ trim(preg_replace('/\s*\(.*?\)\s*/', '', $permohonan->verifikatorRtRw->name)) }}</strong>
                                @if($permohonan->tanggal_rekomendasi_rt_rw)
                                    ({{ $permohonan->tanggal_rekomendasi_rt_rw->format('d/m/Y H:i') }})
                                @endif
                            </p>
                        @endif
                    </div>
                @endif

                @if(!in_array($permohonan->status, ['Selesai', 'Ditolak']))
                    <form action="{{ route('rtrw.permohonan.rekomendasi', $permohonan->nomor_tiket) }}" method="POST" class="space-y-4 text-sm">
                        @csrf
                        @method('PUT')

                        <div class="space-y-2.5">
                            <label class="block font-extrabold text-slate-800">
                                Keputusan Verifikasi: <span class="text-rose-500">*</span>
                            </label>

                            <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-emerald-200 bg-emerald-50/40 hover:bg-emerald-50 cursor-pointer transition">
                                <input type="radio" name="keputusan" value="setuju" checked
                                       class="mt-0.5 text-emerald-600 focus:ring-emerald-500">
                                <div>
                                    <span class="font-extrabold text-emerald-900 block">
                                        {{ $isRt ? '✅ Setujui & Teruskan ke RW' : '✅ Sahkan & Teruskan ke Kelurahan' }}
                                    </span>
                                    <span class="text-xs text-emerald-700 leading-relaxed block mt-0.5">
                                        {{ $isRt ? 'Data pemohon telah sesuai dan siap diteruskan untuk pengesahan tingkat RW.' : 'Surat pengantar disahkan untuk diproses lebih lanjut oleh petugas kelurahan.' }}
                                    </span>
                                </div>
                            </label>

                            <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-rose-200 bg-rose-50/30 hover:bg-rose-50 cursor-pointer transition">
                                <input type="radio" name="keputusan" value="tolak"
                                       class="mt-0.5 text-rose-600 focus:ring-rose-500">
                                <div>
                                    <span class="font-extrabold text-rose-900 block">
                                        ⚠️ Kembalikan untuk Perbaikan
                                    </span>
                                    <span class="text-xs text-rose-700 leading-relaxed block mt-0.5">
                                        Kembalikan permohonan kepada warga apabila terdapat ketidaksesuaian data atau berkas.
                                    </span>
                                </div>
                            </label>
                        </div>

                        <div class="space-y-1.5">
                            <label class="block font-extrabold text-slate-800">
                                Catatan / Keterangan Pengantar: <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="catatan_rt_rw" rows="4" required
                                      placeholder="Tuliskan nomor surat pengantar atau keterangan verifikasi..."
                                      class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-[#144272] focus:outline-hidden text-sm">{{ old('catatan_rt_rw') }}</textarea>
                            @error('catatan_rt_rw')
                                <p class="text-xs text-rose-600 font-bold">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full py-3 px-4 rounded-2xl bg-navy-900 hover:bg-navy-700 text-white font-extrabold text-sm shadow-sm transition cursor-pointer">
                            Simpan Keputusan
                        </button>
                    </form>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection
