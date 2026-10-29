<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal Warga' }} — Kelurahan Poris Jaya</title>
    <meta name="description" content="Sistem Informasi Pelayanan Kelurahan Terpadu Poris Jaya - Portal Warga">

    {{-- Favicon Logo Resmi Kota Tangerang / Poris Jaya --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full text-slate-800 flex overflow-hidden font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    {{-- Mobile Sidebar Backdrop --}}
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/60 z-40 hidden lg:hidden backdrop-blur-xs transition-opacity duration-300"></div>

    {{-- ========== SIDEBAR WARGA ========== --}}
    <aside id="sidebar-warga" class="fixed lg:static inset-y-0 left-0 w-72 bg-[#071e3d] text-slate-200 flex flex-col shrink-0 border-r border-[#144272]/50 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-xl lg:shadow-none">
        
        {{-- Brand Header --}}
        <div class="h-20 flex items-center px-6 gap-3.5 border-b border-white/10 bg-[#0a2647]">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-10 h-10 object-contain drop-shadow-sm shrink-0">
            <div class="leading-tight">
                <p class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest">Portal Warga</p>
                <h2 class="text-sm font-extrabold text-white tracking-tight">Kelurahan Poris Jaya</h2>
                <p class="text-[10px] text-slate-400">Kota Tangerang</p>
            </div>
            <button id="close-sidebar-btn" type="button" class="ml-auto lg:hidden text-slate-400 hover:text-white p-1 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Navigasi Menu --}}
        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6 text-xs font-semibold scrollbar-thin">
            
            {{-- Menu Utama --}}
            <div class="space-y-1">
                <p class="text-[10px] uppercase font-bold text-slate-400 px-3 tracking-wider">Utama</p>
                <a href="{{ route('warga.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('warga.dashboard') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('warga.dashboard') ? 'text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard Pelayanan</span>
                </a>
            </div>

            {{-- Pelayanan Surat Keterangan --}}
            <div class="space-y-1">
                <p class="text-[10px] uppercase font-bold text-slate-400 px-3 tracking-wider">Pelayanan Surat</p>
                
                <a href="{{ route('warga.permohonan.create') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('warga.permohonan.create') || request()->routeIs('warga.permohonan.form') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('warga.permohonan.create') || request()->routeIs('warga.permohonan.form') ? 'text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Ajukan Surat Baru</span>
                    </div>
                    <span class="px-1.5 py-0.5 text-[9px] font-bold rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Online</span>
                </a>

                <a href="{{ route('warga.permohonan.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('warga.permohonan.index') || request()->routeIs('warga.permohonan.show') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('warga.permohonan.index') || request()->routeIs('warga.permohonan.show') ? 'text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Riwayat Permohonan</span>
                </a>
            </div>

            {{-- Aspirasi & Fasilitas Lingkungan --}}
            <div class="space-y-1">
                <p class="text-[10px] uppercase font-bold text-slate-400 px-3 tracking-wider">Aspirasi & Fasilitas</p>
                
                <a href="{{ route('warga.pengaduan.create') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('warga.pengaduan.create') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('warga.pengaduan.create') ? 'text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        <span>Buat Pengaduan</span>
                    </div>
                    <span class="px-1.5 py-0.5 text-[9px] font-bold rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Baru</span>
                </a>

                <a href="{{ route('warga.pengaduan.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('warga.pengaduan.index') || request()->routeIs('warga.pengaduan.show') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('warga.pengaduan.index') || request()->routeIs('warga.pengaduan.show') ? 'text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Riwayat Pengaduan</span>
                </a>

                <a href="{{ route('warga.peminjaman.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('warga.peminjaman.*') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-amber-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('warga.peminjaman.*') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Peminjaman Fasilitas</span>
                    </div>
                    <span class="px-1.5 py-0.5 text-[9px] font-bold rounded bg-amber-500/20 text-amber-300 border border-amber-500/30">Aktif</span>
                </a>

                <a href="{{ route('warga.kegiatan.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('warga.kegiatan.*') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-sky-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('warga.kegiatan.*') ? 'text-sky-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Kegiatan Masyarakat</span>
                    </div>
                    <span class="px-1.5 py-0.5 text-[9px] font-bold rounded bg-sky-500/20 text-sky-300 border border-sky-500/30">Agenda</span>
                </a>
            </div>

            {{-- Informasi Publik --}}
            <div class="space-y-1">
                <p class="text-[10px] uppercase font-bold text-slate-400 px-3 tracking-wider">Katalog & Web Publik</p>
                
                <a href="{{ route('layanan.index') }}" target="_blank"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span>Katalog Syarat Surat</span>
                    </div>
                    <svg class="w-3.5 h-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>

                <a href="{{ route('home') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Beranda Website Kelurahan</span>
                    </div>
                    <svg class="w-3.5 h-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            {{-- Akun & Profil --}}
            <div class="space-y-1">
                <p class="text-[10px] uppercase font-bold text-slate-400 px-3 tracking-wider">Pengaturan Akun</p>
                
                <a href="{{ route('profile') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('profile') ? 'bg-[#144272] text-white font-bold border-l-4 border-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('profile') ? 'text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Profil & Kata Sandi</span>
                </a>
            </div>

        </nav>

        {{-- Profil Singkat & Tombol Keluar --}}
        <div class="p-3.5 border-t border-white/10 bg-[#0a2647] flex items-center justify-between">
            <div class="flex items-center gap-2.5 overflow-hidden">
                <div class="w-9 h-9 rounded-full bg-[#144272] border border-emerald-400/30 text-white flex items-center justify-center font-bold text-xs shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'W', 0, 1)) }}
                </div>
                <div class="overflow-hidden leading-tight">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-emerald-400 truncate">Warga Terdaftar</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 rounded-lg hover:bg-white/5 transition" title="Keluar dari akun">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- ========== MAIN CONTENT AREA ========== --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        {{-- Topbar --}}
        <header class="h-16 sm:h-20 bg-white border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between shrink-0 shadow-xs z-10">
            <div class="flex items-center gap-3">
                <button id="open-sidebar-btn" type="button" class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-lg border border-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h1 class="text-sm sm:text-base font-extrabold text-[#0a2647]">{{ $title ?? 'Dashboard Pelayanan Warga' }}</h1>
                    <div class="hidden sm:flex items-center gap-2 text-[11px] text-slate-500 font-medium">
                        <span>Kelurahan Poris Jaya</span>
                        <span>&bull;</span>
                        <span class="text-emerald-600 font-semibold flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            KTP Terverifikasi
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-4">
                {{-- Chip Identitas NIK --}}
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                    <svg class="w-4 h-4 text-[#144272]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                    <span class="text-slate-500 font-mono text-[11px]">NIK: {{ auth()->user()->nik ?? '-' }}</span>
                    <span class="text-slate-300">|</span>
                    <span class="text-slate-700 font-semibold text-[11px]">RT {{ auth()->user()->rt ?? '001' }} / RW {{ auth()->user()->rw ?? '001' }}</span>
                </div>

                {{-- Tombol Cepat Ajukan Surat --}}
                <a href="{{ route('warga.permohonan.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span class="hidden sm:inline">Ajukan Surat</span>
                </a>
            </div>
        </header>

        {{-- Scrollable Page Content --}}
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 bg-slate-50/70">
            @yield('content')
        </main>
    </div>

    {{-- Script Mobile Sidebar Toggle --}}
    <script>
        (function() {
            const sidebar = document.getElementById('sidebar-warga');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('open-sidebar-btn');
            const closeBtn = document.getElementById('close-sidebar-btn');

            function toggleSidebar() {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            }

            openBtn?.addEventListener('click', toggleSidebar);
            closeBtn?.addEventListener('click', toggleSidebar);
            backdrop?.addEventListener('click', toggleSidebar);
        })();
    </script>
    @stack('scripts')
</body>
</html>
