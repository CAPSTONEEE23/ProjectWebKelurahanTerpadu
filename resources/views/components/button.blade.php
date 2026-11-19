@props([
    'variant' => 'primary', // primary | accent | secondary | danger | success | ghost
    'size' => null,         // sm | lg
    'href' => null,
    'type' => 'button',
    'block' => false,
])

@php
    $classes = 'btn btn-' . $variant
        . ($size ? ' btn-' . $size : '')
        . ($block ? ' btn-block' : '');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
