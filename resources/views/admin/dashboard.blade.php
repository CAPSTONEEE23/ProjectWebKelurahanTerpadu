@extends('layouts.admin', ['title' => 'Dashboard Utama Eksekutif'])

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    <!-- Welcome Executive Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-blue-950 to-teal-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6 border border-slate-800">
        <div class="space-y-1.5">
            <span class="inline-block px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-[11px] font-bold uppercase tracking-wider border border-teal-500/30">
                Pusat Kendali Eksekutif Kelurahan
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 max-w-2xl">
                Ringkasan operasional terpadu: permohonan surat warga, pengaduan lingkungan, peminjaman aset kelurahan, dan tata kelola akun pengguna.
            </p>
        </div>
        <div class="text-left md:text-right shrink-0 bg-white/10 p-3.5 rounded-2xl border border-white/10 backdrop-blur-xs space-y-1">
            <div class="text-[11px] text-slate-300">Status Server & Database</div>
            <div class="text-sm font-bold text-teal-300 flex items-center gap-1.5 justify-start md:justify-end">
                <span class="w-2.5 h-2.5 rounded-full bg-teal-400 animate-pulse"></span>
                MySQL Database Aktif
            </div>
            <div class="text-[10px] text-slate-400">Laravel 11 &bull; Port 8000</div>
        </div>
    </div>

    @include('components.alert')

    <!-- Executive Quick Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Total Pengguna -->
        <a href="{{ route('admin.users.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md hover:border-blue-400 transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-blue-900 transition">Akun Terdaftar</span>
                <span class="p-2.5 rounded-xl bg-blue-50 text-blue-900 group-hover:bg-blue-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalPengguna }}</div>
            <div class="text-xs text-slate-500 flex items-center gap-2 mt-1">
                <span class="text-blue-700 font-bold">{{ $totalWarga }} Warga</span> &bull; 
                <span class="text-teal-700 font-bold">{{ $totalPetugas }} Petugas</span>
            </div>
        </a>

        <!-- Total Permohonan Surat -->
        <a href="{{ route('admin.laporan.permohonan') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md hover:border-teal-400 transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-teal-800 transition">Pelayanan Surat</span>
                <span class="p-2.5 rounded-xl bg-teal-50 text-teal-700 group-hover:bg-teal-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalPermohonan }}</div>
            <div class="text-xs text-slate-500 flex items-center gap-2 mt-1">
                <span class="text-amber-600 font-bold">{{ $permohonanMenunggu }} Menunggu</span> &bull; 
                <span class="text-emerald-600 font-bold">{{ $permohonanSelesai }} Selesai</span>
            </div>
        </a>

        <!-- Pengaduan Masyarakat -->
        <a href="{{ route('admin.laporan.pengaduan') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md hover:border-indigo-400 transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-indigo-800 transition">Pengaduan Warga</span>
                <span class="p-2.5 rounded-xl bg-indigo-50 text-indigo-700 group-hover:bg-indigo-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalPengaduan }}</div>
            <div class="text-xs text-slate-500 flex items-center gap-2 mt-1">
                <span class="text-amber-600 font-bold">{{ $pengaduanMasuk }} Masuk</span> &bull; 
                <span class="text-emerald-600 font-bold">{{ $pengaduanSelesai }} Tuntas</span>
            </div>
        </a>

        <!-- Peminjaman Fasilitas & Inventaris -->
        <a href="{{ route('admin.laporan.peminjaman') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md hover:border-purple-400 transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-purple-800 transition">Peminjaman Aset</span>
                <span class="p-2.5 rounded-xl bg-purple-50 text-purple-700 group-hover:bg-purple-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalPeminjaman }}</div>
            <div class="text-xs text-slate-500 flex items-center gap-2 mt-1">
                <span class="text-purple-700 font-bold">{{ $peminjamanAktif }} Aktif</span> &bull; 
                <span class="text-slate-600">{{ $totalInventaris }} Item Master</span>
            </div>
        </a>
    </div>

    <!-- Quick Action Navigation Hub -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Akses Cepat Pengelolaan Sistem</h2>
            <span class="text-xs text-slate-400">Modul Administrator</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <a href="{{ route('admin.users.create') }}" class="flex flex-col items-center p-4 rounded-2xl bg-slate-50 hover:bg-blue-50/70 border border-slate-200/70 hover:border-blue-300 transition text-center group">
                <span class="w-10 h-10 rounded-xl bg-blue-100 text-blue-900 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </span>
                <span class="text-xs font-bold text-slate-800">Tambah Petugas</span>
                <span class="text-[10px] text-slate-500 mt-0.5">Daftarkan akun staf baru</span>
            </a>

            <a href="{{ route('admin.layanan.index') }}" class="flex flex-col items-center p-4 rounded-2xl bg-slate-50 hover:bg-teal-50/70 border border-slate-200/70 hover:border-teal-300 transition text-center group">
                <span class="w-10 h-10 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </span>
                <span class="text-xs font-bold text-slate-800">Master Layanan</span>
                <span class="text-[10px] text-slate-500 mt-0.5">Kelola syarat & jenis surat</span>
            </a>

            <a href="{{ route('admin.laporan.index') }}" class="flex flex-col items-center p-4 rounded-2xl bg-slate-50 hover:bg-purple-50/70 border border-slate-200/70 hover:border-purple-300 transition text-center group">
                <span class="w-10 h-10 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                </span>
                <span class="text-xs font-bold text-slate-800">Cetak Laporan</span>
                <span class="text-[10px] text-slate-500 mt-0.5">Rekapitulasi ber-Kop Surat</span>
            </a>

            <a href="{{ route('admin.pengaturan.index') }}" class="flex flex-col items-center p-4 rounded-2xl bg-slate-50 hover:bg-amber-50/70 border border-slate-200/70 hover:border-amber-300 transition text-center group">
                <span class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                <span class="text-xs font-bold text-slate-800">Data Kelurahan</span>
                <span class="text-[10px] text-slate-500 mt-0.5">Nama Lurah, NIP & Kontak</span>
            </a>
        </div>
    </div>

    <!-- Recent Data Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Permohonan Surat Terbaru -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Permohonan Surat Terbaru</h2>
                    <p class="text-xs text-slate-400">Transaksi berkas warga terkini</p>
                </div>
                <a href="{{ route('admin.laporan.permohonan') }}" class="text-xs font-bold text-teal-700 hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="space-y-3">
                @forelse($permohonanTerbaru as $p)
                <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-slate-100/70 transition">
                    <div class="space-y-0.5 min-w-0 pr-3">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-bold text-slate-800">{{ $p->nomor_tiket }}</span>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full
                                {{ $p->status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $p->status === 'Diajukan' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ in_array($p->status, ['Diverifikasi', 'Diproses']) ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $p->status === 'Ditolak' ? 'bg-rose-100 text-rose-800' : '' }}">
                                {{ $p->status }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 truncate">{{ $p->jenisLayanan->nama_layanan ?? '-' }} &bull; {{ $p->pemohon->name ?? '-' }}</div>
                    </div>
                    <div class="text-[11px] text-slate-400 shrink-0 font-medium">
                        {{ $p->created_at->diffForHumans() }}
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-xs text-slate-400">Belum ada transaksi permohonan surat.</div>
                @endforelse
            </div>
        </div>

        <!-- Pengaduan Warga Terbaru -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Pengaduan Masuk Terbaru</h2>
                    <p class="text-xs text-slate-400">Aspirasi & laporan warga lingkungan</p>
                </div>
                <a href="{{ route('admin.laporan.pengaduan') }}" class="text-xs font-bold text-indigo-700 hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="space-y-3">
                @forelse($pengaduanTerbaru as $ad)
                <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-slate-100/70 transition">
                    <div class="space-y-0.5 min-w-0 pr-3">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-bold text-slate-800">{{ $ad->nomor_pengaduan }}</span>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full
                                {{ $ad->status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $ad->status === 'Diajukan' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ in_array($ad->status, ['Diverifikasi', 'Diproses']) ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $ad->status === 'Ditolak' ? 'bg-rose-100 text-rose-800' : '' }}">
                                {{ $ad->status }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 truncate">{{ $ad->judul }}</div>
                    </div>
                    <div class="text-[11px] text-slate-400 shrink-0 font-medium">
                        {{ $ad->created_at->diffForHumans() }}
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-xs text-slate-400">Belum ada pengaduan masyarakat.</div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
