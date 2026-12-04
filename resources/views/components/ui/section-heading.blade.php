@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'as' => 'h2',
    'align' => 'left',
    'actionLabel' => null,
    'actionHref' => null,
])

@php
    $tag = in_array($as, ['h1', 'h2', 'h3', 'h4'], true) ? $as : 'h2';
    $isCentered = $align === 'center';
    $headingClasses = match ($tag) {
        'h1' => 'text-[1.75rem] md:text-[2rem] font-extrabold tracking-tight',
        'h2' => 'text-[22px] font-extrabold',
        'h3' => 'text-xl md:text-2xl font-extrabold',
        default => 'text-lg font-extrabold',
    };
@endphp

<div {{ $attributes->merge(['class' => $isCentered ? 'text-center max-w-2xl mx-auto mb-6' : 'flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5']) }}>
    <div class="{{ $isCentered ? '' : 'max-w-2xl' }}">
        @if ($eyebrow)
            <p class="text-xs font-bold uppercase tracking-wider text-muted mb-1.5">{{ $eyebrow }}</p>
        @endif
        <{{ $tag }} class="{{ $headingClasses }} text-ink">
            {{ $title }}
        </{{ $tag }}>
        @if ($subtitle)
            <p class="mt-1 text-sm text-muted max-w-[65ch] {{ $isCentered ? 'mx-auto' : '' }}">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if ($actionLabel && $actionHref && ! $isCentered)
        <a
            href="{{ $actionHref }}"
            class="inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:text-primary-hover shrink-0 transition-colors duration-200"
        >
            <span>{{ $actionLabel }}</span>
            <x-ui.icon name="arrow-right" class="w-4 h-4" />
        </a>
    @endif
</div>
