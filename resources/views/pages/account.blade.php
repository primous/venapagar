<x-layout.app title="Mi cuenta — VenaPagar" description="Historial de pedidos, descarga de facturas PDF y suscripciones Plan Invierno.">
    <x-layout.section bg="white" spacing="compact" class="border-b border-line/50">
        <x-layout.container class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="heading-section text-ink">Hola, {{ auth()->user()->name }}</h1>
                <p class="text-sm text-muted mt-1">{{ auth()->user()->email }}</p>
            </div>
            <form action="{{ url('/salir') }}" method="POST">
                @csrf
                <x-ui.button type="submit" variant="secondary" size="sm">Cerrar sesión</x-ui.button>
            </form>
        </x-layout.container>
    </x-layout.section>

    <x-layout.section bg="white">
        <x-layout.container class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-6">
                <h2 class="text-xl font-extrabold text-ink">Tus pedidos</h2>

                @forelse ($orders as $order)
                    <div class="rounded-xl border border-line/50 p-5 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-line/40">
                            <div>
                                <p class="text-sm font-extrabold text-ink tabular-nums">Pedido {{ $order->order_number }}</p>
                                <p class="text-xs text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <x-ui.badge variant="default">{{ $order->status->label() }}</x-ui.badge>
                                <span class="text-base font-extrabold text-ink tabular-nums">{{ number_format((float) $order->total, 2, ',', '.') }} €</span>
                            </div>
                        </div>

                        <ul class="space-y-1.5 text-sm text-muted">
                            @foreach ($order->items as $item)
                                <li class="flex justify-between">
                                    <span>{{ $item->quantity }} × {{ $item->product_name }} {{ $item->option_label ? '(' . $item->option_label . ')' : '' }}</span>
                                    <span class="font-semibold text-ink tabular-nums">{{ number_format((float) $item->total_price, 2, ',', '.') }} €</span>
                                </li>
                            @endforeach
                        </ul>

                        @if ($order->invoice)
                            <div class="pt-2 flex justify-end">
                                <x-ui.button :href="url('/cuenta/facturas/' . $order->invoice->id . '/pdf')" variant="secondary" size="sm" icon="download">
                                    Descargar factura PDF ({{ $order->invoice->invoice_number }})
                                </x-ui.button>
                            </div>
                        @endif
                    </div>
                @empty
                    <x-ui.empty-state
                        icon="package"
                        title="Todavía no has realizado ningún pedido"
                        :description="\App\Support\CurrentUniverse::isPs5() ? 'Descubre consolas PS5, juegos y accesorios oficiales.' : 'Explora nuestro catálogo de leña seca, pellets y estufas.'"
                        action-label="Ver catálogo"
                        :action-href="url(\App\Support\CurrentUniverse::isPs5() ? '/ps5' : '/')"
                    />
                @endforelse
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="rounded-xl border border-line/50 p-5 space-y-4">
                    <h2 class="text-lg font-extrabold text-ink">Plan Invierno</h2>
                    @forelse ($subscriptions as $sub)
                        <div class="pt-4 border-t border-line/50 space-y-1 text-sm">
                            <p class="font-bold text-ink">{{ $sub->product?->name ?? 'Plan personalizado' }}</p>
                            <p class="text-xs text-muted">Cantidad: {{ $sub->quantity }} · Estado: {{ $sub->status->label() }}</p>
                            <p class="text-xs text-ink font-semibold">Meses: {{ implode(', ', $sub->delivery_months ?? []) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-muted">Aún no tienes entregas programadas.</p>
                        <x-ui.button :href="url('/plan-invierno')" variant="primary" size="sm" :full-width="true">Activar Plan Invierno</x-ui.button>
                    @endforelse
                </div>
            </div>
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
