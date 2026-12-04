@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'iconPosition' => 'left',
    'disabled' => false,
    'wireTarget' => null,
    'fullWidth' => false,
])

@php
    $variants = [
        'primary' => 'bg-primary text-on-primary hover:bg-primary-hover border border-transparent',
        'secondary' => 'bg-bg text-ink border border-line/70 hover:border-ink',
        'ghost' => 'bg-transparent text-ink hover:bg-surface border border-transparent',
        'outline-light' => 'bg-transparent text-white border border-white/35 hover:bg-white/10 hover:border-white/60',
        'white' => 'bg-white text-ink hover:bg-surface border border-transparent',
    ];

    $sizes = [
        'sm' => 'px-3.5 py-2 text-xs min-h-[38px] gap-1.5',
        'md' => 'px-5 py-2.5 text-sm min-h-[44px] gap-2',
        'lg' => 'px-6 py-3.5 text-base min-h-[48px] gap-2.5',
    ];

    $classes = implode(' ', array_filter([
        'inline-flex items-center justify-center font-bold rounded-lg transition-colors duration-200 cursor-pointer select-none',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary',
        'disabled:opacity-50 disabled:pointer-events-none aria-disabled:opacity-50 aria-disabled:pointer-events-none',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
        $fullWidth ? 'w-full' : '',
    ]));
@endphp

@if ($href)
    <a
        href="{{ $disabled ? '#' : $href }}"
        @if ($disabled) aria-disabled="true" tabindex="-1" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($icon && $iconPosition === 'left')
            <x-ui.icon :name="$icon" class="w-4 h-4" />
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <x-ui.icon :name="$icon" class="w-4 h-4" />
        @endif
    </a>
@else
    <button
        type="{{ $type }}"
        @if ($disabled) disabled aria-disabled="true" @endif
        @if ($wireTarget) wire:loading.attr="disabled" wire:target="{{ $wireTarget }}" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($wireTarget)
            <span wire:loading wire:target="{{ $wireTarget }}" class="inline-block w-4 h-4 border-2 border-current border-t-transparent rounded-full animate-spin" aria-hidden="true"></span>
        @endif
        @if ($icon && $iconPosition === 'left')
            <x-ui.icon :name="$icon" class="w-4 h-4" />
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <x-ui.icon :name="$icon" class="w-4 h-4" />
        @endif
    </button>
@endif
