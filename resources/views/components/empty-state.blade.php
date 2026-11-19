@props([
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center px-6 py-12']) }}>
    <div class="w-14 h-14 rounded-full bg-navy-50 text-navy-600 flex items-center justify-center mb-4" aria-hidden="true">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4m16 0h-5l-1 2h-4l-1-2H4"/>
        </svg>
    </div>
    <h3 class="text-base font-bold text-slate-900">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1.5 max-w-md text-sm text-slate-600 leading-relaxed">{{ $description }}</p>
    @endif
    @if (!$slot->isEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
