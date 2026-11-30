@extends('layouts.guest', ['title' => 'Katalog Layanan Surat — Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Katalog Layanan Surat</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Katalog Layanan Administrasi Kelurahan</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Daftar layanan pengurusan surat pengantar dan surat keterangan bagi warga Kelurahan Poris Jaya beserta kelengkapan dokumen persyaratannya.
        </p>
    </div>
</div>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">

    {{-- Bar Pencarian Layanan --}}
    <div class="bg-white rounded-xl p-4 border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="w-full sm:w-96 relative">
            <input type="text" id="service-search" placeholder="Cari layanan surat (contoh: Domisili, Usaha, Kematian)..." 
                class="w-full pl-10 pr-4 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:bg-white focus:border-slate-400 focus:outline-hidden">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <div class="text-xs text-slate-500 self-end sm:self-center">
            Menampilkan <strong id="services-count" class="text-slate-800">{{ $layananList->count() }}</strong> jenis layanan administrasi
        </div>
    </div>

    {{-- Daftar Kartu Layanan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="services-container">
        @forelse($layananList as $layanan)
            @php $kodeTampil = str_replace('_', ' ', $layanan->kode_layanan); @endphp
            <div class="service-card bg-white rounded-xl border border-slate-200 p-6 hover:border-slate-300 hover:shadow-sm transition-all flex flex-col justify-between"
                data-name="{{ strtolower($layanan->nama_layanan) }}" data-code="{{ strtolower($kodeTampil . ' ' . $layanan->kode_layanan) }}">
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 text-[11px] font-mono font-semibold rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                            {{ $kodeTampil }}
                        </span>
                        <span class="text-xs text-slate-500">
                            {{ $layanan->syarat->count() }} Persyaratan
                        </span>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-slate-900 leading-snug">
                            <a href="{{ route('layanan.show', $layanan->slug) }}" class="hover:text-[#0a2647] transition-colors">
                                {{ $layanan->nama_layanan }}
                            </a>
                        </h2>
                        <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed mt-2">
                            {{ $layanan->deskripsi }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Estimasi Penyelesaian</span>
                        <span class="font-semibold text-slate-700">{{ $layanan->estimasi_hari }} Hari Kerja</span>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <a href="{{ route('layanan.show', $layanan->slug) }}" class="px-3.5 py-2 text-xs font-semibold rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors">
                        Lihat Persyaratan
                    </a>

                    @auth
                        @if(auth()->user()->isWarga())
                            <a href="{{ route('warga.permohonan.form', $layanan->slug) }}" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white transition-colors">
                                Ajukan Surat
                            </a>
                        @else
                            <a href="{{ route('layanan.show', $layanan->slug) }}" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white transition-colors">
                                Detail Layanan
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white transition-colors">
                            Ajukan Surat
                        </a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-16 bg-white rounded-xl border border-slate-200 text-slate-500 text-sm">
                Belum terdapat data jenis layanan yang aktif.
            </div>
        @endforelse
    </div>

    <div id="services-empty" class="hidden text-center py-14 bg-white rounded-xl border border-slate-200 space-y-1.5">
        <p class="text-sm font-bold text-[#0a2647]">Layanan tidak ditemukan</p>
        <p class="text-xs text-slate-500">Coba gunakan kata kunci lain seperti Domisili, Usaha, SKTM, atau SKCK.</p>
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
