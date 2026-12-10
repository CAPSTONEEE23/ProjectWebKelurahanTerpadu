@php
    $roleName = auth()->user()->role->nama_role ?? 'admin';
    $roleLayout = match ($roleName) {
        'lurah'   => 'layouts.lurah',
        'petugas' => 'layouts.petugas',
        default   => 'layouts.admin',
    };
    $dashboardRoute = match ($roleName) {
        'lurah'   => route('lurah.dashboard'),
        'petugas' => route('petugas.dashboard'),
        default   => route('admin.dashboard'),
    };

    $sortUrl = function (string $col) use ($sort, $dir) {
        $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
        return route('admin.laporan.peminjaman', array_merge(request()->query(), [
            'sort' => $col,
            'dir'  => $nextDir,
            'page' => null,
        ]));
    };

    $badgeClass = fn ($st) => match ($st) {
        'Diajukan'        => 'bg-amber-500 text-white',
        'Disetujui'       => 'bg-blue-600 text-white',
        'Sedang Dipinjam' => 'bg-indigo-600 text-white',
        'Dikembalikan'    => 'bg-emerald-600 text-white',
        'Ditolak'         => 'bg-rose-600 text-white',
        'Dibatalkan'      => 'bg-slate-600 text-white',
        default           => 'bg-slate-600 text-white',
    };

    $hasFilter = request()->hasAny(['start_date', 'end_date', 'status', 'barang_id']);

    $periodePresets = [
        [
            'label' => 'Bulan Ini',
            'start' => now()->startOfMonth()->toDateString(),
            'end'   => now()->endOfMonth()->toDateString(),
        ],
        [
            'label' => 'Bulan Lalu',
            'start' => now()->subMonthNoOverflow()->startOfMonth()->toDateString(),
            'end'   => now()->subMonthNoOverflow()->endOfMonth()->toDateString(),
        ],
        [
            'label' => 'Triwulan Ini',
            'start' => now()->firstOfQuarter()->toDateString(),
            'end'   => now()->lastOfQuarter()->toDateString(),
        ],
        [
            'label' => 'Tahun Ini',
            'start' => now()->startOfYear()->toDateString(),
            'end'   => now()->endOfYear()->toDateString(),
        ],
    ];
