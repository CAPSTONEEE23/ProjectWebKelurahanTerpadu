@extends('layouts.warga', ['title' => 'Riwayat Pengaduan'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Page Header Standar --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Riwayat Pengaduan'],
        ]"
        title="Riwayat Pengaduan Masyarakat"
        description="Pantau status penanganan dan tindak lanjut laporan pengaduan yang telah Anda sampaikan kepada kelurahan."
    >
        <x-slot:actions>
            <a href="{{ route('warga.pengaduan.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Buat Pengaduan</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('components.alert')

    {{-- Tabel Riwayat Pengaduan Terpadu dengan Filter & Pencarian --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">

        {{-- Tab Status & Pencarian --}}
        <div class="p-4 sm:p-5 border-b border-slate-200 space-y-4">
            <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-semibold">
                <a href="{{ route('warga.pengaduan.index', ['status' => 'semua', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $statusFilter === 'semua' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua ({{ $counts['semua'] }})
                </a>
                <a href="{{ route('warga.pengaduan.index', ['status' => 'Diajukan', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $statusFilter === 'Diajukan' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Menunggu Verifikasi ({{ $counts['Diajukan'] }})
                </a>
                <a href="{{ route('warga.pengaduan.index', ['status' => 'Diproses', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ in_array($statusFilter, ['Diproses', 'aktif']) ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Sedang Diproses ({{ $statusFilter === 'aktif' ? $counts['aktif'] : $counts['Diproses'] }})
                </a>
                <a href="{{ route('warga.pengaduan.index', ['status' => 'Selesai', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $statusFilter === 'Selesai' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Selesai ({{ $counts['Selesai'] }})
                </a>
                @if($counts['Ditolak'] > 0 || $statusFilter === 'Ditolak')
                    <a href="{{ route('warga.pengaduan.index', ['status' => 'Ditolak', 'q' => $search]) }}"
                       class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $statusFilter === 'Ditolak' ? 'bg-[#0a2647] text-white' : 'bg-rose-50 text-rose-800 border border-rose-200 hover:bg-rose-100' }}">
                        Ditolak ({{ $counts['Ditolak'] }})
                    </a>
                @endif
            </div>

            {{-- Form Pencarian --}}
            <form method="GET" action="{{ route('warga.pengaduan.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 pt-3 border-t border-slate-100">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <div class="relative flex-1">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari berdasarkan nomor pengaduan, judul, kategori, atau lokasi kejadian..."
                           class="w-full pl-9 pr-4 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs rounded-lg transition-colors cursor-pointer">
                        Cari
                    </button>
                    @if(!empty($search) || $statusFilter !== 'semua')
                        <a href="{{ route('warga.pengaduan.index') }}"
                           class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-xs transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if($pengaduanList->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 text-slate-500 border-b border-slate-200">
                            <th class="py-3.5 px-5 font-semibold">Nomor Pengaduan</th>
                            <th class="py-3.5 px-5 font-semibold">Judul & Kategori</th>
                            <th class="py-3.5 px-5 font-semibold">Tanggal Pelaporan</th>
                            <th class="py-3.5 px-5 font-semibold">Lokasi Kejadian</th>
                            <th class="py-3.5 px-5 font-semibold">Status</th>
                            <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pengaduanList as $aduan)
                            @php $tlCount = $aduan->tindakLanjut->count(); @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="font-semibold text-slate-900 block">{{ $aduan->nomor_pengaduan }}</span>
                                    @if($aduan->is_anonim)
                                        <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-medium">
                                            Anonim
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 min-w-[220px] max-w-xs">
                                    <p class="font-bold text-slate-800 line-clamp-1" title="{{ $aduan->judul_pengaduan }}">
                                        {{ $aduan->judul_pengaduan }}
                                    </p>
                                    <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-semibold">
                                        {{ $aduan->kategori }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-slate-600 whitespace-nowrap">
                                    <p class="font-medium text-slate-700">{{ $aduan->created_at->translatedFormat('d M Y') }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $aduan->created_at->format('H:i') }} WIB</p>
                                </td>
                                <td class="py-4 px-5 min-w-[180px] max-w-xs text-slate-600">
                                    <p class="line-clamp-2 leading-relaxed" title="{{ $aduan->lokasi_kejadian }}">
                                        {{ $aduan->lokasi_kejadian }}
                                    </p>
                                </td>
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $aduan->status_badge }}">
                                        {{ $aduan->status }}
                                    </span>
                                    @if($tlCount > 0)
                                        <p class="text-[11px] text-slate-500 mt-1">{{ $tlCount }} catatan tindak lanjut</p>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <a href="{{ route('warga.pengaduan.show', $aduan->nomor_pengaduan) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-slate-200 bg-slate-50/40">
                <x-pagination :paginator="$pengaduanList" label="pengaduan" />
            </div>
        @else
            <div class="text-center py-14 px-4 space-y-2.5">
                <div class="w-12 h-12 mx-auto rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Belum ada data pengaduan</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    @if(!empty($search) || $statusFilter !== 'semua')
                        Tidak ditemukan laporan pengaduan yang sesuai dengan filter atau kata kunci pencarian Anda.
                    @else
                        Anda belum pernah menyampaikan laporan pengaduan masyarakat kepada kelurahan.
                    @endif
                </p>
                @if(empty($search) && $statusFilter === 'semua')
                    <div class="pt-1">
                        <a href="{{ route('warga.pengaduan.create') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Buat Pengaduan Pertama</span>
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>

</div>
@endsection
