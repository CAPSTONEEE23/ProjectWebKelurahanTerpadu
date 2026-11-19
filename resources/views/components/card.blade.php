@props([
    'title' => null,
    'padded' => true,
])

<section {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title || isset($actions))
        <div class="card-header">
            @if ($title)
                <h2 class="card-title">{{ $title }}</h2>
            @endif
            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    <div @class(['card-body' => $padded])>
        {{ $slot }}
    </div>
</section>
