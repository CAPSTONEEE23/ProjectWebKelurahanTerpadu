@php
    $isRt = !empty($nomorRt);
    $labelWilayah = $isRt ? "RT {$nomorRt} / RW {$nomorRw}" : "RW {$nomorRw}";

    $sortUrl = function (string $col) use ($sort, $dir) {
        $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
        return route('rtrw.permohonan.index', array_merge(request()->query(), [
            'sort' => $col,
            'dir'  => $nextDir,
        ]));
    };

    $badgePengantarSolid = function (?string $rek): string {
        return match ($rek) {
            'Menunggu', 'Menunggu Verifikasi RT', 'Menunggu Verifikasi RW' => 'bg-amber-500 text-white',
            'Disetujui', 'Disetujui RT & RW' => 'bg-emerald-600 text-white',
            'Ditolak RT/RW' => 'bg-rose-600 text-white',
            default => 'bg-slate-500 text-white',
        };
    };

    $badgeStatusSolid = function (string $st): string {
        return match ($st) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Perlu Perbaikan' => 'bg-orange-600 text-white',
            'Diverifikasi', 'Diproses' => 'bg-blue-600 text-white',
            'Menunggu Persetujuan Lurah' => 'bg-indigo-600 text-white',
            'Disetujui', 'Selesai' => 'bg-emerald-600 text-white',
            'Ditolak' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };

    $tabs = [
        'semua'       => ['label' => 'Semua', 'count' => $counts['semua']],
        'menunggu_rt' => ['label' => 'Menunggu RT', 'count' => $counts['menunggu_rt']],
        'menunggu_rw' => ['label' => 'Menunggu RW', 'count' => $counts['menunggu_rw']],
        'selesai'     => ['label' => 'Disetujui RT/RW', 'count' => $counts['selesai']],
        'langsung'    => ['label' => 'Langsung Loket', 'count' => $counts['langsung']],
    ];
@endphp
@extends('layouts.rtrw', ['title' => 'Verifikasi Permohonan'])

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('rtrw.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Verifikasi Permohonan</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Verifikasi Pengantar Surat</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Daftar permohonan surat warga di wilayah {{ $labelWilayah }} yang memerlukan verifikasi berjenjang RT &rarr; RW.
            </p>
        </div>
    </div>

    {{-- Kartu Filter & Tabel Berbingkai --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Tab Filter Status Pengantar --}}
        <div class="flex flex-wrap items-center gap-1.5 border-b border-slate-100 pb-4">
            @foreach($tabs as $key => $tab)
                @php $active = ($filter === $key) || ($filter === 'menunggu' && $key === 'menunggu_rt'); @endphp
                <a href="{{ route('rtrw.permohonan.index', array_filter(['filter' => $key, 'q' => $search])) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $active ? 'bg-[#0a2647] text-white shadow-2xs' : 'bg-slate-100/80 text-slate-600 hover:bg-slate-200/70 hover:text-slate-900' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold leading-none {{ $active ? 'bg-white/15 text-[#e2b86b]' : 'bg-white text-slate-600' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        {{-- Bar Pencarian --}}
        <form method="GET" action="{{ route('rtrw.permohonan.index') }}" class="flex flex-col sm:flex-row gap-2.5">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <div class="flex-1 relative">
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Cari nomor tiket, nama/NIK pemohon, atau jenis surat..."
                       class="w-full h-9 pl-9 pr-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="submit" class="h-9 px-4 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold transition-colors cursor-pointer">
                    Cari
                </button>
                @if($search !== '' || $filter !== 'semua')
                    <a href="{{ route('rtrw.permohonan.index') }}"
                       class="inline-flex items-center justify-center h-9 px-3 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-600 text-xs font-semibold transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Tabel Permohonan --}}
        <div class="overflow-x-auto rounded-xl border border-slate-200/90">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                        <th class="py-3 px-4 font-bold whitespace-nowrap">
                            <a href="{{ $sortUrl('nomor_tiket') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Nomor Tiket</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'nomor_tiket' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'nomor_tiket' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold">Pemohon &amp; Jenis Surat</th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">
                            <a href="{{ $sortUrl('rekomendasi_rt_rw') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Pengantar Wilayah</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'rekomendasi_rt_rw' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'rekomendasi_rt_rw' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">
                            <a href="{{ $sortUrl('status') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Status Loket</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'status' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'status' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap w-[104px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    @forelse($permohonanList as $item)
                        @php
                            $butuhAksi = $isRt
                                ? in_array($item->rekomendasi_rt_rw, ['Menunggu', 'Menunggu Verifikasi RT'], true)
                                : $item->rekomendasi_rt_rw === 'Menunggu Verifikasi RW';
                        @endphp
                        <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <a href="{{ route('rtrw.permohonan.show', $item->nomor_tiket) }}"
                                   class="font-mono font-bold text-[#0a2647] hover:text-[#b58942] transition-colors">
                                    {{ $item->nomor_tiket }}
                                </a>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</p>
                            </td>
                            <td class="py-3.5 px-4 min-w-[220px]">
                                <p class="font-semibold text-slate-900">{{ $item->jenisLayanan->nama_layanan ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    {{ trim(preg_replace('/\s*\(.*?\)\s*/', '', $item->pemohon->name ?? '-')) }}
                                    &middot; RT {{ $item->pemohon->rt ?? '-' }}/RW {{ $item->pemohon->rw ?? '-' }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgePengantarSolid($item->rekomendasi_rt_rw) }}">
                                    {{ $item->label_pengantar_wilayah }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($item->status) }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <a href="{{ route('rtrw.permohonan.show', $item->nomor_tiket) }}"
                                   class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $butuhAksi ? 'bg-[#0a2647] hover:bg-[#144272] text-white' : 'border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700' }}">
                                    {{ $butuhAksi ? 'Periksa' : 'Detail' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-4 text-center text-xs text-slate-500 bg-white">
                                Tidak ada permohonan surat warga yang sesuai dengan filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$permohonanList" label="permohonan" />
    </section>

</div>
@endsection
