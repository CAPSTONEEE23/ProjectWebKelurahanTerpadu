@extends('layouts.warga', ['title' => 'Peminjaman Fasilitas'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Page Header Standar --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Peminjaman Fasilitas'],
        ]"
        title="Peminjaman Fasilitas"
        description="Pantau status permohonan, jadwal pemakaian, dan catatan petugas atas peminjaman sarana prasarana kelurahan Anda."
    >
        <x-slot:actions>
            <a href="{{ route('warga.peminjaman.katalog') }}"
               class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <span>Lihat Katalog Fasilitas</span>
            </a>

            <a href="{{ route('warga.peminjaman.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Ajukan Peminjaman</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('components.alert')

    {{-- Navigasi Pembeda Riwayat Peminjaman vs Katalog Fasilitas --}}
    <div class="border-b border-slate-200 flex items-center gap-6 text-xs font-semibold">
        <a href="{{ route('warga.peminjaman.index') }}"
           class="pb-3 border-b-2 border-[#0a2647] text-[#0a2647] inline-flex items-center gap-2">
            <span>Riwayat Peminjaman Saya</span>
            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px]">{{ $counts['semua'] }}</span>
        </a>
        <a href="{{ route('warga.peminjaman.katalog') }}"
           class="pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition-colors inline-flex items-center gap-2">
            <span>Katalog &amp; Jadwal Fasilitas</span>
        </a>
    </div>

    {{-- Filter Status & Pencarian --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-4">

        {{-- Tab Status --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-semibold">
            <a href="{{ route('warga.peminjaman.index', ['status' => 'semua', 'q' => $search]) }}"
               class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $status === 'semua' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua ({{ $counts['semua'] }})
            </a>
            @if($status === 'aktif')
                <a href="{{ route('warga.peminjaman.index', ['status' => 'aktif', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap bg-[#0a2647] text-white">
                    Aktif ({{ $counts['aktif'] }})
                </a>
            @endif
            <a href="{{ route('warga.peminjaman.index', ['status' => 'Diajukan', 'q' => $search]) }}"
               class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $status === 'Diajukan' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Menunggu Verifikasi ({{ $counts['Diajukan'] }})
            </a>
            <a href="{{ route('warga.peminjaman.index', ['status' => 'Disetujui', 'q' => $search]) }}"
               class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $status === 'Disetujui' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Disetujui ({{ $counts['Disetujui'] }})
            </a>
            <a href="{{ route('warga.peminjaman.index', ['status' => 'Sedang Dipinjam', 'q' => $search]) }}"
               class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $status === 'Sedang Dipinjam' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Sedang Dipinjam ({{ $counts['Sedang Dipinjam'] }})
            </a>
            <a href="{{ route('warga.peminjaman.index', ['status' => 'Dikembalikan', 'q' => $search]) }}"
               class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $status === 'Dikembalikan' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Selesai / Dikembalikan ({{ $counts['Dikembalikan'] }})
            </a>
            @if($counts['Ditolak'] > 0 || $status === 'Ditolak')
                <a href="{{ route('warga.peminjaman.index', ['status' => 'Ditolak', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $status === 'Ditolak' ? 'bg-[#0a2647] text-white' : 'bg-rose-50 text-rose-800 border border-rose-200 hover:bg-rose-100' }}">
                    Ditolak ({{ $counts['Ditolak'] }})
                </a>
            @endif
        </div>

        {{-- Form Pencarian --}}
        <form method="GET" action="{{ route('warga.peminjaman.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 pt-3 border-t border-slate-100">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Cari berdasarkan nomor peminjaman (PINJAM-...), nama fasilitas, atau tujuan kegiatan..."
                       class="w-full pl-9 pr-4 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs rounded-lg transition-colors cursor-pointer">
                    Cari
                </button>
                @if(!empty($search) || $status !== 'semua')
                    <a href="{{ route('warga.peminjaman.index') }}"
                       class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

    </div>

    {{-- Daftar Kartu Riwayat Peminjaman --}}
    @if($peminjamanList->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center space-y-3">
            <div class="w-12 h-12 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div class="space-y-1">
                <h3 class="text-sm font-bold text-slate-800">Belum ada riwayat peminjaman</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    @if(!empty($search) || $status !== 'semua')
                        Tidak ditemukan data peminjaman fasilitas yang sesuai dengan filter atau kata kunci pencarian Anda.
                    @else
                        Anda belum pernah mengajukan peminjaman fasilitas kelurahan. Periksa ketersediaan pada katalog fasilitas sebelum mengajukan.
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-2.5 pt-2">
                <a href="{{ route('warga.peminjaman.katalog') }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                    <span>Lihat Katalog Fasilitas</span>
                </a>
                <a href="{{ route('warga.peminjaman.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Ajukan Peminjaman</span>
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($peminjamanList as $item)
                <div class="bg-white rounded-xl border border-slate-200 p-5 hover:border-slate-300 transition-colors flex flex-col justify-between gap-4">
                    <div class="space-y-4">
                        {{-- Baris Nomor & Status --}}
                        <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                            <div>
                                <span class="font-bold text-xs text-slate-900 block">{{ $item->nomor_peminjaman }}</span>
                                <span class="text-[11px] text-slate-500">Diajukan {{ $item->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $item->status_badge }} shrink-0">
                                {{ $item->status }}
                            </span>
                        </div>

                        {{-- Nama, Kategori, & Jumlah Unit --}}
                        <div class="space-y-1.5">
                            <h3 class="text-sm font-bold text-slate-900 leading-snug">
                                {{ $item->barang->nama_barang ?? 'Fasilitas Kelurahan' }}
                            </h3>
                            <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold">
                                    {{ $item->barang->kategori ?? 'Inventaris Umum' }}
                                </span>
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold">
                                    Dipinjam: {{ $item->jumlah_pinjam }} Unit
                                </span>
                                @if($item->barang)
                                    <span class="text-slate-500">
                                        &bull; Stok sistem: {{ $item->barang->jumlah_tersedia }}/{{ $item->barang->jumlah_total }} unit tersedia
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Jadwal, Durasi, & Tujuan --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs pt-1">
                            <div>
                                <span class="text-slate-500 block text-[11px]">Jadwal Peminjaman</span>
                                <p class="font-semibold text-slate-800 mt-0.5">
                                    {{ $item->tanggal_mulai->translatedFormat('d M Y') }} – {{ $item->tanggal_selesai_rencana->translatedFormat('d M Y') }}
                                </p>
                            </div>
                            <div>
                                <span class="text-slate-500 block text-[11px]">Durasi Peminjaman</span>
                                <p class="font-semibold text-slate-800 mt-0.5">{{ $item->durasi_hari }} Hari</p>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-slate-500 block text-[11px]">Tujuan Peminjaman</span>
                                <p class="text-slate-700 mt-0.5 line-clamp-2 leading-relaxed">{{ $item->tujuan_peminjaman }}</p>
                            </div>
                        </div>

                        {{-- Catatan Petugas pada Permohonan yang Sudah Diproses --}}
                        @if($item->catatan_petugas)
                            <div class="pt-3 border-t border-slate-100 text-xs space-y-0.5">
                                <span class="font-semibold text-slate-700 block text-[11px]">Catatan Petugas Kelurahan:</span>
                                <p class="text-slate-600 leading-relaxed line-clamp-2">{{ $item->catatan_petugas }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Baris Tombol Aksi --}}
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-500 truncate">
                            {{ $item->petugas ? 'Petugas: ' . $item->petugas->name : 'Menunggu verifikasi loket' }}
                        </span>

                        <div class="flex items-center gap-2 shrink-0">
                            @if(in_array($item->status, ['Disetujui', 'Sedang Dipinjam'], true))
                                <a href="{{ route('warga.peminjaman.tanda-terima', $item->nomor_peminjaman) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors"
                                   title="Cetak Bukti Tanda Terima">
                                    <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                    </svg>
                                    <span>Cetak Bukti</span>
                                </a>
                            @endif

                            <a href="{{ route('warga.peminjaman.show', $item->nomor_peminjaman) }}"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                Detail Peminjaman
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="bg-white rounded-xl border border-slate-200 px-5 py-4 shadow-2xs">
            <x-pagination :paginator="$peminjamanList" label="peminjaman" />
        </div>
    @endif

</div>
@endsection