@endphp
@extends($roleLayout, ['title' => 'Rekap Peminjaman Fasilitas'])

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ $dashboardRoute }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.laporan.index') }}" class="hover:text-[#0d5c9f] transition-colors">Laporan Rekapitulasi</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Peminjaman Fasilitas</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Rekapitulasi Peminjaman Fasilitas & Inventaris</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Laporan pemanfaatan aula, tenda, kursi, dan perangkat inventaris kelurahan oleh masyarakat.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('admin.laporan.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold transition-colors">
                Kembali
            </a>
            <a href="{{ route('admin.laporan.peminjaman.ekspor', request()->query()) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-900 text-xs font-bold transition-colors">
                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Ekspor CSV</span>
            </a>
            <a href="{{ route('admin.laporan.peminjaman.cetak', request()->query()) }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs font-bold shadow-2xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak Laporan</span>
            </a>
        </div>
    </div>

    {{-- Kartu Utama Filter & Tabel --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">

        {{-- Pintas Periode Cepat --}}
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-[11px] font-semibold text-slate-500 mr-1">Periode Cepat:</span>
                @foreach($periodePresets as $preset)
                    @php
                        $isPresetActive = request('start_date') === $preset['start'] && request('end_date') === $preset['end'];
                        $presetUrl = route('admin.laporan.peminjaman', array_merge(request()->except('page'), [
                            'start_date' => $preset['start'],
                            'end_date'   => $preset['end'],
                        ]));
                    @endphp
                    <a href="{{ $presetUrl }}"
                       class="px-2.5 py-1 rounded-md text-[11px] font-semibold border transition-colors {{ $isPresetActive ? 'bg-[#0d5c9f] text-white border-[#0d5c9f]' : 'bg-white text-slate-600 border-slate-200 hover:border-[#0d5c9f] hover:text-[#0d5c9f]' }}">
                        {{ $preset['label'] }}
                    </a>
                @endforeach
                @if(request()->filled('start_date') || request()->filled('end_date'))
                    <a href="{{ route('admin.laporan.peminjaman', request()->except(['start_date', 'end_date', 'page'])) }}"
                       class="px-2.5 py-1 rounded-md text-[11px] font-semibold text-slate-500 hover:text-rose-600 transition-colors">
                        Semua Periode
                    </a>
                @endif
            </div>
            <span class="text-[11px] font-semibold text-slate-500">
                Total hasil: <strong class="text-slate-900">{{ $peminjaman->total() }}</strong> data
            </span>
        </div>

        {{-- Bar Filter --}}
        <form method="GET" action="{{ route('admin.laporan.peminjaman') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Mulai Pinjam</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                       class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0d5c9f] focus:ring-2 focus:ring-[#0d5c9f]/15">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}"
                       class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0d5c9f] focus:ring-2 focus:ring-[#0d5c9f]/15">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Fasilitas / Barang</label>
                <select name="barang_id"
                        class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0d5c9f] focus:ring-2 focus:ring-[#0d5c9f]/15">
                    <option value="">Semua Fasilitas</option>
                    @foreach($barangList as $b)
                        <option value="{{ $b->id }}" {{ request('barang_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Status</label>
                <select name="status"
                        class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0d5c9f] focus:ring-2 focus:ring-[#0d5c9f]/15">
                    <option value="">Semua Status</option>
                    @foreach([
                        'Diajukan' => 'Menunggu Persetujuan',
                        'Disetujui' => 'Disetujui',
                        'Sedang Dipinjam' => 'Sedang Digunakan',
                        'Dikembalikan' => 'Selesai',
                        'Ditolak' => 'Ditolak',
                        'Dibatalkan' => 'Dibatalkan',
                    ] as $stVal => $stLabel)
                        <option value="{{ $stVal }}" {{ request('status') === $stVal ? 'selected' : '' }}>{{ $stLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 h-9 px-4 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs font-bold transition-colors cursor-pointer">
                    Terapkan
                </button>
                @if($hasFilter)
                    <a href="{{ route('admin.laporan.peminjaman') }}"
                       class="inline-flex items-center justify-center h-9 px-3 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-600 text-xs font-semibold transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Tabel Berbingkai --}}
        <div class="overflow-x-auto rounded-xl border border-slate-200/90">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                        <th class="py-3 px-4 font-bold text-center w-12">#</th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">
                            <a href="{{ $sortUrl('nomor_peminjaman') }}" class="inline-flex items-center gap-1 hover:text-[#0d5c9f]">
                                <span>No. Peminjaman</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'nomor_peminjaman' && $dir === 'asc' ? 'text-slate-900' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'nomor_peminjaman' && $dir === 'desc' ? 'text-slate-900' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold">Peminjam</th>
                        <th class="py-3 px-4 font-bold">Fasilitas / Aset</th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">
                            <a href="{{ $sortUrl('jumlah_pinjam') }}" class="inline-flex items-center gap-1 hover:text-[#0d5c9f]">
                                <span>Jumlah</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'jumlah_pinjam' && $dir === 'asc' ? 'text-slate-900' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'jumlah_pinjam' && $dir === 'desc' ? 'text-slate-900' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">
                            <a href="{{ $sortUrl('tanggal_mulai') }}" class="inline-flex items-center gap-1 hover:text-[#0d5c9f]">
                                <span>Periode Pakai</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'tanggal_mulai' && $dir === 'asc' ? 'text-slate-900' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'tanggal_mulai' && $dir === 'desc' ? 'text-slate-900' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">
                            <a href="{{ $sortUrl('status') }}" class="inline-flex items-center gap-1 hover:text-[#0d5c9f]">
                                <span>Status</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'status' && $dir === 'asc' ? 'text-slate-900' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'status' && $dir === 'desc' ? 'text-slate-900' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    @forelse($peminjaman as $idx => $pm)
                        @php
                            $tglSelesai = $pm->tanggal_selesai_rencana ?? $pm->tanggal_mulai;
                        @endphp
                        <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">
                                {{ ($peminjaman->firstItem() ?? 1) + $idx }}
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                {{ $pm->nomor_peminjaman }}
                            </td>
                            <td class="py-3.5 px-4 min-w-[150px]">
                                <p class="font-semibold text-slate-900">{{ $pm->peminjam->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $pm->peminjam->no_hp ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4 min-w-[160px]">
                                <p class="font-semibold text-slate-800">{{ $pm->barang->nama_barang ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $pm->barang->kode_barang ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">
                                {{ $pm->jumlah_pinjam }} {{ $pm->barang->satuan ?? 'unit' }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($pm->tanggal_mulai)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($tglSelesai)->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $badgeClass($pm->status) }}">
                                    {{ $pm->label_status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center text-xs text-slate-500 bg-white">
                                Tidak ditemukan data peminjaman inventaris pada filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-1">
            <x-pagination :paginator="$peminjaman" label="peminjaman aset" />
        </div>
    </section>

</div>
@endsection
