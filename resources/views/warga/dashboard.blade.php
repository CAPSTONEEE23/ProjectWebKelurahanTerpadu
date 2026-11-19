@extends('layouts.warga', ['title' => 'Dashboard'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Alert Notifikasi Sistem --}}
    @include('components.alert')

    {{-- Page Header Standar + Sapaan Pengguna --}}
    <x-page-header
        :breadcrumbs="[['label' => 'Dashboard']]"
        title="Dashboard"
        :description="'Selamat datang, ' . auth()->user()->name . '. Pantau pengajuan surat, pengaduan masyarakat, dan peminjaman fasilitas Anda.'"
    >
        <x-slot:actions>
            <a href="{{ route('warga.permohonan.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Ajukan Surat Baru</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    {{-- Pemberitahuan Revisi Berkas (Hanya muncul jika ada permohonan Perlu Perbaikan) --}}
    @if($permohonanRevisi > 0)
        <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start sm:items-center gap-3">
                <svg class="w-5 h-5 text-orange-600 shrink-0 mt-0.5 sm:mt-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p class="text-xs sm:text-sm text-orange-900">
                    Terdapat <strong>{{ $permohonanRevisi }} pengajuan surat</strong> yang memerlukan perbaikan dokumen sesuai catatan petugas.
                </p>
            </div>
            <a href="{{ route('warga.permohonan.index', ['status' => 'Perlu Perbaikan']) }}"
               class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-semibold text-xs shrink-0 transition-colors">
                Periksa Pengajuan
            </a>
        </div>
    @endif

    {{-- Ringkasan Aktivitas Warga (Panel Terpadu Bersih) --}}
    <div class="bg-white rounded-xl border border-slate-200 grid grid-cols-2 lg:grid-cols-4 overflow-hidden">

        {{-- Pengajuan Surat Aktif --}}
        <a href="{{ route('warga.permohonan.index') }}"
           class="p-5 hover:bg-slate-50/70 transition-colors border-b lg:border-b-0 border-r border-slate-200 space-y-1 min-w-0 block">
            <p class="text-xs font-medium text-slate-500">Pengajuan Surat Aktif</p>
            <p class="text-2xl font-bold text-slate-900">{{ $permohonanAktif }}</p>
            <p class="text-[11px] text-slate-500 truncate">Dari {{ $totalPermohonan }} total pengajuan</p>
        </a>

        {{-- Surat Selesai / Terbit --}}
        <a href="{{ route('warga.permohonan.index', ['status' => 'Selesai']) }}"
           class="p-5 hover:bg-slate-50/70 transition-colors border-b lg:border-b-0 lg:border-r border-slate-200 space-y-1 min-w-0 block">
            <p class="text-xs font-medium text-slate-500">Surat Selesai Terbit</p>
            <p class="text-2xl font-bold text-emerald-700">{{ $permohonanSelesai }}</p>
            <p class="text-[11px] text-slate-500 truncate">Dokumen telah diterbitkan</p>
        </a>

        {{-- Ringkasan Pengaduan Masyarakat --}}
        <a href="{{ route('warga.pengaduan.index') }}"
           class="p-5 hover:bg-slate-50/70 transition-colors border-r border-slate-200 space-y-1 min-w-0 block">
            <p class="text-xs font-medium text-slate-500">Pengaduan Masyarakat</p>
            <p class="text-2xl font-bold text-slate-900">{{ $totalPengaduan }}</p>
            <p class="text-[11px] text-slate-500 truncate">{{ $pengaduanAktif }} laporan sedang diproses</p>
        </a>

        {{-- Ringkasan Peminjaman Fasilitas --}}
        <a href="{{ route('warga.peminjaman.index') }}"
           class="p-5 hover:bg-slate-50/70 transition-colors space-y-1 min-w-0 block">
            <p class="text-xs font-medium text-slate-500">Peminjaman Fasilitas</p>
            <p class="text-2xl font-bold text-slate-900">{{ $peminjamanAktif }}</p>
            <p class="text-[11px] text-slate-500 truncate">Dari {{ $totalPeminjaman }} riwayat peminjaman</p>
        </a>

    </div>

    {{-- Konten Utama: Status Aktivitas Terbaru & Notifikasi Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        {{-- Kolom Kiri (2/3): Aktivitas Terbaru --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- 1. Pengajuan Surat Terbaru --}}
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Pengajuan Surat Terbaru</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Perkembangan permohonan surat keterangan terakhir Anda</p>
                    </div>
                    <a href="{{ route('warga.permohonan.index') }}"
                       class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0">
                        Lihat Semua
                    </a>
                </div>

                @if($permohonanTerbaru->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-50/80 text-slate-500 border-b border-slate-200">
                                    <th class="py-3 px-5 font-semibold">Nomor Tiket</th>
                                    <th class="py-3 px-5 font-semibold">Jenis Surat</th>
                                    <th class="py-3 px-5 font-semibold">Status</th>
                                    <th class="py-3 px-5 font-semibold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($permohonanTerbaru as $p)
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            <span class="font-semibold text-slate-900">{{ $p->nomor_tiket }}</span>
                                            <span class="block text-[11px] text-slate-400 mt-0.5">{{ $p->created_at->translatedFormat('d M Y') }}</span>
                                        </td>
                                        <td class="py-3.5 px-5 min-w-[200px]">
                                            <p class="font-semibold text-slate-800">{{ $p->jenisLayanan->nama_layanan ?? '-' }}</p>
                                            @if($p->catatan_pemohon)
                                                <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $p->catatan_pemohon }}</p>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $p->status_badge }}">
                                                {{ $p->status }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                            <a href="{{ route('warga.permohonan.show', $p->nomor_tiket) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="py-10 px-5 text-center space-y-2">
                        <p class="text-sm font-semibold text-slate-700">Belum ada pengajuan surat</p>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto">
                            Pengajuan surat pengantar dan keterangan yang Anda kirimkan akan tampil di sini.
                        </p>
                    </div>
                @endif
            </div>

            {{-- 2. Ringkasan Pengaduan & Peminjaman Terbaru --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Pengaduan Terbaru --}}
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col">
                    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-slate-900">Pengaduan Terbaru</h2>
                        <a href="{{ route('warga.pengaduan.index') }}" class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    @if($pengaduanTerbaru->isNotEmpty())
                        <div class="divide-y divide-slate-100">
                            @foreach($pengaduanTerbaru as $aduan)
                                <a href="{{ route('warga.pengaduan.show', $aduan->nomor_pengaduan) }}"
                                   class="block px-5 py-3.5 hover:bg-slate-50 transition-colors space-y-1.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="text-xs font-semibold text-slate-800 line-clamp-1">{{ $aduan->judul_pengaduan }}</p>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold border shrink-0 {{ $aduan->status_badge }}">
                                            {{ $aduan->status }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between text-[11px] text-slate-500">
                                        <span>{{ $aduan->nomor_pengaduan }}</span>
                                        <span>{{ $aduan->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 text-center space-y-2 flex-1 flex flex-col justify-center">
                            <p class="text-xs font-semibold text-slate-700">Belum ada laporan pengaduan</p>
                            <p class="text-[11px] text-slate-500">Sampaikan keluhan lingkungan atau fasilitas umum di wilayah Anda.</p>
                            <div class="pt-1">
                                <a href="{{ route('warga.pengaduan.create') }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                    Buat Pengaduan
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Peminjaman Fasilitas Terbaru --}}
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col">
                    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-slate-900">Peminjaman Fasilitas</h2>
                        <a href="{{ route('warga.peminjaman.index') }}" class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    @if($peminjamanTerbaru->isNotEmpty())
                        <div class="divide-y divide-slate-100">
                            @foreach($peminjamanTerbaru as $pinjam)
                                <a href="{{ route('warga.peminjaman.show', $pinjam->nomor_peminjaman) }}"
                                   class="block px-5 py-3.5 hover:bg-slate-50 transition-colors space-y-1.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="text-xs font-semibold text-slate-800 line-clamp-1">
                                            {{ $pinjam->barang->nama_barang ?? '-' }} ({{ $pinjam->jumlah_pinjam }} unit)
                                        </p>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold border shrink-0 {{ $pinjam->status_badge }}">
                                            {{ $pinjam->status }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between text-[11px] text-slate-500">
                                        <span>{{ $pinjam->nomor_peminjaman }}</span>
                                        <span>{{ $pinjam->tanggal_mulai->translatedFormat('d M') }} &ndash; {{ $pinjam->tanggal_selesai_rencana->translatedFormat('d M Y') }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 text-center space-y-2 flex-1 flex flex-col justify-center">
                            <p class="text-xs font-semibold text-slate-700">Belum ada peminjaman fasilitas</p>
                            <p class="text-[11px] text-slate-500">Lihat ketersediaan sarana dan prasarana sosial kelurahan.</p>
                            <div class="pt-1">
                                <a href="{{ route('warga.peminjaman.katalog') }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                    Lihat Katalog Fasilitas
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- Kolom Kanan (1/3): Notifikasi Terbaru --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-bold text-slate-900">Notifikasi Terbaru</h2>
                    @if($unreadNotifikasiCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                            {{ $unreadNotifikasiCount }} baru
                        </span>
                    @endif
                </div>
                @if($unreadNotifikasiCount > 0)
                    <form action="{{ route('notifikasi.baca-semua') }}" method="POST" data-no-confirm="true">
                        @csrf
                        <button type="submit" class="text-[11px] font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors cursor-pointer">
                            Tandai dibaca
                        </button>
                    </form>
                @endif
            </div>

            @if($notifikasiTerbaru->isNotEmpty())
                <div class="divide-y divide-slate-100">
                    @foreach($notifikasiTerbaru as $notif)
                        <a href="{{ route('notifikasi.baca', $notif->id) }}"
                           class="block px-5 py-3.5 hover:bg-slate-50 transition-colors {{ !$notif->is_dibaca ? 'bg-amber-50/20' : '' }}">
                            <div class="flex items-start gap-2.5">
                                <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ !$notif->is_dibaca ? 'bg-[#b58942]' : 'bg-slate-300' }}"></span>
                                <div class="min-w-0 flex-1 space-y-0.5">
                                    <p class="text-xs font-semibold text-slate-800 line-clamp-1">{{ $notif->judul }}</p>
                                    <p class="text-[11px] text-slate-600 line-clamp-2 leading-relaxed">{{ $notif->pesan }}</p>
                                    <span class="block text-[10px] text-slate-400 pt-0.5">{{ $notif->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="py-10 px-5 text-center space-y-2">
                    <svg class="w-6 h-6 text-slate-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <p class="text-xs font-semibold text-slate-700">Belum ada notifikasi</p>
                    <p class="text-[11px] text-slate-500">Pemberitahuan pembaruan status layanan akan muncul di sini.</p>
                </div>
            @endif
        </div>

    </div>

</div>
@endsection