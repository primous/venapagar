@props([
    'bg' => 'white',
    'spacing' => 'default',
    'id' => null,
])

@php
    $bgClasses = match ($bg) {
        'surface' => 'bg-surface text-ink',
        'hero' => 'bg-hero text-white',
        'primary' => 'bg-primary text-on-primary',
        default => 'bg-bg text-ink',
    };

    $spacingClasses = match ($spacing) {
        'compact' => 'py-8 md:py-10',
        'none' => '',
        default => 'py-12',
    };
@endphp

<section
    @if ($id) id="{{ $id }}" @endif
    {{ $attributes->merge(['class' => "universe-transition {$bgClasses} {$spacingClasses}"]) }}
>
    {{ $slot }}
</section>
