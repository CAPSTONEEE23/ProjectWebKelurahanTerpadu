@php
    $roleLayout = match(auth()->user()->role->nama_role ?? 'admin') {
        'lurah'   => 'layouts.lurah',
        'petugas' => 'layouts.petugas',
        default   => 'layouts.admin',
    };
@endphp
@extends($roleLayout, ['title' => 'Rekapitulasi Pelayanan Surat Warga'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.laporan.index') }}" class="hover:underline">Pusat Laporan</a>
                <span>&rsaquo;</span>
                <span class="font-bold text-slate-700">Pelayanan Surat</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Rekapitulasi Permohonan Surat</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Filter data permohonan surat berdasarkan rentang tanggal dan status untuk keperluan pelaporan ke Kecamatan.
            </p>
        </div>

        <a href="{{ route('admin.laporan.permohonan.cetak', request()->query()) }}" target="_blank"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Rekap Resmi (Kop Surat)</span>
        </a>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs">
        <form method="GET" action="{{ route('admin.laporan.permohonan') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Jenis Layanan</label>
                <select name="jenis_layanan_id" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    <option value="">Semua Layanan Surat</option>
                    @foreach($jenisLayanan as $j)
                    <option value="{{ $j->id }}" {{ request('jenis_layanan_id') == $j->id ? 'selected' : '' }}>
                        {{ $j->nama_layanan }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Status</label>
                <select name="status" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    <option value="">Semua Status</option>
                    @foreach(['Diajukan', 'Perlu Perbaikan', 'Diverifikasi', 'Diproses', 'Selesai', 'Ditolak'] as $st)
                    <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition">
                    Terapkan
                </button>
                @if(request()->hasAny(['start_date', 'end_date', 'status', 'jenis_layanan_id']))
                <a href="{{ route('admin.laporan.permohonan') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-medium transition">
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
                        <th class="px-6 py-3.5">No. Tiket</th>
                        <th class="px-6 py-3.5">Pemohon</th>
                        <th class="px-6 py-3.5">Layanan</th>
                        <th class="px-6 py-3.5">Tanggal Ajukan</th>
                        <th class="px-6 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($permohonan as $p)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-3.5 font-mono font-bold text-slate-900">
                            {{ $p->nomor_tiket }}
                        </td>
                        <td class="px-6 py-3.5">
                            <div class="font-bold text-slate-900">{{ $p->pemohon->name ?? '-' }}</div>
                            <div class="text-[11px] text-slate-400 font-mono">NIK: {{ $p->pemohon->nik ?? '-' }} &bull; RT {{ $p->pemohon->rt ?? '-' }}/RW {{ $p->pemohon->rw ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-3.5">
                            <span class="font-semibold text-slate-800">{{ $p->jenisLayanan->nama_layanan ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-3.5 text-slate-600">
                            {{ $p->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-3.5">
                            <span class="px-2.5 py-1 text-[10px] font-bold rounded-full
                                {{ $p->status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $p->status === 'Diajukan' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ in_array($p->status, ['Diverifikasi', 'Diproses']) ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $p->status === 'Perlu Perbaikan' ? 'bg-orange-100 text-orange-800' : '' }}
                                {{ $p->status === 'Ditolak' ? 'bg-rose-100 text-rose-800' : '' }}">
                                {{ $p->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                            Tidak ditemukan data permohonan surat pada filter yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($permohonan->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $permohonan->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
