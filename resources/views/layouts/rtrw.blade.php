<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal Kewilayahan' }} — Kelurahan Poris Jaya</title>
    
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 flex h-screen overflow-hidden" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    @php
        $u = auth()->user();
        $isRt = $u->isKetuaRt();
        $rwCode = str_pad($u->rw ?? '005', 3, '0', STR_PAD_LEFT);
        $rtCode = $isRt ? str_pad($u->rt, 3, '0', STR_PAD_LEFT) : null;
        $scopeBadge = $isRt ? "Ketua RT {$rtCode} • RW {$rwCode}" : "Ketua RW {$rwCode}";
        $cleanName = trim(preg_replace('/\s*\(.*?\)\s*/', '', $u->name));
    @endphp

    <!-- Sidebar Portal Kewilayahan RT / RW -->
    <aside class="w-64 bg-[#071e3d] text-slate-200 flex flex-col shrink-0 border-r border-[#144272]/50 select-none shadow-xl" style="background-color: #071e3d;">
        <!-- Brand Header -->
        <div class="h-20 flex items-center px-5 gap-3.5 border-b border-white/10 bg-[#0a2647]" style="background-color: #0a2647;">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-10 h-10 object-contain drop-shadow-sm shrink-0">
            <div class="overflow-hidden leading-tight">
                <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400 block">
                    Portal Kewilayahan
                </span>
                <span class="text-sm font-extrabold text-white tracking-tight block truncate">Kelurahan Poris Jaya</span>
                <span class="text-[10px] text-slate-400 block">{{ $scopeBadge }}</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 overflow-y-auto px-3.5 py-5 space-y-1.5 text-xs font-medium">
            <div class="text-[10px] uppercase font-bold text-slate-400 px-3 pb-1.5 tracking-wider">
                Menu Utama
            </div>
            
            <a href="{{ route('rtrw.dashboard') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('rtrw.dashboard') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-amber-400' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('rtrw.dashboard') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('rtrw.permohonan.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('rtrw.permohonan.*') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-amber-400' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('rtrw.permohonan.*') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Verifikasi Permohonan</span>
            </a>

            <a href="{{ route('rtrw.pengaduan.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('rtrw.pengaduan.*') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-amber-400' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('rtrw.pengaduan.*') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Pengaduan Lingkungan</span>
            </a>

            <a href="{{ route('rtrw.warga.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('rtrw.warga.*') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-amber-400' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('rtrw.warga.*') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Data Warga</span>
            </a>

            <div class="text-[10px] uppercase font-bold text-slate-400 px-3 pt-4 pb-1.5 tracking-wider">Pengaturan</div>

            <a href="{{ route('profile') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('profile') ? 'bg-[#144272] text-white shadow-sm font-bold border-l-4 border-amber-400' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('profile') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Profil Akun</span>
            </a>
        </nav>

        <!-- User Info Bottom -->
        <div class="p-4 border-t border-white/10 bg-[#0a2647] flex items-center justify-between" style="background-color: #0a2647;">
            <div class="flex items-center gap-2.5 overflow-hidden">
                <div class="w-9 h-9 rounded-xl bg-amber-400 text-[#071e3d] flex items-center justify-center font-extrabold text-xs shrink-0 shadow-sm">
                    {{ $isRt ? 'RT' : 'RW' }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-xs font-bold text-white truncate">{{ $cleanName }}</div>
                    <div class="text-[10px] text-amber-300 font-semibold truncate">{{ $scopeBadge }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="p-2 text-slate-300 hover:text-rose-400 hover:bg-rose-500/10 rounded-xl transition cursor-pointer" title="Keluar">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Top Header -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0 shadow-2xs">
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full bg-[#0a2647] text-amber-300 text-xs font-extrabold tracking-wide" style="background-color: #0a2647;">
                    {{ $scopeBadge }}
                </span>
                <span class="text-xs text-slate-300 hidden sm:inline">|</span>
                <span class="text-xs font-medium text-slate-500 hidden sm:inline">Sistem Pelayanan Terpadu Kelurahan Poris Jaya</span>
            </div>

            <div class="flex items-center gap-4">
                @include('components.notification-bell')
                <div class="text-xs text-slate-500 font-medium hidden md:block">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
                <a href="{{ route('home') }}" target="_blank" class="text-xs font-bold text-[#144272] hover:text-[#0a2647] bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-xl transition flex items-center gap-1.5">
                    <span>Portal Publik</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>

    @include('components.confirm-modal')
</body>
</html>
