@extends('layouts.guest', ['title' => 'Verifikasi Keaslian Dokumen Surat — Kelurahan Poris Jaya'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">

    {{-- Header Banner Verifikasi --}}
    <div class="bg-gradient-to-br from-[#0a2647] via-[#144272] to-[#0a2647] rounded-3xl p-8 sm:p-10 text-white shadow-xl text-center space-y-5">
        <div class="max-w-xl mx-auto space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-extrabold rounded-full uppercase tracking-wider">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Verifikasi Keaslian Surat Digital
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Portal Validasi Dokumen Kelurahan Poris Jaya
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                Pastikan keabsahan surat keterangan yang diterbitkan oleh Kelurahan Poris Jaya dengan memindai QR Code pada surat atau memasukkan Kode Verifikasi di bawah ini.
            </p>
        </div>

        <form action="{{ route('verifikasi.surat') }}" method="GET" class="max-w-xl mx-auto flex flex-col sm:flex-row gap-2 pt-1">
            <input type="text"
                   name="kode"
                   value="{{ $kodeInput }}"
                   placeholder="Masukkan Kode Verifikasi / Nomor Surat / Nomor Tiket..."
                   required
                   class="flex-1 px-4 py-3 bg-white text-slate-900 placeholder-slate-400 rounded-xl text-xs sm:text-sm font-mono font-bold focus:ring-2 focus:ring-emerald-400 focus:outline-hidden">
            <button type="submit"
                    class="px-6 py-3 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold rounded-xl text-xs sm:text-sm shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Verifikasi Dokumen</span>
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

            <div class="bg-white rounded-3xl border-2 border-emerald-500/80 shadow-lg overflow-hidden">
                {{-- Banner Status Sah --}}
                <div class="bg-emerald-600 px-6 py-5 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center shrink-0">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <span class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-100 block">Hasil Pemeriksaan Buku Agenda Kelurahan</span>
                            <h2 class="text-lg sm:text-xl font-extrabold tracking-tight">DOKUMEN ASLI, SAH & TERDAFTAR</h2>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white text-emerald-800 font-mono font-extrabold text-xs self-start sm:self-center shadow-2xs">
                        ✓ VALID: {{ $arsip->kode_verifikasi }}
                    </span>
                </div>

                {{-- Rincian Dokumen --}}
                <div class="p-6 sm:p-8 space-y-6">
                    <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-xs text-emerald-950 leading-relaxed">
                        Dokumen surat di bawah ini dinyatakan <strong>benar dan sah</strong> tercatat pada Pangkalan Data Buku Agenda Surat Keluar (<code>t_arsip_surat_keluar</code>) <strong>{{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}</strong>, {{ $pengaturan->kecamatan ?? 'Kecamatan Batuceper' }}, {{ $pengaturan->kota ?? 'Kota Tangerang' }}.
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Jenis Dokumen Surat</span>
                            <p class="text-sm font-extrabold text-[#0a2647]">{{ $permohonan->jenisLayanan->nama_layanan ?? '-' }}</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Nomor Surat Resmi Kelurahan</span>
                            <p class="text-sm font-mono font-extrabold text-emerald-700">{{ $arsip->nomor_surat_resmi }}</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Nama Warga Pemohon</span>
                            <p class="text-sm font-bold text-slate-900">{{ $pemohon->name ?? '-' }}</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">NIK Kependudukan (Disamarkan)</span>
                            <p class="text-sm font-mono font-bold text-slate-800">{{ $maskedNik }}</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Domisili RT / RW</span>
                            <p class="font-bold text-slate-800">
                                RT {{ str_pad($pemohon->rt ?? '001', 3, '0', STR_PAD_LEFT) }} / RW {{ str_pad($pemohon->rw ?? '001', 3, '0', STR_PAD_LEFT) }}, Kel. Poris Jaya
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Nomor Tiket Pelayanan</span>
                            <p class="font-mono font-bold text-slate-800">{{ $permohonan->nomor_tiket }}</p>
                        </div>

                        <div class="md:col-span-2 p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Maksud / Keperluan Penerbitan Surat</span>
                            <p class="font-medium text-slate-800 leading-relaxed">"{{ $permohonan->catatan_pemohon }}"</p>
                        </div>
                    </div>

                    {{-- Detail Pengesahan Pejabat --}}
                    <div class="pt-4 border-t border-slate-200">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0a2647] mb-3 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Informasi Pengesahan & Pejabat Penandatangan
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Pejabat Penandatangan</span>
                                <p class="font-extrabold text-slate-900 mt-0.5">{{ $arsip->pejabat_penandatangan }}</p>
                                <p class="text-[11px] text-slate-500">{{ $arsip->jabatan_penandatangan }} (NIP. {{ $arsip->nip_penandatangan ?? '-' }})</p>
                            </div>

                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Tanggal Diterbitkan</span>
                                <p class="font-bold text-slate-900 mt-0.5">{{ $arsip->tanggal_terbit->translatedFormat('l, d F Y') }}</p>
                                <p class="text-[11px] text-emerald-700 font-semibold">Status: Aktif & Sah</p>
                            </div>

                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Diverifikasi Oleh Petugas</span>
                                <p class="font-bold text-slate-900 mt-0.5">{{ $arsip->petugasPenerbit->name ?? ($permohonan->petugas->name ?? 'Petugas Loket Kelurahan') }}</p>
                                <p class="text-[11px] text-slate-500">Seksi Pelayanan Umum</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- Jika Kode Tidak Ditemukan --}}
            <div class="bg-white rounded-3xl border-2 border-rose-300 p-8 text-center shadow-sm space-y-4">
                <div class="w-14 h-14 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="max-w-lg mx-auto space-y-1.5">
                    <h2 class="text-lg font-extrabold text-rose-900">Dokumen Tidak Ditemukan / Kode Tidak Terdaftar</h2>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Pencarian dengan kode <strong>"{{ $kodeInput }}"</strong> tidak ditemukan dalam Buku Agenda Surat Keluar Kelurahan Poris Jaya, atau permohonan surat tersebut belum berstatus <strong>Selesai</strong>.
                    </p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('tracking', ['nomor_tiket' => $kodeInput]) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                        <span>Coba Lacak Status Tiket di Halaman Pelacakan &rarr;</span>
                    </a>
                </div>
            </div>
        @endif
    @endif

</div>
@endsection

