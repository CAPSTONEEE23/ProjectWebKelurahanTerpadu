@extends('layouts.lurah', ['title' => 'Pengesahan Berkas: ' . $permohonan->nomor_tiket])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Breadcrumb & Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('lurah.dashboard') }}" class="hover:text-amber-700 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('lurah.permohonan.index') }}" class="hover:text-amber-700 transition">Persetujuan Surat</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $permohonan->nomor_tiket }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                    {{ $permohonan->jenisLayanan->nama_layanan }}
                </h1>
                <span class="px-3 py-1 rounded-full text-xs font-extrabold border {{ $permohonan->status_badge }}">
                    {{ $permohonan->status }}
                </span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 self-start">
            @if(in_array($permohonan->status, ['Disetujui', 'Diproses', 'Selesai']))
                <a href="{{ route('surat.cetak-resmi', $permohonan->nomor_tiket) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition">
                    <span>🖨️ Lihat / Cetak Surat Resmi (QR)</span>
                </a>
            @endif
            <a href="{{ route('lurah.permohonan.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                <span>&larr; Kembali ke Daftar</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Kolom Kiri (8 Cols): Identitas Pemohon, Berkas Terverifikasi, & Riwayat --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- 1. Identitas Warga Pemohon --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Data Warga Pemohon</h2>
                    </div>
                    <span class="text-[11px] font-mono text-slate-400">Tiket #{{ $permohonan->nomor_tiket }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nama Lengkap</span>
                        <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $permohonan->pemohon->name ?? '-' }}</p>
                    </div>
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">NIK Kependudukan</span>
                        <p class="font-mono font-bold text-[#0a2647] text-sm mt-0.5">{{ $permohonan->pemohon->nik ?? '-' }}</p>
                    </div>
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Wilayah RT / RW</span>
                        <p class="font-semibold text-slate-800 mt-0.5">RT {{ $permohonan->pemohon->rt ?? '-' }} / RW {{ $permohonan->pemohon->rw ?? '-' }}</p>
                    </div>
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Petugas Verifikator</span>
                        <p class="font-semibold text-teal-800 mt-0.5">{{ $permohonan->petugas->name ?? 'Telah Diverifikasi Loket' }}</p>
                    </div>
                    <div class="sm:col-span-2 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Alamat Domisili</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $permohonan->pemohon->alamat ?? '-' }}</p>
                    </div>
                </div>

                @if($permohonan->catatan_pemohon)
                    <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200/70 text-xs">
                        <span class="text-amber-800 text-[10px] font-extrabold uppercase tracking-wider block">Keperluan / Keterangan Pemohon:</span>
                        <p class="text-slate-800 mt-1 leading-relaxed">{{ $permohonan->catatan_pemohon }}</p>
                    </div>
                @endif
            </div>

            {{-- 2. Berkas Persyaratan yang Telah Diperiksa Petugas --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Lampiran Berkas Persyaratan</h2>
                    </div>
                    <span class="text-xs font-bold text-slate-500">{{ $permohonan->dokumen->count() }} Dokumen Terlampir</span>
                </div>

                <div class="space-y-3">
                    @forelse($permohonan->dokumen as $dok)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-extrabold text-slate-900">{{ $dok->syarat->nama_syarat ?? 'Dokumen Lampiran' }}</span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $dok->status_validasi === 'Valid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        Verifikasi Petugas: {{ $dok->status_validasi }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-400 font-mono">{{ $dok->nama_file_asli }}</p>
                            </div>

                            <a href="{{ route('berkas.permohonan', $dok->id) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-[#0a2647] font-bold text-xs shadow-2xs transition shrink-0">
                                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>Lihat Berkas</span>
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Tidak ada berkas yang diunggah.</p>
                    @endforelse
                </div>
            </div>

            {{-- 3. Timeline Riwayat Proses --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#0a2647]"></span>
                    <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Riwayat Tahapan Pelayanan</h2>
                </div>

                <div class="relative pl-6 space-y-5 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @foreach($permohonan->riwayatStatus as $log)
                        <div class="relative space-y-1">
                            <span class="absolute -left-[27px] top-1 w-3.5 h-3.5 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-extrabold text-[#0a2647]">{{ $log->status_baru }}</span>
                                <span class="text-slate-400 text-[11px]">{{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                @if($log->user)
                                    <span class="text-teal-700 font-bold text-[11px]">&bull; Oleh: {{ $log->user->name }}</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600 bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                                {{ $log->keterangan }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- Kolom Kanan (4 Cols): Panel Keputusan Otorisasi Lurah --}}
        <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Keputusan Otorisasi Lurah</h2>
                </div>

                @if($permohonan->status === 'Menunggu Persetujuan Lurah')
                    <form action="{{ route('lurah.permohonan.keputusan', $permohonan->nomor_tiket) }}" method="POST" class="space-y-4 text-xs">
                        @csrf
                        @method('PUT')

                        <div class="space-y-2.5">
                            <label class="block font-extrabold text-slate-800">Pilih Keputusan Lurah: <span class="text-rose-500">*</span></label>

                            <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-emerald-200 bg-emerald-50/40 hover:bg-emerald-50 cursor-pointer transition">
                                <input type="radio" name="keputusan" value="Disetujui" checked class="mt-0.5 text-emerald-600 focus:ring-emerald-500">
                                <div>
                                    <span class="font-extrabold text-emerald-900 block">✅ Setujui & Sahkan Permohonan</span>
                                    <span class="text-[11px] text-emerald-700 leading-relaxed block mt-0.5">
                                        Memberikan persetujuan Lurah agar surat dapat diterbitkan dan diserahkan ke warga oleh petugas.
                                    </span>
                                </div>
                            </label>

                            <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-rose-200 bg-rose-50/30 hover:bg-rose-50 cursor-pointer transition">
                                <input type="radio" name="keputusan" value="Ditolak" class="mt-0.5 text-rose-600 focus:ring-rose-500">
                                <div>
                                    <span class="font-extrabold text-rose-900 block">❌ Tolak Permohonan</span>
                                    <span class="text-[11px] text-rose-700 leading-relaxed block mt-0.5">
                                        Menolak penerbitan surat apabila ditemukan ketidaksesuaian substansi atau kewenangan.
                                    </span>
                                </div>
                            </label>
                        </div>

                        <div>
                            <label for="catatan_lurah" class="block font-bold text-slate-700 mb-1">
                                Catatan / Disposisi Lurah:
                            </label>
                            <textarea id="catatan_lurah" name="catatan_lurah" rows="3"
                                      placeholder="Tambahkan arahan disposisi untuk petugas atau alasan apabila permohonan ditolak..."
                                      class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-amber-500/30">{{ old('catatan_lurah') }}</textarea>
                            <span class="text-[10px] text-slate-400 mt-1 block">* Wajib diisi apabila memilih Tolak Permohonan.</span>
                        </div>

                        <button type="submit"
                                class="w-full py-3 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-xs shadow-sm transition cursor-pointer">
                            ✒️ Simpan Keputusan Lurah
                        </button>
                    </form>
                @else
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-2">
                        <div class="text-2xl">
                            @if(in_array($permohonan->status, ['Disetujui', 'Diproses', 'Selesai']))
                                ✅
                            @elseif($permohonan->status === 'Ditolak')
                                ❌
                            @else
                                ⏳
                            @endif
                        </div>
                        <h4 class="text-xs font-extrabold text-slate-800">Status Saat Ini: {{ $permohonan->status }}</h4>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            @if($permohonan->status === 'Diajukan' || $permohonan->status === 'Diverifikasi')
                                Berkas ini sedang dalam tahap pemeriksaan kelengkapan dokumen di meja petugas pelayanan.
                            @else
                                Keputusan otorisasi untuk berkas ini telah tercatat di dalam riwayat sistem.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection
