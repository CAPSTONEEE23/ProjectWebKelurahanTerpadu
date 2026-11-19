@extends('layouts.guest', ['title' => 'Lacak Status Berkas — Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Lacak Status Berkas</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Lacak Status Berkas Pelayanan</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Pantau perkembangan tahapan proses permohonan surat administrasi, laporan pengaduan masyarakat, maupun pengajuan peminjaman fasilitas kelurahan.
        </p>
    </div>
</div>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">

    {{-- Kotak Pencarian Nomor Tiket --}}
    <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200 space-y-4">
        <div class="space-y-1">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Pencarian Nomor Tiket Pelayanan</h2>
            <p class="text-xs text-slate-500">
                Masukkan nomor tiket yang tertera pada bukti pengajuan Anda (contoh: <code class="font-mono font-semibold text-slate-700">PJ-SRV-202610-0001</code>).
            </p>
        </div>

        <form action="{{ route('tracking') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
            <input type="text" name="nomor_tiket" value="{{ $query }}" placeholder="Ketik Nomor Tiket / Nomor Registrasi..." required
                class="flex-1 px-4 py-2.5 bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 rounded-lg text-xs sm:text-sm font-mono focus:bg-white focus:border-slate-400 focus:outline-hidden">
            <button type="submit" class="px-6 py-2.5 bg-[#0a2647] hover:bg-[#144272] text-white font-semibold rounded-lg text-xs sm:text-sm transition-colors cursor-pointer shrink-0">
                Periksa Status
            </button>
        </form>
    </div>

    {{-- Hasil Pencarian Tiket --}}
    @if(!empty($query))
        @if($hasilPermohonan)
            {{-- Hasil: Permohonan Surat --}}
            <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-medium text-slate-500">Permohonan Surat Administrasi</span>
                        <h3 class="text-lg font-bold text-slate-900 mt-0.5">{{ $hasilPermohonan->jenisLayanan->nama_layanan ?? 'Surat Keterangan Kelurahan' }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Nomor Tiket: <span class="font-mono font-semibold text-slate-800">{{ $hasilPermohonan->nomor_tiket }}</span></p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold border self-start sm:self-center {{ $hasilPermohonan->status_badge }}">
                        {{ $hasilPermohonan->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80">
                        <span class="text-slate-500 block mb-1">Tanggal Pengajuan</span>
                        <span class="font-semibold text-slate-900">{{ $hasilPermohonan->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</span>
                    </div>
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80">
                        <span class="text-slate-500 block mb-1">Estimasi Penyelesaian</span>
                        <span class="font-semibold text-slate-900">{{ $hasilPermohonan->jenisLayanan->estimasi_hari ?? 1 }} Hari Kerja</span>
                    </div>
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80">
                        <span class="text-slate-500 block mb-1">Tahap Saat Ini</span>
                        <span class="font-semibold text-slate-900">{{ $hasilPermohonan->status }}</span>
                    </div>
                </div>

                @if($hasilPermohonan->catatan_petugas)
                    <div class="p-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-950 text-xs space-y-1">
                        <strong class="font-semibold block">Catatan Petugas Kelurahan:</strong>
                        <p class="leading-relaxed">{{ $hasilPermohonan->catatan_petugas }}</p>
                    </div>
                @endif

                @if($hasilPermohonan->status === 'Selesai' && $hasilPermohonan->arsipSurat)
                    <div class="p-5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-950 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
                        <div class="space-y-1">
                            <span class="inline-block px-2 py-0.5 rounded bg-emerald-200/80 text-emerald-950 font-semibold text-[10px] uppercase">Surat Telah Terbit</span>
                            <p class="font-bold text-slate-900 text-sm">Nomor Surat: <span class="font-mono">{{ $hasilPermohonan->arsipSurat->nomor_surat_resmi }}</span></p>
                            <p class="text-emerald-800">Kode Verifikasi: <strong class="font-mono">{{ $hasilPermohonan->arsipSurat->kode_verifikasi }}</strong> &bull; Disahkan oleh {{ $hasilPermohonan->arsipSurat->pejabat_penandatangan ?? 'Lurah Poris Jaya' }}</p>
                        </div>
                        <a href="{{ route('verifikasi.surat', $hasilPermohonan->arsipSurat->kode_verifikasi) }}"
                           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs transition shrink-0">
                            Cek Keaslian Surat
                        </a>
                    </div>
                @endif

                {{-- Riwayat Tahapan --}}
                <div class="space-y-3 pt-2">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Riwayat Pemeriksaan Berkas</h4>
                    <div class="space-y-4 pl-2 border-l-2 border-slate-200 ml-2">
                        @forelse($hasilPermohonan->riwayatStatus as $riwayat)
                            <div class="relative pl-6">
                                <div class="absolute -left-[1.3rem] top-1 w-3 h-3 rounded-full bg-slate-600 border-2 border-white"></div>
                                <div class="text-xs font-semibold text-slate-900">{{ $riwayat->status_baru }}</div>
                                <div class="text-[11px] text-slate-400">{{ $riwayat->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                                @if($riwayat->keterangan)
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $riwayat->keterangan }}</p>
                                @endif
                            </div>
                        @empty
                            <div class="relative pl-6">
                                <div class="absolute -left-[1.3rem] top-1 w-3 h-3 rounded-full bg-slate-600 border-2 border-white"></div>
                                <div class="text-xs font-semibold text-slate-900">Permohonan Tercatat</div>
                                <div class="text-[11px] text-slate-400">{{ $hasilPermohonan->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        @elseif($hasilPengaduan)
            {{-- Hasil: Pengaduan Warga --}}
            <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-medium text-slate-500">Laporan Pengaduan Masyarakat</span>
                        <h3 class="text-lg font-bold text-slate-900 mt-0.5">{{ $hasilPengaduan->judul_pengaduan }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Nomor Tiket: <span class="font-mono font-semibold text-slate-800">{{ $hasilPengaduan->nomor_pengaduan }}</span> &bull; Kategori: {{ $hasilPengaduan->kategori }}</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold border self-start sm:self-center {{ $hasilPengaduan->status_badge }}">
                        {{ $hasilPengaduan->status }}
                    </span>
                </div>

                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                    <span class="text-slate-500 font-semibold block">Uraian Laporan &amp; Lokasi:</span>
                    <p class="text-slate-800 leading-relaxed">{{ $hasilPengaduan->isi_laporan }}</p>
                    <p class="text-slate-600 font-medium">Lokasi: {{ $hasilPengaduan->lokasi_kejadian }}</p>
                </div>

                <div class="space-y-3 pt-2">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Riwayat Penanganan</h4>
                    <div class="space-y-4 pl-2 border-l-2 border-slate-200 ml-2">
                        @forelse($hasilPengaduan->tindakLanjut as $tindak)
                            <div class="relative pl-6">
                                <div class="absolute -left-[1.3rem] top-1 w-3 h-3 rounded-full bg-slate-600 border-2 border-white"></div>
                                <div class="text-xs font-semibold text-slate-900">{{ $tindak->tindakan }} ({{ $tindak->status_pengaduan }})</div>
                                <div class="text-[11px] text-slate-400">{{ $tindak->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                                <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $tindak->keterangan }}</p>
                            </div>
                        @empty
                            <div class="relative pl-6">
                                <div class="absolute -left-[1.3rem] top-1 w-3 h-3 rounded-full bg-slate-600 border-2 border-white"></div>
                                <div class="text-xs font-semibold text-slate-900">Laporan Diterima Kelurahan</div>
                                <div class="text-[11px] text-slate-400">Menunggu verifikasi dan tindak lanjut petugas</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        @elseif($hasilPeminjaman)
            {{-- Hasil: Peminjaman Fasilitas --}}
            <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-medium text-slate-500">Peminjaman Sarana &amp; Fasilitas</span>
                        <h3 class="text-lg font-bold text-slate-900 mt-0.5">{{ $hasilPeminjaman->barang->nama_barang ?? 'Fasilitas Kelurahan' }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Nomor Tiket: <span class="font-mono font-semibold text-slate-800">{{ $hasilPeminjaman->nomor_peminjaman }}</span> &bull; Jumlah: {{ $hasilPeminjaman->jumlah_pinjam }} Unit</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold border self-start sm:self-center {{ $hasilPeminjaman->status_badge }}">
                        {{ $hasilPeminjaman->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-1">
                        <span class="text-slate-500 block">Jadwal Peminjaman</span>
                        <p class="font-semibold text-slate-900">
                            {{ $hasilPeminjaman->tanggal_mulai->isoFormat('D MMMM Y') }} s/d {{ $hasilPeminjaman->tanggal_selesai_rencana->isoFormat('D MMMM Y') }}
                        </p>
                        <p class="text-[11px] text-slate-500">Durasi: {{ $hasilPeminjaman->durasi_hari }} Hari</p>
                    </div>
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-1">
                        <span class="text-slate-500 block">Keperluan Kegiatan</span>
                        <p class="font-semibold text-slate-900">{{ $hasilPeminjaman->tujuan_peminjaman }}</p>
                    </div>
                </div>

                @if($hasilPeminjaman->catatan_petugas)
                    <div class="p-4 rounded-lg bg-amber-50 border border-amber-200 text-xs space-y-1">
                        <span class="text-amber-900 font-semibold block">Catatan Petugas Kelurahan:</span>
                        <p class="text-slate-700 leading-relaxed">{{ $hasilPeminjaman->catatan_petugas }}</p>
                    </div>
                @endif
            </div>

        @else
            {{-- Tidak Ditemukan --}}
            <div class="bg-white rounded-xl p-8 border border-slate-200 text-center space-y-2">
                <h3 class="text-base font-bold text-slate-900">Nomor Tiket Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
                    Nomor tiket <strong class="font-mono text-slate-800">"{{ $query }}"</strong> tidak ditemukan pada data pelayanan Kelurahan Poris Jaya. Pastikan penulisan tanda hubung dan angka sudah sesuai.
                </p>
            </div>
        @endif
    @endif

</section>
@endsection
