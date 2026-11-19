@php
    $roleLayout = match(auth()->user()->role->nama_role ?? 'admin') {
        'lurah'   => 'layouts.lurah',
        'petugas' => 'layouts.petugas',
        default   => 'layouts.admin',
    };
@endphp
@extends($roleLayout, ['title' => 'Rekapitulasi Pengaduan Masyarakat'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.laporan.index') }}" class="hover:underline">Pusat Laporan</a>
                <span>&rsaquo;</span>
                <span class="font-bold text-slate-700">Pengaduan Masyarakat</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Rekapitulasi Pengaduan Warga</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Laporan penanganan aspirasi lingkungan, tindak lanjut lapangan petugas, dan transparansi penyelesaian keluhan warga.
            </p>
        </div>

        <a href="{{ route('admin.laporan.pengaduan.cetak', request()->query()) }}" target="_blank"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-bold shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Rekap Resmi (Kop Surat)</span>
        </a>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs">
        <form method="GET" action="{{ route('admin.laporan.pengaduan') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Kategori</label>
                <select name="kategori" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Kategori</option>
                    @foreach(['Infrastruktur', 'Kebersihan & Lingkungan', 'Keamanan & Ketertiban', 'Pelayanan Publik', 'Sosial & Kemasyarakatan', 'Lainnya'] as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Status</label>
                <select name="status" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    @foreach(['Diajukan', 'Diverifikasi', 'Diproses', 'Selesai', 'Ditolak'] as $st)
                    <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition">
                    Terapkan
                </button>
                @if(request()->hasAny(['start_date', 'end_date', 'status', 'kategori']))
                <a href="{{ route('admin.laporan.pengaduan') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-medium transition">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3.5">No. Pengaduan</th>
                        <th class="px-6 py-3.5">Pelapor</th>
                        <th class="px-6 py-3.5">Judul & Kategori</th>
                        <th class="px-6 py-3.5">Lokasi Lingkungan</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($pengaduan as $ad)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-3.5 font-mono font-bold text-slate-900">
                            {{ $ad->nomor_pengaduan }}
                        </td>
                        <td class="px-6 py-3.5">
                            <div class="font-bold text-slate-900">{{ $ad->pelapor->name ?? '-' }}</div>
                            <div class="text-[11px] text-slate-400 font-mono">{{ $ad->pelapor->no_hp ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-3.5 max-w-[250px]">
                            <div class="font-bold text-slate-800 truncate">{{ $ad->judul }}</div>
                            <span class="text-[10px] text-indigo-700 font-semibold">{{ $ad->kategori }}</span>
                        </td>
                        <td class="px-6 py-3.5 max-w-[200px] truncate" title="{{ $ad->lokasi }}">
                            {{ $ad->lokasi }}
                        </td>
                        <td class="px-6 py-3.5 text-slate-600">
                            {{ $ad->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <span class="px-2.5 py-1 text-[10px] font-bold rounded-full
                                {{ $ad->status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $ad->status === 'Diajukan' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ in_array($ad->status, ['Diverifikasi', 'Diproses']) ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $ad->status === 'Ditolak' ? 'bg-rose-100 text-rose-800' : '' }}">
                                {{ $ad->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            Tidak ditemukan data pengaduan masyarakat pada filter yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengaduan->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $pengaduan->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
