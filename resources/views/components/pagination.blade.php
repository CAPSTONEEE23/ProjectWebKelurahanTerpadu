@props([
    'paginator',
    'label' => 'data',
])

@if($paginator && $paginator->total() > 0)
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();

        $pages = [];
        if ($last <= 7) {
            for ($i = 1; $i <= $last; $i++) {
                $pages[] = $i;
            }
        } elseif ($current <= 4) {
            $pages = [1, 2, 3, 4, 5, '...', $last];
        } elseif ($current >= $last - 3) {
            $pages = [1, '...', $last - 4, $last - 3, $last - 2, $last - 1, $last];
        } else {
            $pages = [1, '...', $current - 1, $current, $current + 1, '...', $last];
        }
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        {{-- Informasi Jumlah Data --}}
        <p class="text-xs text-slate-600">
            Menampilkan
            <span class="font-semibold text-slate-800">{{ $paginator->firstItem() }}</span>&ndash;<span class="font-semibold text-slate-800">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-slate-800">{{ $paginator->total() }}</span>
            {{ $label }}
        </p>

        {{-- Navigasi Halaman --}}
        <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-wrap items-center gap-1.5">
            {{-- Tombol Sebelumnya --}}
            @if($paginator->onFirstPage())
                <span aria-disabled="true"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-400 text-xs font-medium cursor-not-allowed select-none">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Sebelumnya</span>
                </a>
            @endif

            {{-- Nomor Halaman --}}
            @foreach($pages as $page)
                @if($page === '...')
                    <span class="px-2 py-1.5 text-xs font-medium text-slate-400 select-none">&hellip;</span>
                @elseif((int) $page === $current)
                    <span aria-current="page"
                          class="inline-flex items-center justify-center min-w-[32px] px-2.5 py-1.5 rounded-lg border border-[#0d5c9f] bg-[#0d5c9f] text-white text-xs font-semibold select-none">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}"
                       class="inline-flex items-center justify-center min-w-[32px] px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Tombol Selanjutnya --}}
            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                    <span>Selanjutnya</span>
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @else
                <span aria-disabled="true"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-400 text-xs font-medium cursor-not-allowed select-none">
                    <span>Selanjutnya</span>
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
            @endif
        </nav>
    </div>
@endif

