@extends('layouts.guest', ['title' => 'Katalog Layanan Administrasi Kelurahan'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-950 via-blue-900 to-teal-900 rounded-3xl p-8 sm:p-12 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-teal-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative max-w-3xl space-y-3">
            <span class="inline-block px-3 py-1 bg-teal-500/20 text-teal-300 border border-teal-500/30 text-xs font-bold rounded-full uppercase tracking-wider">
                Pelayanan Publik Resmi
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Katalog Layanan Administrasi Kelurahan</h1>
            <p class="text-sm sm:text-base text-slate-300">
                Temukan informasi lengkap mengenai jenis surat permohonan, dokumen persyaratan, estimasi waktu penyelesaian, dan tata cara pengajuan online.
            </p>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="w-full sm:w-96 relative">
            <input type="text" id="service-search" placeholder="Cari jenis surat (misal: SKCK, Domisili)..." 
                class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-hidden">
            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <div class="text-xs sm:text-sm font-semibold text-slate-500">
            Menampilkan <span class="text-blue-900 font-bold">{{ $layananList->count() }}</span> Jenis Layanan Terdaftar
        </div>
    </div>

    <!-- Services Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="services-container">
        @forelse($layananList as $layanan)
            <div class="service-card bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:shadow-md hover:border-blue-400 transition-all flex flex-col justify-between"
                data-name="{{ strtolower($layanan->nama_layanan) }}" data-code="{{ strtolower($layanan->kode_layanan) }}">
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-blue-50 text-blue-900 border border-blue-100">
                            {{ $layanan->kode_layanan }}
                        </span>
                        @if($layanan->perlu_pengantar_rt_rw)
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-amber-50 text-amber-800 border border-amber-200">
                                Pengantar RT/RW
                            </span>
                        @else
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-slate-100 text-slate-700 border border-slate-200">
                                Langsung Kelurahan
                            </span>
                        @endif
                    </div>

                    <h2 class="text-lg font-bold text-blue-950">
                        {{ $layanan->nama_layanan }}
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        {{ $layanan->deskripsi }}
                    </p>

                    <div class="pt-2 border-t border-slate-100 space-y-2 text-xs text-slate-500">
                        <div class="flex items-center justify-between">
                            <span>Estimasi Pengerjaan:</span>
                            <span class="font-bold text-slate-800">{{ $layanan->estimasi_hari }} Hari Kerja</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Dokumen Persyaratan:</span>
                            <span class="font-bold text-slate-800">{{ $layanan->syarat->count() }} Berkas</span>
                        </div>
                    </div>
                </div>

                <div class="pt-6 mt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <a href="{{ route('layanan.show', $layanan->slug) }}" class="text-xs font-bold text-slate-600 hover:text-blue-900">
                        Lihat Rincian &rarr;
                    </a>
                    <a href="{{ route('warga.dashboard') }}" class="px-3.5 py-2 text-xs font-bold rounded-xl bg-blue-900 text-white hover:bg-blue-800 transition-all shadow-xs">
                        Ajukan Permohonan
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-16 bg-white rounded-2xl border border-slate-200 text-slate-500">
                Belum ada data jenis layanan.
            </div>
        @endforelse
    </div>

</div>

<script>
    document.getElementById('service-search')?.addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase().trim();
        const cards = document.querySelectorAll('.service-card');
        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            const code = card.getAttribute('data-code');
            if (name.includes(query) || code.includes(query)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
@endsection
