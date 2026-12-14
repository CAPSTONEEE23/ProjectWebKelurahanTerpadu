@extends('layouts.guest', ['title' => 'Beranda'])

@section('content')

{{-- ========== 1. HERO SLIDER UTAMA ========== --}}
<section class="relative w-full overflow-hidden bg-slate-900">
    <div class="relative h-[calc(100vh-64px)] sm:h-[calc(100vh-72px)] min-h-[480px] max-h-[760px]">
        <div class="slider-track flex transition-transform duration-700 ease-in-out h-full" id="slider-track">
            
            {{-- Slide 1: Kantor Kelurahan --}}
            <div class="slider-slide min-w-full h-full relative">
                <img src="{{ asset('images/slider/slide-1.jpg') }}" alt="Kantor Kelurahan Poris Jaya" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-black/65 via-black/30 to-transparent"></div>
                <div class="absolute inset-0 flex items-center py-8 sm:py-12">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                        <p class="text-[#fde047] text-xs sm:text-sm font-semibold tracking-wider uppercase mb-2">
                            Pemerintah Kota Tangerang &middot; Kecamatan Batuceper
                        </p>
                        <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-white leading-tight max-w-2xl tracking-tight">
                            Selamat Datang di Portal Resmi Kelurahan Poris Jaya
                        </h1>
                        <p class="text-white/90 text-sm sm:text-base mt-3 max-w-xl leading-relaxed font-normal">
                            Pusat informasi pemerintahan, pelayanan administrasi kependudukan, serta publikasi kegiatan kemasyarakatan di lingkungan Kelurahan Poris Jaya.
                        </p>
                        <div class="mt-6 sm:mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('layanan.index') }}" class="px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white rounded-lg transition shadow-xs">
                                Layanan Administrasi
                            </a>
                            <a href="{{ route('profil') }}" class="px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold border border-white/60 text-white hover:bg-white/15 rounded-lg backdrop-blur-xs transition">
                                Tentang Kelurahan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 2: Pelayanan Administrasi --}}
            <div class="slider-slide min-w-full h-full relative">
                <img src="{{ asset('images/slider/slide-2.jpg') }}" alt="Pelayanan Administrasi" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-black/65 via-black/30 to-transparent"></div>
                <div class="absolute inset-0 flex items-center py-8 sm:py-12">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                        <p class="text-[#fde047] text-xs sm:text-sm font-semibold tracking-wider uppercase mb-2">
                            Pelayanan Administrasi Masyarakat
                        </p>
                        <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-white leading-tight max-w-2xl tracking-tight">
                            Kemudahan Pengurusan Surat Keterangan Warga
                        </h2>
                        <p class="text-white/90 text-sm sm:text-base mt-3 max-w-xl leading-relaxed font-normal">
                            Ketahui persyaratan dokumen administrasi secara lengkap, ajukan permohonan surat secara daring, dan pantau status berkas Anda.
                        </p>
                        <div class="mt-6 sm:mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('tracking') }}" class="px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white rounded-lg transition shadow-xs">
                                Lacak Status Berkas
                            </a>
                            <a href="{{ route('layanan.index') }}" class="px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold border border-white/60 text-white hover:bg-white/15 rounded-lg backdrop-blur-xs transition">
                                Katalog Persyaratan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 3: Musyawarah Warga --}}
            <div class="slider-slide min-w-full h-full relative">
                <img src="{{ asset('images/slider/slide-3.jpg') }}" alt="Musyawarah Warga" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-black/65 via-black/30 to-transparent"></div>
                <div class="absolute inset-0 flex items-center py-8 sm:py-12">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                        <p class="text-[#fde047] text-xs sm:text-sm font-semibold tracking-wider uppercase mb-2">
                            Pembangunan &amp; Kemasyarakatan
                        </p>
                        <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-white leading-tight max-w-2xl tracking-tight">
                            Sinergi Aparatur dan Warga Membangun Wilayah
                        </h2>
                        <p class="text-white/90 text-sm sm:text-base mt-3 max-w-xl leading-relaxed font-normal">
                            Kolaborasi bersama pengurus RT, RW, dan lembaga kemasyarakatan dalam mewujudkan lingkungan Poris Jaya yang tertib, bersih, dan nyaman.
                        </p>
                        <div class="mt-6 sm:mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('berita') }}" class="px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white rounded-lg transition shadow-xs">
                                Berita Kegiatan
                            </a>
                            <a href="{{ route('galeri') }}" class="px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold border border-white/60 text-white hover:bg-white/15 rounded-lg backdrop-blur-xs transition">
                                Galeri Dokumentasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Navigasi Tombol Kiri & Kanan --}}
        <button id="slider-prev" class="absolute left-4 sm:left-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 hover:bg-black/50 backdrop-blur-xs border border-white/20 text-white flex items-center justify-center transition z-10 cursor-pointer" aria-label="Slide sebelumnya">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button id="slider-next" class="absolute right-4 sm:right-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 hover:bg-black/50 backdrop-blur-xs border border-white/20 text-white flex items-center justify-center transition z-10 cursor-pointer" aria-label="Slide berikutnya">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>

        {{-- Indikator Slide --}}
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-2 z-10 bg-black/30 backdrop-blur-xs px-3.5 py-1.5 rounded-full border border-white/20">
            <button class="slider-dot w-7 h-2 rounded-full bg-white transition-all duration-300 cursor-pointer" data-index="0" aria-label="Slide 1"></button>
            <button class="slider-dot w-2 h-2 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300 cursor-pointer" data-index="1" aria-label="Slide 2"></button>
            <button class="slider-dot w-2 h-2 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300 cursor-pointer" data-index="2" aria-label="Slide 3"></button>
        </div>
    </div>
