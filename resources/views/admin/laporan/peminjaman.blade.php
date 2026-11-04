@php
    $roleLayout = match(auth()->user()->role->nama_role ?? 'admin') {
        'lurah'   => 'layouts.lurah',
        'petugas' => 'layouts.petugas',
        default   => 'layouts.admin',
    };
@endphp
@extends($roleLayout, ['title' => 'Rekapitulasi Peminjaman Fasilitas & Aset'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.laporan.index') }}" class="hover:underline">Pusat Laporan</a>
                <span>&rsaquo;</span>
                <span class="font-bold text-slate-700">Peminjaman Aset</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Rekapitulasi Peminjaman Fasilitas & Inventaris</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Laporan utilisasi aula, tenda, kursi, dan sound system milik kelurahan yang dipinjam oleh masyarakat.
            </p>
        </div>

        <a href="{{ route('admin.laporan.peminjaman.cetak', request()->query()) }}" target="_blank"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Rekap Resmi (Kop Surat)</span>
        </a>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs">
        <form method="GET" action="{{ route('admin.laporan.peminjaman') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Fasilitas / Barang</label>
                <select name="barang_id" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-purple-500">
                    <option value="">Semua Fasilitas</option>
                    @foreach($barangList as $b)
                    <option value="{{ $b->id }}" {{ request('barang_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->nama_barang }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Status</label>
                <select name="status" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-purple-500">
                    <option value="">Semua Status</option>
                    @foreach(['Menunggu', 'Disetujui', 'Dipinjam', 'Selesai', 'Ditolak'] as $st)
                    <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition">
                    Terapkan
                </button>
                @if(request()->hasAny(['start_date', 'end_date', 'status', 'barang_id']))
                <a href="{{ route('admin.laporan.peminjaman') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-medium transition">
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
                        <th class="px-6 py-3.5">No. Peminjaman</th>
                        <th class="px-6 py-3.5">Peminjam</th>
                        <th class="px-6 py-3.5">Fasilitas / Aset</th>
                        <th class="px-6 py-3.5">Jumlah</th>
                        <th class="px-6 py-3.5">Periode Pakai</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($peminjaman as $pm)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-3.5 font-mono font-bold text-slate-900">
                            {{ $pm->nomor_peminjaman }}
                        </td>
                        <td class="px-6 py-3.5">
                            <div class="font-bold text-slate-900">{{ $pm->peminjam->name ?? '-' }}</div>
                            <div class="text-[11px] text-slate-400 font-mono">{{ $pm->peminjam->no_hp ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-3.5">
                            <span class="font-bold text-slate-800">{{ $pm->barang->nama_barang ?? '-' }}</span>
                            <span class="block text-[10px] text-slate-400 font-mono">{{ $pm->barang->kode_barang ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-3.5 font-bold text-slate-900">
                            {{ $pm->jumlah_pinjam }} {{ $pm->barang->satuan ?? 'unit' }}
                        </td>
                        <td class="px-6 py-3.5 text-slate-600">
                            {{ \Carbon\Carbon::parse($pm->tanggal_mulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($pm->tanggal_selesai)->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <span class="px-2.5 py-1 text-[10px] font-bold rounded-full
                                {{ $pm->status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $pm->status === 'Menunggu' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ in_array($pm->status, ['Disetujui', 'Dipinjam']) ? 'bg-purple-100 text-purple-800' : '' }}
                                {{ in_array($pm->status, ['Ditolak', 'Dibatalkan']) ? 'bg-rose-100 text-rose-800' : '' }}">
                                {{ $pm->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            Tidak ditemukan data peminjaman inventaris pada filter yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($peminjaman->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $peminjaman->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
