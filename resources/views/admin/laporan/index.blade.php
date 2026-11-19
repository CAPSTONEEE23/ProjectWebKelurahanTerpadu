@php
    $roleLayout = match(auth()->user()->role->nama_role ?? 'admin') {
        'lurah'   => 'layouts.lurah',
        'petugas' => 'layouts.petugas',
        default   => 'layouts.admin',
    };
@endphp
@extends($roleLayout, ['title' => 'Pusat Rekapitulasi & Laporan Eksekutif'])

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pusat Rekapitulasi & Laporan Eksekutif</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Laporan resmi operasional pelayanan kelurahan siap cetak ber-Kop Surat untuk pertanggungjawaban ke Kecamatan Batuceper & Pemkot Tangerang.
            </p>
        </div>
    </div>

    @include('components.alert')

    <!-- 3 Category Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Laporan Permohonan Surat -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs hover:shadow-md transition flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-800 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Rekap Pelayanan Surat</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Rekapitulasi seluruh permohonan surat keterangan warga (SKTM, SKU, Domisili, dll.) beserta status penyelesaian.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-slate-100">
                    <div class="bg-slate-50 p-2.5 rounded-xl">
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Total Masuk</div>
                        <div class="font-bold text-slate-800 text-lg">{{ $stats['total_surat'] }}</div>
                    </div>
                    <div class="bg-emerald-50 p-2.5 rounded-xl">
                        <div class="text-[10px] text-emerald-700 uppercase font-bold">Tuntas Selesai</div>
                        <div class="font-bold text-emerald-900 text-lg">{{ $stats['surat_selesai'] }}</div>
                    </div>
                </div>
            </div>

            <div class="space-y-2 pt-2 border-t border-slate-100">
                <a href="{{ route('admin.laporan.permohonan') }}" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Filter & Buka Rekap</span>
                </a>
                <a href="{{ route('admin.laporan.permohonan.cetak') }}" target="_blank" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-800 text-xs font-bold border border-teal-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Lembar Resmi (Kop Surat)</span>
                </a>
            </div>
        </div>

        <!-- Laporan Pengaduan Masyarakat -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs hover:shadow-md transition flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-800 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Rekap Pengaduan Warga</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Rekapitulasi laporan aspirasi lingkungan, tindak lanjut petugas di lapangan, dan rasio penyelesaian masalah.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-slate-100">
                    <div class="bg-slate-50 p-2.5 rounded-xl">
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Total Laporan</div>
                        <div class="font-bold text-slate-800 text-lg">{{ $stats['total_pengaduan'] }}</div>
                    </div>
                    <div class="bg-emerald-50 p-2.5 rounded-xl">
                        <div class="text-[10px] text-emerald-700 uppercase font-bold">Ditangani Tuntas</div>
                        <div class="font-bold text-emerald-900 text-lg">{{ $stats['pengaduan_selesai'] }}</div>
                    </div>
                </div>
            </div>

            <div class="space-y-2 pt-2 border-t border-slate-100">
                <a href="{{ route('admin.laporan.pengaduan') }}" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Filter & Buka Rekap</span>
                </a>
                <a href="{{ route('admin.laporan.pengaduan.cetak') }}" target="_blank" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-800 text-xs font-bold border border-indigo-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Lembar Resmi (Kop Surat)</span>
                </a>
            </div>
        </div>

        <!-- Laporan Peminjaman Fasilitas -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs hover:shadow-md transition flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-800 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Rekap Peminjaman Aset</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Rekapitulasi utilisasi peminjaman aula, tenda, kursi, dan sound system kelurahan oleh warga masyarakat.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-slate-100">
                    <div class="bg-slate-50 p-2.5 rounded-xl">
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Total Peminjaman</div>
                        <div class="font-bold text-slate-800 text-lg">{{ $stats['total_peminjaman'] }}</div>
                    </div>
                    <div class="bg-purple-50 p-2.5 rounded-xl">
                        <div class="text-[10px] text-purple-700 uppercase font-bold">Aktif / Berjalan</div>
                        <div class="font-bold text-purple-900 text-lg">{{ $stats['peminjaman_aktif'] }}</div>
                    </div>
                </div>
            </div>

            <div class="space-y-2 pt-2 border-t border-slate-100">
                <a href="{{ route('admin.laporan.peminjaman') }}" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Filter & Buka Rekap</span>
                </a>
                <a href="{{ route('admin.laporan.peminjaman.cetak') }}" target="_blank" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-800 text-xs font-bold border border-purple-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Lembar Resmi (Kop Surat)</span>
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
