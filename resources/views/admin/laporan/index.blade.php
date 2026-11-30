@php
    $roleName = auth()->user()->role->nama_role ?? 'admin';
    $roleLayout = match ($roleName) {
        'lurah'   => 'layouts.lurah',
        'petugas' => 'layouts.petugas',
        default   => 'layouts.admin',
    };
    $dashboardRoute = match ($roleName) {
        'lurah'   => route('lurah.dashboard'),
        'petugas' => route('petugas.dashboard'),
        default   => route('admin.dashboard'),
    };

    $modulLaporan = [
        [
            'kategori'   => 'Administrasi Surat',
            'judul'      => 'Rekap Pelayanan Surat',
            'deskripsi'  => 'Rekapitulasi seluruh permohonan surat keterangan warga (SKTM, SKU, Domisili, SKCK, dan lainnya) beserta status penyelesaiannya.',
            'stat1Label' => 'Total Masuk',
            'stat1Nilai' => $stats['total_surat'],
            'stat2Label' => 'Selesai Terbit',
            'stat2Nilai' => $stats['surat_selesai'],
            'stat3Label' => 'Dalam Proses',
            'stat3Nilai' => $stats['surat_proses'],
            'bukaUrl'    => route('admin.laporan.permohonan'),
            'cetakUrl'   => route('admin.laporan.permohonan.cetak'),
            'icon'       => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        ],
        [
            'kategori'   => 'Aspirasi & Lingkungan',
            'judul'      => 'Rekap Pengaduan Warga',
            'deskripsi'  => 'Rekapitulasi laporan aspirasi masyarakat, tindak lanjut petugas di lapangan, dan capaian penyelesaian keluhan wilayah.',
            'stat1Label' => 'Total Laporan',
            'stat1Nilai' => $stats['total_pengaduan'],
            'stat2Label' => 'Selesai',
            'stat2Nilai' => $stats['pengaduan_selesai'],
            'stat3Label' => 'Ditangani',
            'stat3Nilai' => $stats['pengaduan_proses'],
            'bukaUrl'    => route('admin.laporan.pengaduan'),
            'cetakUrl'   => route('admin.laporan.pengaduan.cetak'),
            'icon'       => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z',
        ],
        [
            'kategori'   => 'Sarana & Inventaris',
            'judul'      => 'Rekap Peminjaman Aset',
            'deskripsi'  => 'Rekapitulasi pemanfaatan aula, tenda, kursi, perangkat audio, dan barang inventaris kelurahan yang dipinjam warga.',
            'stat1Label' => 'Total Pinjam',
            'stat1Nilai' => $stats['total_peminjaman'],
            'stat2Label' => 'Dikembalikan',
            'stat2Nilai' => $stats['peminjaman_selesai'],
            'stat3Label' => 'Jadwal Aktif',
            'stat3Nilai' => $stats['peminjaman_aktif'],
            'bukaUrl'    => route('admin.laporan.peminjaman'),
            'cetakUrl'   => route('admin.laporan.peminjaman.cetak'),
            'icon'       => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        ],
    ];
@endphp
@extends($roleLayout, ['title' => 'Laporan Rekapitulasi'])

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ $dashboardRoute }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Laporan Rekapitulasi</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Pusat Laporan Rekapitulasi</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Laporan operasional kelurahan siap filter dan siap cetak ber-Kop Surat resmi untuk pelaporan ke Kecamatan Batuceper.
            </p>
        </div>
    </div>

    {{-- 3 Kartu Modul Laporan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach($modulLaporan as $modul)
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-5">
                <div class="space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="w-11 h-11 rounded-xl bg-[#0a2647]/5 border border-[#0a2647]/10 text-[#0a2647] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="{{ $modul['icon'] }}"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#b58942] mt-1">
                            {{ $modul['kategori'] }}
                        </span>
                    </div>

                    <div>
                        <h2 class="text-base font-extrabold text-[#0a2647]">{{ $modul['judul'] }}</h2>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $modul['deskripsi'] }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-100">
                        <div class="p-2 sm:p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[10px] font-semibold text-slate-500 truncate">{{ $modul['stat1Label'] }}</p>
                            <p class="text-base sm:text-lg font-extrabold text-[#0a2647] mt-0.5">{{ $modul['stat1Nilai'] }}</p>
                        </div>
                        <div class="p-2 sm:p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[10px] font-semibold text-slate-500 truncate">{{ $modul['stat2Label'] }}</p>
                            <p class="text-base sm:text-lg font-extrabold text-emerald-700 mt-0.5">{{ $modul['stat2Nilai'] }}</p>
                        </div>
                        <div class="p-2 sm:p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[10px] font-semibold text-slate-500 truncate">{{ $modul['stat3Label'] }}</p>
                            <p class="text-base sm:text-lg font-extrabold text-amber-600 mt-0.5">{{ $modul['stat3Nilai'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 pt-3 border-t border-slate-100">
                    <a href="{{ $modul['bukaUrl'] }}"
                       class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold transition-colors">
                        Filter & Buka Rekap
                    </a>
                    <a href="{{ $modul['cetakUrl'] }}" target="_blank" rel="noopener"
                       class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 hover:text-[#0a2647] text-xs font-semibold transition-colors">
                        <svg class="w-4 h-4 text-[#b58942]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        <span>Cetak Laporan</span>
                    </a>
                </div>
            </section>
        @endforeach
    </div>

</div>
@endsection
