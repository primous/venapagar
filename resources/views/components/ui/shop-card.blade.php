@props([
    'product',
])

@php
    $p = $product;
    $stock = $p['stock_status'] ?? 'in_stock';
    $cardImage = \App\Support\MediaPath::resolve($p['image'] ?? null);
@endphp

{{-- Single-layer product card: 12px card, 8px image, no badges or decorative icons. --}}
<article class="group relative flex flex-col h-full rounded-xl border border-line/50 bg-bg p-3 transition-colors duration-200 hover:border-ink/40">
    <div class="aspect-[4/3] rounded-lg overflow-hidden bg-surface">
        @if (! empty($cardImage))
            <img src="{{ asset($cardImage) }}" alt="{{ $p['title'] }}" width="400" height="300" loading="lazy" class="w-full h-full object-cover">
        @endif
    </div>

    <div class="flex-1 flex flex-col pt-3">
        @if (! empty($p['rank']))
            <p class="text-xs font-extrabold text-primary tabular-nums mb-1">N.º {{ $p['rank'] }}</p>
        @endif
        <h3 class="text-sm font-bold text-ink leading-snug line-clamp-2">
            <a href="{{ $p['href'] }}" class="after:absolute after:inset-0 group-hover:text-primary transition-colors">{{ $p['title'] }}</a>
        </h3>
        @if (! empty($p['category']))
            <p class="text-xs text-muted mt-0.5">{{ $p['category'] }}</p>
        @endif

        <div class="mt-auto pt-3">
            <p class="whitespace-nowrap leading-none">
                @if (! empty($p['is_from_price']))
                    <span class="text-xs text-muted">desde</span>
                @endif
                <span class="text-base font-extrabold text-ink tabular-nums">{{ number_format((float) $p['price'], 2, ',', '.') }} €</span>
            </p>
            <p class="mt-1.5 text-xs tabular-nums {{ $stock === 'in_stock' ? 'text-muted' : 'font-semibold text-ink' }}">
                @if ($stock === 'out_of_stock')
                    Agotado
                @elseif ($stock === 'low_stock')
                    Últimas unidades
                @elseif (! empty($p['spec']))
                    {{ $p['spec'] }}
                @else
                    En stock
                @endif
            </p>
        </div>
    </div>
</article>
