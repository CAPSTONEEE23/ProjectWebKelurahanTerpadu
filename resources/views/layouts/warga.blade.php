<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Warga' }} — Kelurahan Poris Jaya</title>
    <meta name="description" content="Sistem Informasi Pelayanan Kelurahan Terpadu Poris Jaya - Dashboard Warga">

    {{-- Favicon Resmi --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Terapkan state sidebar sebelum render agar tidak berkedip saat pindah halaman --}}
    <script>
        if (window.innerWidth >= 1024 && localStorage.getItem('warga_sidebar_collapsed') === '1') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    </script>

    <style>
        /* Transisi mulus sidebar collapsible (desktop >= 1024px) */
        #sidebar-warga {
            transition: width 260ms cubic-bezier(0.4, 0, 0.2, 1), transform 240ms cubic-bezier(0.4, 0, 0.2, 1);
            will-change: width, transform;
        }
        #sidebar-warga .sidebar-label {
            transition: opacity 180ms ease, max-width 240ms cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
            overflow: hidden;
        }
        #sidebar-warga .sidebar-section-label {
            transition: opacity 160ms ease, height 200ms ease, margin 200ms ease;
            white-space: nowrap;
            overflow: hidden;
        }
        #sidebar-warga .sidebar-divider {
            display: none;
        }

        @media (min-width: 1024px) {
            html.sidebar-collapsed #sidebar-warga {
                width: 76px;
            }
            html.sidebar-collapsed #sidebar-warga .sidebar-brand {
                padding-left: 0;
                padding-right: 0;
                justify-content: center;
                gap: 0;
            }
            html.sidebar-collapsed #sidebar-warga .sidebar-label {
                opacity: 0;
                max-width: 0;
                pointer-events: none;
            }
            html.sidebar-collapsed #sidebar-warga .sidebar-section-label {
                opacity: 0;
                height: 0;
                margin-bottom: 0;
                padding-top: 0;
                padding-bottom: 0;
            }
            html.sidebar-collapsed #sidebar-warga .sidebar-divider {
                display: block;
            }
            html.sidebar-collapsed #sidebar-warga .sidebar-nav {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            html.sidebar-collapsed #sidebar-warga .sidebar-link {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
                gap: 0;
            }
            html.sidebar-collapsed #sidebar-warga .sidebar-footer {
                justify-content: center;
                padding-left: 0.5rem;
                padding-right: 0.5rem;
                gap: 0;
            }
            html.sidebar-collapsed #sidebar-warga .sidebar-footer-logout {
                display: none;
            }
        }

        /* Animasi dropdown profil */
        #profile-dropdown-menu {
            transform-origin: top right;
            transition: opacity 150ms ease, transform 150ms ease;
        }
        #profile-dropdown-menu.dropdown-closed {
            opacity: 0;
            transform: scale(0.96) translateY(-4px);
            pointer-events: none;
        }
    </style>
    @stack('styles')
