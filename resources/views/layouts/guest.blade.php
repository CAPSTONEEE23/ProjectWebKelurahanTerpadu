<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal Resmi' }} — Kelurahan Poris Jaya</title>
    <meta name="description" content="Website Resmi Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang, Provinsi Banten.">

    {{-- Favicon Logo Resmi Kota Tangerang / Poris Jaya --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Smooth transitions for navbar elements */
        #main-navbar {
            transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        #main-navbar .nav-brand-title,
        #main-navbar .nav-brand-sub,
        #main-navbar .nav-link-item,
        #main-navbar .nav-btn-track,
        #main-navbar .nav-btn-login,
        #main-navbar .nav-btn-register,
        #main-navbar .nav-mobile-btn,
        #main-navbar .nav-divider {
            transition: all 0.25s ease;
        }

        /* State 1: Transparent Navbar (Home page at scroll top) */
        #main-navbar.nav-transparent {
            background: linear-gradient(to bottom, rgba(10, 38, 71, 0.65) 0%, rgba(10, 38, 71, 0.2) 75%, transparent 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: none;
        }
        #main-navbar.nav-transparent .nav-brand-title {
            color: #ffffff;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }
        #main-navbar.nav-transparent .nav-brand-sub {
            color: rgba(226, 232, 240, 0.9);
        }
        #main-navbar.nav-transparent .nav-link-item {
            color: rgba(255, 255, 255, 0.92);
        }
        #main-navbar.nav-transparent .nav-link-item:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.15);
        }
        #main-navbar.nav-transparent .nav-link-active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.22);
            font-weight: 700;
        }
        #main-navbar.nav-transparent .nav-btn-track {
            background-color: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            backdrop-filter: blur(4px);
        }
        #main-navbar.nav-transparent .nav-btn-track:hover {
            background-color: rgba(255, 255, 255, 0.28);
            border-color: rgba(255, 255, 255, 0.6);
        }
        #main-navbar.nav-transparent .nav-btn-login {
            color: #ffffff;
        }
        #main-navbar.nav-transparent .nav-btn-login:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }
        #main-navbar.nav-transparent .nav-btn-register {
            background-color: #ffffff;
            color: #0a2647;
            border: 1px solid #ffffff;
        }
        #main-navbar.nav-transparent .nav-btn-register:hover {
            background-color: #f8fafc;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        #main-navbar.nav-transparent .nav-mobile-btn {
            color: #ffffff;
        }
        #main-navbar.nav-transparent .nav-divider {
            background-color: rgba(255, 255, 255, 0.25);
        }

        /* State 2: Solid / Scrolled Navbar */
        #main-navbar.nav-scrolled,
        #main-navbar.nav-solid {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid #f1f5f9;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        #main-navbar.nav-scrolled .nav-brand-title,
        #main-navbar.nav-solid .nav-brand-title {
            color: #0a2647;
            text-shadow: none;
        }
        #main-navbar.nav-scrolled .nav-brand-sub,
        #main-navbar.nav-solid .nav-brand-sub {
            color: #94a3b8;
        }
        #main-navbar.nav-scrolled .nav-link-item,
        #main-navbar.nav-solid .nav-link-item {
            color: #334155;
        }
        #main-navbar.nav-scrolled .nav-link-item:hover,
        #main-navbar.nav-solid .nav-link-item:hover {
            color: #0a2647;
            background-color: #f8fafc;
        }
        #main-navbar.nav-scrolled .nav-link-active,
        #main-navbar.nav-solid .nav-link-active {
            color: #0a2647;
            background-color: #eff6ff;
            font-weight: 700;
        }
        #main-navbar.nav-scrolled .nav-btn-track,
        #main-navbar.nav-solid .nav-btn-track {
            background-color: #059669;
            color: #ffffff;
            border: 1px solid transparent;
        }
        #main-navbar.nav-scrolled .nav-btn-track:hover,
        #main-navbar.nav-solid .nav-btn-track:hover {
            background-color: #047857;
        }
        #main-navbar.nav-scrolled .nav-btn-login,
        #main-navbar.nav-solid .nav-btn-login {
            color: #0a2647;
        }
        #main-navbar.nav-scrolled .nav-btn-login:hover,
        #main-navbar.nav-solid .nav-btn-login:hover {
            background-color: #f8fafc;
        }
        #main-navbar.nav-scrolled .nav-btn-register,
        #main-navbar.nav-solid .nav-btn-register {
            background-color: #eff6ff;
            color: #0a2647;
            border: 1px solid #bfdbfe;
        }
        #main-navbar.nav-scrolled .nav-btn-register:hover,
        #main-navbar.nav-solid .nav-btn-register:hover {
            background-color: #dbeafe;
        }
        #main-navbar.nav-scrolled .nav-mobile-btn,
        #main-navbar.nav-solid .nav-mobile-btn {
            color: #334155;
        }
        #main-navbar.nav-scrolled .nav-divider,
        #main-navbar.nav-solid .nav-divider {
            background-color: #e2e8f0;
        }
    </style>