</section>

{{-- ========== 2. SEJARAH PORIS JAYA & PETA WILAYAH (GAYA PORTAL KELURAHAN JAKARTA TIMUR / SUSUKAN) ========== --}}
<section class="bg-white pt-20 sm:pt-24 pb-14 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            {{-- Sisi Kiri (6 Kolom): Sejarah Poris Jaya dengan Scroll Box Resmi --}}
            <div class="lg:col-span-6 space-y-4">
                <div class="pb-3 border-b border-slate-200">
                    <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900">
                        Sejarah Poris Jaya
                    </h2>
                    <p class="text-sm text-slate-500 mt-1 font-normal">
                        Asal-usul dan perkembangan wilayah administratif Kelurahan Poris Jaya
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6 max-h-[300px] overflow-y-auto text-justify space-y-4 text-sm text-slate-600 leading-[1.8]">
                    <p>
                        Kawasan Poris diperkirakan telah berkembang sejak masa kolonial pada abad ke-19 sebagai bagian dari tanah partikelir di wilayah timur Tangerang yang berbatasan langsung dengan Kalideres (Batavia). Nama "Poris" berakar dari toponimi lokal masyarakat setempat yang merujuk pada bentang lahan pertanian, rawa, dan jalur air yang melintasi kawasan Batuceper hingga Cipondoh.
                    </p>
                    <p>
                        Sebelum berdirinya Kota Otonom Tangerang berdasarkan Undang-Undang Nomor 2 Tahun 1993, wilayah Poris masih merupakan bagian dari Kabupaten Tangerang dengan karakter pedesaan agraris. Seiring pesatnya pertumbuhan penduduk dan pembangunan jaringan transportasi kereta api lintas Tangerang–Duri (Stasiun Poris dan Stasiun Batuceper), kawasan ini tumbuh menjadi simpul permukiman warga yang strategis.
                    </p>
                    <p>
                        Melalui penataan wilayah administratif di Kecamatan Batuceper, Kelurahan Poris Jaya resmi ditetapkan sebagai kelurahan tersendiri guna mendekatkan pelayanan pemerintahan kepada masyarakat. Kini, Kelurahan Poris Jaya membentang seluas 102 Ha (&plusmn; 1,02 km&sup2;) dengan penduduk 11.714 jiwa dan menaungi {{ $totalRw ?? 7 }} Rukun Warga (RW) serta {{ $totalRt ?? 30 }} Rukun Tetangga (RT).
                    </p>
                </div>

                <p class="text-left text-xs text-slate-500 pt-1">
                    Sumber: Monografi &amp; Profil Wilayah Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang
                </p>
            </div>

            {{-- Sisi Kanan (6 Kolom): Kartu Peta Siluet Wilayah Administratif Kecamatan Batuceper (Highlight Poris Jaya) --}}
            <div class="lg:col-span-6">
                <div class="bg-white rounded-xl shadow-[0_8px_30px_rgba(15,23,42,0.08)] border border-slate-100 p-5 sm:p-6 flex flex-col items-center">

                    {{-- SVG Peta Administratif Kecamatan Batuceper dengan Highlight Kelurahan Poris Jaya --}}
                    <div class="w-full max-w-[340px] flex items-center justify-center">
                        <svg viewBox="0 0 400 330" class="w-full h-auto" style="font-family: inherit;" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Peta Administratif Kecamatan Batuceper dengan highlight Kelurahan Poris Jaya">
                            <g style="filter: drop-shadow(0 4px 10px rgba(15, 23, 42, 0.08));">
                                {{-- Batusari (Utara) --}}
                                <path d="M138 30 L232 26 L244 84 L186 102 L126 86 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round"/>
                                <text x="184" y="68" fill="#FFFFFF" font-size="10" font-weight="600" text-anchor="middle">Batusari</text>

                                {{-- Batuceper (Barat Laut) --}}
                                <path d="M74 92 L126 86 L186 102 L178 160 L100 172 L60 132 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round"/>
                                <text x="122" y="132" fill="#FFFFFF" font-size="10" font-weight="600" text-anchor="middle">Batuceper</text>

                                {{-- Batujaya (Tengah Utara) --}}
                                <path d="M186 102 L244 84 L248 128 L248 176 L178 160 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round"/>
                                <text x="216" y="136" fill="#FFFFFF" font-size="10" font-weight="600" text-anchor="middle">Batujaya</text>

                                {{-- Kebon Besar (Utara - Timur Laut) --}}
                                <path d="M244 84 L326 74 L342 140 L292 172 L248 176 L248 128 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round"/>
                                <text x="292" y="130" fill="#FFFFFF" font-size="10" font-weight="600" text-anchor="middle">Kebon Besar</text>

                                {{-- Poris Gaga Baru (Barat) --}}
                                <path d="M100 172 L178 160 L182 240 L118 266 L80 224 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round"/>
                                <text x="134" y="218" fill="#FFFFFF" font-size="9.5" font-weight="600" text-anchor="middle">Poris Gaga</text>
                                <text x="134" y="230" fill="#FFFFFF" font-size="9.5" font-weight="600" text-anchor="middle">Baru</text>

                                {{-- Poris Gaga (Timur) --}}
                                <path d="M266 190 L342 170 L352 234 L296 272 L256 256 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round"/>
                                <text x="306" y="224" fill="#FFFFFF" font-size="10" font-weight="600" text-anchor="middle">Poris Gaga</text>

                                {{-- PORIS JAYA (Tengah Selatan - Highlight Utama Biru Pemerintahan) --}}
                                <path d="M178 160 L248 176 L266 190 L256 256 L194 282 L182 240 Z" fill="#0d5c9f" stroke="#FFFFFF" stroke-width="3" stroke-linejoin="round"/>

                                {{-- Penanda Lokasi Merah pada Poris Jaya --}}
                                <circle cx="222" cy="204" r="12" fill="#ffffff" fill-opacity="0.22"/>
                                <path d="M222 192C217.03 192 213 196.03 213 201C213 207.2 222 216 222 216C222 216 231 207.2 231 201C231 196.03 226.97 192 222 192Z" fill="#dc2626" stroke="#ffffff" stroke-width="1.5"/>
                                <circle cx="222" cy="201" r="3" fill="#ffffff"/>
                                <text x="222" y="240" fill="#ffffff" font-size="11.5" font-weight="700" text-anchor="middle">Poris Jaya</text>
                            </g>

                            {{-- Keterangan Arah Selatan --}}
                            <text x="222" y="308" fill="#64748b" font-size="10.5" font-weight="500" text-anchor="middle">
                                &darr; Berbatasan dengan Kecamatan Cipondoh (Selatan)
                            </text>
                        </svg>
                    </div>

                    {{-- Ringkasan Data Administratif di Bawah Peta --}}
                    <div class="w-full pt-4 mt-2 border-t border-slate-100 grid grid-cols-3 gap-2 text-center">
                        <div>
                            <p class="text-sm font-bold text-slate-900">102 Ha (&plusmn; 1,02 km&sup2;)</p>
                            <p class="text-[11px] text-slate-500">Luas Wilayah</p>
                        </div>
                        <div class="border-x border-slate-100">
                            <p class="text-sm font-bold text-slate-900">{{ $totalRw ?? 7 }} RW / {{ $totalRt ?? 30 }} RT</p>
                            <p class="text-[11px] text-slate-500">Cakupan Lingkungan</p>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ $pengaturan->kode_pos ?? '15122' }}</p>
                            <p class="text-[11px] text-slate-500">Kode Pos</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

