<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Meja Kerja Lurah' }} — Kelurahan Poris Jaya</title>
    <meta name="description" content="Sistem Informasi Pelayanan Kelurahan Terpadu Poris Jaya - Meja Lurah">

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

    {{-- ========== SIDEBAR LURAH ========== --}}
    <aside id="sidebar-lurah" class="fixed lg:static inset-y-0 left-0 w-72 bg-[#071e3d] text-slate-200 flex flex-col shrink-0 border-r border-[#144272]/50 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-xl lg:shadow-none">
        
        {{-- Brand Header --}}
        <div class="h-20 px-6 flex items-center justify-between border-b border-white/10 bg-[#0a2647]">
            <a href="{{ route('lurah.dashboard') }}" class="flex items-center gap-3.5 group">
                <img src="{{ asset('images/logo-kota-tangerang.png') }}"
                     alt="Logo Kota Tangerang"
                     class="w-10 h-10 object-contain drop-shadow-sm shrink-0">
                <div class="leading-tight">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400 block">Meja Eksekutif Lurah</span>
                    <span class="font-extrabold text-sm text-white tracking-tight block">Kelurahan Poris Jaya</span>
                    <span class="text-[10px] text-slate-400 block">Kecamatan Batuceper</span>
                </div>
            </a>
            <button type="button" id="close-sidebar-btn" class="lg:hidden text-slate-400 hover:text-white p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Navigation Menu --}}
        <nav class="flex-1 px-3.5 py-5 space-y-6 text-xs font-medium overflow-y-auto">
            
            {{-- Kewenangan Utama Lurah --}}
            <div class="space-y-1">
                <p class="text-[10px] uppercase font-bold text-slate-400 px-3 tracking-wider">Menu Utama</p>
                
                <a href="{{ route('lurah.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('lurah.dashboard') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-amber-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('lurah.dashboard') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('lurah.permohonan.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('lurah.permohonan.*') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-amber-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('lurah.permohonan.*') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Persetujuan Surat</span>
                </a>

                <a href="{{ route('admin.laporan.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.laporan.*') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-amber-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.laporan.*') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Laporan Rekapitulasi</span>
                </a>
            </div>

            {{-- Akun & Portal --}}
            <div class="space-y-1">
                <p class="text-[10px] uppercase font-bold text-slate-400 px-3 tracking-wider">Akun & Portal</p>
                
                <a href="{{ route('home') }}" target="_blank"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>Buka Portal Publik</span>
                    </div>
                    <svg class="w-3.5 h-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="{{ route('profile') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('profile') ? 'bg-[#144272] text-white font-bold border-l-4 border-amber-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('profile') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Profil & Kata Sandi</span>
                </a>
            </div>

        </nav>

        {{-- Profil Singkat & Keluar --}}
        <div class="p-3.5 border-t border-white/10 bg-[#0a2647] flex items-center justify-between">
            <div class="flex items-center gap-2.5 overflow-hidden">
                <div class="w-9 h-9 rounded-full bg-amber-600 border border-amber-400/30 text-white flex items-center justify-center font-bold text-xs shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'L', 0, 1)) }}
                </div>
                <div class="overflow-hidden leading-tight">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-amber-400 truncate">Lurah Poris Jaya</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 rounded-lg hover:bg-white/5 transition" title="Keluar">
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
                <button type="button" id="open-sidebar-btn" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] tracking-tight">{{ $title ?? 'Dashboard Eksekutif Lurah' }}</h2>
                    <p class="text-[11px] text-slate-400 hidden sm:block">Panel Pimpinan & Pengesahan Dokumen Kelurahan Poris Jaya</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @include('components.notification-bell')

                <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Pejabat: Lurah
                </span>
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
            const sidebar = document.getElementById('sidebar-lurah');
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
    @include('components.confirm-modal')
    @stack('scripts')
</body>
</html>
