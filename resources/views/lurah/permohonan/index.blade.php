@extends('layouts.lurah', ['title' => 'Persetujuan Permohonan Surat'])

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('lurah.dashboard') }}" class="hover:text-amber-700 transition">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Persetujuan & Monitoring Surat</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                Otorisasi & Persetujuan Lurah
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">Daftar permohonan surat warga yang membutuhkan pengesahan Lurah serta pemantauan seluruh proses layanan.</p>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter Tabs & Search --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('lurah.permohonan.index', ['status' => 'menunggu']) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition flex items-center gap-2 {{ $status === 'menunggu' ? 'bg-amber-500 text-slate-950 shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                <span>✒️ Menunggu Persetujuan Lurah</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $status === 'menunggu' ? 'bg-slate-950 text-amber-300' : 'bg-slate-200 text-slate-700' }}">
                    {{ $countMenunggu }}
                </span>
            </a>

            <a href="{{ route('lurah.permohonan.index', ['status' => 'kewenangan_lurah']) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $status === 'kewenangan_lurah' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Kewenangan Lurah ({{ $countDisetujui }} Disetujui)
            </a>

            <a href="{{ route('lurah.permohonan.index', ['status' => 'semua']) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $status === 'semua' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Seluruh Permohonan Kelurahan
            </a>
        </div>

        <form method="GET" action="{{ route('lurah.permohonan.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-slate-100">
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="flex items-center gap-2">
                <select name="layanan" onchange="this.form.submit()"
                        class="text-xs px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold text-slate-700">
                    <option value="">Semua Jenis Layanan</option>
                    @foreach($layananList as $l)
                        <option value="{{ $l->id }}" {{ (string)$layananId === (string)$l->id ? 'selected' : '' }}>
                            {{ $l->nama_layanan }} {{ $l->perlu_persetujuan_lurah ? '(Otorisasi Lurah)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari nomor tiket / nama / NIK..."
                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-500/30">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                @if($search || $layananId)
                    <a href="{{ route('lurah.permohonan.index', ['status' => $status]) }}" class="text-xs text-rose-600 hover:underline font-bold">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Daftar Permohonan --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                        <th class="py-3.5 px-4 font-bold">Nomor Tiket</th>
                        <th class="py-3.5 px-4 font-bold">Warga Pemohon</th>
                        <th class="py-3.5 px-4 font-bold">Jenis Layanan Surat</th>
                        <th class="py-3.5 px-4 font-bold">Tanggal Masuk</th>
                        <th class="py-3.5 px-4 font-bold text-center">Status Berkas</th>
                        <th class="py-3.5 px-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($permohonanList as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0a2647]">
                                {{ $item->nomor_tiket }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $item->pemohon->name ?? '-' }}</div>
                                <span class="text-[10px] font-mono text-slate-400">NIK: {{ $item->pemohon->nik ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $item->jenisLayanan->nama_layanan ?? '-' }}</div>
                                @if($item->jenisLayanan->perlu_persetujuan_lurah ?? false)
                                    <span class="text-[10px] text-amber-700 font-bold">✒️ Butuh Persetujuan Lurah</span>
                                @else
                                    <span class="text-[10px] text-slate-400">⚡ Verifikasi Petugas</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold border {{ $item->status_badge }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('lurah.permohonan.show', $item->nomor_tiket) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl {{ $item->status === 'Menunggu Persetujuan Lurah' ? 'bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold' : 'bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold' }} text-xs shadow-2xs transition">
                                    <span>{{ $item->status === 'Menunggu Persetujuan Lurah' ? 'Setujui / Tolak' : 'Lihat Detail' }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Tidak ada data permohonan surat pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($permohonanList->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $permohonanList->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
