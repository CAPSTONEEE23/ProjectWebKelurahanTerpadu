@extends('layouts.warga', ['title' => 'Katalog & Jadwal Fasilitas'])

@section('content')
@php
    $prevMonth = $kalenderBulan->copy()->subMonth()->format('Y-m');
    $nextMonth = $kalenderBulan->copy()->addMonth()->format('Y-m');
    $daysInMonth = $kalenderBulan->daysInMonth;
    // Senin = 1 ... Minggu = 7
    $startDayOfWeek = (int) $kalenderBulan->copy()->startOfMonth()->dayOfWeekIso;
    $todayStr = now()->toDateString();
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Page Header Standar --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Peminjaman Fasilitas', 'url' => route('warga.peminjaman.index')],
            ['label' => 'Katalog Fasilitas'],
        ]"
        title="Katalog & Jadwal Fasilitas"
        description="Periksa daftar sarana prasarana kelurahan, jumlah unit yang tersedia di sistem, serta kalender jadwal peminjaman sebelum mengajukan."
    >
        <x-slot:actions>
            <a href="{{ route('warga.peminjaman.index') }}"
               class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <span>Riwayat Peminjaman</span>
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
           class="pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition-colors">
            Riwayat Peminjaman Saya
        </a>
        <a href="{{ route('warga.peminjaman.katalog') }}"
           class="pb-3 border-b-2 border-[#0a2647] text-[#0a2647]">
            Katalog &amp; Jadwal Fasilitas
        </a>
    </div>

    {{-- Kalender & Jadwal Peminjaman Terdaftar --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-2xs">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- Kolom Kiri: Kalender Bulanan --}}
            <div class="lg:col-span-5 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-bold text-[#0a2647]">Kalender Pemakaian</h2>
                        <p class="text-[11px] text-slate-500">{{ $kalenderBulan->translatedFormat('F Y') }}</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('warga.peminjaman.katalog', array_filter(['kategori' => $kategori, 'q' => $search, 'bulan' => $prevMonth])) }}"
                           class="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors"
                           title="Bulan Sebelumnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <a href="{{ route('warga.peminjaman.katalog', array_filter(['kategori' => $kategori, 'q' => $search])) }}"
                           class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-[11px] font-semibold text-slate-700 transition-colors">
                            Bulan Ini
                        </a>
                        <a href="{{ route('warga.peminjaman.katalog', array_filter(['kategori' => $kategori, 'q' => $search, 'bulan' => $nextMonth])) }}"
                           class="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors"
                           title="Bulan Berikutnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="border border-slate-200 rounded-lg p-3 bg-slate-50/40">
                    <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-semibold text-slate-500 pb-2 border-b border-slate-200/80">
                        <span>Sen</span>
                        <span>Sel</span>
                        <span>Rab</span>
                        <span>Kam</span>
                        <span>Jum</span>
                        <span>Sab</span>
                        <span>Min</span>
                    </div>

                    <div class="grid grid-cols-7 gap-1 pt-2 text-xs">
                        @for($blank = 1; $blank < $startDayOfWeek; $blank++)
                            <div class="h-8"></div>
                        @endfor

                        @for($day = 1; $day <= $daysInMonth; $day++)
                            @php
                                $dateKey = $kalenderBulan->format('Y-m-') . str_pad($day, 2, '0', STR_PAD_LEFT);
                                $bookedCount = $tanggalTerisi[$dateKey] ?? 0;
                                $isToday = $dateKey === $todayStr;
                            @endphp
                            <div class="h-8 rounded-md flex flex-col items-center justify-center relative text-[11px] {{ $bookedCount > 0 ? 'bg-amber-50 text-amber-900 border border-amber-200 font-bold' : ($isToday ? 'bg-white text-[#0a2647] border border-[#0a2647] font-bold' : 'text-slate-700') }}"
                                 @if($bookedCount > 0) title="{{ $bookedCount }} jadwal peminjaman pada tanggal ini" @endif>
                                <span>{{ $day }}</span>
                                @if($bookedCount > 0)
                                    <span class="w-1 h-1 rounded-full bg-amber-600"></span>
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 text-[11px] text-slate-500">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-xs bg-amber-50 border border-amber-300 inline-block"></span>
                        <span>Terdapat jadwal peminjaman</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-xs bg-white border border-[#0a2647] inline-block"></span>
                        <span>Hari ini</span>
                    </span>
                </div>
            </div>

            {{-- Kolom Kanan: Daftar Jadwal Terdaftar pada Bulan Ini --}}
            <div class="lg:col-span-7 flex flex-col justify-between space-y-3 lg:border-l lg:border-slate-200 lg:pl-6">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold text-[#0a2647]">Jadwal Peminjaman Terdaftar</h3>
                            <p class="text-[11px] text-slate-500">Daftar penggunaan fasilitas yang sedang diajukan, disetujui, atau dipinjam pada {{ $kalenderBulan->translatedFormat('F Y') }}</p>
                        </div>
                        <span class="text-xs font-semibold text-slate-500 shrink-0">{{ $jadwalBulanIni->count() }} jadwal</span>
                    </div>

                    @if($jadwalBulanIni->isEmpty())
                        <div class="py-8 px-4 rounded-lg bg-slate-50 border border-slate-200/80 text-center space-y-1">
                            <p class="text-xs font-semibold text-slate-700">Belum ada jadwal peminjaman terdaftar pada {{ $kalenderBulan->translatedFormat('F Y') }}</p>
                            <p class="text-[11px] text-slate-500">Seluruh fasilitas yang aktif dapat diajukan sesuai jumlah stok yang tersedia di bawah ini.</p>
                        </div>
                    @else
                        <div class="divide-y divide-slate-100 border border-slate-200 rounded-lg overflow-hidden max-h-56 overflow-y-auto">
                            @foreach($jadwalBulanIni as $jadwal)
                                <div class="p-3 bg-white hover:bg-slate-50/70 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                                    <div class="space-y-0.5 min-w-0">
                                        <p class="font-bold text-slate-800 truncate">
                                            {{ $jadwal->barang->nama_barang ?? 'Fasilitas Kelurahan' }}
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            {{ $jadwal->tanggal_mulai->translatedFormat('d M Y') }} – {{ $jadwal->tanggal_selesai_rencana->translatedFormat('d M Y') }}
                                            &bull; Terpakai <strong>{{ $jadwal->jumlah_pinjam }}</strong> dari {{ $jadwal->barang->jumlah_total ?? '-' }} unit
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center self-start sm:self-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $jadwal->status_badge }} shrink-0">
                                        {{ $jadwal->status }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <p class="text-[11px] text-slate-500 leading-relaxed pt-2 border-t border-slate-100">
                    Catatan: Apabila suatu fasilitas masih memiliki sisa unit pada tanggal yang sama, Anda tetap dapat mengajukan peminjaman selama jumlah unit mencukupi.
                </p>
            </div>

        </div>
    </div>

    {{-- Filter Kategori & Pencarian --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-4">

        {{-- Kategori --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-semibold">
            <a href="{{ route('warga.peminjaman.katalog', array_filter(['q' => $search, 'bulan' => request('bulan')])) }}"
               class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ empty($kategori) ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Kategori
            </a>

            @foreach($kategoriList as $kat)
                <a href="{{ route('warga.peminjaman.katalog', array_filter(['kategori' => $kat, 'q' => $search, 'bulan' => request('bulan')])) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $kategori === $kat ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $kat }}
                </a>
            @endforeach
        </div>

        {{-- Pencarian --}}
        <form method="GET" action="{{ route('warga.peminjaman.katalog') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 pt-3 border-t border-slate-100">
            @if($kategori)
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            @if(request('bulan'))
                <input type="hidden" name="bulan" value="{{ request('bulan') }}">
            @endif
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Cari nama fasilitas, kode inventaris, atau deskripsi sarana..."
                       class="w-full pl-9 pr-4 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs rounded-lg transition-colors cursor-pointer">
                    Cari
                </button>
                @if(!empty($search) || !empty($kategori))
                    <a href="{{ route('warga.peminjaman.katalog', array_filter(['bulan' => request('bulan')])) }}"
                       class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

    </div>

    {{-- Grid Kartu Fasilitas --}}
    @if($barangList->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center space-y-2.5 shadow-2xs">
            <div class="w-12 h-12 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-800">Fasilitas tidak ditemukan</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">
                Tidak ada sarana atau barang inventaris yang sesuai dengan kategori atau kata kunci pencarian Anda.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($barangList as $item)
                <div class="bg-white rounded-xl border border-slate-200 shadow-2xs hover:border-slate-300 transition-colors overflow-hidden flex flex-col justify-between">
                    <div>
                        {{-- Gambar Barang atau Header Minimalis --}}
                        @if($item->foto_barang)
                            <div class="relative h-40 bg-slate-100 border-b border-slate-200 overflow-hidden">
                                <img src="{{ asset('storage/' . $item->foto_barang) }}"
                                     alt="{{ $item->nama_barang }}"
                                     class="w-full h-full object-cover">
                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-md bg-white/95 text-slate-700 border border-slate-200 text-[11px] font-semibold">
                                        {{ $item->kategori }}
                                    </span>
                                    @if($item->is_tersedia)
                                        <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-semibold">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-md bg-rose-50 text-rose-800 border border-rose-200 text-[11px] font-semibold">
                                            Stok Habis
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="p-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-[#0a2647] flex items-center justify-center shrink-0">
                                        @if(str_contains(strtolower($item->kategori), 'tenda'))
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11m16-11v11"/></svg>
                                        @elseif(str_contains(strtolower($item->kategori), 'kursi') || str_contains(strtolower($item->kategori), 'mebel'))
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12v7m14-7v7m-7-7v7"/></svg>
                                        @elseif(str_contains(strtolower($item->kategori), 'audio') || str_contains(strtolower($item->kategori), 'sound') || str_contains(strtolower($item->kategori), 'elektronik'))
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                        @elseif(str_contains(strtolower($item->kategori), 'ruang') || str_contains(strtolower($item->kategori), 'aula'))
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <span class="text-[11px] font-semibold text-slate-600 block truncate">{{ $item->kategori }}</span>
                                        <span class="text-[11px] text-slate-400 block">{{ $item->kode_barang }}</span>
                                    </div>
                                </div>

                                @if($item->is_tersedia)
                                    <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-semibold shrink-0">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-md bg-rose-50 text-rose-800 border border-rose-200 text-[11px] font-semibold shrink-0">
                                        Stok Habis
                                    </span>
                                @endif
                            </div>
                        @endif

                        {{-- Isi Kartu Fasilitas --}}
                        <div class="p-5 space-y-4">
                            <div class="space-y-1">
                                <h3 class="text-sm font-bold text-slate-900 leading-snug" title="{{ $item->nama_barang }}">
                                    {{ $item->nama_barang }}
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $item->deskripsi ?? 'Sarana inventaris milik Kelurahan Poris Jaya untuk mendukung kegiatan sosial kemasyarakatan warga.' }}
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-100 text-xs">
                                <div>
                                    <span class="text-slate-500 block text-[11px]">Jumlah Unit</span>
                                    <p class="font-semibold text-slate-800 mt-0.5">{{ $item->jumlah_total }} Unit</p>
                                </div>
                                <div>
                                    <span class="text-slate-500 block text-[11px]">Unit Tersedia</span>
                                    <p class="font-bold mt-0.5 {{ $item->jumlah_tersedia > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $item->jumlah_tersedia }} Unit
                                    </p>
                                </div>
                                <div>
                                    <span class="text-slate-500 block text-[11px]">Kondisi Fisik</span>
                                    <span class="inline-flex items-center mt-0.5 px-2 py-0.5 rounded text-[10px] font-semibold border {{ $item->kondisi_badge }}">
                                        {{ $item->kondisi }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-slate-500 block text-[11px]">Lokasi Simpan</span>
                                    <p class="text-slate-700 mt-0.5 truncate" title="{{ $item->lokasi_penyimpanan ?? 'Kantor Kelurahan' }}">
                                        {{ $item->lokasi_penyimpanan ?? 'Kantor Kelurahan' }}
                                    </p>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                                @if(($item->jadwal_aktif_count ?? 0) > 0)
                                    <span class="text-amber-800 font-medium">{{ $item->jadwal_aktif_count }} jadwal peminjaman terdaftar</span>
                                @else
                                    <span>Belum ada jadwal terpakai mendatang</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Pengajuan --}}
                    <div class="px-5 pb-5">
                        @if($item->is_tersedia)
                            <a href="{{ route('warga.peminjaman.create', ['barang_id' => $item->id]) }}"
                               class="w-full py-2.5 px-4 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors inline-flex items-center justify-center gap-2">
                                <span>Ajukan Peminjaman</span>
                            </a>
                        @else
                            <button type="button" disabled
                                    class="w-full py-2.5 px-4 rounded-lg bg-slate-100 text-slate-400 font-semibold text-xs border border-slate-200 cursor-not-allowed">
                                Stok Sedang Tidak Tersedia
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="bg-white rounded-xl border border-slate-200 px-5 py-4 shadow-2xs">
            <x-pagination :paginator="$barangList" label="fasilitas" />
        </div>
    @endif

</div>
@endsection
