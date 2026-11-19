@extends('layouts.rtrw', ['title' => 'Data Warga'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#144272]">Direktori Kependudukan Wilayah</span>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                Data Warga Terdaftar
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Daftar warga yang telah terdaftar di sistem pelayanan kelurahan beserta ringkasan riwayat pengajuannya.
            </p>
        </div>
    </div>

    {{-- Filter RT & Pencarian --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-2xs space-y-3">
        @if(empty($nomorRt) && $wilayahRw && $wilayahRw->rtList->count() > 0)
            <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold pb-2 border-b border-slate-100">
                <a href="{{ route('rtrw.warga.index', ['q' => $search]) }}"
                   class="px-3 py-1.5 rounded-xl transition {{ empty($rtFilter) ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua RT
                </a>
                @foreach($wilayahRw->rtList as $rtItem)
                    <a href="{{ route('rtrw.warga.index', ['rt' => $rtItem->nomor_rt, 'q' => $search]) }}"
                       class="px-3 py-1.5 rounded-xl transition font-mono {{ $rtFilter === $rtItem->nomor_rt ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        RT {{ $rtItem->nomor_rt }}
                    </a>
                @endforeach
            </div>
        @endif

        <form method="GET" action="{{ route('rtrw.warga.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="rt" value="{{ $rtFilter }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama warga, NIK, atau alamat..."
                   class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white focus:ring-2 focus:ring-[#144272] focus:outline-hidden">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs cursor-pointer">
                Cari
            </button>
        </form>
    </div>

    {{-- Tabel Warga --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 border-b border-slate-100">
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px]">Nama Lengkap & NIK</th>
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px]">RT / RW</th>
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px]">Alamat Domisili</th>
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px]">Nomor Telepon</th>
                        <th class="py-3.5 px-5 font-bold uppercase text-[10px]">Riwayat Layanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($wargaList as $w)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5">
                                <span class="font-extrabold text-slate-900 block">{{ trim(preg_replace('/\s*\(.*?\)\s*/', '', $w->name)) }}</span>
                                <span class="font-mono text-[11px] text-slate-500">NIK: {{ $w->nik ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-[#0a2647] border border-slate-200 font-mono font-bold text-[11px]">
                                    RT {{ str_pad($w->rt ?? '001', 3, '0', STR_PAD_LEFT) }} / RW {{ str_pad($w->rw ?? $nomorRw, 3, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-slate-600 max-w-xs">
                                {{ $w->alamat ?? '-' }}
                            </td>
                            <td class="py-4 px-5 font-mono text-slate-700 whitespace-nowrap">
                                {{ $w->no_hp ?? '-' }}
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold text-[11px]">
                                    {{ $w->permohonan_layanan_count }} Surat
                                </span>
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold text-[11px] ml-1">
                                    {{ $w->pengaduan_masyarakat_count }} Pengaduan
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Tidak ada data warga yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($wargaList->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $wargaList->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
