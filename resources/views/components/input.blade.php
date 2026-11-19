@props([
    'name',
    'label' => null,
    'type' => 'text',      // text | email | password | tel | date | number | textarea | ...
    'hint' => null,
    'required' => false,
    'value' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = isset($errors) && $errors->has($name);
    $describedBy = trim(($hint ? $id . '-hint ' : '') . ($hasError ? $id . '-error' : ''));
    $current = $type === 'password' ? null : old($name, $value);
@endphp

<div>
    @if ($label)
        <label for="{{ $id }}" class="form-label">
            {{ $label }}@if ($required)<span class="req" aria-hidden="true">*</span>@endif
        </label>
    @endif

    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}"
                  @if ($required) required @endif
                  @if ($hasError) aria-invalid="true" @endif
                  @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                  {{ $attributes->except('id')->merge(['class' => 'form-input']) }}>{{ $current }}</textarea>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $current }}"
               @if ($required) required @endif
               @if ($hasError) aria-invalid="true" @endif
               @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
               {{ $attributes->except('id')->merge(['class' => 'form-input']) }}>
    @endif

    @if ($hint)
        <p id="{{ $id }}-hint" class="form-hint">{{ $hint }}</p>
    @endif
    @if ($hasError)
        <p id="{{ $id }}-error" class="form-error" role="alert">{{ $errors->first($name) }}</p>
    @endif
</div>
