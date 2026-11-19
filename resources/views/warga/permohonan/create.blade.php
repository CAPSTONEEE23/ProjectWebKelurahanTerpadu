@extends('layouts.warga', ['title' => 'Ajukan Surat Baru'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Page Header Standar --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Ajukan Surat Baru'],
        ]"
        title="Ajukan Surat Baru"
        description="Pilih jenis surat sesuai kebutuhan Anda, periksa kelengkapan dokumen persyaratan, lalu isi formulir pengajuan."
    >
        <x-slot:actions>
            <a href="{{ route('warga.permohonan.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Riwayat Permohonan</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    {{-- Pencarian Cepat Layanan Surat --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-xs text-slate-600">
            Menampilkan <strong class="text-slate-900">{{ $layananList->count() }}</strong> layanan administrasi surat keterangan yang tersedia. Siapkan dokumen format <strong>PDF, JPG, atau PNG</strong>.
        </p>

        {{-- Pencarian Nama Surat --}}
        <div class="relative w-full sm:w-80 shrink-0">
            <input type="text" id="search-layanan-input" value="{{ $search ?? '' }}"
                   placeholder="Cari nama atau kode layanan surat..."
                   class="w-full pl-9 pr-8 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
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

    {{-- Grid Kartu Jenis Surat --}}
    @if($layananList->isNotEmpty())
        <div id="layanan-cards-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($layananList as $item)
                @php
                    $searchIndex = strtolower($item->nama_layanan . ' ' . $item->kode_layanan . ' ' . $item->deskripsi);
                    $syaratCount = $item->syarat->count();
                    $visibleLimit = 4;
                @endphp
                <div class="layanan-card-item bg-white rounded-xl border border-slate-200 hover:border-slate-300 transition-colors flex flex-col justify-between p-5"
                     data-search="{{ $searchIndex }}">

                    <div class="space-y-4">
                        {{-- Kode Layanan & Nama Surat --}}
                        <div>
                            <span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded bg-slate-100 text-slate-700 border border-slate-200 mb-2">
                                {{ $item->kode_layanan }}
                            </span>
                            <h2 class="text-base font-bold text-slate-900 leading-snug">
                                {{ $item->nama_layanan }}
                            </h2>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                {{ $item->deskripsi }}
                            </p>
                        </div>

                        {{-- Persyaratan Dokumen --}}
                        <div class="pt-3 border-t border-slate-100 space-y-2">
                            <p class="text-xs font-bold text-slate-700">
                                Persyaratan Dokumen ({{ $syaratCount }})
                            </p>

                            @if($syaratCount > 0)
                                <ul class="text-xs text-slate-600 space-y-1.5">
                                    @foreach($item->syarat->take($visibleLimit) as $syarat)
                                        <li class="flex items-start gap-2 leading-snug">
                                            <span class="w-1.5 h-1.5 rounded-full mt-1.5 shrink-0 {{ $syarat->is_wajib ? 'bg-[#0a2647]' : 'bg-slate-400' }}"></span>
                                            <span class="flex-1">
                                                {{ $syarat->nama_syarat }}
                                                @if(!$syarat->is_wajib)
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
                                                <span class="w-1.5 h-1.5 rounded-full mt-1.5 shrink-0 {{ $syarat->is_wajib ? 'bg-[#0a2647]' : 'bg-slate-400' }}"></span>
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
                                            class="text-[11px] font-semibold text-[#0a2647] hover:text-[#b58942] hover:underline inline-flex items-center gap-1 pt-0.5 cursor-pointer">
                                        <span>Lihat Semua Persyaratan ({{ $syaratCount }})</span>
                                    </button>
                                @endif
                            @else
                                <p class="text-xs text-slate-500">Tidak ada dokumen tambahan khusus.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Footer Kartu: Estimasi & Tombol Pengajuan Tanpa Panah --}}
                    <div class="pt-4 mt-5 border-t border-slate-100 flex items-center justify-between gap-3">
                        <span class="text-[11px] text-slate-500">
                            Estimasi <strong class="text-slate-800">{{ $item->estimasi_hari }} hari kerja</strong>
                        </span>
                        <a href="{{ route('warga.permohonan.form', $item->slug) }}"
                           class="inline-flex items-center justify-center py-2 px-4 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors shrink-0">
                            Ajukan Surat
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pesan Jika Pencarian Tidak Menemukan Layanan --}}
        <div id="layanan-empty-filter" class="hidden bg-white rounded-xl border border-slate-200 p-10 text-center space-y-2">
            <p class="text-sm font-bold text-slate-700">Layanan surat tidak ditemukan</p>
            <p class="text-xs text-slate-500">Coba gunakan kata kunci pencarian lain.</p>
        </div>
    @else
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center space-y-2">
            <p class="text-sm font-bold text-slate-700">Belum ada layanan surat aktif saat ini</p>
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
