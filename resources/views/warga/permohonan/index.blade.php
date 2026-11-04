@extends('layouts.warga', ['title' => 'Riwayat Permohonan Surat'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Header & Aksi Tambah --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#144272] transition">Dashboard</a>
                <span>/</span>
                <span class="text-[#0a2647] font-semibold">Riwayat Permohonan</span>
            </nav>
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#0a2647]">Riwayat & Status Permohonan Surat</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Pantau perkembangan verifikasi berkas dan penerbitan surat keterangan resmi Anda.
            </p>
        </div>
        <a href="{{ route('warga.permohonan.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-xs transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>+ Ajukan Surat Baru</span>
        </a>
    </div>

    @include('components.alert')

    {{-- Filter Status Tabs & Pencarian --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-4">
        
        {{-- Tabs Status --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-semibold scrollbar-none">
            <a href="{{ route('warga.permohonan.index', ['status' => 'semua', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'semua' ? 'bg-[#0a2647] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua ({{ $counts['semua'] }})
            </a>
            <a href="{{ route('warga.permohonan.index', ['status' => 'Diajukan', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'Diajukan' ? 'bg-blue-800 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Menunggu Verifikasi ({{ $counts['Diajukan'] }})
            </a>
            <a href="{{ route('warga.permohonan.index', ['status' => 'Diproses', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'Diproses' ? 'bg-purple-800 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Sedang Diproses ({{ $counts['Diproses'] }})
            </a>
            <a href="{{ route('warga.permohonan.index', ['status' => 'Selesai', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'Selesai' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Selesai / Terbit ({{ $counts['Selesai'] }})
            </a>
            @if($counts['Perbaikan'] > 0)
                <a href="{{ route('warga.permohonan.index', ['status' => 'Perlu Perbaikan', 'q' => $search]) }}"
                   class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'Perlu Perbaikan' ? 'bg-amber-600 text-white shadow-xs' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                    Perlu Perbaikan ({{ $counts['Perbaikan'] }})
                </a>
            @endif
            @if($counts['Ditolak'] > 0)
                <a href="{{ route('warga.permohonan.index', ['status' => 'Ditolak', 'q' => $search]) }}"
                   class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'Ditolak' ? 'bg-rose-700 text-white shadow-xs' : 'bg-rose-50 text-rose-800 hover:bg-rose-100' }}">
                    Ditolak ({{ $counts['Ditolak'] }})
                </a>
            @endif
        </div>

        {{-- Form Pencarian --}}
        <form method="GET" action="{{ route('warga.permohonan.index') }}" class="flex items-center gap-3 pt-2 border-t border-slate-100">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Cari berdasarkan nomor tiket (PJ-SRV-...) atau nama surat..."
                       class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-[#144272] focus:outline-hidden transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <button type="submit" class="px-4 py-2 bg-[#144272] hover:bg-[#0a2647] text-white font-bold text-xs rounded-xl shadow-xs transition">
                Cari
            </button>
            @if(!empty($search))
                <a href="{{ route('warga.permohonan.index', ['status' => $statusFilter]) }}" class="text-xs text-rose-600 font-semibold hover:underline">
                    Reset
                </a>
            @endif
        </form>

    </div>

    {{-- Tabel Riwayat Permohonan --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        @if($permohonanList->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 text-slate-500 border-b border-slate-100">
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">No. Tiket</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Jenis Layanan & Keperluan</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Tgl Pengajuan</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Pengantar RT/RW</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px]">Status Kelurahan</th>
                            <th class="py-3.5 px-6 font-bold uppercase tracking-wider text-[10px] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($permohonanList as $item)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-4 px-6 font-mono font-bold text-[#144272] whitespace-nowrap">
                                    {{ $item->nomor_tiket }}
                                </td>
                                <td class="py-4 px-6 max-w-xs">
                                    <p class="font-extrabold text-slate-900">{{ $item->jenisLayanan->nama_layanan ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">{{ $item->catatan_pemohon }}</p>
                                    <div class="flex items-center gap-2 mt-1 text-[10px] text-slate-400">
                                        <span>{{ $item->dokumen->count() }} berkas terlampir</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-slate-500 whitespace-nowrap">
                                    <p class="font-medium text-slate-700">{{ $item->created_at->translatedFormat('d M Y') }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $item->created_at->format('H:i') }} WIB</p>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $item->rekomendasi_rt_rw_badge }}">
                                        {{ $item->label_pengantar_wilayah }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $item->status_badge }}">
                                        {{ $item->status }}
                                    </span>
                                    @if($item->status === 'Perlu Perbaikan')
                                        <p class="text-[10px] text-amber-700 font-semibold mt-1">Cek catatan petugas &rarr;</p>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap space-x-1.5">
                                    @if($item->status === 'Selesai')
                                        <a href="{{ route('surat.cetak-resmi', $item->nomor_tiket) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] transition" title="Cetak / Unduh Surat Resmi Ber-QR">
                                            <span>🖨️ Cetak Surat</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('warga.permohonan.show', $item->nomor_tiket) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-[11px] transition">
                                        <span>Lacak & Detail</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-4 border-t border-slate-100">
                {{ $permohonanList->links() }}
            </div>
        @else
            <div class="text-center py-16 px-4 space-y-3">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Tidak Ada Permohonan yang Ditemukan</h4>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    @if(!empty($search) || $statusFilter !== 'semua')
                        Tidak ada permohonan yang sesuai dengan filter atau kata kunci pencarian Anda.
                    @else
                        Anda belum pernah mengajukan surat keterangan. Klik tombol di bawah untuk membuat pengajuan pertama.
                    @endif
                </p>
                <div class="pt-2">
                    <a href="{{ route('warga.permohonan.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Ajukan Surat Sekarang
                    </a>
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
