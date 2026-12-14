@extends('layouts.guest', ['title' => 'Lacak Status Berkas'])

@section('content')

<x-portal-header
    title="Lacak Status Berkas Pelayanan"
    subtitle="Pantau perkembangan permohonan surat administrasi, laporan pengaduan masyarakat, atau peminjaman fasilitas Kelurahan Poris Jaya."
    :breadcrumb="[
        ['label' => 'Layanan', 'url' => route('layanan.index')],
        ['label' => 'Lacak Status Berkas'],
    ]"
/>

{{-- Panel Form & Hasil Pelacakan (Gaya PPID Kota Tangerang di Atas Putih Murni) --}}
<section class="bg-white pt-8 pb-16 sm:pb-24">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Panel Input Terpusat --}}
        <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgba(15,23,42,0.08)] border border-slate-100 p-6 sm:p-8">
            <form action="{{ route('tracking') }}" method="GET" class="space-y-4">
                <div class="space-y-1.5">
                    <label for="nomor_tiket" class="block text-xs sm:text-sm font-semibold text-slate-800">
                        Nomor Tiket / Registrasi <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="nomor_tiket"
                           name="nomor_tiket"
                           value="{{ $query }}"
                           placeholder="Masukkan Nomor Tiket (contoh: PJ-SRV-202610-0001)"
                           required
                           class="w-full px-4 py-3 bg-white border border-slate-200 text-slate-900 placeholder-slate-400 rounded-xl text-sm font-mono focus:border-[#0d5c9f] focus:ring-2 focus:ring-[#0d5c9f]/15 focus:outline-hidden transition">
                    <p class="text-xs text-slate-500">
                        Nomor tiket tercantum pada tanda terima pengajuan: <code class="font-mono text-slate-700">PJ-SRV-…</code> untuk surat, <code class="font-mono text-slate-700">PJ-ADU-…</code> untuk pengaduan, atau <code class="font-mono text-slate-700">PINJAM-…</code> untuk peminjaman fasilitas.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2.5 pt-2">
                    <button type="submit"
                            class="px-8 py-2.5 bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold rounded-full text-sm transition-colors cursor-pointer">
                        Periksa Status
                    </button>
                    @if(!empty($query))
                        <a href="{{ route('tracking') }}"
                           class="px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 font-medium rounded-full text-sm transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Hasil Pencarian --}}
        @if(!empty($query))
            <div class="mt-6">
                @if($hasilPermohonan)
                    {{-- Hasil: Permohonan Surat --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_6px_24px_rgba(15,23,42,0.06)] p-6 sm:p-8 space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-slate-200">
                            <div>
                                <p class="text-xs font-semibold text-[#0d5c9f]">Permohonan Surat Administrasi</p>
                                <h2 class="text-lg font-bold text-slate-900 mt-0.5">
                                    {{ $hasilPermohonan->jenisLayanan->nama_layanan ?? 'Surat Keterangan Kelurahan' }}
                                </h2>
                                <p class="text-xs text-slate-500 mt-1">
                                    Nomor Tiket: <span class="font-mono font-semibold text-slate-800">{{ $hasilPermohonan->nomor_tiket }}</span>
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border self-start {{ $hasilPermohonan->status_badge }}">
                                {{ $hasilPermohonan->label_status }}
                            </span>
                        </div>

                        <dl class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 text-xs sm:text-sm">
                            <div class="py-2.5 sm:py-0 sm:pr-5">
                                <dt class="text-xs text-slate-400">Tanggal Pengajuan</dt>
                                <dd class="font-semibold text-slate-800 mt-0.5">{{ $hasilPermohonan->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</dd>
                            </div>
                            <div class="py-2.5 sm:py-0 sm:px-5">
                                <dt class="text-xs text-slate-400">Estimasi Penyelesaian</dt>
                                <dd class="font-semibold text-slate-800 mt-0.5">{{ $hasilPermohonan->jenisLayanan->estimasi_hari ?? 1 }} Hari Kerja</dd>
                            </div>
                            <div class="py-2.5 sm:py-0 sm:pl-5">
                                <dt class="text-xs text-slate-400">Tahap Saat Ini</dt>
                                <dd class="font-semibold text-[#0d5c9f] mt-0.5">{{ $hasilPermohonan->label_status }}</dd>
                            </div>
                        </dl>

                        @if($hasilPermohonan->status === 'Selesai' && $hasilPermohonan->arsipSurat)
                            <div class="pl-4 pr-4 py-3.5 bg-emerald-50/70 border-l-3 border-emerald-600 rounded-r-lg space-y-0.5">
                                <p class="text-xs font-semibold text-emerald-800">Surat Telah Terbit</p>
                                <p class="text-xs sm:text-sm text-emerald-950 leading-relaxed">
                                    Diterbitkan pada <strong>{{ $hasilPermohonan->arsipSurat->tanggal_terbit->isoFormat('D MMMM Y') }}</strong>.
                                    Keaslian surat dapat diperiksa dengan memindai QR Code pada lembar surat.
                                </p>
                            </div>
                        @endif

                        {{-- Riwayat Tahapan --}}
                        <div class="space-y-3.5 pt-2 border-t border-slate-100">
                            <h3 class="text-xs font-semibold text-[#0d5c9f]">Riwayat Pemeriksaan Berkas</h3>
                            <ol class="space-y-4 pl-3 border-l-2 border-slate-200 ml-1.5">
                                @forelse($hasilPermohonan->riwayatStatus as $riwayat)
                                    <li class="relative pl-5">
                                        <span class="absolute -left-[1.15rem] top-1 w-2.5 h-2.5 rounded-full bg-[#0d5c9f] ring-4 ring-white"></span>
                                        <div class="text-sm font-semibold text-slate-900">{{ $riwayat->status_baru }}</div>
                                        <div class="text-xs text-slate-400">{{ $riwayat->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                                    </li>
                                @empty
                                    <li class="relative pl-5">
                                        <span class="absolute -left-[1.15rem] top-1 w-2.5 h-2.5 rounded-full bg-[#0d5c9f] ring-4 ring-white"></span>
                                        <div class="text-sm font-semibold text-slate-900">Permohonan Tercatat</div>
                                        <div class="text-xs text-slate-400">{{ $hasilPermohonan->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                                    </li>
                                @endforelse
                            </ol>
                        </div>

                        @include('portal.partials.rincian-pemilik', [
                            'pemilikId' => $hasilPermohonan->user_id,
                            'tautan'    => route('warga.permohonan.show', $hasilPermohonan->nomor_tiket),
                        ])
                    </div>

                @elseif($hasilPengaduan)
                    {{-- Hasil: Pengaduan Warga --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_6px_24px_rgba(15,23,42,0.06)] p-6 sm:p-8 space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-slate-200">
                            <div>
                                <p class="text-xs font-semibold text-[#0d5c9f]">Laporan Pengaduan Masyarakat</p>
                                <h2 class="text-lg font-bold text-slate-900 mt-0.5">
                                    Pengaduan Kategori {{ $hasilPengaduan->kategori }}
                                </h2>
                                <p class="text-xs text-slate-500 mt-1">
                                    Nomor Tiket: <span class="font-mono font-semibold text-slate-800">{{ $hasilPengaduan->nomor_pengaduan }}</span> &middot; Dikirim {{ $hasilPengaduan->created_at->isoFormat('D MMMM Y') }}
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border self-start {{ $hasilPengaduan->status_badge }}">
                                {{ $hasilPengaduan->status }}
                            </span>
                        </div>

                        <div class="space-y-3.5">
                            <h3 class="text-xs font-semibold text-[#0d5c9f]">Riwayat Penanganan</h3>
                            <ol class="space-y-4 pl-3 border-l-2 border-slate-200 ml-1.5">
                                @forelse($hasilPengaduan->tindakLanjut as $tindak)
                                    <li class="relative pl-5">
                                        <span class="absolute -left-[1.15rem] top-1 w-2.5 h-2.5 rounded-full bg-[#0d5c9f] ring-4 ring-white"></span>
                                        <div class="text-sm font-semibold text-slate-900">{{ $tindak->status_pengaduan }}</div>
                                        <div class="text-xs text-slate-400">{{ $tindak->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                                    </li>
                                @empty
                                    <li class="relative pl-5">
                                        <span class="absolute -left-[1.15rem] top-1 w-2.5 h-2.5 rounded-full bg-[#0d5c9f] ring-4 ring-white"></span>
                                        <div class="text-sm font-semibold text-slate-900">Laporan Diterima Kelurahan</div>
                                        <div class="text-xs text-slate-400">Menunggu penerimaan dan tindak lanjut petugas</div>
                                    </li>
                                @endforelse
                            </ol>
                        </div>

                        @include('portal.partials.rincian-pemilik', [
                            'pemilikId' => $hasilPengaduan->user_id,
                            'tautan'    => route('warga.pengaduan.show', $hasilPengaduan->nomor_pengaduan),
                        ])
                    </div>

                @elseif($hasilPeminjaman)
                    {{-- Hasil: Peminjaman Fasilitas --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_6px_24px_rgba(15,23,42,0.06)] p-6 sm:p-8 space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-slate-200">
                            <div>
                                <p class="text-xs font-semibold text-[#0d5c9f]">Peminjaman Sarana &amp; Fasilitas</p>
                                <h2 class="text-lg font-bold text-slate-900 mt-0.5">
                                    {{ $hasilPeminjaman->barang->nama_barang ?? 'Fasilitas Kelurahan' }}
                                </h2>
                                <p class="text-xs text-slate-500 mt-1">
                                    Nomor Tiket: <span class="font-mono font-semibold text-slate-800">{{ $hasilPeminjaman->nomor_peminjaman }}</span> &middot; Jumlah: {{ $hasilPeminjaman->jumlah_pinjam }} Unit
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border self-start {{ $hasilPeminjaman->status_badge }}">
                                {{ $hasilPeminjaman->label_status }}
                            </span>
                        </div>

                        <dl class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 text-xs sm:text-sm">
                            <div class="py-2.5 sm:py-0 sm:pr-5">
                                <dt class="text-xs text-slate-400">Jadwal Peminjaman</dt>
                                <dd class="font-semibold text-slate-800 mt-0.5">
                                    {{ $hasilPeminjaman->tanggal_mulai->isoFormat('D MMMM Y') }} s.d. {{ $hasilPeminjaman->tanggal_selesai_rencana->isoFormat('D MMMM Y') }}
                                </dd>
                            </div>
                            <div class="py-2.5 sm:py-0 sm:pl-5">
                                <dt class="text-xs text-slate-400">Durasi Peminjaman</dt>
                                <dd class="font-semibold text-slate-800 mt-0.5">{{ $hasilPeminjaman->durasi_hari }} Hari</dd>
                            </div>
                        </dl>

                        @include('portal.partials.rincian-pemilik', [
                            'pemilikId' => $hasilPeminjaman->user_id,
                            'tautan'    => route('warga.peminjaman.show', $hasilPeminjaman->nomor_peminjaman),
                        ])
                    </div>

                @else
                    {{-- Tidak Ditemukan --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_6px_24px_rgba(15,23,42,0.06)] p-8 text-center space-y-2">
                        <h2 class="text-base font-bold text-[#0d5c9f]">Nomor Tiket Tidak Ditemukan</h2>
                        <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto leading-relaxed">
                            Nomor tiket <strong class="font-mono text-slate-800">"{{ $query }}"</strong> tidak ditemukan pada data pelayanan Kelurahan Poris Jaya. Pastikan penulisan tanda hubung dan angka sudah sesuai.
                        </p>
                    </div>
                @endif
            </div>
        @endif

    </div>
</section>
@endsection
