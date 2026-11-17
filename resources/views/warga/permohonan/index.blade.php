@extends('layouts.warga', ['title' => 'Riwayat Permohonan'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Page Header Standar --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Riwayat Permohonan'],
        ]"
        title="Riwayat Permohonan Surat"
        description="Pantau tahapan verifikasi dokumen dan status penerbitan surat keterangan yang telah Anda ajukan."
    >
        <x-slot:actions>
            <a href="{{ route('warga.permohonan.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Ajukan Surat Baru</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('components.alert')

    {{-- Tabel Riwayat Permohonan Terpadu dengan Filter & Pencarian --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        
        {{-- Bagian Atas: Tab Status & Pencarian --}}
        <div class="p-4 sm:p-5 border-b border-slate-200 space-y-4">
            {{-- Tab Status --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-semibold">
                <a href="{{ route('warga.permohonan.index', ['status' => 'semua', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $statusFilter === 'semua' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua ({{ $counts['semua'] }})
                </a>
                <a href="{{ route('warga.permohonan.index', ['status' => 'Diajukan', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $statusFilter === 'Diajukan' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Menunggu Verifikasi ({{ $counts['Diajukan'] }})
                </a>
                <a href="{{ route('warga.permohonan.index', ['status' => 'Diproses', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $statusFilter === 'Diproses' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Sedang Diproses ({{ $counts['Diproses'] }})
                </a>
                <a href="{{ route('warga.permohonan.index', ['status' => 'Selesai', 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $statusFilter === 'Selesai' ? 'bg-[#0a2647] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Selesai/Terbit ({{ $counts['Selesai'] }})
                </a>
                @if($counts['Perbaikan'] > 0 || $statusFilter === 'Perlu Perbaikan')
                    <a href="{{ route('warga.permohonan.index', ['status' => 'Perlu Perbaikan', 'q' => $search]) }}"
                       class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $statusFilter === 'Perlu Perbaikan' ? 'bg-[#0a2647] text-white' : 'bg-orange-50 text-orange-800 border border-orange-200 hover:bg-orange-100' }}">
                        Perlu Revisi ({{ $counts['Perbaikan'] }})
                    </a>
                @endif
                @if($counts['Ditolak'] > 0 || $statusFilter === 'Ditolak')
                    <a href="{{ route('warga.permohonan.index', ['status' => 'Ditolak', 'q' => $search]) }}"
                       class="px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap {{ $statusFilter === 'Ditolak' ? 'bg-[#0a2647] text-white' : 'bg-rose-50 text-rose-800 border border-rose-200 hover:bg-rose-100' }}">
                        Ditolak ({{ $counts['Ditolak'] }})
                    </a>
                @endif
            </div>

            {{-- Form Pencarian --}}
            <form method="GET" action="{{ route('warga.permohonan.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 pt-3 border-t border-slate-100">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <div class="relative flex-1">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari berdasarkan nomor tiket atau nama layanan surat..."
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
                        <a href="{{ route('warga.permohonan.index') }}"
                           class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-xs transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if($permohonanList->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 text-slate-500 border-b border-slate-200">
                            <th class="py-3.5 px-5 font-semibold">Nomor Tiket</th>
                            <th class="py-3.5 px-5 font-semibold">Jenis Surat & Keperluan</th>
                            <th class="py-3.5 px-5 font-semibold">Tanggal Pengajuan</th>
                            <th class="py-3.5 px-5 font-semibold">Status</th>
                            <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($permohonanList as $item)
                            @php $dokCount = $item->dokumen->count(); @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-4 px-5 font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $item->nomor_tiket }}
                                </td>
                                <td class="py-4 px-5 min-w-[220px] max-w-xs">
                                    <p class="font-bold text-slate-800">{{ $item->jenisLayanan->nama_layanan ?? '-' }}</p>
                                    @if($item->catatan_pemohon)
                                        <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $item->catatan_pemohon }}</p>
                                    @endif
                                    <p class="text-[11px] mt-1 {{ $dokCount > 0 ? 'text-slate-500' : 'text-slate-400' }}">
                                        {{ $dokCount > 0 ? $dokCount . ' dokumen diunggah' : 'Dokumen belum diunggah' }}
                                    </p>
                                </td>
                                <td class="py-4 px-5 text-slate-600 whitespace-nowrap">
                                    <p class="font-medium text-slate-700">{{ $item->created_at->translatedFormat('d M Y') }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $item->created_at->format('H:i') }} WIB</p>
                                </td>
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $item->status_badge }}">
                                        {{ $item->status }}
                                    </span>
                                    @if($item->status === 'Perlu Perbaikan')
                                        <p class="text-[11px] text-orange-700 font-medium mt-1">Lihat catatan revisi</p>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if($item->status === 'Selesai')
                                            <a href="{{ route('surat.cetak-resmi', $item->nomor_tiket) }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors"
                                               title="Unduh atau Cetak Surat Resmi">
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                                </svg>
                                                <span>Cetak Surat</span>
                                            </a>
                                        @endif
                                        <a href="{{ route('warga.permohonan.show', $item->nomor_tiket) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-slate-200 bg-slate-50/40">
                <x-pagination :paginator="$permohonanList" label="pengajuan" />
            </div>
        @else
            <div class="text-center py-14 px-4 space-y-2.5">
                <div class="w-12 h-12 mx-auto rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Belum ada data permohonan</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    @if(!empty($search) || $statusFilter !== 'semua')
                        Tidak ditemukan permohonan surat yang sesuai dengan filter atau kata kunci pencarian Anda.
                    @else
                        Anda belum memiliki riwayat pengajuan surat keterangan.
                    @endif
                </p>
            </div>
        @endif
    </div>

</div>
@endsection
