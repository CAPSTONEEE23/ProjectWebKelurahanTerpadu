@extends('layouts.warga', ['title' => 'Ajukan Surat Baru'])

@section('content')
@php
    // Tema visual unik per jenis surat (selaras dengan gaya aksen kartu Dashboard Warga)
    $temaLayanan = function (string $kode): array {
        return match (strtoupper($kode)) {
            'SKCK' => [
                'label'  => 'SKCK',
                'iconBg' => 'bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100',
                'badge'  => 'bg-indigo-50 text-indigo-700 border-indigo-200/80',
                'aksen'  => 'bg-indigo-100/65',
                'dot'    => 'bg-indigo-500',
                'icon'   => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
            ],
            'DOMISILI' => [
                'label'  => 'Domisili',
                'iconBg' => 'bg-sky-50 text-sky-600 ring-1 ring-sky-100',
                'badge'  => 'bg-sky-50 text-sky-700 border-sky-200/80',
                'aksen'  => 'bg-sky-100/65',
                'dot'    => 'bg-sky-500',
                'icon'   => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
            ],
            'SKU' => [
                'label'  => 'Usaha (SKU)',
                'iconBg' => 'bg-amber-50 text-amber-600 ring-1 ring-amber-100',
                'badge'  => 'bg-amber-50 text-amber-800 border-amber-200/80',
                'aksen'  => 'bg-amber-100/70',
                'dot'    => 'bg-amber-500',
                'icon'   => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
            ],
            'SKTM' => [
                'label'  => 'SKTM',
                'iconBg' => 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100',
                'badge'  => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                'aksen'  => 'bg-emerald-100/65',
                'dot'    => 'bg-emerald-500',
                'icon'   => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
            ],
            'KEMATIAN' => [
                'label'  => 'Kematian',
                'iconBg' => 'bg-rose-50 text-rose-600 ring-1 ring-rose-100',
                'badge'  => 'bg-rose-50 text-rose-700 border-rose-200/80',
                'aksen'  => 'bg-rose-100/65',
                'dot'    => 'bg-rose-500',
                'icon'   => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            ],
            'BELUM_NIKAH' => [
                'label'  => 'Belum Menikah',
                'iconBg' => 'bg-violet-50 text-violet-600 ring-1 ring-violet-100',
                'badge'  => 'bg-violet-50 text-violet-700 border-violet-200/80',
                'aksen'  => 'bg-violet-100/65',
                'dot'    => 'bg-violet-500',
                'icon'   => 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2',
            ],
            'SKBMR' => [
                'label'  => 'Belum Memiliki Rumah',
                'iconBg' => 'bg-orange-50 text-orange-600 ring-1 ring-orange-100',
                'badge'  => 'bg-orange-50 text-orange-700 border-orange-200/80',
                'aksen'  => 'bg-orange-100/65',
                'dot'    => 'bg-orange-500',
                'icon'   => 'M3 10.5L12 3l9 7.5M5 9v11a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V9',
            ],
            default => [
                'label'  => ucwords(strtolower(str_replace('_', ' ', $kode))),
                'iconBg' => 'bg-teal-50 text-teal-600 ring-1 ring-teal-100',
                'badge'  => 'bg-teal-50 text-teal-700 border-teal-200/80',
                'aksen'  => 'bg-teal-100/65',
                'dot'    => 'bg-teal-500',
                'icon'   => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            ],
        };
    };
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas (Tanpa Kotak Banner) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Ajukan Surat Baru</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Pilih Jenis Surat</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pilih layanan surat yang Anda butuhkan, siapkan dokumen persyaratan (PDF, JPG, atau PNG), lalu isi formulir.
            </p>
        </div>

        <a href="{{ route('warga.permohonan.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            <span>Riwayat Permohonan</span>
        </a>
    </div>

    {{-- Bar Pencarian Layanan --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs px-4 sm:px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-xs text-slate-600">
            Menampilkan <strong class="text-slate-900">{{ $layananList->count() }}</strong> layanan administrasi surat yang tersedia.
        </p>

        <div class="relative w-full sm:w-80 shrink-0">
            <input type="text" id="search-layanan-input" value="{{ $search ?? '' }}"
                   placeholder="Cari nama atau jenis surat..."
                   class="w-full pl-9 pr-8 py-2 bg-white border border-slate-300 hover:border-slate-400 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <button type="button" id="clear-search-layanan"
                    class="{{ empty($search) ? 'hidden' : '' }} absolute right-2.5 top-2 text-slate-400 hover:text-slate-600 p-0.5 cursor-pointer"
                    title="Hapus pencarian">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Grid Kartu Jenis Surat (Bervariasi dengan Ikon Tematik & Aksen Sudut Lembut) --}}
    @if($layananList->isNotEmpty())
        <div id="layanan-cards-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($layananList as $item)
                @php
                    $tema = $temaLayanan($item->kode_layanan);
                    $searchIndex = strtolower($item->nama_layanan . ' ' . $item->kode_layanan . ' ' . $tema['label'] . ' ' . $item->deskripsi);
                    $syaratCount = $item->syarat->count();
                    $visibleLimit = 4;
                @endphp
                <div class="layanan-card-item group relative bg-white rounded-2xl border border-slate-200/90 shadow-xs hover:shadow-md hover:-translate-y-0.5 hover:border-[#0d5c9f]/30 transition-all flex flex-col justify-between overflow-hidden"
                     data-search="{{ $searchIndex }}">

                    {{-- Aksen lengkung lembut di pojok kanan atas --}}
                    <span class="pointer-events-none absolute -top-10 -right-10 w-28 h-28 rounded-full {{ $tema['aksen'] }} group-hover:scale-110 transition-transform duration-300"></span>

                    <div class="relative p-5 space-y-4">
                        {{-- Ikon Tematik + Label Layanan Rapi (Tanpa Underscore) --}}
                        <div class="flex items-center justify-between gap-3">
                            <span class="w-11 h-11 rounded-xl {{ $tema['iconBg'] }} flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="{{ $tema['icon'] }}"/>
                                </svg>
                            </span>
                            <span class="inline-flex items-center px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md border {{ $tema['badge'] }}">
                                {{ $tema['label'] }}
                            </span>
                        </div>

                        {{-- Nama & Deskripsi Surat --}}
                        <div>
                            <h2 class="text-[15px] font-bold text-slate-900 leading-snug">
                                {{ $item->nama_layanan }}
                            </h2>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                {{ $item->deskripsi }}
                            </p>
                        </div>

                        {{-- Persyaratan Dokumen --}}
                        <div class="pt-3.5 border-t border-slate-100 space-y-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                Persyaratan Dokumen ({{ $syaratCount }})
                            </p>

                            @if($syaratCount > 0)
                                <ul class="text-xs text-slate-600 space-y-1.5">
                                    @foreach($item->syarat->take($visibleLimit) as $syarat)
                                        <li class="flex items-start gap-2 leading-snug">
                                            <span class="w-1.5 h-1.5 rounded-full mt-1.5 shrink-0 {{ $syarat->is_wajib ? $tema['dot'] : 'bg-slate-300' }}"></span>
                                            <span class="flex-1">
                                                {{ $syarat->nama_syarat }}
                                                @if(!$syarat->is_wajib && !str_contains(strtolower($syarat->nama_syarat), '(opsional)'))
                                                    <span class="text-[11px] text-slate-400">(Opsional)</span>
                                                @endif
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>

                                @if($syaratCount > $visibleLimit)
                                    <ul id="extra-syarat-{{ $item->id }}" class="hidden text-xs text-slate-600 space-y-1.5 pt-0.5">
                                        @foreach($item->syarat->slice($visibleLimit) as $syarat)
                                            <li class="flex items-start gap-2 leading-snug">
                                                <span class="w-1.5 h-1.5 rounded-full mt-1.5 shrink-0 {{ $syarat->is_wajib ? $tema['dot'] : 'bg-slate-300' }}"></span>
                                                <span class="flex-1">
                                                    {{ $syarat->nama_syarat }}
                                                    @if(!$syarat->is_wajib)
                                                        <span class="text-[11px] text-slate-400">(Opsional)</span>
                                                    @endif
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <button type="button"
                                            data-toggle-syarat="extra-syarat-{{ $item->id }}"
                                            data-total-count="{{ $syaratCount }}"
                                            class="text-[11px] font-semibold text-slate-900 hover:text-[#0d5c9f] hover:underline inline-flex items-center gap-1 pt-0.5 cursor-pointer">
                                        <span>Lihat Semua Persyaratan ({{ $syaratCount }})</span>
                                    </button>
                                @endif
                            @else
                                <p class="text-xs text-slate-500">Tidak ada dokumen tambahan khusus.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Footer Kartu: Estimasi & Tombol Ringan Interaktif (Menyala Navy saat Hover Kartu) --}}
                    <div class="relative px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Estimasi <strong class="text-slate-800">{{ $item->estimasi_hari }} hari kerja</strong></span>
                        </span>
                        <a href="{{ route('warga.permohonan.form', $item->slug) }}"
                           class="inline-flex items-center justify-center py-2 px-4 rounded-lg bg-white border border-slate-300 text-slate-900 group-hover:bg-[#0d5c9f] group-hover:text-white group-hover:border-[#0d5c9f] font-bold text-xs shadow-2xs transition-colors shrink-0">
                            Ajukan Surat
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Empty State Filter --}}
        <div id="layanan-empty-filter" class="hidden bg-white rounded-2xl border border-slate-200/80 shadow-xs p-12 text-center space-y-2">
            <p class="text-sm font-bold text-slate-900">Layanan surat tidak ditemukan</p>
            <p class="text-xs text-slate-500">Coba gunakan kata kunci pencarian lainnya.</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-12 text-center space-y-2">
            <p class="text-sm font-bold text-slate-900">Belum ada layanan surat aktif saat ini</p>
            <p class="text-xs text-slate-500">Silakan hubungi loket pelayanan Kelurahan Poris Jaya untuk informasi lebih lanjut.</p>
        </div>
    @endif

