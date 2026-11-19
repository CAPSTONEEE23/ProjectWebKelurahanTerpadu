@props([
    'breadcrumbs' => [],
    'title' => '',
    'description' => null,
])

<div class="pb-5 border-b border-slate-200 space-y-2">
    @if(count($breadcrumbs) > 1)
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-sm text-slate-600">
            @foreach($breadcrumbs as $index => $item)
                @if($index > 0)
                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                @endif

                @if(!empty($item['url']) && $index < count($breadcrumbs) - 1)
                    <a href="{{ $item['url'] }}" class="hover:text-navy-900 hover:underline transition-colors">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="font-semibold text-slate-700" aria-current="page">
                        {{ $item['label'] }}
                    </span>
                @endif
            @endforeach
        </nav>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl font-bold text-navy-900 tracking-tight">
                {{ $title }}
            </h1>
            @if($description)
                <p class="text-sm sm:text-base text-slate-600 mt-1 leading-relaxed">
                    {{ $description }}
                </p>
            @endif
        </div>

        @if(isset($actions) && !$actions->isEmpty())
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                {{ $actions }}
            </div>
        @elseif(!$slot->isEmpty())
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                {{ $slot }}
            </div>
        @endif
    </div>
</div>

