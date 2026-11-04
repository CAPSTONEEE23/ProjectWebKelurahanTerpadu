@extends('layouts.lurah', ['title' => 'Dashboard Eksekutif Lurah'])

@section('content')
<div class="space-y-6">

    {{-- Banner Sambutan Lurah --}}
    <div class="bg-gradient-to-r from-[#071e3d] via-[#0a2647] to-[#144272] rounded-3xl p-6 sm:p-8 text-white shadow-lg border border-amber-500/20 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold uppercase tracking-wider border border-amber-500/30">
                Meja Eksekutif Pimpinan
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                Pantau kinerja pelayanan administrasi, tindak lanjut pengaduan warga, serta berikan pengesahan terhadap berkas permohonan yang memerlukan kewenangan Lurah Poris Jaya.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('lurah.permohonan.index', ['status' => 'menunggu']) }}"
               class="px-4 py-3 rounded-2xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-xs shadow-md transition inline-flex items-center gap-2">
                <span>✒️ Berkas Butuh Persetujuan</span>
                <span class="px-2 py-0.5 rounded-full bg-slate-950 text-amber-300 text-[11px]">{{ $stats['menunggu_lurah'] }}</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- 4 KPI Cards Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 border border-amber-200/80 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Menunggu Persetujuan</span>
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-base">✒️</span>
            </div>
            <div class="text-2xl font-extrabold text-[#0a2647]">{{ $stats['menunggu_lurah'] }}</div>
            <p class="text-[11px] text-slate-500">Berkas siap disahkan Lurah</p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Layanan Surat</span>
                <span class="w-9 h-9 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-base">📄</span>
            </div>
            <div class="text-2xl font-extrabold text-[#0a2647]">{{ $stats['total_permohonan'] }}</div>
            <p class="text-[11px] text-emerald-700 font-semibold">{{ $stats['surat_selesai'] }} Surat Selesai Terbit</p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pengaduan Warga</span>
                <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-base">📢</span>
            </div>
            <div class="text-2xl font-extrabold text-[#0a2647]">{{ $stats['total_pengaduan'] }}</div>
            <p class="text-[11px] text-slate-500">{{ $stats['pengaduan_selesai'] }} Selesai &bull; {{ $stats['pengaduan_aktif'] }} Ditangani</p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Peminjaman Sarpras</span>
                <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-base">🏛️</span>
            </div>
            <div class="text-2xl font-extrabold text-[#0a2647]">{{ $stats['total_peminjaman'] }}</div>
            <p class="text-[11px] text-slate-500">{{ $stats['peminjaman_aktif'] }} Jadwal Aktif</p>
        </div>
    </div>

    {{-- Grid Utama: Antrean Persetujuan Lurah (8 Cols) & Ringkasan Layanan/Pengaduan (4 Cols) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Tabel Antrean Berkas Menunggu Persetujuan Lurah --}}
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Antrean Berkas Menunggu Persetujuan Lurah</h2>
                </div>
                <a href="{{ route('lurah.permohonan.index') }}" class="text-xs font-bold text-teal-700 hover:underline">
                    Lihat Semua Berkas &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                            <th class="py-3 px-4 font-bold">No. Tiket</th>
                            <th class="py-3 px-4 font-bold">Pemohon</th>
                            <th class="py-3 px-4 font-bold">Jenis Layanan</th>
                            <th class="py-3 px-4 font-bold">Diverifikasi Oleh</th>
                            <th class="py-3 px-4 font-bold text-center">Aksi Lurah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($antreanPersetujuan as $item)
                            <tr class="hover:bg-amber-50/30 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-[#0a2647]">
                                    {{ $item->nomor_tiket }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900">{{ $item->pemohon->name ?? '-' }}</div>
                                    <span class="text-[10px] font-mono text-slate-400">NIK: {{ $item->pemohon->nik ?? '-' }}</span>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-800">
                                    {{ $item->jenisLayanan->nama_layanan ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $item->petugas->name ?? 'Petugas Pelayanan' }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <a href="{{ route('lurah.permohonan.show', $item->nomor_tiket) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-xs shadow-2xs transition">
                                        <span>Periksa & Setujui</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 space-y-1">
                                    <div class="text-2xl">✅</div>
                                    <p class="font-bold text-slate-600 text-xs">Tidak ada berkas yang tertunda di meja Lurah</p>
                                    <p class="text-[11px] text-slate-400">Seluruh permohonan yang memerlukan persetujuan Lurah telah ditindaklanjuti.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kolom Kanan: Distribusi Layanan & Akses Cepat Laporan --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-4">
                <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                    <h3 class="text-xs font-extrabold text-[#0a2647] uppercase tracking-wider">Distribusi Jenis Surat</h3>
                </div>

                <div class="space-y-2.5 text-xs">
                    @forelse($rekapLayanan as $rl)
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-200/60">
                            <div class="min-w-0 pr-2">
                                <p class="font-bold text-slate-800 truncate">{{ $rl->jenisLayanan->nama_layanan ?? '-' }}</p>
                                @if($rl->jenisLayanan->perlu_persetujuan_lurah ?? false)
                                    <span class="text-[9px] text-amber-700 font-bold">✒️ Kewenangan Lurah</span>
                                @else
                                    <span class="text-[9px] text-slate-400">⚡ Kewenangan Petugas</span>
                                @endif
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 font-extrabold text-[#0a2647] shrink-0">
                                {{ $rl->total }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada data permohonan.</p>
                    @endforelse
                </div>
            </div>

            {{-- Card Pintasan Cetak Laporan PDF --}}
            <div class="bg-gradient-to-br from-[#0a2647] to-[#144272] text-white rounded-3xl p-5 shadow-xs space-y-3">
                <span class="text-[10px] uppercase font-extrabold text-amber-300 tracking-wider">Laporan Eksekutif</span>
                <h3 class="text-sm font-extrabold">Rekapitulasi & Unduh PDF</h3>
                <p class="text-[11px] text-slate-200 leading-relaxed">
                    Cetak laporan bulanan pelayanan administrasi, pengaduan masyarakat, dan penggunaan fasilitas lengkap dengan Kop Resmi Kelurahan.
                </p>
                <a href="{{ route('admin.laporan.index') }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#0a2647] font-extrabold text-xs hover:bg-amber-50 transition">
                    <span>Buka Pusat Laporan & PDF &rarr;</span>
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
