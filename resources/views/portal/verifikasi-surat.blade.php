@extends('layouts.guest', ['title' => 'Verifikasi Dokumen Surat'])

@section('content')

<x-portal-header
    title="Verifikasi Keaslian Dokumen Surat"
    subtitle="Periksa keabsahan surat keterangan resmi Kelurahan Poris Jaya menggunakan Kode Verifikasi QR Code atau Nomor Register Surat."
    :breadcrumb="[
        ['label' => 'Layanan', 'url' => route('layanan.index')],
        ['label' => 'Verifikasi Dokumen Surat'],
    ]"
/>

{{-- Panel Form & Hasil Verifikasi (Gaya PPID Kota Tangerang di Atas Putih Murni) --}}
<section class="bg-white pt-8 pb-16 sm:pb-24">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Panel Input Terpusat --}}
        <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgba(15,23,42,0.08)] border border-slate-100 p-6 sm:p-8">
            <form action="{{ route('verifikasi.surat') }}" method="GET" class="space-y-4">
                <div class="space-y-1.5">
                    <label for="kode_verifikasi" class="block text-xs sm:text-sm font-semibold text-slate-800">
                        Kode Verifikasi atau Nomor Register Surat <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="kode_verifikasi"
                           name="kode"
                           value="{{ $kodeInput }}"
                           placeholder="Masukkan kode di bawah QR Code atau nomor surat resmi..."
                           required
                           class="w-full px-4 py-3 bg-white border border-slate-200 text-slate-900 placeholder-slate-400 rounded-xl text-sm font-mono focus:border-[#0d5c9f] focus:ring-2 focus:ring-[#0d5c9f]/15 focus:outline-hidden transition">
                    <p class="text-xs text-slate-500">
                        Pindai QR Code pada lembar surat untuk menampilkan nama pemohon secara lengkap.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2.5 pt-2">
                    <button type="submit"
                            class="px-8 py-2.5 bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold rounded-full text-sm transition-colors cursor-pointer">
                        Verifikasi Surat
                    </button>
                    @if(!empty($kodeInput))
                        <a href="{{ route('verifikasi.surat') }}"
                           class="px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 font-medium rounded-full text-sm transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Hasil Verifikasi --}}
        @if(!empty($kodeInput))
            <div class="mt-6">
                @if($arsip && $arsip->permohonan)
                    @php($permohonan = $arsip->permohonan)

                    <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_6px_24px_rgba(15,23,42,0.06)] overflow-hidden">
                        {{-- Banner Status Sah --}}
                        <div class="bg-emerald-700 px-6 py-4 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <div>
                                    <p class="text-[11px] text-emerald-100">Buku Register Surat Keluar Kelurahan</p>
                                    <h2 class="text-sm sm:text-base font-bold">Dokumen Surat Terdaftar dan Sah</h2>
                                </div>
                            </div>

                            @if($lewatKode)
                                <span class="inline-flex items-center px-3 py-1 rounded-md bg-white text-emerald-900 font-mono font-semibold text-xs self-start sm:self-center">
                                    Kode: {{ $arsip->kode_verifikasi }}
                                </span>
                            @endif
                        </div>

                        <div class="p-6 sm:p-8 space-y-6">
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Dokumen surat keterangan di bawah ini tercatat resmi pada Buku Register Arsip Surat Keluar
                                <strong class="text-slate-900 font-semibold">{{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}</strong>,
                                {{ $pengaturan->kecamatan ?? 'Kecamatan Batuceper' }}, {{ $pengaturan->kota ?? 'Kota Tangerang' }}.
                            </p>

                            <dl class="divide-y divide-slate-100 border-t border-b border-slate-200 text-xs sm:text-sm">
                                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-12 gap-1 sm:gap-4">
                                    <dt class="sm:col-span-4 text-slate-500">Jenis Dokumen</dt>
                                    <dd class="sm:col-span-8 font-bold text-[#0d5c9f]">{{ $permohonan->jenisLayanan->nama_layanan ?? '-' }}</dd>
                                </div>
                                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-12 gap-1 sm:gap-4">
                                    <dt class="sm:col-span-4 text-slate-500">Nomor Register Surat</dt>
                                    <dd class="sm:col-span-8 font-mono font-semibold text-slate-900">{{ $arsip->nomor_surat_resmi }}</dd>
                                </div>
                                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-12 gap-1 sm:gap-4">
                                    <dt class="sm:col-span-4 text-slate-500">Nama Pemohon</dt>
                                    <dd class="sm:col-span-8 space-y-1">
                                        <span class="block font-semibold text-slate-900">{{ $namaPemohon ?? '-' }}</span>
                                        @unless($lewatKode)
                                            <span class="block text-xs text-slate-500 leading-relaxed">
                                                Nama disamarkan demi privasi. Pindai QR Code atau masukkan Kode Verifikasi pada surat untuk mencocokkan nama lengkap.
                                            </span>
                                        @endunless
                                    </dd>
                                </div>
                            </dl>

                            <div class="space-y-3">
                                <h3 class="text-xs font-semibold text-[#0d5c9f]">Informasi Pengesahan</h3>
                                <dl class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 text-xs">
                                    <div class="py-2.5 sm:py-0 sm:pr-4">
                                        <dt class="text-slate-400">Disahkan Oleh</dt>
                                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $arsip->pejabat_penandatangan }}</dd>
                                        <dd class="text-slate-500">{{ $arsip->jabatan_penandatangan }}</dd>
                                    </div>
                                    <div class="py-2.5 sm:py-0 sm:px-4">
                                        <dt class="text-slate-400">Tanggal Terbit</dt>
                                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $arsip->tanggal_terbit->translatedFormat('l, d F Y') }}</dd>
                                    </div>
                                    <div class="py-2.5 sm:py-0 sm:pl-4">
                                        <dt class="text-slate-400">Unit Pelayanan</dt>
                                        <dd class="font-semibold text-slate-900 mt-0.5">Loket {{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Tidak Ditemukan --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_6px_24px_rgba(15,23,42,0.06)] p-8 text-center space-y-3">
                        <h2 class="text-base font-bold text-[#0d5c9f]">Data Dokumen Tidak Ditemukan</h2>
                        <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto leading-relaxed">
                            Kode atau nomor <strong class="font-mono text-slate-800">"{{ $kodeInput }}"</strong> tidak ditemukan dalam Buku Register Arsip Surat Keluar Kelurahan Poris Jaya. Gunakan Kode Verifikasi atau Nomor Surat Resmi; nomor tiket permohonan diperiksa di halaman pelacakan.
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('tracking', ['nomor_tiket' => $kodeInput]) }}"
                               class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold text-xs transition-colors">
                                Periksa di Halaman Pelacakan Berkas
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        @endif

    </div>
</section>
@endsection
