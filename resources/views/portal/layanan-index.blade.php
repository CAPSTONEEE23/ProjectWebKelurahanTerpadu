@extends('layouts.guest', ['title' => 'Katalog Layanan Surat'])

@section('content')

<x-portal-header
    title="Katalog Layanan Administrasi Kelurahan"
    subtitle="Daftar layanan pengurusan surat pengantar dan surat keterangan bagi warga Kelurahan Poris Jaya beserta kelengkapan dokumen persyaratannya."
    breadcrumb="Katalog Layanan Surat"
/>

<section class="bg-white py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        {{-- Bar Pencarian & Jumlah Layanan --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
            <div class="w-full sm:max-w-md relative">
                <input type="text"
                       id="service-search"
                       placeholder="Cari jenis surat (Domisili, SKU, SKTM, SKCK)..."
                       class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 shadow-[0_2px_10px_rgba(15,23,42,0.04)] focus:border-[#0d5c9f] focus:ring-2 focus:ring-[#0d5c9f]/15 focus:outline-hidden transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <p class="text-xs sm:text-sm text-slate-500">
                Menampilkan <strong id="services-count" class="text-[#0d5c9f] font-semibold">{{ $layananList->count() }}</strong> jenis layanan administrasi
            </p>
        </div>

        {{-- Grid Katalog Layanan --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="services-container">
            @forelse($layananList as $layanan)
                @php $kodeTampil = str_replace('_', ' ', $layanan->kode_layanan); @endphp
                <article class="service-card bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] hover:shadow-[0_10px_30px_rgba(13,92,159,0.12)] border border-slate-100 transition-all p-6 flex flex-col justify-between group"
                         data-name="{{ strtolower($layanan->nama_layanan) }}"
                         data-code="{{ strtolower($kodeTampil . ' ' . $layanan->kode_layanan) }}">

                    <div class="space-y-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-mono font-semibold text-[#0d5c9f]">
                                {{ $kodeTampil }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-xs text-slate-500">
                                <svg class="w-3.5 h-3.5 text-[#0d5c9f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $layanan->estimasi_hari }} Hari Kerja
                            </span>
                        </div>

                        <div class="space-y-1.5">
                            <h2 class="text-base font-bold text-slate-900 group-hover:text-[#0d5c9f] transition-colors leading-snug">
                                <a href="{{ route('layanan.show', $layanan->slug) }}">
                                    {{ $layanan->nama_layanan }}
                                </a>
                            </h2>
                            <p class="text-[13px] text-slate-600 leading-relaxed line-clamp-3">
                                {{ $layanan->deskripsi }}
                            </p>
                        </div>

                        <p class="text-xs text-slate-500">
                            Kelengkapan: <span class="font-medium text-slate-700">{{ $layanan->syarat->count() }} dokumen persyaratan</span>
                        </p>
                    </div>

                    <div class="pt-4 mt-5 border-t border-slate-100 flex items-center justify-between gap-3">
                        <a href="{{ route('layanan.show', $layanan->slug) }}"
                           class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600 hover:text-[#0d5c9f] transition-colors">
                            Lihat Persyaratan
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>

                        @auth
                            @if(auth()->user()->isWarga())
                                <a href="{{ route('warga.permohonan.form', $layanan->slug) }}"
                                   class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white transition-colors">
                                    Ajukan Surat
                                </a>
                            @else
                                <a href="{{ route('layanan.show', $layanan->slug) }}"
                                   class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white transition-colors">
                                    Detail Layanan
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white transition-colors">
                                Ajukan Surat
                            </a>
                        @endauth
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-16 border-t border-b border-slate-200 text-slate-500 text-sm">
                    Belum terdapat data jenis layanan yang aktif.
                </div>
            @endforelse
        </div>

        <div id="services-empty" class="hidden text-center py-14 border-t border-b border-slate-200 space-y-1.5">
            <p class="text-sm font-semibold text-[#0d5c9f]">Layanan tidak ditemukan</p>
            <p class="text-xs text-slate-500">Coba gunakan kata kunci lain seperti Domisili, Usaha, SKTM, atau SKCK.</p>
        </div>

    </div>
</section>

<script>
    document.getElementById('service-search')?.addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase().trim();
        const cards = document.querySelectorAll('.service-card');
        const countEl = document.getElementById('services-count');
        const emptyEl = document.getElementById('services-empty');
        let visible = 0;

        cards.forEach(card => {
            const name = card.getAttribute('data-name') || '';
            const code = card.getAttribute('data-code') || '';
            const match = name.includes(query) || code.includes(query);
            card.style.display = match ? 'flex' : 'none';
            if (match) visible++;
        });

        if (countEl) countEl.textContent = String(visible);
        if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0 || cards.length === 0);
    });
</script>
@endsection
