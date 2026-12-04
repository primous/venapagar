@props([
    'variant' => 'default',
    'icon' => null,
])

@php
    $variants = [
        'default' => 'bg-surface text-ink',
        'active' => 'bg-primary text-on-primary',
        'secondary' => 'bg-surface text-ink',
        'success' => 'bg-surface text-ink',
        'danger' => 'bg-surface text-danger',
        'dark' => 'bg-hero text-white',
    ];

    $classes = 'inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-xs font-semibold leading-none ' . ($variants[$variant] ?? $variants['default']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if ($icon)
        <x-ui.icon :name="$icon" class="w-3.5 h-3.5" />
    @endif
    <span>{{ $slot }}</span>
</span>
