@php
    $isRt = !empty($nomorRt);
@endphp
@extends('layouts.rtrw', ['title' => 'Verifikasi Permohonan'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#144272]">
                Layanan Administrasi Kewilayahan
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                Verifikasi Permohonan Surat
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Periksa kelengkapan data permohonan surat pengantar warga dan pantau tahapan prosesnya di kelurahan.
            </p>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter Tabs & Search --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-2xs space-y-4">
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <a href="{{ route('rtrw.permohonan.index', ['filter' => 'semua', 'q' => $search]) }}"
               class="px-3.5 py-2 rounded-xl transition {{ $filter === 'semua' ? 'bg-[#0a2647] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua ({{ $counts['semua'] }})
            </a>

            @if($isRt)
                <a href="{{ route('rtrw.permohonan.index', ['filter' => 'menunggu_rt', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-xl transition {{ in_array($filter, ['menunggu', 'menunggu_rt']) ? 'bg-amber-500 text-slate-950 shadow-xs' : 'bg-amber-50 text-amber-900 hover:bg-amber-100 border border-amber-200' }}">
                    Perlu Verifikasi ({{ $counts['menunggu_rt'] }})
                </a>
                <a href="{{ route('rtrw.permohonan.index', ['filter' => 'menunggu_rw', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-xl transition {{ $filter === 'menunggu_rw' ? 'bg-[#144272] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Diteruskan ke RW ({{ $counts['menunggu_rw'] }})
                </a>
            @else
                <a href="{{ route('rtrw.permohonan.index', ['filter' => 'menunggu_rw', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-xl transition {{ $filter === 'menunggu_rw' ? 'bg-amber-500 text-slate-950 shadow-xs' : 'bg-amber-50 text-amber-900 hover:bg-amber-100 border border-amber-200' }}">
                    Perlu Pengesahan RW ({{ $counts['menunggu_rw'] }})
                </a>
                <a href="{{ route('rtrw.permohonan.index', ['filter' => 'menunggu_rt', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-xl transition {{ in_array($filter, ['menunggu', 'menunggu_rt']) ? 'bg-[#144272] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Tahap Verifikasi RT ({{ $counts['menunggu_rt'] }})
                </a>
            @endif

            <a href="{{ route('rtrw.permohonan.index', ['filter' => 'selesai', 'q' => $search]) }}"
               class="px-3.5 py-2 rounded-xl transition {{ $filter === 'selesai' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Disetujui ({{ $counts['selesai'] }})
            </a>

            <a href="{{ route('rtrw.permohonan.index', ['filter' => 'langsung', 'q' => $search]) }}"
               class="px-3.5 py-2 rounded-xl transition {{ $filter === 'langsung' ? 'bg-slate-800 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Tanpa Pengantar ({{ $counts['langsung'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('rtrw.permohonan.index') }}" class="flex items-center gap-2 pt-2 border-t border-slate-100">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nomor tiket, nama pemohon, atau NIK..."
                   class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white focus:ring-2 focus:ring-[#144272] focus:outline-hidden">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs cursor-pointer">
                Cari
            </button>
        </form>
    </div>

    {{-- Tabel Permohonan --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 border-b border-slate-100">
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px]">No. Tiket & Tanggal</th>
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px]">Identitas Pemohon</th>
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px]">Jenis Layanan & Keperluan</th>
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px]">Status Pengantar</th>
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px]">Status Kelurahan</th>
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($permohonanList as $item)
                        @php
                            $butuhAksi = $isRt
                                ? in_array($item->rekomendasi_rt_rw, ['Menunggu', 'Menunggu Verifikasi RT'])
                                : in_array($item->rekomendasi_rt_rw, ['Menunggu Verifikasi RW', 'Menunggu', 'Menunggu Verifikasi RT']);
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="font-mono font-extrabold text-[#0a2647] block">{{ $item->nomor_tiket }}</span>
                                <span class="text-[11px] text-slate-400">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="font-bold text-slate-900 block">{{ trim(preg_replace('/\s*\(.*?\)\s*/', '', $item->pemohon->name ?? '-')) }}</span>
                                <span class="text-[11px] text-slate-500 font-mono">NIK: {{ $item->pemohon->nik ?? '-' }} &bull; RT {{ $item->pemohon->rt ?? '-' }}/RW {{ $item->pemohon->rw ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-5 max-w-xs">
                                <span class="font-extrabold text-slate-900 block">{{ $item->jenisLayanan->nama_layanan ?? '-' }}</span>
                                <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $item->catatan_pemohon }}</p>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $item->rekomendasi_rt_rw_badge }}">
                                    {{ $item->label_pengantar_wilayah }}
                                </span>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $item->status_badge }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <a href="{{ route('rtrw.permohonan.show', $item->nomor_tiket) }}"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl {{ $butuhAksi ? 'bg-[#0a2647] hover:bg-[#144272] text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-800' }} font-bold text-[11px] transition">
                                    <span>{{ $butuhAksi ? 'Periksa Berkas' : 'Lihat Detail' }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Tidak ada data permohonan yang ditemukan.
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
