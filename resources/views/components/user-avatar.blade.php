@props([
    'user' => null,
    'size' => 'w-9 h-9',
    'ring' => 'ring-2 ring-slate-200',
    'imgId' => null,
    'fallbackId' => null,
])

@php
    $photoUrl = $user?->foto_profil_url;
    $altName = $user?->name ?? 'Foto Profil';
@endphp

<span {{ $attributes->merge(['class' => "{$size} rounded-full overflow-hidden inline-flex items-center justify-center shrink-0 bg-[#eef2f6] {$ring}"]) }}>
    <img @if($imgId) id="{{ $imgId }}" @endif
         src="{{ $photoUrl ?? '' }}"
         alt="{{ $altName }}"
         class="w-full h-full object-cover {{ $photoUrl ? '' : 'hidden' }}">

    {{-- Ilustrasi Orang Netral (Tampil Jika Belum Unggah Foto Profil) --}}
    <svg @if($fallbackId) id="{{ $fallbackId }}" @endif
         class="w-full h-full {{ $photoUrl ? 'hidden' : '' }}"
         viewBox="0 0 64 64"
         fill="none"
         xmlns="http://www.w3.org/2000/svg"
         aria-hidden="true">
        <rect width="64" height="64" rx="32" fill="#E8EEF5"/>
        <circle cx="32" cy="24" r="11" fill="#94A3B8"/>
        <path d="M12 58C14.2 46.2 21.8 40 32 40C42.2 40 49.8 46.2 52 58" fill="#94A3B8"/>
        <circle cx="32" cy="24" r="10.2" fill="#7B8FA6"/>
        <path d="M13.5 58C15.6 47.4 22.6 41.5 32 41.5C41.4 41.5 48.4 47.4 50.5 58" fill="#7B8FA6"/>
    </svg>
</span>
