@extends('layouts.warga', ['title' => 'Detail Peminjaman: ' . $peminjaman->nomor_peminjaman])

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
        <span>/</span>
        <a href="{{ route('warga.peminjaman.index') }}" class="hover:text-emerald-700 transition">Peminjaman Fasilitas</a>
        <span>/</span>
        <span class="text-slate-700 font-semibold">{{ $peminjaman->nomor_peminjaman }}</span>
    </nav>

    {{-- Header Banner --}}
    <div class="bg-gradient-to-r from-[#071e3d] via-[#0a2647] to-[#144272] rounded-3xl p-6 sm:p-8 text-white shadow-lg border border-amber-500/20 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold uppercase tracking-wider border border-amber-500/30 mb-1">
                    Peminjaman Sarana Prasarana
                </span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                    {{ $peminjaman->barang->nama_barang ?? 'Barang Inventaris' }}
                </h1>
                <p class="text-xs text-slate-300 font-mono mt-1">
                    Nomor Tiket: <strong class="text-white">{{ $peminjaman->nomor_peminjaman }}</strong> &bull; Diajukan pada {{ $peminjaman->created_at->isoFormat('dddd, D MMMM Y [pukul] HH:mm') }} WIB
                </p>
            </div>
            <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-extrabold border {{ $peminjaman->status_badge }} shrink-0">
                {{ $peminjaman->status }}
            </span>
        </div>
    </div>

    @include('components.alert')

    {{-- Main Grid Content --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Detail Peminjaman & Barang (2 Cols) --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Card Detail Barang & Jadwal --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Rincian Sarana & Jadwal</h2>
                    </div>
                    <span class="text-xs font-mono text-slate-400">{{ $peminjaman->barang->kode_barang ?? '-' }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Fasilitas / Barang</span>
                        <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $peminjaman->barang->nama_barang ?? '-' }}</p>
                        <span class="text-[11px] text-slate-500 font-medium">{{ $peminjaman->barang->kategori ?? 'Umum' }}</span>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Jumlah Dipinjam</span>
                        <p class="font-extrabold text-amber-800 text-base mt-0.5">{{ $peminjaman->jumlah_pinjam }} Unit</p>
                        <span class="text-[11px] text-slate-500">Stok Kelurahan: {{ $peminjaman->barang->jumlah_total ?? '-' }} Unit</span>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Periode Peminjaman</span>
                        <p class="font-bold text-slate-900 mt-0.5">
                            {{ $peminjaman->tanggal_mulai->isoFormat('D MMMM Y') }} s/d {{ $peminjaman->tanggal_selesai_rencana->isoFormat('D MMMM Y') }}
                        </p>
                        <span class="text-[11px] text-teal-700 font-bold">Durasi: {{ $peminjaman->durasi_hari }} Hari</span>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Lokasi Pengambilan Barang</span>
                        <p class="font-bold text-slate-900 mt-0.5">
                            {{ $peminjaman->barang->lokasi_penyimpanan ?? 'Kantor Kelurahan Poris Jaya' }}
                        </p>
                        <span class="text-[11px] text-slate-500">Ambil pada jam kerja operasional</span>
                    </div>
                </div>

                {{-- Tujuan Peminjaman --}}
                <div class="bg-amber-50/40 p-4 rounded-2xl border border-amber-200/60 space-y-1.5">
                    <span class="text-amber-800 text-[10px] font-extrabold uppercase tracking-wider block flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Tujuan & Rangkaian Kegiatan Acara:
                    </span>
                    <p class="text-slate-800 text-xs sm:text-sm leading-relaxed bg-white/90 p-3.5 rounded-xl border border-amber-200/50 whitespace-pre-line">
                        {{ $peminjaman->tujuan_peminjaman }}
                    </p>
                </div>

                {{-- Kondisi Barang Sebelum & Sesudah --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs pt-1">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-400 text-[10px] block font-bold uppercase">Kondisi Saat Penyerahan</span>
                        <span class="font-bold text-slate-800">{{ $peminjaman->kondisi_sebelum ?? 'Baik & Lengkap' }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-400 text-[10px] block font-bold uppercase">Kondisi Saat Pengembalian</span>
                        <span class="font-bold text-slate-800">{{ $peminjaman->kondisi_sesudah ?? 'Menunggu Pengembalian' }}</span>
                    </div>
                </div>
            </div>

            {{-- Catatan Verifikator Petugas --}}
            @if($peminjaman->catatan_petugas)
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-3">
                    <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Catatan Petugas Kelurahan</h2>
                    </div>
                    <div class="p-4 rounded-2xl bg-teal-50/50 border border-teal-200/70 text-xs text-slate-800 leading-relaxed">
                        {{ $peminjaman->catatan_petugas }}
                    </div>
                    @if($peminjaman->petugas)
                        <div class="text-[11px] text-slate-400">
                            Diverifikasi oleh: <strong class="text-slate-600">{{ $peminjaman->petugas->name }}</strong>
                        </div>
                    @endif
                </div>
            @endif

        </div>

        {{-- Right: Status & Aksi Warga (1 Col) --}}
        <div class="space-y-6">

            {{-- Card Ringkasan Status & Panduan --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Tindakan Pemohon</h2>
                </div>

                {{-- Status Explanations --}}
                @if($peminjaman->status === 'Diajukan')
                    <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-xs text-blue-900 space-y-1.5">
                        <div class="font-extrabold flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Menunggu Persetujuan</span>
                        </div>
                        <p class="leading-relaxed">
                            Permohonan Anda sedang dalam antrean verifikasi petugas seksi sarana prasarana kelurahan.
                        </p>
                    </div>

                    {{-- Tombol Batalkan --}}
                    <form action="{{ route('warga.peminjaman.batal', $peminjaman->nomor_peminjaman) }}"
                          method="POST"
                          data-confirm-title="Batalkan Permohonan Peminjaman?"
                          data-confirm-message="Permohonan peminjaman fasilitas ini akan dibatalkan dan kuota sarana dikembalikan ke daftar inventaris kelurahan."
                          data-confirm-btn="Ya, Batalkan Peminjaman"
                          data-confirm-type="danger">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs transition">
                            Batalkan Permohonan Ini
                        </button>
                    </form>

                @elseif($peminjaman->status === 'Disetujui')
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 space-y-2">
                        <div class="font-extrabold flex items-center gap-1.5 text-emerald-800">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Permohonan Disetujui</span>
                        </div>
                        <p class="leading-relaxed text-[11px]">
                            Silakan bawa tanda terima peminjaman ke Kantor Kelurahan Poris Jaya pada tanggal <strong>{{ $peminjaman->tanggal_mulai->isoFormat('D MMMM Y') }}</strong> untuk serah terima barang.
                        </p>
                    </div>

                    <a href="{{ route('warga.peminjaman.tanda-terima', $peminjaman->nomor_peminjaman) }}" target="_blank"
                       class="w-full py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shadow-xs transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Lembar Tanda Terima</span>
                    </a>

                @elseif($peminjaman->status === 'Sedang Dipinjam')
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1.5">
                        <div class="font-extrabold flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <span>Barang Sedang Digunakan</span>
                        </div>
                        <p class="leading-relaxed text-[11px]">
                            Barang inventaris berada di bawah tanggung jawab pemohon. Harap dikembalikan paling lambat tanggal <strong>{{ $peminjaman->tanggal_selesai_rencana->isoFormat('D MMMM Y') }}</strong> dalam keadaan bersih dan lengkap.
                        </p>
                    </div>

                    <a href="{{ route('warga.peminjaman.tanda-terima', $peminjaman->nomor_peminjaman) }}" target="_blank"
                       class="w-full py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shadow-xs transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Tanda Terima</span>
                    </a>

                @elseif($peminjaman->status === 'Dikembalikan')
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-700 space-y-1.5">
                        <div class="font-extrabold text-slate-800 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Barang Telah Dikembalikan</span>
                        </div>
                        <p class="leading-relaxed text-[11px]">
                            Peminjaman telah selesai pada {{ optional($peminjaman->tanggal_kembali_aktual)->isoFormat('D MMMM Y') ?? 'tanggal selesai' }}. Terima kasih telah merawat aset kelurahan dengan baik.
                        </p>
                    </div>

                @elseif($peminjaman->status === 'Ditolak')
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-1.5">
                        <div class="font-extrabold flex items-center gap-1.5 text-rose-800">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span>Permohonan Ditolak / Dibatalkan</span>
                        </div>
                        <p class="leading-relaxed text-[11px]">
                            Permohonan tidak dapat diproses lebih lanjut. Silakan periksa catatan petugas untuk keterangan detail.
                        </p>
                    </div>
                @endif

                <a href="{{ route('warga.peminjaman.index') }}"
                   class="w-full py-2 px-4 rounded-xl border border-slate-200 text-center text-xs font-bold text-slate-600 hover:bg-slate-50 transition block">
                    &larr; Kembali ke Riwayat Peminjaman
                </a>
            </div>

            {{-- Info Kontak Layanan Kelurahan --}}
            <div class="bg-slate-50 rounded-3xl border border-slate-200/80 p-5 space-y-3 text-xs">
                <span class="font-extrabold text-[#0a2647] uppercase tracking-wider block text-[11px]">
                    Bantuan Layanan Sarana Prasarana
                </span>
                <p class="text-slate-600 text-[11px] leading-relaxed">
                    Jika ada perubahan jadwal kegiatan mendadak, silakan koordinasikan dengan petugas loket kelurahan atau hubungi nomor layanan WhatsApp resmi Kelurahan Poris Jaya.
                </p>
            </div>

        </div>

    </div>

</div>
@endsection
