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
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        /* Nav Link Base Style with Underline Indicator Line (No AI-like full block background) */
        #main-navbar .nav-link-item {
            position: relative;
            padding: 8px 12px;
            font-size: 13.5px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            color: #334155;
            background: transparent !important;
            transition: color 0.2s ease;
        }
        #main-navbar .nav-link-item:hover {
            color: #0a2647;
        }
        /* Sleek indicator line under active / hovered link */
        #main-navbar .nav-link-item::after {
            content: '';
            position: absolute;
            bottom: 0px;
            left: 12px;
            right: 12px;
            height: 2.5px;
            background-color: transparent;
            border-radius: 9999px;
            transition: all 0.2s ease;
        }
        #main-navbar .nav-link-item:hover::after {
            background-color: rgba(181, 137, 66, 0.45);
        }
        #main-navbar .nav-link-active {
            color: #0a2647 !important;
            font-weight: 700;
        }
        #main-navbar .nav-link-active::after {
            background-color: #b58942 !important; /* Warm Amber Gold */
        }

        /* Action Button */
        #main-navbar .nav-btn-action {
            background-color: #b58942;
            color: #ffffff;
            border: 1px solid #b58942;
            box-shadow: 0 1px 2px rgba(181, 137, 66, 0.3);
            transition: all 0.2s ease;
        }
        #main-navbar .nav-btn-action:hover {
            background-color: #a07736;
            border-color: #a07736;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased flex flex-col min-h-screen" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    {{-- ========== MAIN UNIFIED NAVBAR (SOLID WHITE STICKY) ========== --}}
    <header id="main-navbar" class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-slate-200/90 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-[72px]">
                
                {{-- Logo & Brand Identity --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-10 h-10 sm:w-11 sm:h-11 object-contain transition-transform group-hover:scale-105 drop-shadow-2xs">
                    <div class="leading-tight">
                        <p class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-widest">Pemerintah Kota Tangerang</p>
                        <h1 class="text-base sm:text-lg font-extrabold text-[#0a2647] tracking-tight">Kelurahan Poris Jaya</h1>
                    </div>
                </a>

                {{-- Desktop Menu Links --}}
                <nav class="hidden lg:flex items-center gap-1 font-semibold">
                    {{-- Beranda --}}
                    <a href="{{ route('home') }}"
                       class="nav-link-item {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">
                        Beranda
                    </a>

                    {{-- Profil (Dropdown) --}}
                    <div class="relative group">
                        <button class="nav-link-item flex items-center gap-1 cursor-pointer {{ request()->routeIs('profil*') ? 'nav-link-active' : '' }}">
                            Profil
                            <svg class="w-3.5 h-3.5 opacity-70 transition-transform group-hover:rotate-180 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="hidden group-hover:block absolute left-0 top-full pt-1.5 z-50">
                            <div class="bg-white shadow-xl rounded-2xl border border-slate-100 min-w-[220px] py-1.5 text-slate-700">
                                <a href="{{ route('profil') }}" class="block px-4 py-2 text-[13px] {{ request()->routeIs('profil') && !request()->routeIs('profil.*') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Tentang Kelurahan</a>
                                <a href="{{ route('profil.visi-misi') }}" class="block px-4 py-2 text-[13px] {{ request()->routeIs('profil.visi-misi') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Sejarah, Visi & Misi</a>
                                <a href="{{ route('profil.struktur') }}" class="block px-4 py-2 text-[13px] {{ request()->routeIs('profil.struktur') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Struktur Organisasi</a>
                                <a href="{{ route('profil.tupoksi') }}" class="block px-4 py-2 text-[13px] {{ request()->routeIs('profil.tupoksi') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Tupoksi</a>
                                <a href="{{ route('profil.program') }}" class="block px-4 py-2 text-[13px] {{ request()->routeIs('profil.program') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Program & Kegiatan</a>
                            </div>
                        </div>
                    </div>

                    {{-- Layanan (Dropdown) --}}
                    <div class="relative group">
                        <button class="nav-link-item flex items-center gap-1 cursor-pointer {{ request()->routeIs('layanan*', 'tracking*', 'verifikasi*') ? 'nav-link-active' : '' }}">
                            Layanan
                            <svg class="w-3.5 h-3.5 opacity-70 transition-transform group-hover:rotate-180 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="hidden group-hover:block absolute left-0 top-full pt-1.5 z-50">
                            <div class="bg-white shadow-xl rounded-2xl border border-slate-100 min-w-[210px] py-1.5 text-slate-700">
                                <a href="{{ route('layanan.index') }}" class="block px-4 py-2 text-[13px] {{ request()->routeIs('layanan.index') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Katalog Layanan Surat</a>
                                <a href="{{ route('tracking') }}" class="block px-4 py-2 text-[13px] {{ request()->routeIs('tracking') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Lacak Status Berkas</a>
                                <a href="{{ route('verifikasi.surat') }}" class="block px-4 py-2 text-[13px] {{ request()->routeIs('verifikasi.surat') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Verifikasi Dokumen Surat</a>
                            </div>
                        </div>
                    </div>

                    {{-- Berita (Dropdown) --}}
                    <div class="relative group">
                        <button class="nav-link-item flex items-center gap-1 cursor-pointer {{ request()->routeIs('berita*', 'pengumuman*') ? 'nav-link-active' : '' }}">
                            Berita
                            <svg class="w-3.5 h-3.5 opacity-70 transition-transform group-hover:rotate-180 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="hidden group-hover:block absolute left-0 top-full pt-1.5 z-50">
                            <div class="bg-white shadow-xl rounded-2xl border border-slate-100 min-w-[190px] py-1.5 text-slate-700">
                                <a href="{{ route('berita') }}" class="block px-4 py-2 text-[13px] {{ request()->routeIs('berita') && !request()->routeIs('pengumuman*') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Berita Terkini</a>
                                <a href="{{ route('pengumuman') }}" class="block px-4 py-2 text-[13px] {{ request()->routeIs('pengumuman*') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Pengumuman Warga</a>
                            </div>
                        </div>
                    </div>

                    {{-- Galeri (Dropdown) --}}
                    <div class="relative group">
                        <button class="nav-link-item flex items-center gap-1 cursor-pointer {{ request()->routeIs('galeri*') ? 'nav-link-active' : '' }}">
                            Galeri
                            <svg class="w-3.5 h-3.5 opacity-70 transition-transform group-hover:rotate-180 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="hidden group-hover:block absolute left-0 top-full pt-1.5 z-50">
                            <div class="bg-white shadow-xl rounded-2xl border border-slate-100 min-w-[210px] py-1.5 text-slate-700">
                                <a href="{{ route('galeri', ['tab' => 'foto']) }}" class="block px-4 py-2 text-[13px] {{ request('tab', 'foto') === 'foto' && request()->routeIs('galeri*') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Galeri Foto Kegiatan</a>
                                <a href="{{ route('galeri', ['tab' => 'video']) }}" class="block px-4 py-2 text-[13px] {{ request('tab') === 'video' && request()->routeIs('galeri*') ? 'text-[#0a2647] font-bold bg-amber-50/60 border-l-2 border-[#b58942]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0a2647]' }} transition">Galeri Video Dokumentasi</a>
                            </div>
                        </div>
                    </div>

                    {{-- PPID --}}
                    <a href="{{ route('ppid') }}"
                       class="nav-link-item {{ request()->routeIs('ppid*') ? 'nav-link-active' : '' }}">
                        PPID
                    </a>

                    {{-- Kontak --}}
                    <a href="{{ route('kontak') }}"
                       class="nav-link-item {{ request()->routeIs('kontak*') ? 'nav-link-active' : '' }}">
                        Kontak
                    </a>
                </nav>

                {{-- Right Action Button (Single Clean Elegant CTA) --}}
                <div class="hidden lg:flex items-center">
                    @auth
                        @php
                            $authUser = auth()->user();
                            $roleName = $authUser->role->nama_role ?? 'warga';
                            $dashboardUrl = match($roleName) {
                                'admin' => route('admin.dashboard'),
                                'petugas' => route('petugas.dashboard'),
                                'lurah' => route('lurah.dashboard'),
                                'rt_rw' => route('rtrw.dashboard'),
                                default => route('warga.dashboard'),
                            };
                        @endphp
                        <div class="flex items-center gap-2.5">
                            <a href="{{ $dashboardUrl }}"
                               class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold text-[#0a2647] bg-white hover:bg-slate-50 border border-slate-300 hover:border-[#0a2647]/60 rounded-lg transition-colors shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-[#b58942] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            {{-- Avatar Profil Bulat Dropdown --}}
                            <div class="relative" id="guest-profile-wrapper">
                                <button id="guest-profile-btn"
                                        type="button"
                                        aria-haspopup="true"
                                        aria-expanded="false"
                                        class="group inline-flex items-center gap-1.5 p-0.5 pr-1.5 rounded-full hover:bg-slate-100 transition-colors cursor-pointer focus:outline-none">
                                    <x-user-avatar :user="$authUser" size="w-9 h-9" ring="ring-2 ring-slate-200 group-hover:ring-[#b58942]/60 transition-all" />
                                    <svg id="guest-profile-chevron" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#0a2647] transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                                <div id="guest-profile-menu"
                                     class="hidden absolute right-0 mt-2.5 w-60 bg-white rounded-2xl border border-slate-200/90 shadow-xl py-1.5 z-50">
                                    <div class="px-4 py-3 border-b border-slate-100">
                                        <p class="text-xs font-extrabold text-[#0a2647] truncate">{{ $authUser->name }}</p>
                                        <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ $authUser->email }}</p>
                                    </div>
                                    <div class="py-1.5 px-1.5 space-y-0.5">
                                        <a href="{{ $dashboardUrl }}"
                                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100 hover:text-[#0a2647] transition-colors">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                            </svg>
                                            <span>Kembali ke Dashboard</span>
                                        </a>
                                        <a href="{{ route('profile') }}"
                                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100 hover:text-[#0a2647] transition-colors">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <span>Profil Saya</span>
                                        </a>
                                    </div>
                                    <div class="border-t border-slate-100 pt-1.5 px-1.5">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                                </svg>
                                                <span>Keluar</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="nav-btn-action inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold rounded-lg transition cursor-pointer">
                            <span>Masuk</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        </a>
                    @endauth
                </div>

                {{-- Mobile Hamburger Button --}}
                <div class="flex lg:hidden items-center">
                    <button id="mobile-menu-btn" class="nav-mobile-btn p-2 rounded-lg transition cursor-pointer" aria-label="Toggle menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>

            </div>
        </div>

        {{-- Mobile Drawer Menu --}}
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-slate-100 px-4 py-4 space-y-1 text-sm font-semibold shadow-xl">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-slate-800 hover:bg-slate-50 hover:text-[#0a2647] {{ request()->routeIs('home') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Beranda</a>

            <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Profil</p>
            <a href="{{ route('profil') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('profil') && !request()->routeIs('profil.*') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Tentang Kelurahan</a>
            <a href="{{ route('profil.visi-misi') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('profil.visi-misi') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Sejarah, Visi & Misi</a>
            <a href="{{ route('profil.struktur') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('profil.struktur') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Struktur Organisasi</a>
            <a href="{{ route('profil.tupoksi') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('profil.tupoksi') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Tupoksi</a>
            <a href="{{ route('profil.program') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('profil.program') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Program & Kegiatan</a>

            <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Layanan</p>
            <a href="{{ route('layanan.index') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('layanan.index') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Katalog Layanan Surat</a>
            <a href="{{ route('tracking') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('tracking') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Lacak Status Berkas</a>
            <a href="{{ route('verifikasi.surat') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('verifikasi.surat') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Verifikasi Dokumen Surat</a>

            <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Berita & Informasi</p>
            <a href="{{ route('berita') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('berita') && !request()->routeIs('pengumuman*') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Berita Terkini</a>
            <a href="{{ route('pengumuman') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('pengumuman*') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Pengumuman Warga</a>

            <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Galeri</p>
            <a href="{{ route('galeri', ['tab' => 'foto']) }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request('tab', 'foto') === 'foto' && request()->routeIs('galeri*') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Galeri Foto Kegiatan</a>
            <a href="{{ route('galeri', ['tab' => 'video']) }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request('tab') === 'video' && request()->routeIs('galeri*') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Galeri Video Dokumentasi</a>

            <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Transparansi & Kontak</p>
            <a href="{{ route('ppid') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('ppid*') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">PPID Kelurahan</a>
            <a href="{{ route('kontak') }}" class="block px-3 py-1.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-[#0a2647] text-xs {{ request()->routeIs('kontak*') ? 'border-l-3 border-[#b58942] text-[#0a2647] font-bold bg-amber-50/40 pl-3' : '' }}">Kontak & Lokasi</a>
            
            <div class="pt-4 mt-2 border-t border-slate-100 flex flex-col gap-2">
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
                    <a href="{{ $dashboardUrl }}" class="w-full text-center px-4 py-2.5 font-bold rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-[#0a2647] text-xs flex items-center justify-center gap-2 shadow-2xs transition-colors">
                        <svg class="w-3.5 h-3.5 text-[#b58942]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('profile') }}" class="w-full text-center px-4 py-2 font-semibold rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs transition-colors">
                        Profil Saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-center px-4 py-2 font-semibold rounded-lg text-rose-600 hover:bg-rose-50 text-xs transition-colors cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center py-2.5 px-4 font-bold rounded-xl bg-[#b58942] hover:bg-[#a07736] text-white text-xs shadow-xs transition">
                        Masuk ke Portal
                    </a>
                    <p class="text-center text-[11px] text-slate-500 pt-1">
                        Belum memiliki akun?
                        <a href="{{ route('register') }}" class="text-[#0a2647] font-bold hover:underline ml-1">
                            Daftar Akun Warga
                        </a>
                    </p>
                @endauth
            </div>
        </div>
    </header>

    {{-- ========== MAIN CONTENT ========== --}}
    <main class="flex-1 pt-16 sm:pt-[72px]">
        @yield('content')
    </main>

    {{-- ========== FOOTER ========== --}}
    <footer class="bg-[#0a2647] text-white pt-14 pb-10 border-t border-[#144272]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
                
                {{-- 1. Identitas Kelurahan & Alamat --}}
                <div class="lg:col-span-4">
                    <div class="flex items-start gap-4">
                        <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-12 h-12 sm:w-14 sm:h-14 object-contain shrink-0">
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-white leading-tight">
                                Kelurahan Poris Jaya
                            </h3>
                            <p class="text-xs text-slate-300 mt-0.5">
                                Kecamatan Batuceper &middot; Pemerintah Kota Tangerang
                            </p>
                            <p class="text-xs text-slate-300 mt-2.5 leading-relaxed">
                                {{ $pengaturan->alamat_kantor ?? 'Jl. Poris Jaya Raya No. 1, Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang, Provinsi Banten 15122' }}
                            </p>
                            <p class="text-xs font-semibold text-slate-200 mt-3">
                                Kode Wilayah: <span class="font-mono text-white">36.71.04.1005</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 2. Hubungi Kami --}}
                @php
                    $telpRaw = $pengaturan->no_telepon ?? '(021) 5579-2810';
                    $telpHref = preg_replace('/[^0-9+]/', '', $telpRaw);
                    $waRaw = $pengaturan->no_whatsapp ?? '0812-9876-5432';
                    $waDigits = preg_replace('/\D/', '', $waRaw);
                    if (str_starts_with($waDigits, '0')) {
                        $waDigits = '62' . substr($waDigits, 1);
                    }
                    $emailResmi = $pengaturan->email_resmi ?? 'kelurahan.porisjaya@tangerangkota.go.id';
                    $jamPelayanan = $pengaturan->jam_pelayanan ?? 'Senin–Jumat, 08.00–15.00 WIB';
                @endphp
                <div class="lg:col-span-3">
                    <h4 class="text-xs font-bold text-white tracking-wider uppercase mb-4 pb-2 border-b border-white/10">
                        Kontak Resmi
                    </h4>
                    <ul class="space-y-2.5 text-xs text-slate-300">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:{{ $telpHref }}" class="hover:text-white transition">{{ $telpRaw }}</a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="hover:text-white transition">WhatsApp: {{ $waRaw }}</a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:{{ $emailResmi }}" class="break-all hover:text-white transition">{{ $emailResmi }}</a>
                        </li>
                        <li class="flex items-start gap-2.5 pt-1 border-t border-white/10">
                            <svg class="w-4 h-4 text-[#e2b86b] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="text-slate-200">{{ $jamPelayanan }}</span>
                        </li>
                    </ul>
                </div>

                {{-- 3. Layanan Darurat & Instansi --}}
                <div class="lg:col-span-3">
                    <h4 class="text-xs font-bold text-white tracking-wider uppercase mb-4 pb-2 border-b border-white/10">
                        Layanan Darurat Kota
                    </h4>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li class="flex justify-between">
                            <span>Tangerang Siaga</span>
                            <span class="font-semibold text-white">112</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Ambulans Gratis</span>
                            <span class="font-semibold text-white">119</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Pemadam Kebakaran</span>
                            <span class="font-semibold text-white">113</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Polsek Batuceper</span>
                            <span class="font-semibold text-white">(021) 552-3211</span>
                        </li>
                    </ul>
                </div>

                {{-- 4. Tautan Cepat --}}
                <div class="lg:col-span-2">
                    <h4 class="text-xs font-bold text-white tracking-wider uppercase mb-4 pb-2 border-b border-white/10">
                        Tautan Terkait
                    </h4>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li>
                            <a href="{{ route('layanan.index') }}" class="hover:text-white transition">Katalog Layanan</a>
                        </li>
                        <li>
                            <a href="{{ route('tracking') }}" class="hover:text-white transition">Lacak Status Berkas</a>
                        </li>
                        <li>
                            <a href="{{ route('ppid') }}" class="hover:text-white transition">PPID Kelurahan</a>
                        </li>
                        <li>
                            <a href="https://tangerangkota.go.id" target="_blank" rel="noopener" class="hover:text-white transition">Pemkot Tangerang</a>
                        </li>
                        <li>
                            <a href="https://disdukcapil.tangerangkota.go.id" target="_blank" rel="noopener" class="hover:text-white transition">Disdukcapil Tangerang</a>
                        </li>
                    </ul>
                </div>

            </div>

            {{-- Baris Hak Cipta --}}
            <div class="pt-8 mt-10 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Pemerintah Kota Tangerang &mdash; Kelurahan Poris Jaya, Kecamatan Batuceper.</p>
                <p>Portal Informasi &amp; Pelayanan Publik Kelurahan</p>
            </div>
        </div>
    </footer>

    <script>
        (function() {
            document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
                document.getElementById('mobile-menu')?.classList.toggle('hidden');
            });

            const wrapper = document.getElementById('guest-profile-wrapper');
            const btn = document.getElementById('guest-profile-btn');
            const menu = document.getElementById('guest-profile-menu');
            const chevron = document.getElementById('guest-profile-chevron');

            function closeMenu() {
                if (!menu) return;
                menu.classList.add('hidden');
                btn?.setAttribute('aria-expanded', 'false');
                chevron?.classList.remove('rotate-180');
            }

            btn?.addEventListener('click', function(e) {
                e.stopPropagation();
                if (!menu) return;
                const willOpen = menu.classList.contains('hidden');
                menu.classList.toggle('hidden', !willOpen);
                btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                chevron?.classList.toggle('rotate-180', willOpen);
            });

            document.addEventListener('click', function(e) {
                if (wrapper && !wrapper.contains(e.target)) closeMenu();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeMenu();
            });
        })();
    </script>
    @include('components.confirm-modal')
    @stack('scripts')
</body>
</html>