</head>
<body class="h-[100dvh] text-slate-800 flex overflow-hidden font-sans bg-white" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    @php
        $user = auth()->user();
        $namaParts = collect(explode(' ', trim($user->name ?? 'Warga')))->filter()->values();
        $inisial = strtoupper(
            substr($namaParts->get(0, 'W'), 0, 1) .
            ($namaParts->count() > 1 ? substr($namaParts->get(1), 0, 1) : '')
        );
    @endphp

    {{-- Mobile Sidebar Backdrop --}}
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-40 hidden lg:hidden transition-opacity duration-200"></div>

    {{-- ========== SIDEBAR WARGA (COLLAPSIBLE) ========== --}}
    <aside id="sidebar-warga"
           aria-label="Navigasi Utama"
           class="fixed lg:static inset-y-0 left-0 w-64 max-w-[82vw] bg-[#071e3d] text-slate-200 flex flex-col shrink-0 border-r border-[#144272]/60 z-50 transform -translate-x-full lg:translate-x-0">

        {{-- Brand Header --}}
        <div class="sidebar-brand h-16 flex items-center px-5 gap-3 border-b border-white/10 bg-[#0a2647] shrink-0">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-9 h-9 object-contain shrink-0">
            <div class="sidebar-label min-w-0 leading-tight max-w-[160px]">
                <p class="text-[10px] font-bold text-[#e2b86b] uppercase tracking-wider">Layanan Warga</p>
                <h2 class="text-xs sm:text-sm font-bold text-white truncate">Kelurahan Poris Jaya</h2>
            </div>
            <button id="close-sidebar-btn" type="button" class="ml-auto lg:hidden text-slate-300 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition cursor-pointer" aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigasi Menu --}}
        <nav class="sidebar-nav flex-1 overflow-y-auto overflow-x-hidden px-3.5 py-5 space-y-5 text-xs font-medium">

            {{-- MENU UTAMA --}}
            <div class="space-y-1">
                <p class="sidebar-section-label text-[10px] uppercase font-bold text-slate-400 px-3 mb-1.5 tracking-wider">Menu Utama</p>
                @php $isDashboard = request()->routeIs('warga.dashboard'); @endphp
                <a href="{{ route('warga.dashboard') }}"
                   title="Dashboard"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $isDashboard ? 'bg-[#144272] text-white font-semibold border-l-[3px] border-[#e2b86b]' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $isDashboard ? 'text-[#e2b86b]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="sidebar-label max-w-[170px] truncate">Dashboard</span>
                </a>
            </div>

            {{-- PELAYANAN SURAT --}}
            <div class="space-y-1">
                <p class="sidebar-section-label text-[10px] uppercase font-bold text-slate-400 px-3 mb-1.5 tracking-wider">Pelayanan Surat</p>
                <div class="sidebar-divider border-t border-white/10 mx-2 my-2"></div>

                @php $isAjukanSurat = request()->routeIs('warga.permohonan.create') || request()->routeIs('warga.permohonan.form'); @endphp
                <a href="{{ route('warga.permohonan.create') }}"
                   title="Ajukan Surat Baru"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $isAjukanSurat ? 'bg-[#144272] text-white font-semibold border-l-[3px] border-[#e2b86b]' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $isAjukanSurat ? 'text-[#e2b86b]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="sidebar-label max-w-[170px] truncate">Ajukan Surat Baru</span>
                </a>

                @php $isRiwayatSurat = request()->routeIs('warga.permohonan.index') || request()->routeIs('warga.permohonan.show') || request()->routeIs('warga.permohonan.tanda-terima'); @endphp
                <a href="{{ route('warga.permohonan.index') }}"
                   title="Riwayat Permohonan"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $isRiwayatSurat ? 'bg-[#144272] text-white font-semibold border-l-[3px] border-[#e2b86b]' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $isRiwayatSurat ? 'text-[#e2b86b]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="sidebar-label max-w-[170px] truncate">Riwayat Permohonan</span>
                </a>
            </div>

            {{-- PELAYANAN MASYARAKAT --}}
            <div class="space-y-1">
                <p class="sidebar-section-label text-[10px] uppercase font-bold text-slate-400 px-3 mb-1.5 tracking-wider">Pelayanan Masyarakat</p>
                <div class="sidebar-divider border-t border-white/10 mx-2 my-2"></div>

                @php $isBuatPengaduan = request()->routeIs('warga.pengaduan.create'); @endphp
                <a href="{{ route('warga.pengaduan.create') }}"
                   title="Buat Pengaduan"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $isBuatPengaduan ? 'bg-[#144272] text-white font-semibold border-l-[3px] border-[#e2b86b]' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $isBuatPengaduan ? 'text-[#e2b86b]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                    <span class="sidebar-label max-w-[170px] truncate">Buat Pengaduan</span>
                </a>

                @php $isRiwayatPengaduan = request()->routeIs('warga.pengaduan.index') || request()->routeIs('warga.pengaduan.show'); @endphp
                <a href="{{ route('warga.pengaduan.index') }}"
                   title="Riwayat Pengaduan"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $isRiwayatPengaduan ? 'bg-[#144272] text-white font-semibold border-l-[3px] border-[#e2b86b]' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $isRiwayatPengaduan ? 'text-[#e2b86b]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span class="sidebar-label max-w-[170px] truncate">Riwayat Pengaduan</span>
                </a>

                @php $isPeminjaman = request()->routeIs('warga.peminjaman.*'); @endphp
                <a href="{{ route('warga.peminjaman.index') }}"
                   title="Peminjaman Fasilitas"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $isPeminjaman ? 'bg-[#144272] text-white font-semibold border-l-[3px] border-[#e2b86b]' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $isPeminjaman ? 'text-[#e2b86b]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="sidebar-label max-w-[170px] truncate">Peminjaman Fasilitas</span>
                </a>

                @php $isKegiatan = request()->routeIs('warga.kegiatan.*'); @endphp
                <a href="{{ route('warga.kegiatan.index') }}"
                   title="Kegiatan Masyarakat"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $isKegiatan ? 'bg-[#144272] text-white font-semibold border-l-[3px] border-[#e2b86b]' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $isKegiatan ? 'text-[#e2b86b]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="sidebar-label max-w-[170px] truncate">Kegiatan Masyarakat</span>
                </a>
            </div>

            {{-- INFORMASI --}}
            <div class="space-y-1">
                <p class="sidebar-section-label text-[10px] uppercase font-bold text-slate-400 px-3 mb-1.5 tracking-wider">Informasi</p>
                <div class="sidebar-divider border-t border-white/10 mx-2 my-2"></div>

                <a href="{{ route('home') }}"
                   title="Beranda Website Kelurahan"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/5 transition-colors">
                    <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                    <span class="sidebar-label max-w-[170px] truncate">Beranda Website Kelurahan</span>
                </a>
            </div>

            {{-- AKUN --}}
            <div class="space-y-1">
                <p class="sidebar-section-label text-[10px] uppercase font-bold text-slate-400 px-3 mb-1.5 tracking-wider">Akun</p>
                <div class="sidebar-divider border-t border-white/10 mx-2 my-2"></div>

                @php $isProfile = request()->routeIs('profile'); @endphp
                <a href="{{ route('profile') }}"
                   title="Profil Saya"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $isProfile ? 'bg-[#144272] text-white font-semibold border-l-[3px] border-[#e2b86b]' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $isProfile ? 'text-[#e2b86b]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="sidebar-label max-w-[170px] truncate">Profil Saya</span>
                </a>
            </div>

        </nav>

        {{-- Footer Akun & Keluar --}}
        <div class="sidebar-footer p-3.5 border-t border-white/10 bg-[#0a2647] flex items-center justify-between gap-2 shrink-0">
            <a href="{{ route('profile') }}" title="{{ $user->name }} — Profil Saya" class="flex items-center gap-2.5 min-w-0 hover:opacity-90 transition">
                <x-user-avatar :user="$user" size="w-8 h-8" ring="ring-1 ring-[#e2b86b]/60" />
                <div class="sidebar-label min-w-0 leading-tight max-w-[130px]">
                    <p class="text-xs font-semibold text-white truncate">{{ $user->name }}</p>
                    <p class="text-[10px] text-[#e2b86b] truncate">Warga RT {{ $user->rt ?? '-' }}/RW {{ $user->rw ?? '-' }}</p>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-footer-logout shrink-0">
                @csrf
                <button type="submit" class="p-2 text-slate-300 hover:text-rose-400 rounded-lg hover:bg-white/5 transition cursor-pointer" title="Keluar dari akun" aria-label="Keluar dari akun">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- ========== MAIN CONTENT AREA ========== --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-white">

        {{-- Top Navbar Minimalis & Fungsional --}}
        <header class="h-16 bg-white border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3 shrink-0 z-20">
            {{-- Kiri: Tombol Toggle Sidebar (Mobile & Desktop Collapsible) + Judul Halaman Aktif --}}
            <div class="flex items-center gap-3 min-w-0">
                {{-- Tombol Drawer Mobile --}}
                <button id="open-sidebar-btn"
                        type="button"
                        class="lg:hidden p-2 text-slate-600 hover:text-[#0a2647] hover:bg-slate-100 rounded-xl transition cursor-pointer shrink-0"
                        aria-label="Buka menu navigasi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Tombol Collapse Sidebar Desktop --}}
                <button id="toggle-collapse-btn"
                        type="button"
                        class="hidden lg:inline-flex items-center justify-center w-9 h-9 rounded-xl text-slate-600 hover:text-[#0a2647] hover:bg-slate-100 transition-colors cursor-pointer shrink-0"
                        title="Ciutkan / Lebarkan Sidebar"
                        aria-label="Ciutkan atau lebarkan sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <span class="hidden lg:block h-5 w-px bg-slate-200 shrink-0"></span>

                {{-- Judul Halaman Dinamis --}}
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-[15px] font-extrabold text-[#0a2647] tracking-tight truncate">
                        {{ $title ?? 'Dashboard' }}
                    </h2>
                </div>
            </div>

            {{-- Kanan: Notifikasi Lonceng + Avatar Profil Bulat Dropdown --}}
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @include('components.notification-bell')

                <span class="h-6 w-px bg-slate-200"></span>

                {{-- Avatar Profil Bulat & Dropdown Menu --}}
                <div class="relative" id="profile-dropdown-wrapper">
                    <button id="profile-dropdown-btn"
                            type="button"
                            aria-haspopup="true"
                            aria-expanded="false"
                            class="group inline-flex items-center gap-2 p-1 pr-2 rounded-full hover:bg-slate-100 transition-colors cursor-pointer focus:outline-none">
                        <x-user-avatar :user="$user" size="w-9 h-9" ring="ring-2 ring-slate-200 group-hover:ring-[#b58942]/60 transition-all" />
                        <svg id="profile-chevron" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#0a2647] transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Panel Dropdown Profil --}}
                    <div id="profile-dropdown-menu"
                         class="dropdown-closed absolute right-0 mt-2.5 w-64 bg-white rounded-2xl border border-slate-200/90 shadow-xl py-1.5 z-50">
                        {{-- Identitas Pengguna --}}
                        <div class="px-4 py-3 border-b border-slate-100">
                            <p class="text-xs font-extrabold text-[#0a2647] truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ $user->email }}</p>
                        </div>

                        {{-- Navigasi Dropdown --}}
                        <div class="py-1.5 px-1.5 space-y-0.5">
                            <a href="{{ route('profile') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100 hover:text-[#0a2647] transition-colors">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Profil Saya</span>
                            </a>

                            <a href="{{ route('home') }}" target="_blank" rel="noopener"
                               class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100 hover:text-[#0a2647] transition-colors">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                    <span>Portal Publik</span>
                                </span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>

                        {{-- Tombol Keluar --}}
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
        </header>

        {{-- Scrollable Page Content --}}
        <main class="flex-1 overflow-y-auto bg-[#f1f5f9] p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

    {{-- Script Sidebar Collapsible, Mobile Drawer, & Profile Dropdown --}}
    <script>
        (function() {
            const root = document.documentElement;
            const sidebar = document.getElementById('sidebar-warga');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('open-sidebar-btn');
            const closeBtn = document.getElementById('close-sidebar-btn');
            const collapseBtn = document.getElementById('toggle-collapse-btn');

            // 1. Mobile Drawer
            function closeSidebar() {
                sidebar?.classList.add('-translate-x-full');
                backdrop?.classList.add('hidden');
            }

            function toggleSidebar() {
                sidebar?.classList.toggle('-translate-x-full');
                backdrop?.classList.toggle('hidden');
            }

            openBtn?.addEventListener('click', toggleSidebar);
            closeBtn?.addEventListener('click', closeSidebar);
            backdrop?.addEventListener('click', closeSidebar);

            // 2. Desktop Collapsible Sidebar (mulus + tersimpan di localStorage)
            collapseBtn?.addEventListener('click', function() {
                const isCollapsed = root.classList.toggle('sidebar-collapsed');
                try {
                    localStorage.setItem('warga_sidebar_collapsed', isCollapsed ? '1' : '0');
                } catch (e) {}
            });

            // 3. Profile Avatar Dropdown
            const profileWrapper = document.getElementById('profile-dropdown-wrapper');
            const profileBtn = document.getElementById('profile-dropdown-btn');
            const profileMenu = document.getElementById('profile-dropdown-menu');
            const profileChevron = document.getElementById('profile-chevron');

            function closeProfileMenu() {
                if (!profileMenu) return;
                profileMenu.classList.add('dropdown-closed');
                profileBtn?.setAttribute('aria-expanded', 'false');
                profileChevron?.classList.remove('rotate-180');
            }

            function toggleProfileMenu(e) {
                e.stopPropagation();
                if (!profileMenu) return;
                const willOpen = profileMenu.classList.contains('dropdown-closed');

                // Tutup dropdown notifikasi jika sedang terbuka agar tidak tumpang tindih
                const notifMenu = document.getElementById('notif-dropdown-menu');
                if (willOpen && notifMenu) {
                    notifMenu.classList.add('hidden');
                }

                profileMenu.classList.toggle('dropdown-closed', !willOpen);
                profileBtn?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                profileChevron?.classList.toggle('rotate-180', willOpen);
            }

            profileBtn?.addEventListener('click', toggleProfileMenu);

            document.addEventListener('click', function(e) {
                if (profileWrapper && !profileWrapper.contains(e.target)) {
                    closeProfileMenu();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                        closeSidebar();
                    }
                    closeProfileMenu();
                }
            });
        })();
    </script>
    @include('components.confirm-modal')
    @stack('scripts')
</body>
</html>
