@extends('layouts.guest', ['title' => 'Lacak Status Permohonan & Pengaduan'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">

    <!-- Search Banner -->
    <div class="bg-gradient-to-br from-blue-950 via-blue-900 to-teal-900 rounded-3xl p-8 sm:p-10 text-white shadow-xl text-center space-y-6">
        <div class="max-w-xl mx-auto space-y-2">
            <span class="inline-block px-3 py-1 bg-teal-500/20 text-teal-300 border border-teal-500/30 text-xs font-bold rounded-full uppercase tracking-wider">
                Pelacakan Real-Time
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">
                Lacak Status Permohonan & Pengaduan
            </h1>
            <p class="text-xs sm:text-sm text-slate-300">
                Masukkan nomor tiket atau nomor pengaduan resmi Anda untuk melihat perkembangan proses validasi petugas.
            </p>
        </div>

        <form action="{{ route('tracking') }}" method="GET" class="max-w-xl mx-auto flex flex-col sm:flex-row gap-2">
            <input type="text" name="nomor_tiket" value="{{ $query }}" placeholder="Nomor Tiket (misal: PJ-SRV-202610-0001)" required
                class="flex-1 px-4 py-3 bg-white text-slate-900 placeholder-slate-400 rounded-xl text-sm font-medium focus:ring-2 focus:ring-teal-400 focus:outline-hidden">
            <button type="submit" class="px-6 py-3 bg-teal-500 hover:bg-teal-400 text-blue-950 font-bold rounded-xl text-sm shadow-md transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span>Cek Status</span>
            </button>
        </form>
    </div>

    <!-- Search Result Section -->
    @if(!empty($query))
        @if($hasilPermohonan)
            <!-- Permohonan Layanan Result -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-md space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-teal-700">Permohonan Surat Administrasi</span>
                        <h2 class="text-xl font-extrabold text-blue-950 mt-0.5">{{ $hasilPermohonan->jenisLayanan->nama_layanan ?? 'Surat Kelurahan' }}</h2>
                        <p class="text-xs text-slate-500">Nomor Tiket: <span class="font-mono font-bold text-slate-700">{{ $hasilPermohonan->nomor_tiket }}</span></p>
                    </div>
                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-extrabold border {{ $hasilPermohonan->status_badge }}">
                        {{ $hasilPermohonan->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-slate-400 block mb-1">Tanggal Diajukan</span>
                        <span class="font-bold text-slate-800">{{ $hasilPermohonan->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</span>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-slate-400 block mb-1">Estimasi Pengerjaan</span>
                        <span class="font-bold text-slate-800">{{ $hasilPermohonan->jenisLayanan->estimasi_hari ?? 1 }} Hari Kerja</span>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-slate-400 block mb-1">Status Dokumen</span>
                        <span class="font-bold text-slate-800">{{ $hasilPermohonan->status }}</span>
                    </div>
                </div>

                @if($hasilPermohonan->catatan_petugas)
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">
                        <strong class="font-bold block mb-1">Catatan dari Petugas Kelurahan:</strong>
                        <p>{{ $hasilPermohonan->catatan_petugas }}</p>
                    </div>
                @endif

                @if($hasilPermohonan->status === 'Selesai' && $hasilPermohonan->arsipSurat)
                    <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
                        <div class="space-y-1">
                            <span class="inline-block px-2 py-0.5 rounded bg-emerald-200/70 text-emerald-900 font-extrabold text-[10px] uppercase tracking-wider">Dokumen Resmi Terbit</span>
                            <p class="font-bold text-slate-900 text-sm">Nomor Surat: <span class="font-mono">{{ $hasilPermohonan->arsipSurat->nomor_surat_resmi }}</span></p>
                            <p class="text-emerald-800">Kode Verifikasi QR: <strong class="font-mono">{{ $hasilPermohonan->arsipSurat->kode_verifikasi }}</strong> &bull; Ditandatangani oleh {{ $hasilPermohonan->arsipSurat->penandatangan_nama }}</p>
                        </div>
                        <a href="{{ route('verifikasi.surat', $hasilPermohonan->arsipSurat->kode_verifikasi) }}"
                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-xs transition shrink-0">
                            <span>Verifikasi Keaslian Surat</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </a>
                    </div>
                @endif

                <!-- Timeline Riwayat -->
                <div class="space-y-3 pt-2">
                    <h3 class="text-sm font-bold text-blue-950">Riwayat Perkembangan Berkas</h3>
                    <div class="space-y-4 pl-2 border-l-2 border-slate-200 ml-2">
                        @forelse($hasilPermohonan->riwayatStatus as $riwayat)
                            <div class="relative pl-6">
                                <div class="absolute -left-[1.3rem] top-1 w-3.5 h-3.5 rounded-full bg-blue-600 border-2 border-white shadow-xs"></div>
                                <div class="text-xs font-bold text-slate-800">{{ $riwayat->status_baru }}</div>
                                <div class="text-[11px] text-slate-400">{{ $riwayat->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                                @if($riwayat->keterangan)
                                    <p class="text-xs text-slate-600 mt-1">{{ $riwayat->keterangan }}</p>
                                @endif
                            </div>
                        @empty
                            <div class="relative pl-6">
                                <div class="absolute -left-[1.3rem] top-1 w-3.5 h-3.5 rounded-full bg-teal-500 border-2 border-white shadow-xs"></div>
                                <div class="text-xs font-bold text-slate-800">Permohonan Terdaftar di Sistem</div>
                                <div class="text-[11px] text-slate-400">{{ $hasilPermohonan->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        @elseif($hasilPengaduan)
            <!-- Pengaduan Masyarakat Result -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-md space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-700">Laporan Pengaduan Warga</span>
                        <h2 class="text-xl font-extrabold text-blue-950 mt-0.5">{{ $hasilPengaduan->judul_pengaduan }}</h2>
                        <p class="text-xs text-slate-500">Nomor: <span class="font-mono font-bold text-slate-700">{{ $hasilPengaduan->nomor_pengaduan }}</span> • Kategori: {{ $hasilPengaduan->kategori }}</p>
                    </div>
                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-extrabold border {{ $hasilPengaduan->status_badge }}">
                        {{ $hasilPengaduan->status }}
                    </span>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2 text-xs">
                    <span class="text-slate-400 block">Uraian Masalah & Lokasi:</span>
                    <p class="text-slate-700 leading-relaxed">{{ $hasilPengaduan->isi_laporan }}</p>
                    <p class="text-slate-500 font-semibold">Lokasi: {{ $hasilPengaduan->lokasi_kejadian }}</p>
                </div>

                <!-- Tindak Lanjut Timeline -->
                <div class="space-y-3 pt-2">
                    <h3 class="text-sm font-bold text-blue-950">Tindak Lanjut Petugas</h3>
                    <div class="space-y-4 pl-2 border-l-2 border-slate-200 ml-2">
                        @forelse($hasilPengaduan->tindakLanjut as $tindak)
                            <div class="relative pl-6">
                                <div class="absolute -left-[1.3rem] top-1 w-3.5 h-3.5 rounded-full bg-emerald-600 border-2 border-white shadow-xs"></div>
                                <div class="text-xs font-bold text-slate-800">{{ $tindak->tindakan }} ({{ $tindak->status_pengaduan }})</div>
                                <div class="text-[11px] text-slate-400">{{ $tindak->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                                <p class="text-xs text-slate-600 mt-1">{{ $tindak->keterangan }}</p>
                            </div>
                        @empty
                            <div class="relative pl-6">
                                <div class="absolute -left-[1.3rem] top-1 w-3.5 h-3.5 rounded-full bg-blue-500 border-2 border-white shadow-xs"></div>
                                <div class="text-xs font-bold text-slate-800">Laporan Diterima Petugas</div>
                                <div class="text-[11px] text-slate-400">Menunggu antrean verifikasi lapangan</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        @elseif($hasilPeminjaman)
            <!-- Peminjaman Fasilitas Result -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-md space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Peminjaman Fasilitas & Inventaris</span>
                        <h2 class="text-xl font-extrabold text-blue-950 mt-0.5">{{ $hasilPeminjaman->barang->nama_barang ?? 'Fasilitas Kelurahan' }}</h2>
                        <p class="text-xs text-slate-500">Nomor: <span class="font-mono font-bold text-slate-700">{{ $hasilPeminjaman->nomor_peminjaman }}</span> • Jumlah: {{ $hasilPeminjaman->jumlah_pinjam }} Unit</p>
                    </div>
                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-extrabold border {{ $hasilPeminjaman->status_badge }}">
                        {{ $hasilPeminjaman->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Periode Peminjaman</span>
                        <p class="font-bold text-slate-800">
                            {{ $hasilPeminjaman->tanggal_mulai->isoFormat('D MMMM Y') }} s/d {{ $hasilPeminjaman->tanggal_selesai_rencana->isoFormat('D MMMM Y') }}
                        </p>
                        <p class="text-[11px] text-slate-500">Durasi: {{ $hasilPeminjaman->durasi_hari }} Hari</p>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Keperluan Acara</span>
                        <p class="font-bold text-slate-800">{{ $hasilPeminjaman->tujuan_peminjaman }}</p>
                    </div>
                </div>

                @if($hasilPeminjaman->catatan_petugas)
                    <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200/80 text-xs space-y-1">
                        <span class="text-amber-800 font-bold block">Catatan Verifikator Kelurahan:</span>
                        <p class="text-slate-700">{{ $hasilPeminjaman->catatan_petugas }}</p>
                    </div>
                @endif
            </div>

        @else
            <!-- Not Found -->
            <div class="bg-white rounded-3xl p-10 border border-slate-200 text-center space-y-3">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <h3 class="text-base font-bold text-slate-800">Data Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    Nomor tiket <strong class="font-mono text-slate-700">"{{ $query }}"</strong> tidak ditemukan di basis data permohonan surat, pengaduan, maupun peminjaman fasilitas Kelurahan Poris Jaya. Pastikan nomor tiket ditulis dengan benar.
                </p>
            </div>
        @endif
    @endif

</div>
@endsection
