@extends('layouts.guest')

@section('content')

{{-- ========== HERO SLIDER ========== --}}
<section class="relative w-full overflow-hidden bg-gray-900">
    <div class="relative h-screen min-h-[540px] max-h-[860px]">
        <div class="slider-track flex transition-transform duration-700 ease-in-out h-full" id="slider-track">
            
            {{-- Slide 1: Kantor Kelurahan --}}
            <div class="slider-slide min-w-full h-full relative">
                <img src="{{ asset('images/slider/slide-1.jpg') }}" alt="Kantor Kelurahan Poris Jaya" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-[#0a2647]/85 via-[#0a2647]/45 to-transparent"></div>
                <div class="absolute inset-0 flex items-center pt-16 sm:pt-20 pb-12 sm:pb-14">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-[11px] sm:text-xs font-semibold tracking-wider uppercase mb-3">
                            <span class="w-2 h-2 rounded-full bg-blue-300"></span>
                            Portal Resmi Pemerintahan
                        </div>
                        <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-white leading-tight max-w-2xl tracking-tight">
                            Kelurahan Poris Jaya
                        </h2>
                        <p class="text-gray-200 text-sm sm:text-base lg:text-[17px] mt-2.5 sm:mt-3 max-w-xl leading-relaxed font-light">
                            Kecamatan Batuceper, Kota Tangerang, Provinsi Banten. Melayani dengan integritas, transparansi, dan dedikasi prima.
                        </p>
                        <div class="mt-6 sm:mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('layanan.index') }}" class="px-5 sm:px-6 py-2.5 sm:py-3 text-xs sm:text-sm font-bold bg-white text-[#0a2647] hover:bg-blue-50 rounded-xl transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                Layanan Online
                            </a>
                            <a href="{{ route('profil') }}" class="px-5 sm:px-6 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold border border-white/40 text-white hover:bg-white/20 hover:border-white rounded-xl backdrop-blur-xs transition">
                                Profil Kelurahan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 2: Pelayanan Administrasi --}}
            <div class="slider-slide min-w-full h-full relative">
                <img src="{{ asset('images/slider/slide-2.jpg') }}" alt="Pelayanan Administrasi" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-[#0a2647]/85 via-[#0a2647]/45 to-transparent"></div>
                <div class="absolute inset-0 flex items-center pt-16 sm:pt-20 pb-12 sm:pb-14">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-[11px] sm:text-xs font-semibold tracking-wider uppercase mb-3">
                            <span class="w-2 h-2 rounded-full bg-blue-300"></span>
                            Pelayanan Publik Prima
                        </div>
                        <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-white leading-tight max-w-2xl tracking-tight">
                            Pelayanan Administrasi Terpadu
                        </h2>
                        <p class="text-gray-200 text-sm sm:text-base lg:text-[17px] mt-2.5 sm:mt-3 max-w-xl leading-relaxed font-light">
                            Pengurusan surat keterangan daring — cepat, mudah, tanpa perantara, dan transparan untuk seluruh warga.
                        </p>
                        <div class="mt-6 sm:mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('tracking') }}" class="px-5 sm:px-6 py-2.5 sm:py-3 text-xs sm:text-sm font-bold bg-white text-[#0a2647] hover:bg-blue-50 rounded-xl transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                Lacak Status Berkas
                            </a>
                            <a href="{{ route('layanan.index') }}" class="px-5 sm:px-6 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold border border-white/40 text-white hover:bg-white/20 hover:border-white rounded-xl backdrop-blur-xs transition">
                                Katalog Layanan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 3: Musyawarah Warga --}}
            <div class="slider-slide min-w-full h-full relative">
                <img src="{{ asset('images/slider/slide-3.jpg') }}" alt="Musyawarah Warga" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-[#0a2647]/85 via-[#0a2647]/45 to-transparent"></div>
                <div class="absolute inset-0 flex items-center pt-16 sm:pt-20 pb-12 sm:pb-14">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-[11px] sm:text-xs font-semibold tracking-wider uppercase mb-3">
                            <span class="w-2 h-2 rounded-full bg-blue-300"></span>
                            Partisipasi & Kebersamaan
                        </div>
                        <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-white leading-tight max-w-2xl tracking-tight">
                            Musyawarah & Kegiatan Warga
                        </h2>
                        <p class="text-gray-200 text-sm sm:text-base lg:text-[17px] mt-2.5 sm:mt-3 max-w-xl leading-relaxed font-light">
                            Bersama membangun lingkungan Poris Jaya yang aman, guyub, asri, dan berkemajuan.
                        </p>
                        <div class="mt-6 sm:mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('galeri') }}" class="px-5 sm:px-6 py-2.5 sm:py-3 text-xs sm:text-sm font-bold bg-white text-[#0a2647] hover:bg-blue-50 rounded-xl transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                Lihat Galeri
                            </a>
                            <a href="{{ route('berita') }}" class="px-5 sm:px-6 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold border border-white/40 text-white hover:bg-white/20 hover:border-white rounded-xl backdrop-blur-xs transition">
                                Berita Kegiatan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Navigasi Tombol Panah Kiri & Kanan (Glassmorphism Halus) --}}
        <button id="slider-prev" class="absolute left-4 sm:left-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/25 hover:bg-black/45 backdrop-blur-md border border-white/20 text-white flex items-center justify-center transition-all duration-200 z-10 hover:scale-105" aria-label="Slide sebelumnya">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button id="slider-next" class="absolute right-4 sm:right-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/25 hover:bg-black/45 backdrop-blur-md border border-white/20 text-white flex items-center justify-center transition-all duration-200 z-10 hover:scale-105" aria-label="Slide berikutnya">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        </button>

        {{-- Indikator Slide (Pill Indicator Modern) --}}
        <div class="absolute bottom-6 sm:bottom-8 left-1/2 -translate-x-1/2 flex items-center gap-2 z-10 bg-black/30 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/20">
            <button class="slider-dot w-7 h-2 rounded-full bg-white transition-all duration-300" data-index="0" aria-label="Slide 1"></button>
            <button class="slider-dot w-2 h-2 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300" data-index="1" aria-label="Slide 2"></button>
            <button class="slider-dot w-2 h-2 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300" data-index="2" aria-label="Slide 3"></button>
        </div>
    </div>
