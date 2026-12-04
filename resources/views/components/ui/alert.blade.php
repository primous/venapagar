@props([
    'variant' => 'info',
    'title' => null,
])

@php
    $styles = [
        'info' => 'bg-surface text-ink',
        'success' => 'bg-surface text-ink',
        'danger' => 'bg-surface text-danger',
    ];
    $icons = [
        'info' => 'info',
        'success' => 'check-circle',
        'danger' => 'alert-circle',
    ];
@endphp

<div
    role="{{ $variant === 'danger' ? 'alert' : 'status' }}"
    {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-lg p-4 text-sm ' . ($styles[$variant] ?? $styles['info'])]) }}
>
    <x-ui.icon :name="$icons[$variant] ?? 'info'" class="w-5 h-5 shrink-0 mt-0.5" />
    <div class="space-y-1">
        @if ($title)
            <p class="font-semibold text-ink">{{ $title }}</p>
        @endif
        <div class="text-ink">{{ $slot }}</div>
    </div>
</div>
