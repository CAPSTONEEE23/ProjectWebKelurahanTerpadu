@php
    $unreadCount = 0;
    $readCount = 0;
    $recentNotifs = collect();
    if (auth()->check()) {
        $unreadCount = \App\Models\Notifikasi::where('user_id', auth()->id())
            ->where('is_dibaca', false)
            ->count();
        $readCount = \App\Models\Notifikasi::where('user_id', auth()->id())
            ->where('is_dibaca', true)
            ->count();
        $recentNotifs = \App\Models\Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->take(12)
            ->get();
    }
@endphp

<div class="relative" id="notif-dropdown-wrapper">
    <button type="button"
            onclick="document.getElementById('profile-dropdown-menu')?.classList.add('hidden'); document.getElementById('notif-dropdown-menu').classList.toggle('hidden')"
            class="relative p-2 rounded-xl text-slate-600 hover:text-[#0d5c9f] hover:bg-slate-100 transition cursor-pointer"
            title="Notifikasi"
            aria-label="Buka notifikasi">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    {{-- Dropdown Panel --}}
    <div id="notif-dropdown-menu"
         class="hidden fixed sm:absolute inset-x-4 sm:inset-x-auto top-16 sm:top-auto sm:right-0 sm:mt-2 sm:w-96 bg-white rounded-2xl border border-slate-200 shadow-xl z-50 overflow-hidden">

        {{-- Header --}}
        <div class="px-4 py-3 bg-slate-50/90 border-b border-slate-100 space-y-2.5">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-900 uppercase tracking-wider">Notifikasi</span>
                    @if($unreadCount > 0)
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-600 text-white">
                            {{ $unreadCount }} Baru
                        </span>
                    @endif
                </div>

                @if($unreadCount > 0)
                    <form action="{{ route('notifikasi.baca-semua') }}" method="POST" data-no-confirm="true">
                        @csrf
                        <button type="submit" class="text-[11px] font-bold text-[#0d5c9f] hover:text-[#0b4f8a] transition-colors cursor-pointer">
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </div>

            {{-- Filter Tab Semua / Belum Dibaca --}}
            @if($recentNotifs->isNotEmpty())
                <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-200/70 text-[11px]">
                    <button type="button" data-notif-filter="semua"
                            class="notif-filter-btn px-2.5 py-1 rounded-md bg-white text-[#0d5c9f] font-bold shadow-2xs transition-colors cursor-pointer">
                        Semua
                    </button>
                    <button type="button" data-notif-filter="belum"
                            class="notif-filter-btn px-2.5 py-1 rounded-md text-slate-600 hover:text-[#0d5c9f] font-semibold transition-colors cursor-pointer">
                        Belum Dibaca ({{ $unreadCount }})
                    </button>
                </div>
            @endif
        </div>

        {{-- Daftar Notifikasi --}}
        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100" id="notif-list-container">
            @forelse($recentNotifs as $notif)
                <div class="notif-item group flex items-start gap-2 px-4 py-3 hover:bg-slate-50 transition-colors {{ !$notif->is_dibaca ? 'bg-blue-50/40' : 'bg-white' }}"
                     data-read="{{ $notif->is_dibaca ? '1' : '0' }}">
                    <a href="{{ route('notifikasi.baca', $notif->id) }}" class="flex-1 min-w-0 flex items-start gap-2.5">
                        <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ !$notif->is_dibaca ? 'bg-[#0d5c9f]' : 'bg-slate-300' }}"></span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs {{ !$notif->is_dibaca ? 'font-bold text-slate-900' : 'font-semibold text-slate-700' }} truncate">
                                {{ $notif->judul }}
                            </p>
                            <p class="text-[11px] text-slate-600 line-clamp-2 mt-0.5 leading-relaxed">{{ $notif->pesan }}</p>
                            <span class="text-[10px] text-slate-400 mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                    </a>

                    <form action="{{ route('notifikasi.hapus', $notif->id) }}" method="POST" data-no-confirm="true" class="shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-6 h-6 rounded-md inline-flex items-center justify-center text-slate-300 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                                title="Hapus notifikasi"
                                aria-label="Hapus notifikasi">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </form>
                </div>
            @empty
                <div class="py-8 px-4 text-center text-slate-400 space-y-1">
                    <svg class="w-7 h-7 mx-auto opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <p class="text-xs font-semibold">Belum ada notifikasi masuk</p>
                </div>
            @endforelse

            <div id="notif-empty-unread" class="hidden py-8 px-4 text-center text-slate-400">
                <p class="text-xs font-semibold">Semua notifikasi sudah dibaca</p>
            </div>
        </div>

        {{-- Footer Bersihkan yang Sudah Dibaca --}}
        @if($readCount > 0)
            <div class="px-4 py-2.5 bg-slate-50/90 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-slate-500">{{ $readCount }} sudah dibaca</span>
                <form action="{{ route('notifikasi.bersihkan-dibaca') }}" method="POST"
                      data-confirm-title="Hapus Notifikasi Sudah Dibaca?"
                      data-confirm-message="Seluruh notifikasi yang sudah dibaca akan dihapus dari daftar Anda."
                      data-confirm-btn="Ya, Hapus"
                      data-confirm-type="danger">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-bold text-rose-600 hover:text-rose-700 transition-colors cursor-pointer">
                        Hapus yang Sudah Dibaca
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('notif-dropdown-wrapper');
    const menu = document.getElementById('notif-dropdown-menu');
    const filterBtns = document.querySelectorAll('.notif-filter-btn');
    const items = document.querySelectorAll('.notif-item');
    const emptyUnread = document.getElementById('notif-empty-unread');

    document.addEventListener('click', function (e) {
        if (wrapper && menu && !wrapper.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });

    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const mode = btn.dataset.notifFilter;

            filterBtns.forEach(function (b) {
                const active = b.dataset.notifFilter === mode;
                b.classList.toggle('bg-white', active);
                b.classList.toggle('text-[#0d5c9f]', active);
                b.classList.toggle('font-bold', active);
                b.classList.toggle('shadow-2xs', active);
                b.classList.toggle('text-slate-600', !active);
                b.classList.toggle('font-semibold', !active);
            });

            let visibleCount = 0;
            items.forEach(function (item) {
                const show = mode === 'semua' || item.dataset.read === '0';
                item.classList.toggle('hidden', !show);
                item.classList.toggle('flex', show);
                if (show) visibleCount++;
            });

            if (emptyUnread) {
                emptyUnread.classList.toggle('hidden', !(mode === 'belum' && visibleCount === 0));
            }
        });
    });
});
</script>