</head>
<body class="bg-white text-gray-800 flex flex-col min-h-screen" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    {{-- ========== MAIN UNIFIED NAVBAR (FIXED STICKY) ========== --}}
    <header id="main-navbar" class="fixed top-0 left-0 right-0 z-50 {{ request()->routeIs('home') ? 'nav-transparent' : 'nav-solid' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-[72px]">
                
                {{-- Logo & Brand Identity --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-10 h-10 sm:w-11 sm:h-11 object-contain transition-transform group-hover:scale-105 drop-shadow-md">
                    <div class="leading-tight">
                        <p class="nav-brand-sub text-[9px] sm:text-[10px] font-bold uppercase tracking-widest">Pemerintah Kota Tangerang</p>
                        <h1 class="nav-brand-title text-base sm:text-lg font-extrabold tracking-tight">Kelurahan Poris Jaya</h1>
                    </div>
                </a>

                {{-- Desktop Menu Links --}}
                <nav class="hidden lg:flex items-center gap-1 text-[13px] font-semibold">
                    {{-- Beranda --}}
                    <a href="{{ route('home') }}"
                       class="nav-link-item px-3.5 py-2 rounded-lg {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">
                        Beranda
                    </a>

                    {{-- Profil (Dropdown) --}}
                    <div class="relative group">
                        <button class="nav-link-item px-3.5 py-2 rounded-lg flex items-center gap-1 {{ request()->routeIs('profil*') ? 'nav-link-active' : '' }}">
                            Profil
                            <svg class="w-3.5 h-3.5 opacity-70 transition-transform group-hover:rotate-180 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="hidden group-hover:block absolute left-0 top-full pt-1.5 z-50">
                            <div class="bg-white shadow-xl rounded-xl border border-gray-100 min-w-[220px] py-1.5 text-gray-700">
                                <a href="{{ route('profil') }}" class="block px-4 py-2 text-[13px] hover:bg-blue-50 hover:text-[#0a2647] font-medium transition">Tentang Kelurahan</a>
                                <a href="{{ route('profil.visi-misi') }}" class="block px-4 py-2 text-[13px] hover:bg-blue-50 hover:text-[#0a2647] font-medium transition">Sejarah, Visi & Misi</a>
                                <a href="{{ route('profil.struktur') }}" class="block px-4 py-2 text-[13px] hover:bg-blue-50 hover:text-[#0a2647] font-medium transition">Struktur Organisasi</a>
                                <a href="{{ route('profil.tupoksi') }}" class="block px-4 py-2 text-[13px] hover:bg-blue-50 hover:text-[#0a2647] font-medium transition">Tupoksi</a>
                                <a href="{{ route('profil.program') }}" class="block px-4 py-2 text-[13px] hover:bg-blue-50 hover:text-[#0a2647] font-medium transition">Program & Kegiatan</a>
                            </div>
                        </div>
                    </div>

                    {{-- Layanan Publik (Dropdown) --}}
                    <div class="relative group">
                        <button class="nav-link-item px-3.5 py-2 rounded-lg flex items-center gap-1 {{ request()->routeIs('layanan*', 'tracking*') ? 'nav-link-active' : '' }}">
                            Layanan Publik
                            <svg class="w-3.5 h-3.5 opacity-70 transition-transform group-hover:rotate-180 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="hidden group-hover:block absolute left-0 top-full pt-1.5 z-50">
                            <div class="bg-white shadow-xl rounded-xl border border-gray-100 min-w-[200px] py-1.5 text-gray-700">
                                <a href="{{ route('layanan.index') }}" class="block px-4 py-2 text-[13px] hover:bg-blue-50 hover:text-[#0a2647] font-medium transition">Katalog Layanan</a>
                                <a href="{{ route('tracking') }}" class="block px-4 py-2 text-[13px] hover:bg-blue-50 hover:text-[#0a2647] font-medium transition">Lacak Status Berkas</a>
                            </div>
                        </div>
                    </div>

                    {{-- Berita --}}
                    <a href="{{ route('berita') }}"
                       class="nav-link-item px-3.5 py-2 rounded-lg {{ request()->routeIs('berita*') ? 'nav-link-active' : '' }}">
                        Berita
                    </a>

                    {{-- Galeri --}}
                    <a href="{{ route('galeri') }}"
                       class="nav-link-item px-3.5 py-2 rounded-lg {{ request()->routeIs('galeri*') ? 'nav-link-active' : '' }}">
                        Galeri
                    </a>

                    {{-- Pengumuman --}}
                    <a href="{{ route('pengumuman') }}"
                       class="nav-link-item px-3.5 py-2 rounded-lg {{ request()->routeIs('pengumuman*') ? 'nav-link-active' : '' }}">
                        Pengumuman
                    </a>

                    {{-- Kontak --}}
                    <a href="{{ route('kontak') }}"
                       class="nav-link-item px-3.5 py-2 rounded-lg {{ request()->routeIs('kontak*') ? 'nav-link-active' : '' }}">
                        Kontak
                    </a>
                </nav>

                {{-- Right Action Buttons (Lacak Berkas & Auth) --}}
                <div class="hidden lg:flex items-center gap-2">
                    <a href="{{ route('tracking') }}" class="nav-btn-track flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-lg transition shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Lacak Berkas
                    </a>

                    <div class="h-5 w-px nav-divider mx-1"></div>

                    @auth
                        @php
                            $roleName = auth()->user()->role->nama_role ?? 'warga';
                            $dashboardUrl = match($roleName) {
                                'admin' => route('admin.dashboard'),
                                'petugas' => route('petugas.dashboard'),
                                'lurah' => route('lurah.dashboard'),
                                'rt_rw' => route('rtrw.dashboard'),
                                default => route('warga.dashboard'),
                            };
                        @endphp
                        <a href="{{ $dashboardUrl }}" class="flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-white bg-[#0a2647] hover:bg-[#144272] rounded-lg transition shadow-xs">
                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" title="Keluar" class="p-2 nav-btn-login rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-btn-login px-3 py-2 text-xs font-bold rounded-lg transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="nav-btn-register px-3.5 py-2 text-xs font-bold rounded-lg transition">
                            Daftar
                        </a>
                    @endauth
                </div>

                {{-- Mobile Hamburger Button --}}
                <div class="flex lg:hidden items-center">
                    <button id="mobile-menu-btn" class="nav-mobile-btn p-2 rounded-lg transition" aria-label="Toggle menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>

            </div>
        </div>

        {{-- Mobile Drawer Menu --}}
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-gray-100 px-4 py-4 space-y-1 text-sm font-semibold shadow-xl">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-gray-800 hover:bg-blue-50 hover:text-[#0a2647]">Beranda</a>
            <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Profil</p>
            <a href="{{ route('profil') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Tentang Kelurahan</a>
            <a href="{{ route('profil.visi-misi') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Sejarah, Visi & Misi</a>
            <a href="{{ route('profil.struktur') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Struktur Organisasi</a>
            <a href="{{ route('profil.tupoksi') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Tupoksi</a>
            <a href="{{ route('profil.program') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Program & Kegiatan</a>
            <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Layanan Publik</p>
            <a href="{{ route('layanan.index') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Katalog Layanan</a>
            <a href="{{ route('tracking') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Lacak Status Berkas</a>
            <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Informasi & Kontak</p>
            <a href="{{ route('berita') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Berita</a>
            <a href="{{ route('galeri') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Galeri</a>
            <a href="{{ route('pengumuman') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Pengumuman</a>
            <a href="{{ route('kontak') }}" class="block px-3 py-1.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-[#0a2647] text-xs">Kontak</a>
            
            <div class="pt-3 mt-2 border-t border-gray-100 flex flex-col gap-2">
                <a href="{{ route('tracking') }}" class="w-full text-center px-4 py-2.5 font-bold rounded-lg bg-emerald-600 text-white text-xs flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Lacak Berkas
                </a>

                @auth
                    @php
                        $roleName = auth()->user()->role->nama_role ?? 'warga';
                        $dashboardUrl = match($roleName) {
                            'admin' => route('admin.dashboard'),
                            'petugas' => route('petugas.dashboard'),
                            default => route('warga.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashboardUrl }}" class="w-full text-center px-4 py-2 font-bold rounded-lg bg-[#0a2647] text-white text-xs flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Ke Dashboard ({{ ucfirst($roleName) }})
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-center px-4 py-2 font-medium rounded-lg text-rose-600 hover:bg-rose-50 text-xs">
                            Keluar
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('login') }}" class="text-center px-3 py-2 font-bold rounded-lg border border-gray-200 text-[#0a2647] hover:bg-gray-50 text-xs">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-center px-3 py-2 font-bold rounded-lg bg-blue-50 text-[#0a2647] border border-blue-200 hover:bg-blue-100 text-xs">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    {{-- ========== MAIN CONTENT ========== --}}
    <main class="flex-1 {{ request()->routeIs('home') ? '' : 'pt-16 sm:pt-[72px]' }}">
        @yield('content')
    </main>

    {{-- ========== FOOTER ========== --}}
    <footer class="bg-[#0a2647] text-white pt-14 pb-10 border-t border-blue-900/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
                
                {{-- 1. Identitas Kelurahan & Alamat --}}
                <div class="lg:col-span-4">
                    <div class="flex items-start gap-4">
                        <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-14 h-14 sm:w-16 sm:h-16 object-contain shrink-0 drop-shadow-md">
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-white leading-tight">
                                Kelurahan Poris Jaya
                            </h3>
                            <p class="text-xs text-blue-200 font-medium mt-0.5">
                                Pemerintah Kota Tangerang
                            </p>
                            <p class="text-xs text-gray-300 mt-2.5 leading-relaxed">
                                Jl. Poris Jaya Raya No. 1, Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang, Provinsi Banten, 15122
                            </p>
                            <p class="text-xs font-bold text-white mt-3.5">
                                Kode Wilayah: <span class="text-blue-300 font-mono tracking-wide">36.71.04.1001</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 2. Hubungi Kami --}}
                <div class="lg:col-span-3">
                    <h4 class="text-sm font-bold text-white tracking-wide uppercase mb-4 pb-1 border-b border-white/10">
                        Hubungi Kami
                    </h4>
                    <ul class="space-y-3 text-xs text-gray-300">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-blue-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:0215579876" class="hover:text-white transition font-medium">(021) 557-9876</a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="hover:text-white transition font-medium">+62 812-3456-7890</a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-blue-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:kelurahan.porisjaya@tangerangkota.go.id" class="hover:text-white transition break-all">kelurahan.porisjaya@tangerangkota.go.id</a>
                        </li>
                    </ul>

                    {{-- Media Sosial --}}
                    <div class="flex items-center gap-2.5 mt-5">
                        <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-pink-600 text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-blue-600 text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                        </a>
                        <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-red-600 text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- 3. Nomor Telepon Penting --}}
                <div class="lg:col-span-3">
                    <h4 class="text-sm font-bold text-white tracking-wide uppercase mb-4 pb-1 border-b border-white/10">
                        Nomor Telepon Penting
                    </h4>
                    <ul class="space-y-2.5 text-xs">
                        <li>
                            <a href="tel:112" class="text-white hover:text-blue-300 font-semibold underline decoration-white/40 hover:decoration-blue-300 transition">
                                TANGERANG SIAGA 112
                            </a>
                            <span class="block text-[11px] text-gray-400">Panggilan Darurat Bebas Pulsa</span>
                        </li>
                        <li>
                            <a href="tel:119" class="text-white hover:text-blue-300 font-semibold underline decoration-white/40 hover:decoration-blue-300 transition">
                                AMBULANS KOTA TANGERANG
                            </a>
                            <span class="block text-[11px] text-gray-400">119 / (021) 5573-4444 (Gratis)</span>
                        </li>
                        <li>
                            <a href="tel:0215523211" class="text-white hover:text-blue-300 font-semibold underline decoration-white/40 hover:decoration-blue-300 transition">
                                POLSEK BATUCEPER
                            </a>
                            <span class="block text-[11px] text-gray-400">(021) 552-3211</span>
                        </li>
                        <li>
                            <a href="tel:113" class="text-white hover:text-blue-300 font-semibold underline decoration-white/40 hover:decoration-blue-300 transition">
                                PEMADAM KEBAKARAN
                            </a>
                            <span class="block text-[11px] text-gray-400">113 / (021) 558-2144</span>
                        </li>
                        <li>
                            <a href="tel:0215579876" class="text-white hover:text-blue-300 font-semibold underline decoration-white/40 hover:decoration-blue-300 transition">
                                PUSKESMAS PORIS JAYA
                            </a>
                            <span class="block text-[11px] text-gray-400">Pelayanan Kesehatan Warga</span>
                        </li>
                        <li>
                            <a href="{{ route('kontak') }}" class="text-white hover:text-blue-300 font-semibold underline decoration-white/40 hover:decoration-blue-300 transition">
                                BABINSA &amp; BHABINKAMTIBMAS
                            </a>
                            <span class="block text-[11px] text-gray-400">Keamanan &amp; Ketertiban Poris Jaya</span>
                        </li>
                    </ul>
                </div>

                {{-- 4. Jelajahi --}}
                <div class="lg:col-span-2">
                    <h4 class="text-sm font-bold text-white tracking-wide uppercase mb-4 pb-1 border-b border-white/10">
                        Jelajahi
                    </h4>
                    <ul class="space-y-2.5 text-xs">
                        <li>
                            <a href="{{ route('layanan.index') }}" class="text-white hover:text-blue-300 underline decoration-white/40 hover:decoration-blue-300 transition font-medium">
                                Administrasi Online
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tracking') }}" class="text-white hover:text-blue-300 underline decoration-white/40 hover:decoration-blue-300 transition font-medium">
                                Lacak Berkas
                            </a>
                        </li>
                        <li>
                            <a href="https://tangerangkota.go.id" target="_blank" rel="noopener" class="text-white hover:text-blue-300 underline decoration-white/40 hover:decoration-blue-300 transition font-medium">
                                Pemkot Tangerang
                            </a>
                        </li>
                        <li>
                            <a href="https://disdukcapil.tangerangkota.go.id" target="_blank" rel="noopener" class="text-white hover:text-blue-300 underline decoration-white/40 hover:decoration-blue-300 transition font-medium">
                                Disdukcapil Tangerang
                            </a>
                        </li>
                        <li>
                            <a href="https://cekdptonline.kpu.go.id" target="_blank" rel="noopener" class="text-white hover:text-blue-300 underline decoration-white/40 hover:decoration-blue-300 transition font-medium">
                                Cek DPT Online
                            </a>
                        </li>
                        <li>
                            <a href="https://cekbansos.kemensos.go.id" target="_blank" rel="noopener" class="text-white hover:text-blue-300 underline decoration-white/40 hover:decoration-blue-300 transition font-medium">
                                Cek Bansos Kemensos
                            </a>
                        </li>
                        <li>
                            <a href="https://www.lapor.go.id" target="_blank" rel="noopener" class="text-white hover:text-blue-300 underline decoration-white/40 hover:decoration-blue-300 transition font-medium">
                                Layanan LAPOR!
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            {{-- Baris Hak Cipta & Info Sistem --}}
            <div class="pt-8 mt-10 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-blue-200/70">
                <p>&copy; {{ date('Y') }} Kelurahan Poris Jaya — Pemerintah Kota Tangerang. Hak Cipta Dilindungi.</p>
                <p class="text-[11px] text-blue-300/60">Sistem Informasi &amp; Pelayanan Administrasi Warga Terpadu</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            const isHidden = menu.classList.contains('hidden');
            menu.classList.toggle('hidden');
            
            // If opening mobile menu on transparent navbar, ensure navbar background is visible
            const navbar = document.getElementById('main-navbar');
            if (navbar && navbar.classList.contains('nav-transparent') && isHidden) {
                navbar.classList.add('bg-white/95', 'backdrop-blur-md');
            } else if (navbar && navbar.classList.contains('nav-transparent') && !isHidden && window.scrollY <= 30) {
                navbar.classList.remove('bg-white/95', 'backdrop-blur-md');
            }
        });

        @if(request()->routeIs('home'))
        (function() {
            const navbar = document.getElementById('main-navbar');
            if (!navbar) return;

            function updateNavbar() {
                if (window.scrollY > 30) {
                    navbar.classList.remove('nav-transparent');
                    navbar.classList.add('nav-scrolled');
                } else {
                    navbar.classList.add('nav-transparent');
                    navbar.classList.remove('nav-scrolled');
                }
            }

            window.addEventListener('scroll', updateNavbar, { passive: true });
            updateNavbar();
        })();
        @endif
    </script>
    @include('components.confirm-modal')
</body>
</html>