</div>

@push('scripts')
<script>
(function() {
    const cards = Array.from(document.querySelectorAll('.layanan-card-item'));
    const searchInput = document.getElementById('search-layanan-input');
    const clearBtn = document.getElementById('clear-search-layanan');
    const emptyState = document.getElementById('layanan-empty-filter');

    function applyFilter() {
        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        if (clearBtn) {
            clearBtn.classList.toggle('hidden', keyword.length === 0);
        }

        let visibleCount = 0;
        cards.forEach(card => {
            const matchSearch = keyword === '' || (card.dataset.search || '').includes(keyword);
            card.classList.toggle('hidden', !matchSearch);
            if (matchSearch) visibleCount++;
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    searchInput?.addEventListener('input', applyFilter);

    clearBtn?.addEventListener('click', function() {
        if (searchInput) {
            searchInput.value = '';
            searchInput.focus();
            applyFilter();
        }
    });

    document.querySelectorAll('[data-toggle-syarat]').forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-toggle-syarat');
            const total = this.getAttribute('data-total-count');
            const listEl = document.getElementById(targetId);
            if (!listEl) return;

            const isHidden = listEl.classList.contains('hidden');
            listEl.classList.toggle('hidden');
            this.querySelector('span').textContent = isHidden
                ? 'Sembunyikan sebagian persyaratan'
                : `Lihat Semua Persyaratan (${total})`;
        });
    });

    applyFilter();
})();
</script>
@endpush
@endsection
