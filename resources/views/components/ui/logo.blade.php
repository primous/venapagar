@props([
    'tone' => 'light',      // light = on dark background, dark = on white background
    'tagline' => null,
    'size' => 'md',         // sm | md
])

@php
    $word = $tone === 'light' ? 'text-white' : 'text-ink';
    $sub = $tone === 'light' ? 'text-white/60' : 'text-muted';
    $accent = $tone === 'light' ? 'text-secondary' : 'text-primary';
    $markSize = $size === 'sm' ? 'w-9 h-9' : 'w-10 h-10 lg:w-11 lg:h-11';
    $textSize = $size === 'sm' ? 'text-lg' : 'text-xl lg:text-[23px]';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    {{-- Mark: slanted badge with a bold V whose right arm ends in a spark --}}
    <svg viewBox="0 0 48 48" class="{{ $markSize }} shrink-0" aria-hidden="true" focusable="false">
        <path d="M11 3h33c1.6 0 2.7 1.5 2.3 3l-9.4 36.2A4 4 0 0 1 33 45H4c-1.6 0-2.7-1.5-2.3-3L7.1 6A4 4 0 0 1 11 3Z" fill="var(--color-primary)" />
        <path d="M13.5 12h7.2l3.6 14.6L33.2 12h7.6L27.4 36h-7.6Z" fill="#fff" />
        <path d="M37.6 4.5l1.3 3.4 3.4 1.3-3.4 1.3-1.3 3.4-1.3-3.4-3.4-1.3 3.4-1.3Z" fill="var(--color-secondary)" />
    </svg>

    <span class="flex flex-col leading-none">
        <span class="{{ $textSize }} font-extrabold italic uppercase tracking-tight {{ $word }}">Vena<span class="{{ $accent }}">pagar</span></span>
        @if ($tagline)
            <span class="text-[9.5px] font-semibold uppercase tracking-[0.22em] {{ $sub }} mt-1">{{ $tagline }}</span>
        @endif
    </span>
</span>
