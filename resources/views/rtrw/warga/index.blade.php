@php
    $isRt = !empty($nomorRt);
    $currentSort = $sort ?? 'name';
    $currentDir = $dir ?? 'asc';

    $sortUrl = function (string $col) use ($currentSort, $currentDir, $rtFilter, $search): string {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('rtrw.warga.index', array_filter([
            'rt'   => $rtFilter,
            'q'    => $search,
            'sort' => $col,
            'dir'  => $nextDir,
        ], fn ($v) => $v !== null && $v !== ''));
    };

    $hasActiveFilter = (!$isRt && !empty($rtFilter)) || !empty($search);
@endphp
@extends('layouts.rtrw', ['title' => 'Data Warga'])

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('rtrw.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Data Warga</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Data Warga Terdaftar</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Direktori warga yang terdaftar di sistem pelayanan kelurahan pada wilayah {{ $isRt ? "RT {$nomorRt} / RW {$nomorRw}" : "RW {$nomorRw}" }}.
            </p>
        </div>

        <p class="text-xs font-medium text-slate-500 shrink-0">
            Menampilkan <strong class="text-[#0a2647]">{{ $wargaList->total() }}</strong> warga
        </p>
    </div>

    {{-- Wadah Kartu Putih Ber-Padding --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Toolbar Filter RT & Pencarian --}}
        <form method="GET" action="{{ route('rtrw.warga.index') }}"
              class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <input type="hidden" name="dir" value="{{ $currentDir }}">

            <div class="flex flex-wrap items-center gap-2.5">
                @if(!$isRt && $wilayahRw && $wilayahRw->rtList->count() > 0)
                    <div class="relative">
                        <select name="rt" onchange="this.form.submit()" aria-label="Filter wilayah RT"
                                class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer">
                            <option value="">Semua RT (RW {{ $nomorRw }})</option>
                            @foreach($wilayahRw->rtList as $rtItem)
                                <option value="{{ $rtItem->nomor_rt }}" @selected($rtFilter === $rtItem->nomor_rt)>
                                    RT {{ $rtItem->nomor_rt }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                @else
                    <span class="text-xs font-semibold text-slate-600">
                        Cakupan: <strong class="text-[#0a2647]">RT {{ $nomorRt }} / RW {{ $nomorRw }}</strong>
                    </span>
                @endif

                @if($hasActiveFilter)
                    <a href="{{ route('rtrw.warga.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto">
                <div class="relative flex-1 md:w-72">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari nama warga, NIK, alamat..."
                           class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-300 hover:border-slate-400 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit"
                        class="px-4 py-2 bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs rounded-lg transition-colors cursor-pointer shrink-0">
                    Cari
                </button>
            </div>
        </form>

        {{-- Tabel Terbingkai --}}
        @if($wargaList->count() > 0)
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-700 border-b border-slate-200">
                            <th class="py-3.5 px-4 font-bold text-center w-12">#</th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('name') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Nama Lengkap &amp; NIK</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'name' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'name' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('rt') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>RT / RW</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'rt' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'rt' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">Alamat Domisili</th>
                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">No. Telepon</th>
                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap">Riwayat Layanan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @foreach($wargaList as $w)
                            @php
                                $cleanHpWarga = !empty($w->no_hp)
                                    ? preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $w->no_hp))
                                    : null;
                            @endphp
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-400 whitespace-nowrap">
                                    {{ $wargaList->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3.5 px-4 min-w-[180px]">
                                    <p class="font-semibold text-slate-900">{{ trim(preg_replace('/\s*\(.*?\)\s*/', '', $w->name)) }}</p>
                                    <p class="font-mono text-[11px] text-slate-500 mt-0.5">{{ $w->nik ?? '-' }}</p>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap font-mono font-semibold text-[#0a2647]">
                                    RT {{ str_pad($w->rt ?? '001', 3, '0', STR_PAD_LEFT) }} / RW {{ str_pad($w->rw ?? $nomorRw, 3, '0', STR_PAD_LEFT) }}
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 max-w-[240px]">
                                    <span class="line-clamp-2">{{ $w->alamat ?? '-' }}</span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-slate-700">{{ $w->no_hp ?? '-' }}</span>
                                        @if($cleanHpWarga)
                                            <a href="https://wa.me/{{ $cleanHpWarga }}" target="_blank" rel="noopener"
                                               title="Hubungi via WhatsApp"
                                               class="text-[11px] font-semibold text-emerald-700 hover:underline">
                                                WA
                                            </a>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="font-semibold text-[#0a2647]">{{ $w->permohonan_layanan_count }} Surat</span>
                                    <span class="text-slate-300 mx-1">&middot;</span>
                                    <span class="font-semibold text-slate-600">{{ $w->pengaduan_masyarakat_count }} Aduan</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$wargaList" label="warga" />
        @else
            <div class="py-12 px-5 text-center rounded-xl border border-dashed border-slate-200 bg-slate-50/50 space-y-2">
                <p class="text-sm font-bold text-slate-700">Tidak ada data warga ditemukan</p>
                <p class="text-xs text-slate-500">Belum ada akun warga terdaftar yang sesuai dengan filter atau pencarian Anda.</p>
            </div>
        @endif
    </div>

</div>
@endsection
