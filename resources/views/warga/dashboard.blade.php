@extends('layouts.warga', ['title' => 'Dashboard Pelayanan Warga'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Alert Notifikasi Sistem --}}
    @include('components.alert')

    {{-- Welcome Banner Elegan --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0a2647] via-[#144272] to-[#0a2647] text-white p-6 sm:p-8 shadow-md">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] font-bold uppercase tracking-wider border border-emerald-400/30">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Sistem Pelayanan Terpadu Kelurahan
                </div>
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-white tracking-tight">
                    Selamat Datang, {{ auth()->user()->name }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                    Ajukan surat pengantar dan keterangan kependudukan secara daring tanpa perlu antre di kantor kelurahan. Pantau status verifikasi berkas Anda secara transparan.
                </p>
            </div>
            <div class="shrink-0 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('warga.permohonan.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Ajukan Surat Baru</span>
                </a>
                <a href="{{ route('warga.permohonan.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-semibold text-xs sm:text-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Riwayat Permohonan</span>
                </a>
            </div>
        </div>
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
    </div>

    {{-- Kartu Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        {{-- Permohonan Aktif --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:border-blue-300 transition-all flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#144272] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Permohonan Aktif</p>
                <p class="text-2xl font-extrabold text-[#0a2647]">{{ $permohonanAktif }}</p>
                <p class="text-[10px] text-slate-500">Antrean & proses verifikasi</p>
            </div>
        </div>

        {{-- Surat Selesai Diterbitkan --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:border-emerald-300 transition-all flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Surat Selesai</p>
                <p class="text-2xl font-extrabold text-emerald-700">{{ $permohonanSelesai }}</p>
                <p class="text-[10px] text-slate-500">Dokumen telah terbit</p>
            </div>
        </div>

        {{-- Pengaduan Warga --}}
        <a href="{{ route('warga.pengaduan.index') }}"
           class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:border-indigo-400 hover:shadow-md transition-all flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 group-hover:scale-105 transition-transform flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 group-hover:text-indigo-700 transition">Pengaduan Saya</p>
                <p class="text-2xl font-extrabold text-indigo-700">{{ $totalPengaduan }}</p>
                <p class="text-[10px] text-slate-500">Laporan aspirasi dikirim &rarr;</p>
            </div>
        </a>

        {{-- Peminjaman Fasilitas --}}
        <a href="{{ route('warga.peminjaman.index') }}"
           class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:border-amber-400 hover:shadow-md transition-all flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-700 group-hover:scale-105 transition-transform flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 group-hover:text-amber-700 transition">Fasilitas Dipinjam</p>
                <p class="text-2xl font-extrabold text-amber-700">{{ $peminjamanAktif }}</p>
                <p class="text-[10px] text-slate-500">Alat/fasilitas aktif &rarr;</p>
            </div>
        </a>

    </div>

    {{-- 3 Kartu Aksi Cepat Terpadu --}}
    <div class="space-y-3">
        <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#0a2647] flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            Aksi Layanan Kelurahan Terpadu
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            
            {{-- Modul 1: Pelayanan Surat --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:border-[#144272]/40 transition-all flex flex-col justify-between group">
                <div class="space-y-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#144272] flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-base font-bold text-slate-900 group-hover:text-[#144272] transition">Pengajuan Surat Online</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Ajukan surat pengantar SKCK, keterangan domisili, keterangan usaha (SKU), tidak mampu (SKTM), dll secara mandiri.
                        </p>
                    </div>
                </div>
                <div class="pt-5 mt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-semibold text-emerald-600">Gratis & Resmi</span>
                    <a href="{{ route('warga.permohonan.create') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#144272] hover:text-emerald-600 transition">
                        Ajukan Sekarang &rarr;
                    </a>
                </div>
            </div>

            {{-- Modul 2: Pengaduan Warga --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:border-indigo-400 hover:shadow-sm transition-all flex flex-col justify-between group">
                <div class="space-y-3">
                    <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-base font-bold text-slate-900 group-hover:text-indigo-700 transition">Pengaduan Masyarakat</h4>
                            <span class="px-1.5 py-0.5 text-[9px] font-bold rounded bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Laporkan permasalahan lingkungan di sekitar RW Anda seperti jalan rusak, tumpukan sampah, atau gangguan ketertiban.
                        </p>
                    </div>
                </div>
                <div class="pt-5 mt-4 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('warga.pengaduan.index') }}" class="text-[11px] font-semibold text-slate-500 hover:text-slate-800 transition">
                        Riwayat Aduan
                    </a>
                    <a href="{{ route('warga.pengaduan.create') }}" class="inline-flex items-center gap-1 text-xs font-bold text-indigo-700 hover:text-indigo-900 transition">
                        Buat Aduan &rarr;
                    </a>
                </div>
            </div>

            {{-- Modul 3: Peminjaman Inventaris --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:border-amber-400 hover:shadow-sm transition-all flex flex-col justify-between group">
                <div class="space-y-3">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-base font-bold text-slate-900 group-hover:text-amber-700 transition">Peminjaman Fasilitas</h4>
                            <span class="px-1.5 py-0.5 text-[9px] font-bold rounded bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Fasilitas inventaris kelurahan seperti tenda, kursi, sound system, atau ruang serbaguna untuk keperluan kegiatan warga.
                        </p>
                    </div>
                </div>
                <div class="pt-5 mt-4 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('warga.peminjaman.katalog') }}" class="text-[11px] font-semibold text-slate-500 hover:text-slate-800 transition">
                        Katalog Fasilitas
                    </a>
                    <a href="{{ route('warga.peminjaman.create') }}" class="inline-flex items-center gap-1 text-xs font-bold text-amber-700 hover:text-amber-900 transition">
                        Pinjam Fasilitas &rarr;
                    </a>
                </div>
            </div>

        </div>
    </div>

    {{-- Bagian Permohonan Surat Terkini Saya --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4.5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-extrabold text-[#0a2647]">Permohonan Surat Terkini</h3>
                <p class="text-xs text-slate-500">Status perkembangan pengajuan surat keterangan Anda</p>
            </div>
            <a href="{{ route('warga.permohonan.index') }}" class="text-xs font-bold text-[#144272] hover:text-emerald-600 transition flex items-center gap-1">
                <span>Lihat Semua Permohonan</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($permohonanTerbaru->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 text-slate-500 border-b border-slate-100">
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">No. Tiket</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Jenis Layanan Surat</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Tanggal Pengajuan</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Status Berkas</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($permohonanTerbaru as $p)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-3.5 px-6 font-mono font-bold text-[#144272]">
                                    {{ $p->nomor_tiket }}
                                </td>
                                <td class="py-3.5 px-6">
                                    <p class="font-bold text-slate-800">{{ $p->jenisLayanan->nama_layanan ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-500 line-clamp-1">{{ $p->catatan_pemohon }}</p>
                                </td>
                                <td class="py-3.5 px-6 text-slate-500">
                                    {{ $p->created_at->translatedFormat('d M Y, H:i') }} WIB
                                </td>
                                <td class="py-3.5 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $p->status_badge }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-right">
                                    <a href="{{ route('warga.permohonan.show', $p->nomor_tiket) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-[#144272] hover:bg-[#144272] hover:text-white font-bold text-[11px] transition">
                                        Detail & Lacak &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12 px-4 space-y-3">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-50 text-[#144272] flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Pengajuan Surat</h4>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    Anda belum pernah mengajukan surat keterangan. Klik tombol di bawah ini untuk memulai pengajuan secara online.
                </p>
                <div class="pt-2">
                    <a href="{{ route('warga.permohonan.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#144272] hover:bg-[#0a2647] text-white text-xs font-bold shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Mulai Pengajuan Pertama
                    </a>
                </div>
            </div>
        @endif
    </div>

    {{-- Bagian Pengaduan Masyarakat Terkini Saya --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4.5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-extrabold text-[#0a2647] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                    Pengaduan & Aspirasi Terkini Saya
                </h3>
                <p class="text-xs text-slate-500">Status penanganan laporan lingkungan dan ketertiban yang Anda sampaikan</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('warga.pengaduan.create') }}" class="text-xs font-bold text-indigo-700 hover:text-indigo-900 transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Buat Aduan Baru</span>
                </a>
                <span class="text-slate-300">|</span>
                <a href="{{ route('warga.pengaduan.index') }}" class="text-xs font-bold text-[#144272] hover:text-emerald-600 transition flex items-center gap-1">
                    <span>Lihat Semua ({{ $totalPengaduan }})</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        @if($pengaduanTerbaru->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 text-slate-500 border-b border-slate-100">
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">No. Aduan</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Judul & Kategori</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Lokasi Kejadian</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Tanggal Lapor</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Status</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pengaduanTerbaru as $aduan)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-3.5 px-6 font-mono font-bold text-indigo-700">
                                    {{ $aduan->nomor_pengaduan }}
                                </td>
                                <td class="py-3.5 px-6">
                                    <p class="font-bold text-slate-800">{{ $aduan->judul_pengaduan }}</p>
                                    <span class="text-[10px] font-semibold text-slate-500">{{ $aduan->kategori }}</span>
                                </td>
                                <td class="py-3.5 px-6 text-slate-600">
                                    <span class="line-clamp-1">{{ $aduan->lokasi_kejadian }}</span>
                                </td>
                                <td class="py-3.5 px-6 text-slate-500">
                                    {{ $aduan->created_at->isoFormat('D MMM Y, HH:mm') }} WIB
                                </td>
                                <td class="py-3.5 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $aduan->status_badge }}">
                                        {{ $aduan->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-right">
                                    <a href="{{ route('warga.pengaduan.show', $aduan->nomor_pengaduan) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-700 hover:text-white font-bold text-[11px] transition">
                                        Detail & Lacak &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-10 px-4 space-y-2.5">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Pengaduan yang Dikirim</h4>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    Menemukan fasilitas rusak, tumpukan sampah, atau keluhan lingkungan di sekitar RW Anda? Sampaikan laporan Anda kepada pihak kelurahan secara langsung.
                </p>
                <div class="pt-1.5">
                    <a href="{{ route('warga.pengaduan.create') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-bold shadow-xs transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Laporkan Keluhan Lingkungan
                    </a>
                </div>
            </div>
        @endif
    </div>

    {{-- Bagian Peminjaman Fasilitas & Inventaris Terkini Saya --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4.5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-extrabold text-[#0a2647] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Peminjaman Sarana & Fasilitas Terkini Saya
                </h3>
                <p class="text-xs text-slate-500">Status penggunaan tenda, kursi, audio, atau aula kelurahan yang Anda ajukan</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('warga.peminjaman.katalog') }}" class="text-xs font-bold text-amber-700 hover:text-amber-900 transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Katalog Fasilitas</span>
                </a>
                <span class="text-slate-300">|</span>
                <a href="{{ route('warga.peminjaman.index') }}" class="text-xs font-bold text-[#144272] hover:text-emerald-600 transition flex items-center gap-1">
                    <span>Riwayat Peminjaman</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        @if($peminjamanTerbaru->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 text-slate-500 border-b border-slate-100">
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">No. Peminjaman</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Fasilitas / Barang</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Jumlah</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Jadwal Acara</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Status</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($peminjamanTerbaru as $pinjam)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-3.5 px-6 font-mono font-bold text-amber-800">
                                    {{ $pinjam->nomor_peminjaman }}
                                </td>
                                <td class="py-3.5 px-6">
                                    <p class="font-bold text-slate-800">{{ $pinjam->barang->nama_barang ?? '-' }}</p>
                                    <span class="text-[10px] text-slate-400">{{ $pinjam->barang->kategori ?? 'Umum' }}</span>
                                </td>
                                <td class="py-3.5 px-6 font-bold text-slate-700">
                                    {{ $pinjam->jumlah_pinjam }} Unit
                                </td>
                                <td class="py-3.5 px-6 text-slate-600">
                                    {{ $pinjam->tanggal_mulai->isoFormat('D MMM') }} s/d {{ $pinjam->tanggal_selesai_rencana->isoFormat('D MMM Y') }}
                                    <span class="text-[10px] text-teal-700 font-bold block">({{ $pinjam->durasi_hari }} Hari)</span>
                                </td>
                                <td class="py-3.5 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $pinjam->status_badge }}">
                                        {{ $pinjam->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-right">
                                    <a href="{{ route('warga.peminjaman.show', $pinjam->nomor_peminjaman) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-amber-50 text-amber-800 hover:bg-amber-600 hover:text-white font-bold text-[11px] transition">
                                        Detail & Lacak &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-10 px-4 space-y-2.5">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Peminjaman Fasilitas Aktif</h4>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    Kelurahan Poris Jaya menyediakan fasilitas tenda kerucut, kursi lipat, sound system, hingga aula serbaguna gratis untuk kegiatan sosial kemasyarakatan Anda.
                </p>
                <div class="pt-1.5">
                    <a href="{{ route('warga.peminjaman.katalog') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-xs transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Jelajahi Katalog Fasilitas
                    </a>
                </div>
            </div>
        @endif
    </div>

    {{-- Akses Cepat Katalog Layanan Surat Populer --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#0a2647] flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#144272]"></span>
                Layanan Surat yang Sering Dibutuhkan Warga
            </h3>
            <a href="{{ route('warga.permohonan.create') }}" class="text-xs font-bold text-[#144272] hover:text-emerald-600 transition">
                Lihat Semua ({{ count($layananPopuler) }}+ Layanan) &rarr;
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($layananPopuler as $item)
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:border-[#144272]/40 transition-all flex flex-col justify-between group">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#144272]/10 text-[#144272]">{{ $item->kode_layanan }}</span>
                            <span class="text-[10px] font-medium text-slate-500">Est. {{ $item->estimasi_hari }} hari</span>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900 group-hover:text-[#144272] transition">{{ $item->nama_layanan }}</h4>
                        <p class="text-[11px] text-slate-500 line-clamp-2">{{ $item->deskripsi }}</p>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[10px] text-emerald-600 font-semibold">Gratis (Rp 0)</span>
                        <a href="{{ route('warga.permohonan.form', $item->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#144272] hover:text-emerald-600 transition">
                            Ajukan &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
