@extends('layouts.petugas', ['title' => 'Penanganan Pengaduan Masyarakat'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700 transition">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Pengaduan Masyarakat</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                Meja Penanganan Pengaduan Warga
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Tinjau, verifikasi, dan tindak lanjuti laporan pengaduan masyarakat Kelurahan Poris Jaya.
            </p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-teal-50 text-teal-800 text-xs font-bold border border-teal-200 shadow-2xs">
            <span class="w-2 h-2 rounded-full bg-teal-600 animate-pulse"></span>
            Total {{ $pengaduanList->total() }} Laporan Ditemukan
        </span>
    </div>

    @include('components.alert')

    {{-- Tab Status --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-2 shadow-xs overflow-x-auto scrollbar-none">
        <div class="flex items-center gap-1 min-w-max">
            @php
                $tabs = [
                    'aktif' => ['label' => 'Perlu Ditangani', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    'Diajukan' => ['label' => 'Baru Masuk', 'icon' => 'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4'],
                    'Diverifikasi' => ['label' => 'Terverifikasi', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    'Ditindaklanjuti' => ['label' => 'Ditindaklanjuti', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                    'Selesai' => ['label' => 'Selesai', 'icon' => 'M5 13l4 4L19 7'],
                    'Ditolak' => ['label' => 'Ditolak', 'icon' => 'M6 18L18 6M6 6l12 12'],
                    'semua' => ['label' => 'Semua Arsip', 'icon' => 'M4 6h16M4 10h16M4 14h16M4 18h16'],
                ];
            @endphp
            @foreach ($tabs as $key => $tab)
                @php
                    $isActive = $status === $key;
                    $countVal = match($key) {
                        'aktif' => ($counts['Diajukan'] ?? 0) + ($counts['Diverifikasi'] ?? 0) + ($counts['Ditindaklanjuti'] ?? 0) + ($counts['Diteruskan ke Instansi Terkait'] ?? 0),
                        'semua' => array_sum($counts->toArray()),
                        default => $counts[$key] ?? 0,
                    };
                @endphp
                <a href="{{ route('petugas.pengaduan.index', array_merge(request()->query(), ['status' => $key, 'page' => 1])) }}"
                   class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ $isActive ? 'bg-[#0a2647] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <svg class="w-3.5 h-3.5 {{ $isActive ? 'text-teal-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tab['icon'] }}"/>
                    </svg>
                    <span>{{ $tab['label'] }}</span>
                    @if($countVal > 0)
                        <span class="px-1.5 rounded-md text-[10px] font-extrabold {{ $isActive ? 'bg-teal-500/20 text-teal-300 border border-teal-500/30' : 'bg-slate-200 text-slate-700' }}">
                            {{ $countVal }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    {{-- Filter & Search --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('petugas.pengaduan.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="md:col-span-6 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Cari nomor aduan, judul, nama pelapor, lokasi..."
                       class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-700/30 focus:border-teal-700">
            </div>
            <div class="md:col-span-4">
                <select name="kategori" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-700/30 focus:border-teal-700">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs shadow-xs transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Filter
                </button>
                @if(!empty($search) || !empty($kategori))
                    <a href="{{ route('petugas.pengaduan.index', ['status' => $status]) }}"
                       class="p-2.5 rounded-xl border border-slate-200 text-slate-500 hover:text-rose-600 hover:bg-slate-50 transition" title="Reset">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Pengaduan --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                <h3 class="text-sm font-extrabold text-[#0a2647]">Daftar Laporan Pengaduan Masuk</h3>
            </div>
            <span class="text-xs text-slate-400">
                Menampilkan {{ $pengaduanList->firstItem() ?? 0 }} - {{ $pengaduanList->lastItem() ?? 0 }} dari {{ $pengaduanList->total() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                        <th class="py-3.5 px-4 font-bold">No. Aduan & Tanggal</th>
                        <th class="py-3.5 px-4 font-bold">Pelapor</th>
                        <th class="py-3.5 px-4 font-bold">Judul & Kategori</th>
                        <th class="py-3.5 px-4 font-bold">Lokasi</th>
                        <th class="py-3.5 px-4 font-bold">Status</th>
                        <th class="py-3.5 px-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pengaduanList as $aduan)
                        <tr class="hover:bg-teal-50/20 transition-colors">
                            <td class="py-4 px-4 align-top">
                                <a href="{{ route('petugas.pengaduan.show', $aduan->nomor_pengaduan) }}" class="font-mono font-extrabold text-[#0a2647] hover:text-teal-700 transition block">
                                    {{ $aduan->nomor_pengaduan }}
                                </a>
                                <span class="text-[11px] text-slate-400 block mt-0.5">{{ $aduan->created_at->isoFormat('D MMM Y, HH:mm') }}</span>
                                @if($aduan->foto_lampiran)
                                    <span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-blue-100 text-blue-800 border border-blue-200">📷 Ada Foto</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 align-top">
                                @if($aduan->is_anonim)
                                    <span class="text-slate-500 italic">Anonim</span>
                                @else
                                    <div class="font-bold text-slate-800">{{ $aduan->pelapor->name ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">NIK: {{ $aduan->pelapor->nik ?? '-' }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-4 align-top">
                                <span class="font-semibold text-slate-800 block line-clamp-1">{{ $aduan->judul_pengaduan }}</span>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                    {{ $aduan->kategori }}
                                </span>
                            </td>
                            <td class="py-4 px-4 align-top text-slate-600">
                                <span class="line-clamp-2">{{ Str::limit($aduan->lokasi_kejadian, 40) }}</span>
                            </td>
                            <td class="py-4 px-4 align-top">
                                <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-extrabold border {{ $aduan->status_badge }}">
                                    {{ $aduan->status }}
                                </span>
                                @if($aduan->tindakLanjut->count() > 0)
                                    <span class="block text-[10px] text-slate-400 mt-1">{{ $aduan->tindakLanjut->count() }} tindak lanjut</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 align-middle text-center">
                                <a href="{{ route('petugas.pengaduan.show', $aduan->nomor_pengaduan) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-xs transition">
                                    <svg class="w-3.5 h-3.5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Tangani
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <div class="max-w-sm mx-auto space-y-3">
                                    <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-700">Tidak Ada Pengaduan</h4>
                                    <p class="text-xs text-slate-400">Tidak ada laporan pengaduan yang sesuai dengan filter pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengaduanList->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $pengaduanList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
