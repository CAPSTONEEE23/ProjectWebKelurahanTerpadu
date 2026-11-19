{{--
    Layout dashboard bersama untuk semua peran (warga, petugas, rtrw, lurah, admin).
    Dipanggil lewat layouts/{peran}.blade.php yang hanya menetapkan $role.
    Daftar menu ada di config/menu.php.
--}}
@php
    $cfg = config('menu.' . ($role ?? 'warga'));
    $user = auth()->user();
    $initial = strtoupper(mb_substr($user->name ?? 'P', 0, 1));
    $wilayah = collect([
        $user->rt ? 'RT ' . $user->rt : null,
        $user->rw ? 'RW ' . $user->rw : null,
    ])->filter()->implode(' / ');
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? $cfg['panel'] }} — Kelurahan Poris Jaya</title>
    <meta name="description" content="Sistem Informasi Pelayanan Kelurahan Terpadu Poris Jaya — {{ $cfg['panel'] }}">

    <link rel="icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full flex overflow-hidden font-sans text-slate-800 bg-white">

    <a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

    {{-- Latar belakang menu seluler --}}
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/60 z-40 hidden lg:hidden"></div>

    {{-- ========== SIDEBAR ========== --}}
    <aside id="sidebar" aria-label="Menu navigasi"
           class="fixed lg:static inset-y-0 left-0 w-64 max-w-[85vw] bg-navy-950 text-slate-200 flex flex-col shrink-0 z-50 -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">

        <div class="h-16 flex items-center gap-3 px-4 border-b border-white/10 bg-navy-900 shrink-0">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-9 h-9 object-contain shrink-0">
            <div class="min-w-0 leading-tight">
                <p class="text-xs font-bold text-gold-400 uppercase tracking-wide">{{ $cfg['panel'] }}</p>
                <p class="text-sm font-bold text-white truncate">Kelurahan Poris Jaya</p>
            </div>
            <button id="close-sidebar-btn" type="button" class="ml-auto lg:hidden p-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10" aria-label="Tutup menu">
                <x-icon name="x" />
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-4">
            @foreach ($cfg['groups'] as $group)
                <div>
                    <p class="px-3 mb-1.5 text-[0.6875rem] font-bold uppercase tracking-wider text-slate-400">{{ $group['heading'] }}</p>
                    <ul class="space-y-0.5">
                        @foreach ($group['items'] as $item)
                            @php
                                $patterns = array_key_exists('active', $item) ? $item['active'] : [$item['route']];
                                $isActive = !empty($patterns) && request()->routeIs(...$patterns);
                            @endphp
                            <li>
                                <a href="{{ route($item['route']) }}"
                                   @if (!empty($item['blank'])) target="_blank" rel="noopener" @endif
                                   @if ($isActive) aria-current="page" @endif
                                   class="flex items-center gap-3 pl-3 pr-3 py-2 rounded-lg text-sm transition-colors border-l-4
                                          {{ $isActive ? 'bg-navy-700 text-white font-semibold border-gold-400' : 'border-transparent text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <x-icon :name="$item['icon']" class="w-[1.125rem] h-[1.125rem] shrink-0 {{ $isActive ? 'text-gold-400' : 'text-slate-400' }}" />
                                    <span class="truncate">{{ $item['label'] }}</span>
                                    @if (!empty($item['blank']))
                                        <x-icon name="external" class="w-4 h-4 ml-auto text-slate-500" />
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        <div class="p-4 border-t border-white/10 bg-navy-900 flex items-center justify-between gap-2 shrink-0">
            <a href="{{ route('profile') }}" class="flex items-center gap-3 min-w-0 rounded-lg hover:opacity-90">
                <span class="w-10 h-10 rounded-full bg-navy-700 border border-gold-400/50 text-white flex items-center justify-center font-bold shrink-0" aria-hidden="true">{{ $initial }}</span>
                <span class="min-w-0 leading-tight">
                    <span class="block text-sm font-semibold text-white truncate">{{ $user->name }}</span>
                    <span class="block text-xs text-gold-400 truncate">{{ $cfg['status_label'] }}</span>
                </span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                @csrf
                <button type="submit" class="p-2.5 rounded-lg text-slate-300 hover:text-white hover:bg-rose-600/80 cursor-pointer" title="Keluar dari akun" aria-label="Keluar dari akun">
                    <x-icon name="logout" />
                </button>
            </form>
        </div>
    </aside>

    {{-- ========== AREA UTAMA ========== --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <button id="open-sidebar-btn" type="button" class="lg:hidden p-2.5 text-slate-700 hover:bg-slate-100 rounded-lg border border-slate-300 shrink-0" aria-label="Buka menu navigasi" aria-controls="sidebar">
                    <x-icon name="menu" />
                </button>
                <div class="min-w-0">
                    <p class="text-base font-bold text-navy-900 truncate">{{ $cfg['header_title'] }}</p>
                    <p class="hidden sm:block text-sm text-slate-600 truncate">
                        {{ $wilayah ? $wilayah . ' · ' : '' }}Kelurahan Poris Jaya, Kota Tangerang
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @include('components.notification-bell')

                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                   class="btn btn-secondary btn-sm">
                    <span class="hidden sm:inline">Situs Resmi</span>
                    <x-icon name="external" class="w-4 h-4" />
                </a>
            </div>
        </header>

        <main id="konten-utama" tabindex="-1" class="flex-1 overflow-y-auto bg-slate-50 p-4 sm:p-6 lg:p-8 focus:outline-none">
            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('open-sidebar-btn');
            const closeBtn = document.getElementById('close-sidebar-btn');

            function setOpen(open) {
                sidebar?.classList.toggle('-translate-x-full', !open);
                backdrop?.classList.toggle('hidden', !open);
            }

            openBtn?.addEventListener('click', () => setOpen(true));
            closeBtn?.addEventListener('click', () => setOpen(false));
            backdrop?.addEventListener('click', () => setOpen(false));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') setOpen(false);
            });
        })();
    </script>
    @include('components.confirm-modal')
    @stack('scripts')
</body>
</html>
