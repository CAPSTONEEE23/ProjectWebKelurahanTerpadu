@php
    $unreadCount = 0;
    $recentNotifs = collect();
    if (auth()->check()) {
        $unreadCount = \App\Models\Notifikasi::where('user_id', auth()->id())
            ->where('is_dibaca', false)
            ->count();
        $recentNotifs = \App\Models\Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->take(8)
            ->get();
    }
@endphp

<div class="relative" id="notif-dropdown-wrapper">
    <button type="button"
            onclick="document.getElementById('notif-dropdown-menu').classList.toggle('hidden')"
            class="relative p-2 rounded-xl text-slate-600 hover:text-[#0a2647] hover:bg-slate-100 transition cursor-pointer"
            title="Notifikasi Sistem">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-extrabold flex items-center justify-center ring-2 ring-white">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    {{-- Dropdown Panel --}}
    <div id="notif-dropdown-menu"
         class="hidden fixed sm:absolute inset-x-4 sm:inset-x-auto top-16 sm:top-auto sm:right-0 sm:mt-2 sm:w-96 bg-white rounded-xl border border-slate-200 shadow-lg z-50 overflow-hidden">
        <div class="px-4 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-xs font-extrabold text-[#0a2647] uppercase tracking-wider">Notifikasi</span>
                @if($unreadCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">
                        {{ $unreadCount }} Baru
                    </span>
                @endif
            </div>
            @if($unreadCount > 0)
                <form action="{{ route('notifikasi.baca-semua') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-[11px] font-bold text-[#0a2647] hover:text-[#b58942] hover:underline cursor-pointer">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
            @forelse($recentNotifs as $notif)
                <a href="{{ route('notifikasi.baca', $notif->id) }}"
                   class="block px-4 py-3 hover:bg-slate-50 transition {{ !$notif->is_dibaca ? 'bg-blue-50/40' : '' }}">
                    <div class="flex items-start gap-2.5">
                        <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ !$notif->is_dibaca ? 'bg-blue-600' : 'bg-slate-300' }}"></span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ $notif->judul }}</p>
                            <p class="text-[11px] text-slate-600 line-clamp-2 mt-0.5 leading-relaxed">{{ $notif->pesan }}</p>
                            <span class="text-[10px] text-slate-400 mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="py-8 px-4 text-center text-slate-400 space-y-1">
                    <svg class="w-7 h-7 mx-auto opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <p class="text-xs font-semibold">Belum ada notifikasi masuk</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('notif-dropdown-wrapper');
    const menu = document.getElementById('notif-dropdown-menu');
    if (wrapper && menu && !wrapper.contains(e.target)) {
        menu.classList.add('hidden');
    }
});
</script>
