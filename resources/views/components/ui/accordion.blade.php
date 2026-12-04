@props([
    'id' => null,
    'question',
    'open' => false,
])

@php
    $panelId = ($id ?? 'accordion-' . md5($question)) . '-panel';
@endphp

<div
    x-data="{ open: @js((bool) $open) }"
    {{ $attributes->merge(['class' => 'border-b border-line/50']) }}
>
    <h3>
        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="{{ $panelId }}"
            class="w-full flex items-center justify-between gap-4 py-4 text-left font-bold text-sm md:text-base text-ink hover:text-primary transition-colors duration-200 min-h-[48px] cursor-pointer"
        >
            <span>{{ $question }}</span>
            <x-ui.icon
                name="chevron-down"
                class="w-5 h-5 text-muted shrink-0 transition-transform duration-200"
                x-bind:class="open ? 'rotate-180' : ''"
            />
        </button>
    </h3>
    <div
        id="{{ $panelId }}"
        x-show="open"
        x-collapse
        x-cloak
        class="pb-5 text-sm text-muted leading-relaxed max-w-[75ch]"
    >
        {{ $slot }}
    </div>
</div>
