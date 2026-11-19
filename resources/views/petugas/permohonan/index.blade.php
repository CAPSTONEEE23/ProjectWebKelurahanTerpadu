@extends('layouts.petugas', ['title' => 'Verifikasi Permohonan Surat'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Breadcrumb & Title Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700 transition">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Verifikasi Permohonan</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                Meja Verifikasi Berkas Pelayanan Surat
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pemeriksaan kelengkapan dokumen persyaratan dan pembaharuan status pengajuan surat warga Poris Jaya.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-teal-50 text-teal-800 text-xs font-bold border border-teal-200 shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-teal-600 animate-pulse"></span>
                Total {{ $permohonanList->total() }} Permohonan Ditemukan
            </span>
        </div>
    </div>

    @include('components.alert')

    {{-- Tab Status Antrean --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-2 shadow-xs overflow-x-auto scrollbar-none">
        <div class="flex items-center gap-1 min-w-max">
            @php
                $tabs = [
                    'aktif' => ['label' => 'Antrean Aktif', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    'Diajukan' => ['label' => 'Menunggu Periksa', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    'Perlu Perbaikan' => ['label' => 'Perlu Revisi', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                    'Diverifikasi' => ['label' => 'Lolos Berkas', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    'Diproses' => ['label' => 'Sedang Diproses', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                    'Selesai' => ['label' => 'Selesai Terbit', 'icon' => 'M5 13l4 4L19 7'],
                    'Ditolak' => ['label' => 'Ditolak', 'icon' => 'M6 18L18 6M6 6l12 12'],
                    'semua' => ['label' => 'Semua Arsip', 'icon' => 'M4 6h16M4 10h16M4 14h16M4 18h16'],
                ];
            @endphp

            @foreach ($tabs as $key => $tab)
                @php
                    $isActive = $status === $key;
                    $countVal = match($key) {
                        'aktif' => ($counts['Diajukan'] ?? 0) + ($counts['Perlu Perbaikan'] ?? 0) + ($counts['Diverifikasi'] ?? 0) + ($counts['Diproses'] ?? 0),
                        'semua' => array_sum($counts->toArray()),
                        default => $counts[$key] ?? 0,
                    };
                @endphp
                <a href="{{ route('petugas.permohonan.index', array_merge(request()->query(), ['status' => $key, 'page' => 1])) }}"
                   class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ $isActive ? 'bg-[#0a2647] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <svg class="w-3.5 h-3.5 {{ $isActive ? 'text-teal-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tab['icon'] }}"/>
                    </svg>
                    <span>{{ $tab['label'] }}</span>
                    @if($countVal > 0)
                        <span class="px-1.5 py-0.2 rounded-md text-[10px] font-extrabold {{ $isActive ? 'bg-teal-500/20 text-teal-300 border border-teal-500/30' : 'bg-slate-200 text-slate-700' }}">
                            {{ $countVal }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    {{-- Filter Bar & Search --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('petugas.permohonan.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <input type="hidden" name="status" value="{{ $status }}">

            {{-- Input Pencarian --}}
            <div class="md:col-span-6 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nomor tiket (contoh: PJ-SRV-...), nama pemohon, atau NIK..."
                       class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-700/30 focus:border-teal-700">
            </div>

            {{-- Filter Jenis Layanan --}}
            <div class="md:col-span-4">
                <select name="layanan"
                        class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-700/30 focus:border-teal-700">
                    <option value="">-- Semua Jenis Surat Layanan --</option>
                    @foreach($layananList as $lay)
                        <option value="{{ $lay->id }}" {{ (string)$layananId === (string)$lay->id ? 'selected' : '' }}>
                            {{ $lay->nama_layanan }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol Aksi --}}
            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs shadow-xs transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Filter</span>
                </button>

                @if(!empty($search) || !empty($layananId))
                    <a href="{{ route('petugas.permohonan.index', ['status' => $status]) }}"
                       class="p-2.5 rounded-xl border border-slate-200 text-slate-500 hover:text-rose-600 hover:bg-slate-50 transition"
                       title="Reset Filter">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Antrean Permohonan Masuk --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                <h3 class="text-sm font-extrabold text-[#0a2647]">Daftar Berkas Permohonan Masuk</h3>
            </div>
            <span class="text-xs text-slate-400">
                Menampilkan {{ $permohonanList->firstItem() ?? 0 }} - {{ $permohonanList->lastItem() ?? 0 }} dari {{ $permohonanList->total() }} berkas
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                        <th class="py-3.5 px-4 font-bold">Tiket & Tanggal</th>
                        <th class="py-3.5 px-4 font-bold">Pemohon</th>
                        <th class="py-3.5 px-4 font-bold">Jenis Surat</th>
                        <th class="py-3.5 px-4 font-bold">Status Dokumen</th>
                        <th class="py-3.5 px-4 font-bold">Status Permohonan</th>
                        <th class="py-3.5 px-4 font-bold text-center">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($permohonanList as $item)
                        @php
                            $dokumenTotal = $item->dokumen->count();
                            $dokumenValid = $item->dokumen->where('status_validasi', 'Valid')->count();
                            $dokumenInvalid = $item->dokumen->where('status_validasi', 'Tidak Valid')->count();
                            $dokumenPending = $item->dokumen->whereNotIn('status_validasi', ['Valid', 'Tidak Valid'])->count();
                        @endphp
                        <tr class="hover:bg-teal-50/20 transition-colors">
                            {{-- Tiket & Tanggal --}}
                            <td class="py-4 px-4 align-top">
                                <a href="{{ route('petugas.permohonan.show', $item->nomor_tiket) }}" class="font-mono font-extrabold text-[#0a2647] hover:text-teal-700 transition block">
                                    {{ $item->nomor_tiket }}
                                </a>
                                <span class="text-[11px] text-slate-400 block mt-0.5">
                                    {{ $item->created_at->isoFormat('D MMM Y, HH:mm') }} WIB
                                </span>
                                @if($item->created_at->diffInDays(now()) >= 2 && in_array($item->status, ['Diajukan', 'Perlu Perbaikan']))
                                    <span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        Perlu Atensi ({{ $item->created_at->diffForHumans() }})
                                    </span>
                                @endif
                            </td>

                            {{-- Pemohon --}}
                            <td class="py-4 px-4 align-top">
                                <div class="font-bold text-slate-800">{{ $item->pemohon->name ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">NIK: {{ $item->pemohon->nik ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    RT {{ $item->pemohon->rt ?? '001' }}/RW {{ $item->pemohon->rw ?? '001' }} &bull; {{ $item->pemohon->no_hp ?? '-' }}
                                </div>
                            </td>

                            {{-- Jenis Surat --}}
                            <td class="py-4 px-4 align-top">
                                <span class="font-semibold text-slate-800 block">
                                    {{ $item->jenisLayanan->nama_layanan ?? '-' }}
                                </span>
                                <span class="text-[11px] text-slate-400 line-clamp-1 mt-0.5" title="{{ $item->catatan_pemohon }}">
                                    Keperluan: {{ $item->catatan_pemohon ?: 'Tidak dicantumkan' }}
                                </span>
                            </td>

                            {{-- Status Dokumen --}}
                            <td class="py-4 px-4 align-top">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $dokumenTotal }} Berkas
                                    </span>
                                    @if($dokumenValid > 0)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800" title="{{ $dokumenValid }} berkas valid">
                                            ✓ {{ $dokumenValid }} Valid
                                        </span>
                                    @endif
                                    @if($dokumenInvalid > 0)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-rose-100 text-rose-800" title="{{ $dokumenInvalid }} berkas tidak valid">
                                            ✕ {{ $dokumenInvalid }} Revisi
                                        </span>
                                    @endif
                                    @if($dokumenPending > 0)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-100 text-amber-800" title="{{ $dokumenPending }} belum diverifikasi">
                                            ⏳ {{ $dokumenPending }} Antre
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Status Permohonan --}}
                            <td class="py-4 px-4 align-top">
                                <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-extrabold border {{ $item->status_badge }}">
                                    {{ $item->status }}
                                </span>
                                @if($item->petugas)
                                    <span class="block text-[10px] text-slate-400 mt-1">
                                        Petugas: {{ Str::words($item->petugas->name, 2, '') }}
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="py-4 px-4 align-middle text-center">
                                <a href="{{ route('petugas.permohonan.show', $item->nomor_tiket) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-xs transition">
                                    <svg class="w-3.5 h-3.5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Periksa</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <div class="max-w-sm mx-auto space-y-3">
                                    <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-700">Tidak Ada Permohonan Ditemukan</h4>
                                    <p class="text-xs text-slate-400">
                                        Tidak ada berkas permohonan yang sesuai dengan filter atau kata kunci pencarian yang dipilih.
                                    </p>
                                    @if($status !== 'aktif' || !empty($search) || !empty($layananId))
                                        <a href="{{ route('petugas.permohonan.index') }}" class="inline-block text-xs font-bold text-teal-700 hover:underline">
                                            Kembali ke Antrean Aktif
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($permohonanList->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $permohonanList->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
