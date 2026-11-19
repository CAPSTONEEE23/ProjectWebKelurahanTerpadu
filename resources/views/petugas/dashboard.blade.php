@extends('layouts.petugas', ['title' => 'Dashboard Kerja Petugas'])

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-[#071e3d] via-[#0a2647] to-[#144272] rounded-3xl p-6 sm:p-8 text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6 border border-amber-500/20">
        <div class="space-y-1.5">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold uppercase tracking-wider border border-amber-500/30">
                Meja Kerja Pelayanan Kelurahan
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Selamat Bertugas, {{ auth()->user()->name }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                Kelola verifikasi berkas permohonan surat warga Poris Jaya secara berjenjang, cepat, dan transparan.
            </p>
        </div>
        <div class="bg-white/10 p-4 rounded-2xl border border-white/10 text-xs text-slate-200 shrink-0">
            <div class="text-[10px] text-amber-300 uppercase tracking-wider font-bold">Waktu Operasional</div>
            <div class="text-base font-extrabold text-white mt-0.5">{{ now()->isoFormat('dddd, D MMMM Y') }}</div>
            <div class="text-[11px] text-slate-300">Kantor Kelurahan Poris Jaya</div>
        </div>
    </div>

    @include('components.alert')

    <!-- Status Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Perlu Diperiksa -->
        <a href="{{ route('petugas.permohonan.index', ['status' => 'Diajukan']) }}"
           class="group bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-2 hover:border-teal-400 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-teal-700 transition">Menunggu Verifikasi</span>
                <span class="p-2 rounded-xl bg-blue-50 text-blue-900 group-hover:bg-blue-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-blue-900">{{ $perluDiperiksa }}</div>
            <div class="text-xs text-slate-500 flex items-center justify-between">
                <span>Permohonan baru masuk</span>
                <span class="text-[10px] font-bold text-teal-700 group-hover:underline">Buka &rarr;</span>
            </div>
        </a>

        <!-- Sedang Diproses -->
        <a href="{{ route('petugas.permohonan.index', ['status' => 'aktif']) }}"
           class="group bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-2 hover:border-purple-400 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-purple-700 transition">Sedang Diproses</span>
                <span class="p-2 rounded-xl bg-purple-50 text-purple-700 group-hover:bg-purple-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-purple-700">{{ $sedangDiproses }}</div>
            <div class="text-xs text-slate-500 flex items-center justify-between">
                <span>Dalam validasi & cetak</span>
                <span class="text-[10px] font-bold text-purple-700 group-hover:underline">Buka &rarr;</span>
            </div>
        </a>

        <!-- Pengaduan Masuk -->
        <a href="{{ route('petugas.pengaduan.index') }}"
           class="group bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-2 hover:border-amber-400 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-amber-700 transition">Pengaduan Masuk</span>
                <span class="p-2 rounded-xl bg-amber-50 text-amber-700 group-hover:bg-amber-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-amber-700">{{ $pengaduanBaru }}</div>
            <div class="text-xs text-slate-500 flex items-center justify-between">
                <span>Perlu tindak lanjut</span>
                <span class="text-[10px] font-bold text-amber-700 group-hover:underline">Buka &rarr;</span>
            </div>
        </a>

        <!-- Peminjaman Aktif -->
        <a href="{{ route('petugas.peminjaman.index') }}"
           class="group bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-2 hover:border-teal-400 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-teal-700 transition">Peminjaman Fasilitas</span>
                <span class="p-2 rounded-xl bg-teal-50 text-teal-700 group-hover:bg-teal-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-teal-700">{{ $peminjamanAktif }}</div>
            <div class="text-xs text-slate-500 flex items-center justify-between">
                <span>Antrean & dipinjam</span>
                <span class="text-[10px] font-bold text-teal-700 group-hover:underline">Buka &rarr;</span>
            </div>
        </a>
    </div>

    <!-- Antrean Permohonan Masuk -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-100 gap-2">
            <div>
                <h2 class="text-base font-extrabold text-[#0a2647] flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                    Antrean Verifikasi Permohonan Surat Masuk
                </h2>
                <p class="text-xs text-slate-400">Daftar permohonan warga yang menunggu tindak lanjut verifikator</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('petugas.permohonan.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-800 font-bold text-xs border border-teal-200 transition">
                    <span>Buka Semua Antrean</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                        <th class="py-3 px-3 font-bold">Nomor Tiket</th>
                        <th class="py-3 px-3 font-bold">Jenis Surat</th>
                        <th class="py-3 px-3 font-bold">Nama Pemohon</th>
                        <th class="py-3 px-3 font-bold">Tanggal Masuk</th>
                        <th class="py-3 px-3 font-bold">Status</th>
                        <th class="py-3 px-3 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($antreanPermohonan as $p)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-3 font-mono font-bold text-[#0a2647]">
                                <a href="{{ route('petugas.permohonan.show', $p->nomor_tiket) }}" class="hover:text-teal-700 transition">
                                    {{ $p->nomor_tiket }}
                                </a>
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-800">{{ $p->jenisLayanan->nama_layanan ?? '-' }}</td>
                            <td class="py-3 px-3 text-slate-700">
                                <div class="font-bold">{{ $p->pemohon->name ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">NIK: {{ $p->pemohon->nik ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-3 text-slate-500">{{ $p->created_at->isoFormat('D MMM Y, HH:mm') }} WIB</td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold border {{ $p->status_badge }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center">
                                <a href="{{ route('petugas.permohonan.show', $p->nomor_tiket) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-xs transition">
                                    <svg class="w-3.5 h-3.5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Periksa</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                Tidak ada antrean berkas permohonan yang menunggu verifikasi saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Antrean Pengaduan Masyarakat Masuk -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-100 gap-2">
            <div>
                <h2 class="text-base font-extrabold text-[#0a2647] flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    Antrean Penanganan Pengaduan Masyarakat
                </h2>
                <p class="text-xs text-slate-400">Laporan aspirasi dan keluhan lingkungan warga yang memerlukan tindak lanjut</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('petugas.pengaduan.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs border border-amber-200 transition">
                    <span>Buka Semua Pengaduan</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                        <th class="py-3 px-3 font-bold">Nomor Aduan</th>
                        <th class="py-3 px-3 font-bold">Judul & Kategori</th>
                        <th class="py-3 px-3 font-bold">Pelapor</th>
                        <th class="py-3 px-3 font-bold">Lokasi Kejadian</th>
                        <th class="py-3 px-3 font-bold">Tanggal Masuk</th>
                        <th class="py-3 px-3 font-bold">Status</th>
                        <th class="py-3 px-3 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($antreanPengaduan as $aduan)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-3 font-mono font-bold text-[#0a2647]">
                                <a href="{{ route('petugas.pengaduan.show', $aduan->nomor_pengaduan) }}" class="hover:text-amber-700 transition">
                                    {{ $aduan->nomor_pengaduan }}
                                </a>
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-800">
                                <div>{{ $aduan->judul_pengaduan }}</div>
                                <span class="text-[10px] text-slate-400 font-normal">{{ $aduan->kategori }}</span>
                            </td>
                            <td class="py-3 px-3 text-slate-700">
                                @if($aduan->is_anonim)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                                        Anonim ({{ $aduan->pelapor->name ?? 'Warga' }})
                                    </span>
                                @else
                                    <div class="font-bold">{{ $aduan->pelapor->name ?? 'Warga' }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">RT {{ $aduan->pelapor->rt ?? '-' }} / RW {{ $aduan->pelapor->rw ?? '-' }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-slate-600 max-w-[180px] truncate" title="{{ $aduan->lokasi_kejadian }}">
                                {{ $aduan->lokasi_kejadian }}
                            </td>
                            <td class="py-3 px-3 text-slate-500">{{ $aduan->created_at->isoFormat('D MMM Y, HH:mm') }} WIB</td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold border {{ $aduan->status_badge }}">
                                    {{ $aduan->status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center">
                                <a href="{{ route('petugas.pengaduan.show', $aduan->nomor_pengaduan) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-xs transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    <span>Tangani</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                Tidak ada antrean pengaduan masyarakat yang perlu ditindaklanjuti saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Antrean Peminjaman Fasilitas & Inventaris Masuk -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-100 gap-2">
            <div>
                <h2 class="text-base font-extrabold text-[#0a2647] flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                    Antrean Peminjaman Sarana & Fasilitas Kelurahan
                </h2>
                <p class="text-xs text-slate-400">Pengajuan pinjam tenda, kursi, audio, atau aula kelurahan yang memerlukan tindakan verifikator</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('petugas.peminjaman.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-800 font-bold text-xs border border-teal-200 transition">
                    <span>Buka Semua Peminjaman</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                        <th class="py-3 px-3 font-bold">Nomor Tiket</th>
                        <th class="py-3 px-3 font-bold">Fasilitas / Barang</th>
                        <th class="py-3 px-3 font-bold">Peminjam</th>
                        <th class="py-3 px-3 font-bold">Jadwal Pinjam</th>
                        <th class="py-3 px-3 font-bold">Keperluan</th>
                        <th class="py-3 px-3 font-bold">Status</th>
                        <th class="py-3 px-3 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($antreanPeminjaman as $pinjam)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-3 font-mono font-bold text-[#0a2647]">
                                <a href="{{ route('petugas.peminjaman.show', $pinjam->nomor_peminjaman) }}" class="hover:text-teal-700 transition">
                                    {{ $pinjam->nomor_peminjaman }}
                                </a>
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-800">
                                <div>{{ $pinjam->barang->nama_barang ?? '-' }}</div>
                                <span class="text-[10px] font-bold text-amber-800 bg-amber-50 px-1.5 py-0.2 rounded border border-amber-200">
                                    {{ $pinjam->jumlah_pinjam }} Unit
                                </span>
                            </td>
                            <td class="py-3 px-3 text-slate-700">
                                <div class="font-bold">{{ $pinjam->peminjam->name ?? 'Warga' }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">RT {{ $pinjam->peminjam->rt ?? '-' }} / RW {{ $pinjam->peminjam->rw ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-3 text-slate-600">
                                <div class="font-bold text-slate-800">
                                    {{ $pinjam->tanggal_mulai->isoFormat('D MMM') }} - {{ $pinjam->tanggal_selesai_rencana->isoFormat('D MMM Y') }}
                                </div>
                                <span class="text-[10px] text-teal-700 font-bold block">{{ $pinjam->durasi_hari }} Hari</span>
                            </td>
                            <td class="py-3 px-3 text-slate-600 max-w-[180px] truncate" title="{{ $pinjam->tujuan_peminjaman }}">
                                {{ $pinjam->tujuan_peminjaman }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold border {{ $pinjam->status_badge }}">
                                    {{ $pinjam->status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center">
                                <a href="{{ route('petugas.peminjaman.show', $pinjam->nomor_peminjaman) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs shadow-xs transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Verifikasi</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                Tidak ada antrean peminjaman fasilitas kelurahan saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
