<div class="space-y-4">
    @if (count($summary['items']))
        <ul class="divide-y divide-line/50">
            @foreach ($summary['items'] as $item)
                <li class="py-3.5 flex items-start justify-between gap-3">
                    <div class="space-y-1">
                        <x-ui.badge variant="{{ $item['universe'] === 'ps5' ? 'active' : 'secondary' }}">
                            {{ $item['universe'] === 'ps5' ? 'PS5' : 'Leña' }}
                        </x-ui.badge>
                        <p class="text-sm font-semibold text-ink leading-snug">{{ $item['name'] }}</p>
                        @if ($item['option_label'])
                            <p class="text-xs text-muted">{{ $item['option_label'] }}</p>
                        @endif
                        <p class="text-sm font-bold text-primary tabular-nums">
                            {{ number_format($item['line_total'], 2, ',', '.') }} €
                        </p>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <button
                            type="button"
                            wire:click="decrement('{{ $item['key'] }}')"
                            aria-label="Reducir cantidad"
                            class="w-8 h-8 rounded-[var(--radius-control)] border border-line flex items-center justify-center text-ink hover:bg-surface cursor-pointer"
                        >
                            <x-ui.icon name="minus" class="w-3.5 h-3.5" />
                        </button>
                        <span class="w-7 text-center text-xs font-bold text-ink tabular-nums">{{ $item['quantity'] }}</span>
                        <button
                            type="button"
                            wire:click="increment('{{ $item['key'] }}')"
                            aria-label="Aumentar cantidad"
                            class="w-8 h-8 rounded-[var(--radius-control)] border border-line flex items-center justify-center text-ink hover:bg-surface cursor-pointer"
                        >
                            <x-ui.icon name="plus" class="w-3.5 h-3.5" />
                        </button>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="border-t border-line/50 pt-4 space-y-1.5 text-sm">
            <div class="flex justify-between">
                <span class="text-muted">Subtotal</span>
                <span class="font-bold text-ink tabular-nums">{{ number_format($summary['subtotal'], 2, ',', '.') }} €</span>
            </div>
            @if ($summary['pack_discount'] > 0)
                <div class="flex justify-between text-ink font-semibold">
                    <span>Descuento pack PS5</span>
                    <span class="tabular-nums">-{{ number_format($summary['pack_discount'], 2, ',', '.') }} €</span>
                </div>
            @endif
            <div class="flex justify-between pt-2 border-t border-line/40">
                <span class="font-extrabold text-ink">Total</span>
                <span class="text-base font-extrabold text-ink tabular-nums">{{ number_format($summary['total'], 2, ',', '.') }} €</span>
            </div>
        </div>
    @else
        <x-ui.empty-state
            icon="shopping-cart"
            title="Tu carrito está vacío"
            description="Añade productos al carrito para tramitar tu pedido con envío programado."
        />
    @endif
</div>
