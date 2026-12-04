@props([
    'icon' => 'package',
    'title',
    'description' => null,
    'actionLabel' => null,
    'actionHref' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-line/50 p-8 md:p-12 text-center']) }}>
    <x-ui.icon :name="$icon" class="w-8 h-8 mx-auto text-ink" />
    <h3 class="mt-4 text-lg font-extrabold text-ink">{{ $title }}</h3>
    @if ($description)
        <p class="mt-2 text-sm text-muted max-w-md mx-auto">{{ $description }}</p>
    @endif
    @if ($actionLabel && $actionHref)
        <div class="mt-6">
            <x-ui.button :href="$actionHref" variant="primary">{{ $actionLabel }}</x-ui.button>
        </div>
    @endif
</div>
