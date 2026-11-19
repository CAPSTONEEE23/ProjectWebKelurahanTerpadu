@extends('layouts.guest', ['title' => 'Verifikasi Dokumen Surat — Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Verifikasi Dokumen Surat</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Verifikasi Keaslian Dokumen Surat</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Pemeriksaan keabsahan surat keterangan resmi yang diterbitkan oleh Kelurahan Poris Jaya menggunakan Kode Verifikasi QR Code atau Nomor Register Surat.
        </p>
    </div>
</div>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">

    {{-- Form Input Kode Verifikasi --}}
    <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200 space-y-4">
        <div class="space-y-1">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Periksa Keabsahan Dokumen</h2>
            <p class="text-xs text-slate-500">
                Masukkan Kode Verifikasi yang tertera di bawah QR Code surat atau Nomor Surat Resmi.
            </p>
        </div>

        <form action="{{ route('verifikasi.surat') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
            <input type="text"
                   name="kode"
                   value="{{ $kodeInput }}"
                   placeholder="Ketik Kode Verifikasi atau Nomor Surat..."
                   required
                   class="flex-1 px-4 py-2.5 bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 rounded-lg text-xs sm:text-sm font-mono focus:bg-white focus:border-slate-400 focus:outline-hidden">
            <button type="submit"
                    class="px-6 py-2.5 bg-[#0a2647] hover:bg-[#144272] text-white font-semibold rounded-lg text-xs sm:text-sm transition cursor-pointer shrink-0">
                Verifikasi Surat
            </button>
        </form>
    </div>

    {{-- Hasil Verifikasi --}}
    @if(!empty($kodeInput))
        @if($arsip && $arsip->permohonan)
            @php
                $permohonan = $arsip->permohonan;
                $pemohon = $permohonan->pemohon;
                $nik = $pemohon->nik ?? '';
                $maskedNik = strlen($nik) >= 16
                    ? substr($nik, 0, 6) . '********' . substr($nik, -2)
                    : ($nik ?: '-');
            @endphp

            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                {{-- Header Sah --}}
                <div class="bg-emerald-700 px-6 py-4 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-medium text-emerald-100 block">Buku Register Surat Keluar Kelurahan</span>
                        <h3 class="text-base font-bold">Dokumen Surat Terdaftar dan Sah</h3>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-md bg-white text-emerald-900 font-mono font-semibold text-xs self-start sm:self-center">
                        Kode: {{ $arsip->kode_verifikasi }}
                    </span>
                </div>

                {{-- Rincian Dokumen --}}
                <div class="p-6 sm:p-8 space-y-6">
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed">
                        Dokumen surat keterangan di bawah ini tercatat resmi pada Buku Register Arsip Surat Keluar <strong>{{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}</strong>, {{ $pengaturan->kecamatan ?? 'Kecamatan Batuceper' }}, {{ $pengaturan->kota ?? 'Kota Tangerang' }}.
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-slate-500 block">Jenis Dokumen Surat</span>
                            <p class="text-sm font-bold text-slate-900">{{ $permohonan->jenisLayanan->nama_layanan ?? '-' }}</p>
                        </div>

                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-slate-500 block">Nomor Register Surat Resmi</span>
                            <p class="text-sm font-mono font-bold text-slate-900">{{ $arsip->nomor_surat_resmi }}</p>
                        </div>

                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-slate-500 block">Nama Warga Pemohon</span>
                            <p class="text-sm font-semibold text-slate-900">{{ $pemohon->name ?? '-' }}</p>
                        </div>

                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-slate-500 block">NIK Kependudukan</span>
                            <p class="text-sm font-mono font-semibold text-slate-800">{{ $maskedNik }}</p>
                        </div>

                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-slate-500 block">Wilayah Domisili</span>
                            <p class="font-semibold text-slate-800">
                                RT {{ str_pad($pemohon->rt ?? '001', 3, '0', STR_PAD_LEFT) }} / RW {{ str_pad($pemohon->rw ?? '001', 3, '0', STR_PAD_LEFT) }}, Kel. Poris Jaya
                            </p>
                        </div>

                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-slate-500 block">Nomor Tiket Pelayanan</span>
                            <p class="font-mono font-semibold text-slate-800">{{ $permohonan->nomor_tiket }}</p>
                        </div>

                        <div class="md:col-span-2 p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-slate-500 block">Keperluan Penerbitan Surat</span>
                            <p class="font-medium text-slate-800 leading-relaxed">{{ $permohonan->catatan_pemohon }}</p>
                        </div>
                    </div>

                    {{-- Detail Pengesahan Pejabat --}}
                    <div class="pt-4 border-t border-slate-200">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">
                            Informasi Pengesahan
                        </h4>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200/80">
                                <span class="text-slate-500 block">Disahkan Oleh</span>
                                <p class="font-semibold text-slate-900 mt-0.5">{{ $arsip->pejabat_penandatangan }}</p>
                                <p class="text-[11px] text-slate-500">{{ $arsip->jabatan_penandatangan }}</p>
                            </div>

                            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200/80">
                                <span class="text-slate-500 block">Tanggal Terbit</span>
                                <p class="font-semibold text-slate-900 mt-0.5">{{ $arsip->tanggal_terbit->translatedFormat('l, d F Y') }}</p>
                            </div>

                            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200/80">
                                <span class="text-slate-500 block">Unit Pelayanan</span>
                                <p class="font-semibold text-slate-900 mt-0.5">Loket Pelayanan Kelurahan Poris Jaya</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- Jika Kode Tidak Ditemukan --}}
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center space-y-3">
                <h3 class="text-base font-bold text-slate-900">Data Dokumen Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500 max-w-lg mx-auto leading-relaxed">
                    Kode atau nomor <strong>"{{ $kodeInput }}"</strong> tidak ditemukan dalam Buku Register Arsip Surat Keluar Kelurahan Poris Jaya, atau berkas permohonan masih dalam proses pengerjaan.
                </p>
                <div class="pt-1">
                    <a href="{{ route('tracking', ['nomor_tiket' => $kodeInput]) }}"
                       class="inline-block px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                        Periksa di Halaman Pelacakan Berkas
                    </a>
                </div>
            </div>
        @endif
    @endif

</section>
@endsection
