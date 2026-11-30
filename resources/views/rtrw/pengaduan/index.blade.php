@php
    $isRt = !empty($nomorRt);
    $currentSort = $sort ?? 'created_at';
    $currentDir = $dir ?? 'desc';

    $sortUrl = function (string $col) use ($currentSort, $currentDir, $statusFilter, $search): string {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('rtrw.pengaduan.index', array_filter([
            'status' => $statusFilter,
            'q'      => $search,
            'sort'   => $col,
            'dir'    => $nextDir,
        ], fn ($v) => $v !== null && $v !== ''));
    };

    $badgeStatusSolid = function (string $st): string {
        return match ($st) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Diverifikasi' => 'bg-blue-600 text-white',
            'Ditindaklanjuti' => 'bg-indigo-600 text-white',
            'Diteruskan ke Instansi Terkait' => 'bg-orange-600 text-white',
            'Selesai' => 'bg-emerald-600 text-white',
            'Ditolak' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };

    $hasActiveFilter = $statusFilter !== 'semua' || !empty($search);
@endphp
@extends('layouts.rtrw', ['title' => 'Pengaduan Lingkungan'])

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('rtrw.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Pengaduan Lingkungan</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Pengaduan Lingkungan</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pantau laporan masyarakat di wilayah {{ $isRt ? "RT {$nomorRt} / RW {$nomorRw}" : "RW {$nomorRw}" }} beserta perkembangan tindak lanjutnya dari kelurahan.
            </p>
        </div>

        <p class="text-xs font-medium text-slate-500 shrink-0">
            Menampilkan <strong class="text-[#0a2647]">{{ $pengaduanList->total() }}</strong> laporan
        </p>
    </div>

    {{-- Wadah Kartu Putih Ber-Padding --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Toolbar Filter & Pencarian --}}
        <form method="GET" action="{{ route('rtrw.pengaduan.index') }}"
              class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <input type="hidden" name="dir" value="{{ $currentDir }}">

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <select name="status" onchange="this.form.submit()" aria-label="Filter status pengaduan"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer">
                        <option value="semua" @selected($statusFilter === 'semua')>Semua Status</option>
                        <option value="Diajukan" @selected($statusFilter === 'Diajukan')>Diajukan</option>
                        <option value="Diverifikasi" @selected($statusFilter === 'Diverifikasi')>Diverifikasi</option>
                        <option value="Ditindaklanjuti" @selected($statusFilter === 'Ditindaklanjuti')>Ditindaklanjuti</option>
                        <option value="Diteruskan ke Instansi Terkait" @selected($statusFilter === 'Diteruskan ke Instansi Terkait')>Diteruskan ke Instansi</option>
                        <option value="Selesai" @selected($statusFilter === 'Selesai')>Selesai</option>
                        <option value="Ditolak" @selected($statusFilter === 'Ditolak')>Ditolak</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                @if($hasActiveFilter)
                    <a href="{{ route('rtrw.pengaduan.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto">
                <div class="relative flex-1 md:w-72">
                    <input type="text" name="q" value="{{ $search ?? '' }}"
                           placeholder="Cari nomor aduan, judul, lokasi..."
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
        @if($pengaduanList->count() > 0)
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-700 border-b border-slate-200">
                            <th class="py-3.5 px-4 font-bold text-center w-12">#</th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('nomor_pengaduan') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Nomor Aduan</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'nomor_pengaduan' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'nomor_pengaduan' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('judul_pengaduan') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Laporan &amp; Lokasi</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'judul_pengaduan' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'judul_pengaduan' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">Pelapor</th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('created_at') }}" class="inline-flex items-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Tanggal</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'created_at' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'created_at' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap w-[140px]">
                                <a href="{{ $sortUrl('status') }}" class="inline-flex items-center justify-center gap-1.5 hover:text-[#144272] transition-colors group">
                                    <span>Status</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'asc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'status' && $currentDir === 'desc' ? 'text-[#0a2647]' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap w-[96px]">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @foreach($pengaduanList as $aduan)
                            @php
                                $detailPayload = [
                                    'nomor'    => $aduan->nomor_pengaduan,
                                    'judul'    => $aduan->judul_pengaduan,
                                    'kategori' => $aduan->kategori,
                                    'status'   => $aduan->status,
                                    'tanggal'  => $aduan->created_at->translatedFormat('d F Y, H:i') . ' WIB',
                                    'lokasi'   => $aduan->lokasi_kejadian,
                                    'pelapor'  => $aduan->is_anonim ? 'Warga (Anonim)' : trim(preg_replace('/\s*\(.*?\)\s*/', '', $aduan->pelapor->name ?? '-')),
                                    'isi'      => $aduan->isi_laporan,
                                    'foto'     => $aduan->foto_lampiran ? route('berkas.pengaduan', $aduan->nomor_pengaduan) : null,
                                    'tindak'   => $aduan->tindakLanjut->map(fn ($tl) => [
                                        'tindakan'   => $tl->tindakan,
                                        'status'     => $tl->status_pengaduan,
                                        'keterangan' => $tl->keterangan,
                                        'petugas'    => $tl->petugas->name ?? 'Petugas Kelurahan',
                                        'tanggal'    => $tl->created_at->translatedFormat('d M Y, H:i') . ' WIB',
                                    ])->values()->all(),
                                ];
                            @endphp
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-400 whitespace-nowrap">
                                    {{ $pengaduanList->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3.5 px-4 font-mono font-bold text-[#0a2647] whitespace-nowrap">
                                    {{ $aduan->nomor_pengaduan }}
                                </td>

                                <td class="py-3.5 px-4 min-w-[220px]">
                                    <p class="font-semibold text-slate-900 line-clamp-1">{{ $aduan->judul_pengaduan }}</p>
                                    <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $aduan->kategori }} &middot; {{ $aduan->lokasi_kejadian }}</p>
                                </td>

                                <td class="py-3.5 px-4 min-w-[130px]">
                                    @if($aduan->is_anonim)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-700 text-white text-[10px] font-bold">Anonim</span>
                                    @else
                                        <p class="font-semibold text-slate-800">{{ trim(preg_replace('/\s*\(.*?\)\s*/', '', $aduan->pelapor->name ?? '-')) }}</p>
                                        <p class="text-[11px] text-slate-500 font-mono">RT {{ $aduan->pelapor->rt ?? '-' }}/RW {{ $aduan->pelapor->rw ?? '-' }}</p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $aduan->created_at->translatedFormat('d M Y') }}
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center min-w-[88px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($aduan->status) }}">
                                        {{ $aduan->status }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <button type="button"
                                            onclick='bukaModalPengaduan(@json($detailPayload))'
                                            class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$pengaduanList" label="laporan" />
        @else
            <div class="py-12 px-5 text-center rounded-xl border border-dashed border-slate-200 bg-slate-50/50 space-y-2">
                <p class="text-sm font-bold text-slate-700">Belum ada pengaduan lingkungan</p>
                <p class="text-xs text-slate-500">Tidak ada laporan pengaduan masyarakat pada filter saat ini.</p>
            </div>
        @endif
    </div>

</div>

{{-- ========== MODAL POP-UP DETAIL PENGADUAN ========== --}}
<div id="modal-detail-pengaduan"
     role="dialog"
     aria-modal="true"
     class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[1px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]" id="mp-nomor"></p>
                <h3 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5 truncate" id="mp-judul"></h3>
            </div>
            <button type="button" id="btn-close-mp" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-5 overflow-y-auto flex-1 space-y-4 text-xs">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <dt class="text-[11px] text-slate-500">Pelapor</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5" id="mp-pelapor"></dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Kategori &amp; Status</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5" id="mp-meta"></dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-[11px] text-slate-500">Lokasi Kejadian</dt>
                    <dd class="text-slate-800 mt-0.5" id="mp-lokasi"></dd>
                </div>
            </dl>

            <div class="space-y-1">
                <p class="text-[11px] text-slate-500">Uraian Laporan</p>
                <p class="p-3 rounded-lg bg-white border border-slate-300 text-slate-800 leading-relaxed whitespace-pre-line" id="mp-isi"></p>
            </div>

            <div id="mp-foto-wrap" class="hidden space-y-1.5">
                <p class="text-[11px] text-slate-500">Foto Lampiran</p>
                <a id="mp-foto-link" href="#" target="_blank" class="block rounded-xl border border-slate-200 overflow-hidden bg-slate-50">
                    <img id="mp-foto-img" src="" alt="Lampiran Pengaduan" class="w-full max-h-56 object-contain bg-white">
                </a>
            </div>

            <div class="pt-3 border-t border-slate-100 space-y-2.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Riwayat Tindak Lanjut Kelurahan</p>
                <div id="mp-tindak-list" class="space-y-2.5"></div>
            </div>
        </div>

        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/70 flex justify-end shrink-0">
            <button type="button" id="btn-tutup-mp" class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function tutupModalPengaduan() {
        const modal = document.getElementById('modal-detail-pengaduan');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function bukaModalPengaduan(data) {
        const modal = document.getElementById('modal-detail-pengaduan');
        if (!modal) return;

        document.getElementById('mp-nomor').textContent = data.nomor + ' · ' + data.tanggal;
        document.getElementById('mp-judul').textContent = data.judul;
        document.getElementById('mp-pelapor').textContent = data.pelapor;
        document.getElementById('mp-meta').textContent = data.kategori + ' · ' + data.status;
        document.getElementById('mp-lokasi').textContent = data.lokasi;
        document.getElementById('mp-isi').textContent = data.isi;

        const fotoWrap = document.getElementById('mp-foto-wrap');
        if (data.foto) {
            document.getElementById('mp-foto-img').src = data.foto;
            document.getElementById('mp-foto-link').href = data.foto;
            fotoWrap.classList.remove('hidden');
        } else {
            fotoWrap.classList.add('hidden');
        }

        const list = document.getElementById('mp-tindak-list');
        if (data.tindak && data.tindak.length > 0) {
            list.innerHTML = data.tindak.map(function (tl) {
                return `
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-bold text-[#0a2647]">${escapeHtml(tl.tindakan)} (${escapeHtml(tl.status)})</span>
                            <span class="text-[11px] text-slate-500">${escapeHtml(tl.tanggal)}</span>
                        </div>
                        <p class="text-slate-700 leading-relaxed">${escapeHtml(tl.keterangan)}</p>
                        <p class="text-[11px] text-slate-500">Petugas: ${escapeHtml(tl.petugas)}</p>
                    </div>
                `;
            }).join('');
        } else {
            list.innerHTML = '<p class="text-xs text-slate-500">Menunggu peninjauan petugas kelurahan.</p>';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('btn-close-mp')?.addEventListener('click', tutupModalPengaduan);
        document.getElementById('btn-tutup-mp')?.addEventListener('click', tutupModalPengaduan);
        document.getElementById('modal-detail-pengaduan')?.addEventListener('click', function (e) {
            if (e.target === this) tutupModalPengaduan();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') tutupModalPengaduan();
        });
    });
</script>
@endsection