</section>

{{-- ========== JELAJAHI KELURAHAN & SAMBUTAN LURAH ========== --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 sm:pt-28 pb-16 sm:pb-20 space-y-20 sm:space-y-24">

    {{-- 1. SEKSI JELAJAHI KELURAHAN --}}
    @php
        $jelajahCards = [
            ['route' => route('profil'),        'label' => 'Profil Kelurahan', 'icon' => 'M3 21h18M5 21V10l7-5 7 5v11M9 21v-6h6v6M9 12h.01M15 12h.01'],
            ['route' => route('layanan.index'), 'label' => 'Layanan Publik',   'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['route' => route('tracking'),      'label' => 'Lacak Berkas',     'icon' => 'M21 21l-5.2-5.2M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z'],
            ['route' => route('kontak'),        'label' => 'Pengaduan Warga',  'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
        ];
    @endphp
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
        {{-- Kiri: Teks Pengantar Diperbesar & Proporsional --}}
        <div class="max-w-lg pr-0 lg:pr-2">
            <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0a2647] tracking-tight leading-[1.15] uppercase">
                Jelajahi Kelurahan
            </h2>
            <p class="mt-4 sm:mt-5 text-gray-600 text-base sm:text-[17px] leading-relaxed font-normal">
                Melalui portal ini Anda dapat menjelajahi segala hal terkait Kelurahan Poris Jaya — profil pemerintahan, layanan administrasi, pelacakan berkas, hingga penyampaian aspirasi warga.
            </p>
        </div>

        {{-- Kanan: 4 Kartu Pintas, dua kolom bertingkat --}}
        <div class="grid grid-cols-2 gap-5 sm:gap-6">
            @foreach([[0, 2], [1, 3]] as $colIndex => $col)
                <div class="space-y-5 sm:space-y-6 {{ $colIndex === 1 ? 'mt-10 sm:mt-14' : '' }}">
                    @foreach($col as $i)
                        @php $c = $jelajahCards[$i]; @endphp
                        <a href="{{ $c['route'] }}"
                           class="group flex flex-col items-center justify-center text-center bg-white rounded-2xl px-4 py-8 sm:py-10 shadow-[0_2px_14px_rgba(15,23,42,0.07)] hover:shadow-[0_8px_24px_rgba(10,38,71,0.12)] hover:-translate-y-1 transition duration-200">
                            <svg class="w-12 h-12 sm:w-14 sm:h-14 text-[#0a2647] group-hover:text-[#144272] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="{{ $c['icon'] }}"/>
                            </svg>
                            <span class="mt-5 text-xs sm:text-[13px] font-bold text-gray-700 group-hover:text-[#0a2647] tracking-wider uppercase transition">
                                {{ $c['label'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    {{-- 2. SEKSI SAMBUTAN LURAH (BERSIH & SERUPA DENGAN REFERENSI) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
        
        {{-- Sisi Kiri: Foto Lurah Lingkaran dengan Bayangan Lembut --}}
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative">
                {{-- Aksen Lingkaran Lembut di Belakang Foto --}}
                <div class="absolute -inset-4 rounded-full bg-slate-100/80 -z-10"></div>
                
                {{-- Foto Lurah Lingkaran Bersih --}}
                <div class="w-56 h-56 sm:w-64 sm:h-64 lg:w-72 lg:h-72 rounded-full overflow-hidden border-4 border-white shadow-xl relative">
                    <img src="{{ asset('images/lurah.jpg') }}" alt="Foto Resmi Lurah Poris Jaya" class="w-full h-full object-cover object-top scale-105">
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Teks Sambutan Mengalir --}}
        <div class="lg:col-span-7 space-y-3">
            <div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0a2647] tracking-tight">
                    Sambutan Lurah Poris Jaya
                </h2>
                <p class="text-lg sm:text-xl font-bold text-gray-900 mt-1.5">
                    {{ $pengaturan->nama_lurah ?? 'H. Saiful Anwar, S.Sos, M.Si' }}
                </p>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-0.5">
                    Lurah Poris Jaya &middot; Pemerintah Kota Tangerang
                </p>
            </div>

            <div class="pt-2 space-y-3.5 text-sm sm:text-[15px] text-gray-600 leading-relaxed max-w-2xl">
                <p>
                    Puji syukur senantiasa kita panjatkan ke hadirat Allah SWT atas segala limpahan rahmat dan karunia-Nya, sehingga Portal Resmi Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang ini dapat hadir melayani seluruh lapisan masyarakat.
                </p>
                <p>
                    Portal ini merupakan wujud nyata komitmen kami dalam menghadirkan tata kelola pelayanan publik yang cepat, transparan, dan akuntabel. Melalui sistem daring ini, warga dapat mengurus surat permohonan secara mandiri, memantau berkas secara langsung, serta menyampaikan aspirasi demi mewujudkan lingkungan Poris Jaya yang maju, rukun, dan sejahtera.
                </p>
            </div>

            <div class="pt-3 flex items-center gap-4 text-xs font-semibold">
                <a href="{{ route('profil') }}" class="font-bold text-[#0a2647] hover:text-blue-700 hover:underline inline-flex items-center gap-1.5">
                    <span>Profil Kelurahan Selengkapnya</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('profil.visi-misi') }}" class="text-gray-500 hover:text-gray-800 transition">
                    Visi & Misi Kelurahan
                </a>
            </div>
        </div>

    </div>

</section>

{{-- ========== INFORMASI JENIS LAYANAN KELURAHAN ========== --}}
<section class="bg-gray-50 border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <div class="flex items-end justify-between mb-6">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#144272]">Pelayanan Publik</p>
                <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 mt-1">Informasi Jenis Layanan Kelurahan</h2>
            </div>
            <a href="{{ route('layanan.index') }}" class="hidden sm:inline-flex items-center gap-1 text-xs font-bold text-[#144272] hover:underline">Semua Layanan &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($layananList->take(6) as $layanan)
                <a href="{{ route('layanan.show', $layanan->slug) }}" class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md hover:border-[#144272]/30 transition-all group block">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-[#144272]/10 text-[#144272]">{{ $layanan->kode_layanan }}</span>
                        @if($layanan->perlu_pengantar_rt_rw)
                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-amber-50 text-amber-800">Pengantar RT/RW</span>
                        @else
                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-slate-100 text-slate-600">Langsung Kelurahan</span>
                        @endif
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-[#144272] transition mb-1">{{ $layanan->nama_layanan }}</h3>
                    <p class="text-[11px] text-gray-400 line-clamp-2 mb-3">{{ $layanan->deskripsi }}</p>
                    <p class="text-[10px] text-gray-400">Est. {{ $layanan->estimasi_hari }} hari kerja &middot; {{ $layanan->syarat->count() }} persyaratan</p>
                </a>
            @endforeach
        </div>
        <div class="text-center mt-6 sm:hidden">
            <a href="{{ route('layanan.index') }}" class="text-sm font-bold text-[#144272] hover:underline">Semua Layanan &rarr;</a>
        </div>
    </div>
</section>

{{-- ========== BERITA TERKINI ========== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="flex items-end justify-between mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#144272]">Informasi</p>
            <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 mt-1">Berita Terkini</h2>
        </div>
        <a href="{{ route('berita') }}" class="hidden sm:inline-flex items-center gap-1 text-xs font-bold text-[#144272] hover:underline">Semua Berita &rarr;</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($beritaTerbaru as $b)
        <a href="{{ route('berita.detail', $b->slug) }}" class="bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition group flex flex-col justify-between">
            <div>
                <div class="h-44 overflow-hidden bg-slate-100">
                    @php
                        $imgSrc = $b->gambar ? (str_starts_with($b->gambar, 'galeri/') ? asset('images/' . $b->gambar) : asset('storage/' . $b->gambar)) : asset('images/galeri/pelayanan.jpg');
                    @endphp
                    <img src="{{ $imgSrc }}" alt="{{ $b->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5 space-y-2">
                    <div class="flex items-center gap-2 text-[10px]">
                        <span class="font-bold text-[#144272] uppercase">{{ $b->kategori }}</span>
                        <span class="text-gray-300">&bull;</span>
                        <span class="text-gray-400">{{ $b->published_at ? $b->published_at->translatedFormat('d M Y') : '-' }}</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 leading-snug group-hover:text-[#144272] transition line-clamp-2">{{ $b->judul }}</h3>
                    <p class="text-[11px] text-gray-500 line-clamp-2 leading-relaxed">{{ $b->ringkasan ?? Str::limit(strip_tags($b->konten), 110) }}</p>
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-3 text-center py-10 text-gray-400 text-xs">Belum ada berita terbaru.</div>
        @endforelse
    </div>
</section>

{{-- ========== PENGUMUMAN TERBARU ========== --}}
<section class="bg-gray-50 border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <div class="flex items-end justify-between mb-6">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#144272]">Informasi</p>
                <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 mt-1">Pengumuman Terbaru</h2>
            </div>
            <a href="{{ route('pengumuman') }}" class="hidden sm:inline-flex items-center gap-1 text-xs font-bold text-[#144272] hover:underline">Semua Pengumuman &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-sm transition">
                <p class="text-[10px] text-emerald-600 font-semibold">10 Oktober 2026</p>
                <h4 class="text-sm font-bold text-gray-900 mt-1.5 leading-snug">Pendaftaran Akun Warga untuk Pelayanan Online Telah Dibuka</h4>
                <p class="text-[11px] text-gray-500 mt-2">Silakan registrasi di portal ini untuk mengajukan surat secara daring.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-sm transition">
                <p class="text-[10px] text-emerald-600 font-semibold">7 Oktober 2026</p>
                <h4 class="text-sm font-bold text-gray-900 mt-1.5 leading-snug">Libur Nasional: Kantor Kelurahan Tutup 28 Oktober</h4>
                <p class="text-[11px] text-gray-500 mt-2">Pelayanan tatap muka ditutup sementara pada Hari Sumpah Pemuda.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-sm transition">
                <p class="text-[10px] text-emerald-600 font-semibold">3 Oktober 2026</p>
                <h4 class="text-sm font-bold text-gray-900 mt-1.5 leading-snug">Pemutakhiran Data KK dan KTP Elektronik Tahap III</h4>
                <p class="text-[11px] text-gray-500 mt-2">Warga yang belum memiliki KTP-el terbaru harap melapor ke RT/RW setempat.</p>
            </div>
        </div>
    </div>
</section>

{{-- ========== GALERI KEGIATAN ========== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="flex items-end justify-between mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#144272]">Dokumentasi</p>
            <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 mt-1">Galeri Kegiatan Kelurahan</h2>
        </div>
        <a href="{{ route('galeri') }}" class="hidden sm:inline-flex items-center gap-1 text-xs font-bold text-[#144272] hover:underline">Lihat Semua &rarr;</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="group relative rounded-xl overflow-hidden aspect-square">
            <img src="{{ asset('images/galeri/pelayanan.jpg') }}" alt="Pelayanan" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-colors duration-300 flex items-end">
                <p class="text-white text-xs font-bold p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">Pelayanan Administrasi</p>
            </div>
        </div>
        <div class="group relative rounded-xl overflow-hidden aspect-square">
            <img src="{{ asset('images/galeri/kerja-bakti.jpg') }}" alt="Kerja Bakti" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-colors duration-300 flex items-end">
                <p class="text-white text-xs font-bold p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">Kerja Bakti Warga</p>
            </div>
        </div>
        <div class="group relative rounded-xl overflow-hidden aspect-square">
            <img src="{{ asset('images/galeri/upacara.jpg') }}" alt="Upacara" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-colors duration-300 flex items-end">
                <p class="text-white text-xs font-bold p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">Upacara HUT RI</p>
            </div>
        </div>
        <div class="group relative rounded-xl overflow-hidden aspect-square">
            <img src="{{ asset('images/galeri/sosialisasi.jpg') }}" alt="Sosialisasi" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-colors duration-300 flex items-end">
                <p class="text-white text-xs font-bold p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">Sosialisasi Program</p>
            </div>
        </div>
    </div>
</section>


{{-- ========== LOKASI & PETA KELURAHAN ========== --}}
<section class="bg-slate-50/80 border-t border-slate-200/70 pt-16 sm:pt-20 pb-20 sm:pb-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header Seksi --}}
        <div class="max-w-2xl mb-10 sm:mb-12">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-[#0a2647] text-[11px] font-bold tracking-wider uppercase mb-3">
                <svg class="w-3.5 h-3.5 text-[#0a2647]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Lokasi & Kontak
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0a2647] tracking-tight">
                Kantor Kelurahan Poris Jaya
            </h2>
            <p class="text-sm sm:text-base text-gray-500 mt-2.5 leading-relaxed">
                Pusat koordinasi pemerintahan dan pelayanan administrasi masyarakat Kecamatan Batuceper, Kota Tangerang.
            </p>
        </div>

        {{-- Grid 2 Kolom Seimbang (Tinggi Sejajar & Presisi) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
            
            {{-- Kolom Kiri: 3 Kartu Informasi Kontak --}}
            <div class="lg:col-span-6 flex flex-col justify-between gap-4">
                {{-- Alamat --}}
                <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgba(15,23,42,0.03)] hover:shadow-md transition-shadow flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#0a2647] text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Alamat Kantor</p>
                        <p class="text-sm sm:text-[15px] font-semibold text-gray-800 mt-1 leading-snug">
                            Jl. Poris Jaya Raya No. 1, Kel. Poris Jaya, Kec. Batuceper, Kota Tangerang, Banten 15122
                        </p>
                        <a href="https://maps.google.com/?q=Kantor+Kelurahan+Poris+Jaya+Batuceper+Kota+Tangerang" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-bold text-[#144272] hover:text-[#0a2647] mt-2.5 hover:underline">
                            Petunjuk Arah Google Maps &rarr;
                        </a>
                    </div>
                </div>

                {{-- Kontak Pelayanan --}}
                <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgba(15,23,42,0.03)] hover:shadow-md transition-shadow flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#0a2647] text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Kontak Pelayanan</p>
                        <p class="text-sm sm:text-[15px] font-semibold text-gray-800 mt-1 leading-snug">
                            (021) 557-9876 &middot; 0812-3456-7890
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Layanan WhatsApp & Informasi Administrasi Warga
                        </p>
                    </div>
                </div>

                {{-- Jam Pelayanan --}}
                <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgba(15,23,42,0.03)] hover:shadow-md transition-shadow flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#0a2647] text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Jam Pelayanan Tatap Muka</p>
                        <p class="text-sm sm:text-[15px] font-semibold text-gray-800 mt-1 leading-snug">
                            Senin – Jumat: 08.00 – 15.00 WIB
                        </p>
                        <span class="inline-block mt-1 text-xs text-blue-700 font-semibold bg-blue-50/80 px-2.5 py-0.5 rounded-md border border-blue-100/60">
                            Pelayanan Pengajuan Online di Portal: 24 Jam
                        </span>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Peta Interaktif Sejajar Penuh --}}
            <div class="lg:col-span-6 flex flex-col">
                <div class="relative w-full h-full min-h-[380px] sm:min-h-[420px] rounded-2xl overflow-hidden border border-slate-200/80 shadow-[0_4px_24px_rgba(15,23,42,0.06)] bg-white">
                    <iframe 
                        src="https://maps.google.com/maps?q=Kantor+Kelurahan+Poris+Jaya+Kota+Tangerang&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        class="absolute inset-0 w-full h-full border-0" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Lokasi Kantor Kelurahan Poris Jaya"></iframe>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ========== SLIDER SCRIPT ========== --}}
<script>
    (function() {
        const track = document.getElementById('slider-track');
        const dots = document.querySelectorAll('.slider-dot');
        let current = 0, total = 3, timer;
        function goTo(i) {
            current = ((i % total) + total) % total;
            track.style.transform = 'translateX(-' + (current * 100) + '%)';
            dots.forEach((d, idx) => {
                if (idx === current) {
                    d.className = 'slider-dot w-7 h-2 rounded-full bg-white transition-all duration-300';
                } else {
                    d.className = 'slider-dot w-2 h-2 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300';
                }
            });
        }
        function auto() { timer = setInterval(() => goTo(current + 1), 5000); }
        function reset() { clearInterval(timer); auto(); }
        document.getElementById('slider-prev')?.addEventListener('click', () => { goTo(current - 1); reset(); });
        document.getElementById('slider-next')?.addEventListener('click', () => { goTo(current + 1); reset(); });
        dots.forEach(d => d.addEventListener('click', () => { goTo(+d.dataset.index); reset(); }));
        auto();
    })();
</script>

@endsection