{{-- ========== 3. LAYANAN KELURAHAN (GAYA JAKARTA.GO.ID — 10 LAYANAN LOGIS MASYARAKAT) ========== --}}
<section class="bg-white py-14 sm:py-16 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
            <div>
                <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900">Layanan Kelurahan</h2>
                <p class="text-sm text-slate-500 mt-1 font-normal">
                    Pilih layanan administrasi kependudukan, surat keterangan, pengaduan warga, dan peminjaman fasilitas Kelurahan Poris Jaya
                </p>
            </div>
            <a href="{{ route('layanan.index') }}" class="text-xs sm:text-sm font-semibold text-[#0d5c9f] hover:underline transition shrink-0">
                Lihat Katalog Lengkap ({{ $layananList->count() }} Layanan)
            </a>
        </div>

        @php
            $layananBySlug = $layananList->keyBy('slug');
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-y-10 gap-x-6">

            {{-- 1. Surat Keterangan Domisili --}}
            <a href="{{ isset($layananBySlug['surat-keterangan-domisili-warga']) ? route('layanan.show', 'surat-keterangan-domisili-warga') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-16 h-16 flex items-center justify-center group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <rect x="10" y="10" width="34" height="44" rx="4" fill="#DBEAFE"/>
                        <path d="M10 14C10 11.7909 11.7909 10 14 10H40C42.2091 10 44 11.7909 44 14V20H10V14Z" fill="#2563EB"/>
                        <rect x="16" y="26" width="20" height="3.5" rx="1.75" fill="#60A5FA"/>
                        <rect x="16" y="33" width="16" height="3.5" rx="1.75" fill="#60A5FA"/>
                        <rect x="16" y="40" width="12" height="3.5" rx="1.75" fill="#93C5FD"/>
                        <path d="M45 24C38.9249 24 34 28.9249 34 35C34 43.25 45 55 45 55C45 55 56 43.25 56 35C56 28.9249 51.0751 24 45 24Z" fill="#EF4444"/>
                        <path d="M45 24C51.0751 24 56 28.9249 56 35C56 43.25 45 55 45 55V24Z" fill="#DC2626"/>
                        <circle cx="45" cy="35" r="4.5" fill="#FEF2F2"/>
                    </svg>
                </div>
                <span class="mt-3 text-[13px] font-semibold text-slate-800 group-hover:text-[#0d5c9f] leading-snug max-w-[155px] transition-colors">
                    Surat Keterangan Domisili
                </span>
            </a>

            {{-- 2. Surat Keterangan Usaha (SKU) --}}
            <a href="{{ isset($layananBySlug['surat-keterangan-usaha']) ? route('layanan.show', 'surat-keterangan-usaha') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-16 h-16 flex items-center justify-center group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <rect x="12" y="25" width="40" height="29" rx="3" fill="#FEF3C7"/>
                        <rect x="12" y="25" width="40" height="5" fill="#FDE68A"/>
                        <path d="M8 24L13 11H51L56 24H8Z" fill="#F59E0B"/>
                        <path d="M8 24C8 27.3137 10.6863 30 14 30C17.3137 30 20 27.3137 20 24H8Z" fill="#DC2626"/>
                        <path d="M20 24C20 27.3137 22.6863 30 26 30C29.3137 30 32 27.3137 32 24H20Z" fill="#F59E0B"/>
                        <path d="M32 24C32 27.3137 34.6863 30 38 30C41.3137 30 44 27.3137 44 24H32Z" fill="#DC2626"/>
                        <path d="M44 24C44 27.3137 46.6863 30 50 30C53.3137 30 56 27.3137 56 24H44Z" fill="#F59E0B"/>
                        <rect x="24" y="36" width="16" height="18" rx="2" fill="#1E3A8A"/>
                        <circle cx="36" cy="45" r="1.8" fill="#FBBF24"/>
                        <rect x="8" y="52" width="48" height="4" rx="2" fill="#D97706"/>
                    </svg>
                </div>
                <span class="mt-3 text-[13px] font-semibold text-slate-800 group-hover:text-[#0d5c9f] leading-snug max-w-[155px] transition-colors">
                    Surat Keterangan Usaha (SKU)
                </span>
            </a>

            {{-- 3. Surat Keterangan Tidak Mampu --}}
            <a href="{{ isset($layananBySlug['surat-keterangan-tidak-mampu']) ? route('layanan.show', 'surat-keterangan-tidak-mampu') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-16 h-16 flex items-center justify-center group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <circle cx="17" cy="24" r="6" fill="#059669"/>
                        <path d="M7 46C7 40.4772 11.4772 36 17 36C22.5228 36 27 40.4772 27 46V49H7V46Z" fill="#10B981"/>
                        <circle cx="47" cy="24" r="6" fill="#059669"/>
                        <path d="M37 46C37 40.4772 41.4772 36 47 36C52.5228 36 57 40.4772 57 46V49H37V46Z" fill="#10B981"/>
                        <circle cx="32" cy="19" r="8" fill="#FBBF24"/>
                        <path d="M18 51C18 43.268 24.268 37 32 37C39.732 37 46 43.268 46 51V54H18V51Z" fill="#047857"/>
                        <path d="M32 37C39.732 37 46 43.268 46 51V54H32V37Z" fill="#065F46"/>
                        <path d="M32 41L35.5 44.5L32 48L28.5 44.5L32 41Z" fill="#FDE047"/>
                    </svg>
                </div>
                <span class="mt-3 text-[13px] font-semibold text-slate-800 group-hover:text-[#0d5c9f] leading-snug max-w-[155px] transition-colors">
                    Surat Keterangan Tidak Mampu
                </span>
            </a>

            {{-- 4. Surat Pengantar SKCK --}}
            <a href="{{ isset($layananBySlug['surat-pengantar-skck']) ? route('layanan.show', 'surat-pengantar-skck') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-16 h-16 flex items-center justify-center group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <path d="M32 7L52 14.5V29.5C52 42.5 43.4 53.5 32 57C20.6 53.5 12 42.5 12 29.5V14.5L32 7Z" fill="#1E3A8A"/>
                        <path d="M32 7L52 14.5V29.5C52 42.5 43.4 53.5 32 57V7Z" fill="#3B82F6"/>
                        <path d="M32 13L46 18.2V29.5C46 39.2 39.8 47.4 32 50.4C24.2 47.4 18 39.2 18 29.5V18.2L32 13Z" fill="#1D4ED8"/>
                        <circle cx="32" cy="31" r="10.5" fill="#F59E0B"/>
                        <path d="M27.2 31.2L30.5 34.5L37.2 27.8" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span class="mt-3 text-[13px] font-semibold text-slate-800 group-hover:text-[#0d5c9f] leading-snug max-w-[155px] transition-colors">
                    Surat Pengantar SKCK
                </span>
            </a>

            {{-- 5. Surat Keterangan Belum Menikah --}}
            <a href="{{ isset($layananBySlug['surat-keterangan-belum-menikah']) ? route('layanan.show', 'surat-keterangan-belum-menikah') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-16 h-16 flex items-center justify-center group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <rect x="11" y="10" width="42" height="44" rx="5" fill="#F43F5E"/>
                        <rect x="16" y="15" width="32" height="34" rx="3" fill="#FFF1F2"/>
                        <circle cx="32" cy="26" r="5.5" fill="#FB7185"/>
                        <path d="M22.5 40.5C22.5 36.3579 26.7533 33 32 33C37.2467 33 41.5 36.3579 41.5 40.5V43H22.5V40.5Z" fill="#E11D48"/>
                        <circle cx="48" cy="48" r="9" fill="#F59E0B"/>
                        <path d="M48 43.2L49.5 46.2L52.8 46.7L50.4 49L51 52.3L48 50.7L45 52.3L45.6 49L43.2 46.7L46.5 46.2L48 43.2Z" fill="#FFFFFF"/>
                    </svg>
                </div>
                <span class="mt-3 text-[13px] font-semibold text-slate-800 group-hover:text-[#0d5c9f] leading-snug max-w-[155px] transition-colors">
                    Surat Keterangan Belum Menikah
                </span>
            </a>

            {{-- 6. Surat Keterangan Belum Memiliki Rumah --}}
            <a href="{{ isset($layananBySlug['surat-keterangan-belum-memiliki-rumah']) ? route('layanan.show', 'surat-keterangan-belum-memiliki-rumah') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-16 h-16 flex items-center justify-center group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <path d="M8 30L32 10L56 30" stroke="#EA580C" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14 28L32 13L50 28V53C50 54.6569 48.6569 56 47 56H17C15.3431 56 14 54.6569 14 53V28Z" fill="#FFEDD5"/>
                        <rect x="27" y="38" width="10" height="18" rx="1.5" fill="#F97316"/>
                        <rect x="19" y="32" width="7" height="7" rx="1" fill="#FDBA74"/>
                        <rect x="38" y="32" width="7" height="7" rx="1" fill="#FDBA74"/>
                        <circle cx="48" cy="47" r="9" fill="#0D5C9F"/>
                        <circle cx="44.5" cy="47" r="3" stroke="#FFFFFF" stroke-width="2.2"/>
                        <path d="M47.5 47H53M51 47V50M53 47V49.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="mt-3 text-[13px] font-semibold text-slate-800 group-hover:text-[#0d5c9f] leading-snug max-w-[155px] transition-colors">
                    Surat Keterangan Belum Memiliki Rumah
                </span>
            </a>

            {{-- 7. Lacak Status Permohonan --}}
            <a href="{{ route('tracking') }}" class="group flex flex-col items-center text-center">
                <div class="w-16 h-16 flex items-center justify-center group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <rect x="10" y="9" width="32" height="42" rx="4" fill="#E0F2FE"/>
                        <rect x="10" y="9" width="32" height="9" rx="3" fill="#0284C7"/>
                        <rect x="16" y="24" width="16" height="3.5" rx="1.75" fill="#38BDF8"/>
                        <rect x="16" y="31" width="12" height="3.5" rx="1.75" fill="#7DD3FC"/>
                        <rect x="16" y="38" width="10" height="3.5" rx="1.75" fill="#7DD3FC"/>
                        <path d="M44.5 44.5L54.5 54.5" stroke="#F59E0B" stroke-width="6" stroke-linecap="round"/>
                        <circle cx="37" cy="37" r="11.5" fill="#2563EB" stroke="#FFFFFF" stroke-width="3"/>
                        <path d="M33 37L35.8 39.8L41.5 34.2" stroke="#FDE047" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span class="mt-3 text-[13px] font-semibold text-slate-800 group-hover:text-[#0d5c9f] leading-snug max-w-[155px] transition-colors">
                    Lacak Status Permohonan
                </span>
            </a>

            {{-- 8. Verifikasi Dokumen Surat --}}
            <a href="{{ route('verifikasi.surat') }}" class="group flex flex-col items-center text-center">
                <div class="w-16 h-16 flex items-center justify-center group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <path d="M23 41L17 58L25 54L30 58L32 45L23 41Z" fill="#EF4444"/>
                        <path d="M41 41L47 58L39 54L34 58L32 45L41 41Z" fill="#DC2626"/>
                        <path d="M32 7L37.4 10.5L43.8 10.2L46.7 15.9L52.4 18.8L52.1 25.2L55.6 30.6L52.1 36L52.4 42.4L46.7 45.3L43.8 51L37.4 50.7L32 54.2L26.6 50.7L20.2 51L17.3 45.3L11.6 42.4L11.9 36L8.4 30.6L11.9 25.2L11.6 18.8L17.3 15.9L20.2 10.2L26.6 10.5L32 7Z" fill="#F59E0B"/>
                        <circle cx="32" cy="30.6" r="15.5" fill="#FBBF24"/>
                        <path d="M25.5 30.8L30 35.3L39 26.3" stroke="#FFFFFF" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span class="mt-3 text-[13px] font-semibold text-slate-800 group-hover:text-[#0d5c9f] leading-snug max-w-[155px] transition-colors">
                    Verifikasi Dokumen Surat
                </span>
            </a>

            {{-- 9. Layanan Pengaduan Warga --}}
            <a href="{{ auth()->check() && auth()->user()->isWarga() ? route('warga.pengaduan.create') : route('login') }}" class="group flex flex-col items-center text-center">
                <div class="w-16 h-16 flex items-center justify-center group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <path d="M18 36L23 52H15.5L11.5 36H18Z" fill="#F59E0B"/>
                        <path d="M18 24L45 12V44L18 33V24Z" fill="#EF4444"/>
                        <path d="M18 28.5L45 28.5V44L18 33V28.5Z" fill="#DC2626"/>
                        <rect x="9" y="23" width="10" height="12" rx="3" fill="#0A2647"/>
                        <rect x="44" y="10" width="4.5" height="36" rx="2.25" fill="#FBBF24"/>
                        <path d="M53 20C56.2 23.2 56.2 32.8 53 36" stroke="#EF4444" stroke-width="3.2" stroke-linecap="round"/>
                        <path d="M57.5 16C62 21 62 35 57.5 40" stroke="#F59E0B" stroke-width="2.8" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="mt-3 text-[13px] font-semibold text-slate-800 group-hover:text-[#0d5c9f] leading-snug max-w-[155px] transition-colors">
                    Layanan Pengaduan Warga
                </span>
            </a>

            {{-- 10. Peminjaman Sarana & Fasilitas --}}
            <a href="{{ auth()->check() && auth()->user()->isWarga() ? route('warga.peminjaman.katalog') : route('login') }}" class="group flex flex-col items-center text-center">
                <div class="w-16 h-16 flex items-center justify-center group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <path d="M32 8L55 21H9L32 8Z" fill="#EA580C"/>
                        <path d="M32 8L55 21H32V8Z" fill="#C2410C"/>
                        <rect x="11" y="21" width="42" height="4" rx="1" fill="#F59E0B"/>
                        <rect x="15" y="25" width="7" height="23" fill="#FED7AA"/>
                        <rect x="28.5" y="25" width="7" height="23" fill="#FED7AA"/>
                        <rect x="42" y="25" width="7" height="23" fill="#FED7AA"/>
                        <rect x="15" y="25" width="7" height="4" fill="#FB923C"/>
                        <rect x="28.5" y="25" width="7" height="4" fill="#FB923C"/>
                        <rect x="42" y="25" width="7" height="4" fill="#FB923C"/>
                        <rect x="9" y="48" width="46" height="4.5" rx="1.5" fill="#1E3A8A"/>
                        <rect x="6" y="52.5" width="52" height="4.5" rx="2" fill="#0A2647"/>
                        <circle cx="32" cy="15.5" r="2.5" fill="#FEF08A"/>
                    </svg>
                </div>
                <span class="mt-3 text-[13px] font-semibold text-slate-800 group-hover:text-[#0d5c9f] leading-snug max-w-[155px] transition-colors">
                    Peminjaman Sarana &amp; Fasilitas
                </span>
            </a>

        </div>

    </div>
</section>

{{-- ========== 4. BERITA TERBARU (GAYA OVERLAP KEMENKEU — WARNA SELARAS NAVY & GOLD) ========== --}}
<section class="bg-white py-14 sm:py-16 border-t border-slate-100 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900">
                Berita Terbaru
            </h2>
            <p class="text-sm text-slate-500 mt-1 font-normal">
                Liputan kegiatan pemerintahan, pembangunan wilayah, dan kemasyarakatan Kelurahan Poris Jaya
            </p>
        </div>

        <div class="relative flex flex-col lg:flex-row items-stretch">
            
            {{-- Blok Biru Pemerintahan di Sisi Kiri --}}
            <div class="lg:w-[42%] bg-gradient-to-br from-[#0b4f8a] via-[#0d5c9f] to-[#1b7ec2] rounded-2xl p-8 sm:p-10 lg:pr-24 text-white flex flex-col items-center justify-center text-center min-h-[360px] lg:min-h-[420px] relative z-0">
                <div class="w-14 h-14 rounded-full bg-white text-[#0d5c9f] flex items-center justify-center mb-5 shadow-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <p class="text-sm sm:text-[15px] text-white/90 leading-relaxed max-w-xs mb-7 font-normal">
                    Informasi terkini tentang apa yang terjadi di lingkungan pemerintahan dan masyarakat Kelurahan Poris Jaya
                </p>
                <a href="{{ route('berita') }}" class="px-6 py-2.5 rounded-lg border border-white/80 hover:bg-white hover:text-[#0d5c9f] text-white text-xs font-semibold uppercase tracking-wider transition">
                    Indeks Berita Terbaru
                </a>
            </div>

            {{-- Track Kartu Berita (Overlap ke Atas Blok Biru) --}}
            <div class="lg:w-[68%] lg:-ml-16 mt-6 lg:mt-0 flex items-center relative z-10">
                
                {{-- Tombol Geser Kiri --}}
                <button type="button" id="news-prev" class="hidden sm:flex absolute -left-5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white text-slate-700 hover:text-[#0d5c9f] shadow-lg border border-slate-200 items-center justify-center transition cursor-pointer" aria-label="Berita sebelumnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>

                {{-- Container Scroll Horizontal Kartu Berita --}}
                <div id="news-carousel" class="w-full flex gap-5 overflow-x-auto scroll-smooth no-scrollbar py-3 px-1">
                    @forelse($beritaTerbaru as $b)
                        @php
                            $imgSrc = $b->gambar
                                ? ((str_starts_with($b->gambar, 'galeri/') || str_starts_with($b->gambar, 'slider/')) ? asset('images/' . $b->gambar) : asset('storage/' . $b->gambar))
                                : asset('images/galeri/pelayanan.jpg');
                        @endphp
                        <a href="{{ route('berita.detail', $b->slug) }}" class="min-w-[260px] sm:min-w-[330px] max-w-[330px] rounded-2xl overflow-hidden shadow-[0_8px_28px_rgba(15,23,42,0.10)] hover:shadow-[0_12px_32px_rgba(13,92,159,0.16)] border border-slate-100 transition-all duration-300 flex flex-col bg-white text-slate-900 group shrink-0">
                            <div class="h-52 bg-slate-100 overflow-hidden relative">
                                <img src="{{ $imgSrc }}" alt="{{ $b->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-5 bg-white">
                                <h3 class="text-sm sm:text-[15px] font-semibold text-slate-900 group-hover:text-[#0d5c9f] transition-colors leading-snug line-clamp-3">
                                    {{ $b->judul }}
                                </h3>
                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3 text-[11px] text-slate-500 font-normal">
                                    <span class="shrink-0">
                                        {{ $b->published_at ? $b->published_at->translatedFormat('d M Y') : '-' }}
                                    </span>
                                    <span class="font-semibold text-[#0d5c9f] truncate max-w-[150px]" title="{{ $b->kategori }}">
                                        {{ $b->kategori }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="w-full bg-white rounded-xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                            Belum ada berita terbaru yang dipublikasikan.
                        </div>
                    @endforelse
                </div>

                {{-- Tombol Geser Kanan --}}
                <button type="button" id="news-next" class="hidden sm:flex absolute -right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white text-slate-700 hover:text-[#0d5c9f] shadow-lg border border-slate-200 items-center justify-center transition cursor-pointer" aria-label="Berita berikutnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

            </div>

        </div>

    </div>
</section>

{{-- ========== 5. PENGUMUMAN RESMI & GALERI KEGIATAN ========== --}}
<section class="bg-white py-14 sm:py-16 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            {{-- Kolom Kiri (5 Kolom): Pengumuman Warga --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="flex items-end justify-between pb-3 border-b border-slate-200">
                    <div>
                        <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900">Pengumuman</h2>
                        <p class="text-sm text-slate-500 mt-1 font-normal">Informasi dan surat edaran resmi kelurahan</p>
                    </div>
                    <a href="{{ route('pengumuman') }}" class="text-xs font-semibold text-[#0d5c9f] hover:underline transition shrink-0">
                        Semua Pengumuman
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($pengumumanTerbaru ?? [] as $p)
                        <a href="{{ route('berita.detail', $p->slug) }}" class="group flex items-start gap-4 py-4 first:pt-0 last:pb-0">
                            <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex flex-col items-center justify-center shrink-0 group-hover:border-[#0d5c9f]/50 transition-colors">
                                <span class="text-sm font-bold text-slate-900 leading-none">{{ $p->published_at ? $p->published_at->format('d') : '15' }}</span>
                                <span class="text-[10px] uppercase font-semibold text-[#0d5c9f] mt-0.5">{{ $p->published_at ? $p->published_at->translatedFormat('M') : 'Nov' }}</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-sm font-semibold text-slate-900 group-hover:text-[#0d5c9f] transition-colors leading-snug">
                                    {{ $p->judul }}
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed font-normal">
                                    {{ $p->ringkasan ?? Str::limit(strip_tags($p->konten), 90) }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <div class="flex items-start gap-4 py-3.5 first:pt-0">
                            <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex flex-col items-center justify-center shrink-0">
                                <span class="text-[10px] font-bold uppercase text-[#0d5c9f]">INFO</span>
                                <span class="text-[9px] text-slate-400 mt-0.5">RESMI</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-sm font-semibold text-slate-900 leading-snug">
                                    Pelayanan Pengajuan Surat Keterangan Daring
                                </h3>
                                <p class="text-xs text-slate-500 leading-relaxed font-normal">
                                    Warga Kelurahan Poris Jaya dapat mengajukan permohonan surat keterangan secara daring dengan mendaftarkan akun sesuai NIK KTP-el.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 py-3.5">
                            <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex flex-col items-center justify-center shrink-0">
                                <span class="text-[10px] font-bold uppercase text-[#0d5c9f]">EDARAN</span>
                                <span class="text-[9px] text-slate-400 mt-0.5">WARGA</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-sm font-semibold text-slate-900 leading-snug">
                                    Ketertiban Dokumen Administrasi Kependudukan
                                </h3>
                                <p class="text-xs text-slate-500 leading-relaxed font-normal">
                                    Pastikan data Kartu Keluarga (KK) dan KTP-el Anda telah sesuai sebelum melakukan pengurusan dokumen administrasi di loket kelurahan.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 py-3.5 last:pb-0">
                            <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex flex-col items-center justify-center shrink-0">
                                <span class="text-[10px] font-bold uppercase text-[#0d5c9f]">AGENDA</span>
                                <span class="text-[9px] text-slate-400 mt-0.5">RUTIN</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-sm font-semibold text-slate-900 leading-snug">
                                    Pelaksanaan Kerja Bakti &amp; Kebersihan Lingkungan
                                </h3>
                                <p class="text-xs text-slate-500 leading-relaxed font-normal">
                                    Mengajak seluruh warga bersama pengurus RT dan RW menjaga kebersihan saluran drainase lingkungan secara berkala.
                                </p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Kolom Kanan (7 Kolom): Bento Grid Dokumentasi Kegiatan --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="flex items-end justify-between pb-3 border-b border-slate-200">
                    <div>
                        <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900">Galeri Kegiatan</h2>
                        <p class="text-sm text-slate-500 mt-1 font-normal">Dokumentasi kegiatan pemerintahan dan masyarakat Poris Jaya</p>
                    </div>
                    <a href="{{ route('galeri') }}" class="text-xs font-semibold text-[#0d5c9f] hover:underline transition shrink-0">
                        Lihat Semua Galeri
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    {{-- Foto Utama Besar (7 Kolom) --}}
                    <a href="{{ route('galeri') }}" class="sm:col-span-7 group relative rounded-2xl overflow-hidden min-h-[260px] sm:min-h-[310px] block">
                        <img src="{{ asset('images/galeri/pelayanan.jpg') }}" alt="Pelayanan Administrasi Terpadu" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-5 text-white">
                            <span class="px-2.5 py-0.5 rounded bg-[#0d5c9f] text-white text-[10px] font-semibold uppercase tracking-wider">Pelayanan Publik</span>
                            <h3 class="text-base font-bold mt-2">Pelayanan Administrasi Terpadu Kelurahan</h3>
                            <p class="text-xs text-white/80 mt-0.5 font-normal">Petugas loket melayani pengurusan surat keterangan masyarakat</p>
                        </div>
                    </a>

                    {{-- 2 Foto Pendamping Bertumpuk (5 Kolom) --}}
                    <div class="sm:col-span-5 grid grid-cols-1 gap-4">
                        <a href="{{ route('galeri') }}" class="group relative rounded-2xl overflow-hidden h-36 sm:h-[147px] block">
                            <img src="{{ asset('images/galeri/kerja-bakti.jpg') }}" alt="Kerja Bakti Warga" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                                <span class="text-[10px] font-semibold text-[#fde047] uppercase">Kewilayahan</span>
                                <h3 class="text-xs sm:text-sm font-semibold leading-snug">Kerja Bakti Gotong Royong Lingkungan</h3>
                            </div>
                        </a>

                        <a href="{{ route('galeri') }}" class="group relative rounded-2xl overflow-hidden h-36 sm:h-[147px] block">
                            <img src="{{ asset('images/galeri/sosialisasi.jpg') }}" alt="Sosialisasi Program" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                                <span class="text-[10px] font-semibold text-[#fde047] uppercase">Kemasyarakatan</span>
                                <h3 class="text-xs sm:text-sm font-semibold leading-snug">Sosialisasi &amp; Musyawarah Warga</h3>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ========== SLIDER & CAROUSEL SCRIPTS ========== --}}
<script>
    (function() {
        // Hero Slider
        const track = document.getElementById('slider-track');
        const dots = document.querySelectorAll('.slider-dot');
        let current = 0, total = 3, timer;
        function goTo(i) {
            current = ((i % total) + total) % total;
            if (track) track.style.transform = 'translateX(-' + (current * 100) + '%)';
            dots.forEach((d, idx) => {
                if (idx === current) {
                    d.className = 'slider-dot w-7 h-2 rounded-full bg-white transition-all duration-300 cursor-pointer';
                } else {
                    d.className = 'slider-dot w-2 h-2 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300 cursor-pointer';
                }
            });
        }
        function auto() { timer = setInterval(() => goTo(current + 1), 5000); }
        function reset() { clearInterval(timer); auto(); }
        document.getElementById('slider-prev')?.addEventListener('click', () => { goTo(current - 1); reset(); });
        document.getElementById('slider-next')?.addEventListener('click', () => { goTo(current + 1); reset(); });
        dots.forEach(d => d.addEventListener('click', () => { goTo(+d.dataset.index); reset(); }));
        auto();

        // News Carousel (Kemenkeu Style)
        const newsCarousel = document.getElementById('news-carousel');
        document.getElementById('news-prev')?.addEventListener('click', () => {
            newsCarousel?.scrollBy({ left: -360, behavior: 'smooth' });
        });
        document.getElementById('news-next')?.addEventListener('click', () => {
            newsCarousel?.scrollBy({ left: 360, behavior: 'smooth' });
        });
    })();
</script>

@endsection
