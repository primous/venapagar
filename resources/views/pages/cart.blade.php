<x-layout.app
    title="Carrito de compra — VenaPagar"
    description="Revisa los artículos de tu carrito VenaPagar antes de finalizar tu pedido."
    :cart-count="$cartCount ?? 0"
>
    <x-layout.section bg="white" spacing="compact" class="border-b border-line/50">
        <x-layout.container>
            <h1 class="heading-section text-ink">Tu carrito VenaPagar</h1>
            <p class="text-sm text-muted mt-1">Entrega gratuita en toda España.</p>
        </x-layout.container>
    </x-layout.section>

    <x-layout.section bg="white">
        <x-layout.container>
            @if (count($items ?? []))
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-8 border-y border-line/50 divide-y divide-line/50">
                        @foreach ($items as $item)
                            <div class="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <p class="text-xs font-semibold text-muted">{{ $item['universe'] === 'ps5' ? 'PlayStation' : 'Leña & Calor' }}</p>
                                    <h2 class="text-base font-bold text-ink">{{ $item['name'] }}</h2>
                                    @if (! empty($item['option_label']))
                                        <p class="text-xs text-muted">{{ $item['option_label'] }}</p>
                                    @endif
                                    <p class="text-sm font-bold text-ink tabular-nums">{{ number_format($item['unit_price'], 2, ',', '.') }} € / ud.</p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <form action="{{ url('/carrito/actualizar') }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <label for="qty-{{ $item['key'] }}" class="sr-only">Cantidad</label>
                                        <input id="qty-{{ $item['key'] }}" type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="99" class="w-16 rounded-lg border border-line/70 px-2.5 py-2 text-base sm:text-sm text-center font-bold tabular-nums min-h-[44px]">
                                        <x-ui.button type="submit" variant="secondary" size="sm">Actualizar</x-ui.button>
                                    </form>

                                    <form action="{{ url('/carrito/eliminar') }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <button type="submit" aria-label="Eliminar {{ $item['name'] }}" class="w-11 h-11 rounded-lg border border-line/70 flex items-center justify-center text-ink hover:border-ink cursor-pointer">
                                            <x-ui.icon name="trash" class="w-4 h-4" />
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="lg:col-span-4 rounded-xl border border-line/50 p-6 space-y-5">
                        <h2 class="text-lg font-extrabold text-ink">Resumen</h2>
                        <dl class="space-y-2.5 text-sm border-y border-line/50 py-4">
                            <div class="flex justify-between">
                                <dt class="text-muted">Subtotal</dt>
                                <dd class="font-bold text-ink tabular-nums">{{ number_format($subtotal, 2, ',', '.') }} €</dd>
                            </div>
                            @if (($packDiscount ?? 0) > 0)
                                <div class="flex justify-between">
                                    <dt class="text-ink font-semibold">Descuento pack PS5</dt>
                                    <dd class="font-bold text-ink tabular-nums">-{{ number_format($packDiscount, 2, ',', '.') }} €</dd>
                                </div>
                            @endif
                            <div class="flex justify-between pt-2 border-t border-line/40">
                                <dt class="font-extrabold text-ink">Total estimado</dt>
                                <dd class="text-xl font-extrabold text-ink tabular-nums">{{ number_format($total, 2, ',', '.') }} €</dd>
                            </div>
                        </dl>
                        <x-ui.button :href="url('/checkout')" variant="primary" size="lg" :full-width="true">
                            Tramitar pedido
                        </x-ui.button>
                    </div>
                </div>
            @else
                <x-ui.empty-state
                    icon="shopping-cart"
                    title="Tu carrito está vacío"
                    :description="\App\Support\CurrentUniverse::isPs5() ? 'Descubre consolas PS5, los juegos más vendidos y accesorios oficiales.' : 'Explora nuestra selección de leña seca, pellets certificados, briquetas y estufas.'"
                    action-label="Ir a la tienda"
                    :action-href="url(\App\Support\CurrentUniverse::isPs5() ? '/ps5' : '/')"
                />
            @endif
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
