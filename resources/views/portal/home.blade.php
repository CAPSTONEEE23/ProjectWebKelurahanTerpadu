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
                        <p class="text-[#e2b86b] text-xs sm:text-sm font-semibold tracking-wider uppercase mb-2">
                            Pemerintah Kota Tangerang &middot; Kecamatan Batuceper
                        </p>
                        <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-white leading-tight max-w-2xl tracking-tight">
                            Selamat Datang di Portal Resmi Kelurahan Poris Jaya
                        </h2>
                        <p class="text-white/90 text-sm sm:text-base mt-3 max-w-xl leading-relaxed font-normal">
                            Pusat informasi pemerintahan, pelayanan administrasi kependudukan, serta publikasi kegiatan kemasyarakatan di lingkungan Kelurahan Poris Jaya.
                        </p>
                        <div class="mt-6 sm:mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('layanan.index') }}" class="px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold bg-[#b58942] hover:bg-[#9e7636] text-white rounded-lg transition shadow-xs">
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
                        <p class="text-[#e2b86b] text-xs sm:text-sm font-semibold tracking-wider uppercase mb-2">
                            Pelayanan Administrasi Masyarakat
                        </p>
                        <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-white leading-tight max-w-2xl tracking-tight">
                            Kemudahan Pengurusan Surat Keterangan Warga
                        </h2>
                        <p class="text-white/90 text-sm sm:text-base mt-3 max-w-xl leading-relaxed font-normal">
                            Ketahui persyaratan dokumen administrasi secara lengkap, ajukan permohonan surat secara daring, dan pantau status berkas Anda.
                        </p>
                        <div class="mt-6 sm:mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('tracking') }}" class="px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold bg-[#b58942] hover:bg-[#9e7636] text-white rounded-lg transition shadow-xs">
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
                        <p class="text-[#e2b86b] text-xs sm:text-sm font-semibold tracking-wider uppercase mb-2">
                            Pembangunan &amp; Kemasyarakatan
                        </p>
                        <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-white leading-tight max-w-2xl tracking-tight">
                            Sinergi Aparatur dan Warga Membangun Wilayah
                        </h2>
                        <p class="text-white/90 text-sm sm:text-base mt-3 max-w-xl leading-relaxed font-normal">
                            Kolaborasi bersama pengurus RT, RW, dan lembaga kemasyarakatan dalam mewujudkan lingkungan Poris Jaya yang tertib, bersih, dan nyaman.
                        </p>
                        <div class="mt-6 sm:mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('berita') }}" class="px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold bg-[#b58942] hover:bg-[#9e7636] text-white rounded-lg transition shadow-xs">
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
                <div class="pb-3 border-b-2 border-[#b58942]">
                    <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900 tracking-tight">
                        Sejarah Poris Jaya
                    </h2>
                    <p class="text-sm text-slate-500 mt-1 font-normal">
                        Asal-usul dan perkembangan wilayah administratif Kelurahan Poris Jaya
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6 max-h-[300px] overflow-y-auto text-left space-y-4 text-sm text-slate-700 leading-relaxed">
                    <p>
                        Kawasan Poris diperkirakan telah berkembang sejak masa kolonial pada abad ke-19 sebagai bagian dari tanah partikelir di wilayah timur Tangerang yang berbatasan langsung dengan Kalideres (Batavia). Nama "Poris" berakar dari toponimi lokal masyarakat setempat yang merujuk pada bentang lahan pertanian, rawa, dan jalur air yang melintasi kawasan Batuceper hingga Cipondoh.
                    </p>
                    <p>
                        Sebelum berdirinya Kota Otonom Tangerang berdasarkan Undang-Undang Nomor 2 Tahun 1993, wilayah Poris masih merupakan bagian dari Kabupaten Tangerang dengan karakter pedesaan agraris. Seiring pesatnya pertumbuhan penduduk dan pembangunan jaringan transportasi kereta api lintas Tangerang–Duri (Stasiun Poris dan Stasiun Batuceper), kawasan ini tumbuh menjadi simpul permukiman warga yang strategis.
                    </p>
                    <p>
                        Melalui penataan wilayah administratif di Kecamatan Batuceper, Kelurahan Poris Jaya resmi ditetapkan sebagai kelurahan tersendiri guna mendekatkan pelayanan pemerintahan kepada masyarakat. Kini, Kelurahan Poris Jaya membentang seluas &plusmn; 2,52 km&sup2; dan menaungi {{ $totalRw ?? 8 }} Rukun Warga (RW) serta {{ $totalRt ?? 42 }} Rukun Tetangga (RT).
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
                    <div class="w-full max-w-[310px] aspect-[400/380] flex items-center justify-center">
                        <svg viewBox="0 0 400 380" class="w-full h-full" style="font-family: inherit;" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Peta Administratif Kecamatan Batuceper dengan highlight Kelurahan Poris Jaya">
                            <g style="filter: drop-shadow(0 4px 10px rgba(15, 23, 42, 0.08));">
                                {{-- Batusari (Utara) --}}
                                <path d="M140 36 L234 32 L246 92 L188 110 L128 94 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
                                <text x="188" y="75" fill="#FFFFFF" font-size="10.5" font-weight="600" text-anchor="middle">Batusari</text>

                                {{-- Batuceper (Barat Laut) --}}
                                <path d="M76 100 L128 94 L188 110 L180 170 L102 182 L62 142 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
                                <text x="124" y="142" fill="#FFFFFF" font-size="10.5" font-weight="600" text-anchor="middle">Batuceper</text>

                                {{-- Batujaya (Tengah) --}}
                                <path d="M188 110 L246 92 L250 138 L250 188 L180 170 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
                                <text x="217" y="144" fill="#FFFFFF" font-size="10.5" font-weight="600" text-anchor="middle">Batujaya</text>

                                {{-- Kebon Besar (Timur) --}}
                                <path d="M246 92 L342 82 L356 166 L278 184 L250 188 L250 138 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
                                <text x="302" y="138" fill="#FFFFFF" font-size="10" font-weight="600" text-anchor="middle">Kebon Besar</text>

                                {{-- Poris Gaga (Selatan Tengah) --}}
                                <path d="M180 170 L250 188 L262 270 L190 282 L188 250 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
                                <text x="220" y="232" fill="#FFFFFF" font-size="10.5" font-weight="600" text-anchor="middle">Poris Gaga</text>

                                {{-- Poris Gaga Baru (Tenggara) --}}
                                <path d="M188 250 L190 282 L262 270 L278 338 L174 348 L130 304 Z" fill="#94A3B8" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
                                <text x="208" y="314" fill="#FFFFFF" font-size="10" font-weight="600" text-anchor="middle">Poris Gaga Baru</text>

                                {{-- PORIS JAYA (Barat Daya - Highlight Utama Navy, Dirender Terakhir Agar Border Utuh) --}}
                                <path d="M54 188 L102 182 L180 170 L188 250 L130 304 L45 262 Z" fill="#0a2647" stroke="#FFFFFF" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>

                                {{-- Penanda Lokasi Gold pada Poris Jaya --}}
                                <circle cx="118" cy="212" r="11" fill="#e2b86b" fill-opacity="0.18"/>
                                <path d="M118 201C113.58 201 110 204.58 110 209C110 214.5 118 223 118 223C118 223 126 214.5 126 209C126 204.58 122.42 201 118 201Z" fill="#e2b86b"/>
                                <circle cx="118" cy="209" r="3" fill="#0a2647"/>
                                <text x="118" y="246" fill="#e2b86b" font-size="12" font-weight="800" text-anchor="middle">Poris Jaya</text>
                            </g>
                        </svg>
                    </div>

                    {{-- Ringkasan Data Administratif di Bawah Peta --}}
                    <div class="w-full pt-4 mt-2 border-t border-slate-100 grid grid-cols-3 gap-2 text-center">
                        <div>
                            <p class="text-sm font-bold text-[#0a2647]">&plusmn; 2,52 km&sup2;</p>
                            <p class="text-[11px] text-slate-500">Luas Wilayah</p>
                        </div>
                        <div class="border-x border-slate-100">
                            <p class="text-sm font-bold text-[#0a2647]">{{ $totalRw ?? 8 }} RW / {{ $totalRt ?? 42 }} RT</p>
                            <p class="text-[11px] text-slate-500">Cakupan Lingkungan</p>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#0a2647]">15122</p>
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
                <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900 tracking-tight">Layanan Kelurahan</h2>
                <p class="text-sm text-slate-500 mt-1 font-normal">
                    Pilih layanan administrasi kependudukan, surat keterangan, pengaduan warga, dan peminjaman fasilitas Kelurahan Poris Jaya
                </p>
            </div>
            <a href="{{ route('layanan.index') }}" class="text-xs sm:text-sm font-semibold text-[#0a2647] hover:text-[#b58942] transition shrink-0">
                Lihat Katalog Lengkap ({{ $layananList->count() }} Layanan)
            </a>
        </div>

        @php
            $layananBySlug = $layananList->keyBy('slug');
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-y-10 gap-x-6">

            {{-- 1. Surat Keterangan Domisili --}}
            <a href="{{ isset($layananBySlug['surat-keterangan-domisili-warga']) ? route('layanan.show', 'surat-keterangan-domisili-warga') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-sky-100 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                        <rect x="10" y="8" width="22" height="32" rx="2" fill="#3B82F6"/>
                        <rect x="18" y="14" width="20" height="26" rx="2" fill="#93C5FD"/>
                        <rect x="22" y="19" width="12" height="3" rx="1" fill="#1D4ED8"/>
                        <rect x="22" y="25" width="12" height="3" rx="1" fill="#1D4ED8"/>
                        <rect x="22" y="31" width="8" height="3" rx="1" fill="#1D4ED8"/>
                        <circle cx="15" cy="15" r="3" fill="#FBBF24"/>
                    </svg>
                </div>
                <span class="mt-3.5 text-[13.5px] font-normal text-slate-800 group-hover:text-[#0a2647] leading-snug max-w-[150px]">
                    Surat Keterangan Domisili
                </span>
            </a>

            {{-- 2. Surat Keterangan Usaha (SKU) --}}
            <a href="{{ isset($layananBySlug['surat-keterangan-usaha']) ? route('layanan.show', 'surat-keterangan-usaha') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-amber-100 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                        <path d="M8 20L12 10H36L40 20H8Z" fill="#F59E0B"/>
                        <rect x="11" y="20" width="26" height="19" rx="2" fill="#FDE68A"/>
                        <rect x="19" y="26" width="10" height="13" fill="#2563EB"/>
                        <path d="M8 20C8 22.2 9.8 24 12 24C14.2 24 16 22.2 16 20H8Z" fill="#D97706"/>
                        <path d="M20 20C20 22.2 21.8 24 24 24C26.2 24 28 22.2 28 20H20Z" fill="#D97706"/>
                        <path d="M32 20C32 22.2 33.8 24 36 24C38.2 24 40 22.2 40 20H32Z" fill="#D97706"/>
                    </svg>
                </div>
                <span class="mt-3.5 text-[13.5px] font-normal text-slate-800 group-hover:text-[#0a2647] leading-snug max-w-[150px]">
                    Surat Keterangan Usaha (SKU)
                </span>
            </a>

            {{-- 3. Surat Keterangan Tidak Mampu --}}
            <a href="{{ isset($layananBySlug['surat-keterangan-tidak-mampu']) ? route('layanan.show', 'surat-keterangan-tidak-mampu') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-emerald-100 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="15" r="6" fill="#10B981"/>
                        <path d="M13 34C13 28.5 17.9 24 24 24C30.1 24 35 28.5 35 34V37H13V34Z" fill="#34D399"/>
                        <path d="M24 22L27 25L24 28L21 25L24 22Z" fill="#FBBF24"/>
                        <circle cx="13" cy="19" r="4" fill="#059669"/>
                        <circle cx="35" cy="19" r="4" fill="#059669"/>
                    </svg>
                </div>
                <span class="mt-3.5 text-[13.5px] font-normal text-slate-800 group-hover:text-[#0a2647] leading-snug max-w-[150px]">
                    Surat Keterangan Tidak Mampu
                </span>
            </a>

            {{-- 4. Surat Pengantar SKCK --}}
            <a href="{{ isset($layananBySlug['surat-pengantar-skck']) ? route('layanan.show', 'surat-pengantar-skck') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-indigo-100 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                        <path d="M24 8L37 13V23C37 31.5 31.4 38.8 24 41C16.6 38.8 11 31.5 11 23V13L24 8Z" fill="#4F46E5"/>
                        <path d="M24 12L33 15.5V23C33 29.2 29.1 34.6 24 36.5V12Z" fill="#818CF8"/>
                        <path d="M19 24L22.5 27.5L29.5 20.5" stroke="#FBBF24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span class="mt-3.5 text-[13.5px] font-normal text-slate-800 group-hover:text-[#0a2647] leading-snug max-w-[150px]">
                    Surat Pengantar SKCK
                </span>
            </a>

            {{-- 5. Surat Keterangan Belum Menikah --}}
            <a href="{{ isset($layananBySlug['surat-keterangan-belum-menikah']) ? route('layanan.show', 'surat-keterangan-belum-menikah') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-rose-100 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                        <rect x="11" y="9" width="26" height="30" rx="3" fill="#F43F5E"/>
                        <rect x="15" y="13" width="18" height="22" rx="1.5" fill="#FFE4E6"/>
                        <circle cx="24" cy="21" r="4" fill="#FB7185"/>
                        <path d="M18 31C18 28.2 20.7 26 24 26C27.3 26 30 28.2 30 31H18Z" fill="#E11D48"/>
                    </svg>
                </div>
                <span class="mt-3.5 text-[13.5px] font-normal text-slate-800 group-hover:text-[#0a2647] leading-snug max-w-[150px]">
                    Surat Keterangan Belum Menikah
                </span>
            </a>

            {{-- 6. Surat Keterangan Kematian --}}
            <a href="{{ isset($layananBySlug['surat-keterangan-kematian']) ? route('layanan.show', 'surat-keterangan-kematian') : route('layanan.index') }}" class="group flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-teal-100 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                        <rect x="12" y="8" width="24" height="32" rx="3" fill="#0D9488"/>
                        <rect x="16" y="14" width="16" height="3" rx="1" fill="#99F6E4"/>
                        <rect x="16" y="20" width="16" height="3" rx="1" fill="#99F6E4"/>
                        <rect x="16" y="26" width="10" height="3" rx="1" fill="#99F6E4"/>
                        <circle cx="31" cy="32" r="5" fill="#FBBF24"/>
                    </svg>
                </div>
                <span class="mt-3.5 text-[13.5px] font-normal text-slate-800 group-hover:text-[#0a2647] leading-snug max-w-[150px]">
                    Surat Keterangan Kematian
                </span>
            </a>

            {{-- 7. Lacak Status Permohonan --}}
            <a href="{{ route('tracking') }}" class="group flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-blue-100 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                        <rect x="10" y="10" width="22" height="28" rx="2" fill="#93C5FD"/>
                        <circle cx="27" cy="26" r="8" fill="#1D4ED8" stroke="#FFFFFF" stroke-width="2"/>
                        <path d="M33 32L38 37" stroke="#F59E0B" stroke-width="3.5" stroke-linecap="round"/>
                        <rect x="14" y="15" width="10" height="2.5" rx="1" fill="#1E40AF"/>
                        <rect x="14" y="20" width="7" height="2.5" rx="1" fill="#1E40AF"/>
                    </svg>
                </div>
                <span class="mt-3.5 text-[13.5px] font-normal text-slate-800 group-hover:text-[#0a2647] leading-snug max-w-[150px]">
                    Lacak Status Permohonan
                </span>
            </a>

            {{-- 8. Verifikasi Dokumen Surat --}}
            <a href="{{ route('verifikasi.surat') }}" class="group flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-lime-100 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                        <rect x="11" y="9" width="22" height="29" rx="2" fill="#65A30D"/>
                        <rect x="15" y="14" width="14" height="2.5" rx="1" fill="#ECFCCB"/>
                        <rect x="15" y="19" width="14" height="2.5" rx="1" fill="#ECFCCB"/>
                        <circle cx="32" cy="31" r="8" fill="#F59E0B"/>
                        <path d="M28.5 31L31 33.5L35.5 29" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span class="mt-3.5 text-[13.5px] font-normal text-slate-800 group-hover:text-[#0a2647] leading-snug max-w-[150px]">
                    Verifikasi Dokumen Surat
                </span>
            </a>

            {{-- 9. Layanan Pengaduan Warga --}}
            <a href="{{ auth()->check() && auth()->user()->isWarga() ? route('warga.pengaduan.create') : route('login') }}" class="group flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-red-100 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                        <path d="M14 21L32 13V33L14 25V21Z" fill="#EF4444"/>
                        <rect x="10" y="20" width="5" height="7" rx="1.5" fill="#1E3A8A"/>
                        <path d="M14 27L17 35H13L11 27H14Z" fill="#F59E0B"/>
                        <path d="M35 18C36.8 19.8 36.8 26.2 35 28" stroke="#EF4444" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="mt-3.5 text-[13.5px] font-normal text-slate-800 group-hover:text-[#0a2647] leading-snug max-w-[150px]">
                    Layanan Pengaduan Warga
                </span>
            </a>

            {{-- 10. Peminjaman Sarana & Fasilitas --}}
            <a href="{{ auth()->check() && auth()->user()->isWarga() ? route('warga.peminjaman.katalog') : route('login') }}" class="group flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-orange-100 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                        <path d="M24 9L38 16H10L24 9Z" fill="#EA580C"/>
                        <rect x="13" y="18" width="4" height="14" fill="#FB923C"/>
                        <rect x="22" y="18" width="4" height="14" fill="#FB923C"/>
                        <rect x="31" y="18" width="4" height="14" fill="#FB923C"/>
                        <rect x="10" y="33" width="28" height="4" rx="1" fill="#9A3412"/>
                        <circle cx="24" cy="13" r="1.5" fill="#FDE68A"/>
                    </svg>
                </div>
                <span class="mt-3.5 text-[13.5px] font-normal text-slate-800 group-hover:text-[#0a2647] leading-snug max-w-[150px]">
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
            <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900 tracking-tight">
                Berita Terbaru
            </h2>
            <p class="text-sm text-slate-500 mt-1 font-normal">
                Liputan kegiatan pemerintahan, pembangunan wilayah, dan kemasyarakatan Kelurahan Poris Jaya
            </p>
        </div>

        <div class="relative flex flex-col lg:flex-row items-stretch">
            
            {{-- Blok Navy Instansi di Sisi Kiri --}}
            <div class="lg:w-[42%] bg-[#0a2647] rounded-2xl p-8 sm:p-10 lg:pr-24 text-white flex flex-col items-center justify-center text-center min-h-[360px] lg:min-h-[420px] relative z-0">
                <div class="w-14 h-14 rounded-full bg-white text-[#0a2647] flex items-center justify-center mb-5 shadow-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <p class="text-sm sm:text-[15px] text-slate-200 leading-relaxed max-w-xs mb-7 font-normal">
                    Informasi terkini tentang apa yang terjadi di lingkungan pemerintahan dan masyarakat Kelurahan Poris Jaya
                </p>
                <a href="{{ route('berita') }}" class="px-6 py-2.5 rounded-lg border border-white/70 hover:bg-white hover:text-[#0a2647] text-white text-xs font-semibold uppercase tracking-wider transition">
                    Indeks Berita Terbaru
                </a>
            </div>

            {{-- Track Kartu Berita (Overlap ke Atas Blok Navy) --}}
            <div class="lg:w-[68%] lg:-ml-16 mt-6 lg:mt-0 flex items-center relative z-10">
                
                {{-- Tombol Geser Kiri --}}
                <button type="button" id="news-prev" class="hidden sm:flex absolute -left-5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white text-slate-700 hover:text-[#0a2647] shadow-lg border border-slate-200 items-center justify-center transition cursor-pointer" aria-label="Berita sebelumnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>

                {{-- Container Scroll Horizontal Kartu Berita --}}
                <div id="news-carousel" class="w-full flex gap-5 overflow-x-auto scroll-smooth no-scrollbar py-3 px-1">
                    @forelse($beritaTerbaru as $b)
                        @php
                            $imgSrc = $b->gambar
                                ? (str_starts_with($b->gambar, 'galeri/') ? asset('images/' . $b->gambar) : asset('storage/' . $b->gambar))
                                : asset('images/galeri/pelayanan.jpg');
                        @endphp
                        <a href="{{ route('berita.detail', $b->slug) }}" class="min-w-[290px] sm:min-w-[340px] max-w-[340px] rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex flex-col bg-[#144272] text-white group shrink-0">
                            <div class="h-52 bg-slate-200 overflow-hidden relative">
                                <img src="{{ $imgSrc }}" alt="{{ $b->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-5 bg-[#144272]">
                                <h3 class="text-sm sm:text-[15px] font-semibold text-white leading-snug line-clamp-3 group-hover:text-[#e2b86b] transition-colors">
                                    {{ $b->judul }}
                                </h3>
                                <div class="pt-2 flex items-center justify-between text-[11px] text-slate-200 font-normal">
                                    <span>{{ $b->published_at ? $b->published_at->translatedFormat('l') : 'Poris Jaya' }}</span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-[#e2b86b]"></span>
                                        {{ $b->published_at ? $b->published_at->translatedFormat('d F Y') : '-' }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-[#e2b86b]"></span>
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
                <button type="button" id="news-next" class="hidden sm:flex absolute -right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white text-slate-700 hover:text-[#0a2647] shadow-lg border border-slate-200 items-center justify-center transition cursor-pointer" aria-label="Berita berikutnya">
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
                        <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900 tracking-tight">Pengumuman</h2>
                        <p class="text-sm text-slate-500 mt-1 font-normal">Informasi dan surat edaran resmi kelurahan</p>
                    </div>
                    <a href="{{ route('pengumuman') }}" class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition shrink-0">
                        Semua Pengumuman
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($pengumumanTerbaru ?? [] as $p)
                        <a href="{{ route('berita.detail', $p->slug) }}" class="group flex items-start gap-4 py-4 first:pt-0 last:pb-0">
                            <div class="w-12 h-12 rounded-xl bg-[#0a2647] text-white flex flex-col items-center justify-center shrink-0">
                                <span class="text-sm font-bold leading-none">{{ $p->published_at ? $p->published_at->format('d') : '15' }}</span>
                                <span class="text-[10px] uppercase font-medium text-[#e2b86b] mt-0.5">{{ $p->published_at ? $p->published_at->translatedFormat('M') : 'Nov' }}</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-sm font-semibold text-slate-900 group-hover:text-[#0a2647] transition-colors leading-snug">
                                    {{ $p->judul }}
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed font-normal">
                                    {{ $p->ringkasan ?? Str::limit(strip_tags($p->konten), 90) }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <div class="flex items-start gap-4 py-3.5 first:pt-0">
                            <div class="w-12 h-12 rounded-xl bg-[#0a2647] text-white flex flex-col items-center justify-center shrink-0">
                                <span class="text-[10px] font-bold uppercase text-[#e2b86b]">INFO</span>
                                <span class="text-[10px] text-white/90 mt-0.5">RESMI</span>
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
                            <div class="w-12 h-12 rounded-xl bg-[#144272] text-white flex flex-col items-center justify-center shrink-0">
                                <span class="text-[10px] font-bold uppercase text-[#e2b86b]">EDARAN</span>
                                <span class="text-[10px] text-white/90 mt-0.5">WARGA</span>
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
                            <div class="w-12 h-12 rounded-xl bg-[#b58942] text-white flex flex-col items-center justify-center shrink-0">
                                <span class="text-[10px] font-bold uppercase">AGENDA</span>
                                <span class="text-[10px] text-white/90 mt-0.5">RUTIN</span>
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
                        <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900 tracking-tight">Galeri Kegiatan</h2>
                        <p class="text-sm text-slate-500 mt-1 font-normal">Dokumentasi kegiatan pemerintahan dan masyarakat Poris Jaya</p>
                    </div>
                    <a href="{{ route('galeri') }}" class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition shrink-0">
                        Lihat Semua Galeri
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    {{-- Foto Utama Besar (7 Kolom) --}}
                    <a href="{{ route('galeri') }}" class="sm:col-span-7 group relative rounded-2xl overflow-hidden min-h-[260px] sm:min-h-[310px] block">
                        <img src="{{ asset('images/galeri/pelayanan.jpg') }}" alt="Pelayanan Administrasi Terpadu" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-5 text-white">
                            <span class="px-2.5 py-0.5 rounded bg-[#b58942] text-white text-[10px] font-semibold uppercase tracking-wider">Pelayanan Publik</span>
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
                                <span class="text-[10px] font-semibold text-[#e2b86b] uppercase">Kewilayahan</span>
                                <h3 class="text-xs sm:text-sm font-semibold leading-snug">Kerja Bakti Gotong Royong Lingkungan</h3>
                            </div>
                        </a>

                        <a href="{{ route('galeri') }}" class="group relative rounded-2xl overflow-hidden h-36 sm:h-[147px] block">
                            <img src="{{ asset('images/galeri/sosialisasi.jpg') }}" alt="Sosialisasi Program" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                                <span class="text-[10px] font-semibold text-[#e2b86b] uppercase">Kemasyarakatan</span>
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
