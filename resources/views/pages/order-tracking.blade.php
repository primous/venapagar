@php
    use App\Enums\OrderStatus;
    use App\Enums\PaymentStatus;

    $eur = fn ($v) => number_format((float) $v, 2, ',', '.').' €';
    $isCancelled = $order->status === OrderStatus::Cancelled;
    $isPaid = $order->payment_status === PaymentStatus::Paid;
    $inReview = $order->payment_status === PaymentStatus::Review;
    $paymentFailed = $order->payment_status === PaymentStatus::Failed;

    $stepIndex = match ($order->status) {
        OrderStatus::Pending => $isPaid ? 1 : 0,
        OrderStatus::Paid => 1,
        OrderStatus::Preparing => 2,
        OrderStatus::Shipped => 3,
        OrderStatus::Delivered => 4,
        OrderStatus::Cancelled => -1,
    };

    $steps = [
        [
            'title' => 'Pedido recibido',
            'desc' => 'Hemos registrado tu pedido '.$order->order_number.' el '.$order->created_at->format('d/m/Y H:i').'.',
        ],
        [
            'title' => $isPaid ? 'Pago confirmado' : ($inReview ? 'Verificando transferencia' : ($paymentFailed ? 'Incidencia con el pago' : 'Pendiente de pago')),
            'desc' => $isPaid
                ? 'Hemos confirmado tu pago correctamente.'
                : ($inReview ? 'Nuestro equipo está comprobando el justificante recibido.' : ($paymentFailed ? 'No hemos podido confirmar el pago. Contáctanos para resolverlo.' : 'Realiza la transferencia con la referencia '.$order->order_number.'.')),
        ],
        [
            'title' => 'En preparación',
            'desc' => 'Estamos preparando tu mercancía y revisando la logística de entrega.',
        ],
        [
            'title' => 'En reparto',
            'desc' => 'Tu pedido ha salido. El repartidor te llamará por teléfono antes de llegar.',
        ],
        [
            'title' => 'Entregado',
            'desc' => 'Pedido entregado correctamente. ¡Gracias por confiar en VenaPagar!',
        ],
    ];

    $address = $order->shipping_address ?? [];
@endphp

<x-layout.app
    :title="'Seguimiento de pedido '.$order->order_number.' — VenaPagar'"
    description="Consulta el estado en tiempo real de tu pedido en VenaPagar sin necesidad de cuenta."
>
    <section class="bg-bg py-10 sm:py-14">
        <x-layout.container>
            <div class="max-w-3xl mx-auto space-y-8">
                {{-- Header card --}}
                <div class="rounded-2xl border border-line/50 bg-surface/60 p-6 sm:p-8">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-muted">Seguimiento de pedido en vivo</p>
                            <h1 class="mt-1 text-[1.75rem] sm:text-[2.125rem] font-extrabold leading-tight tracking-tight text-ink tabular-nums">
                                Pedido {{ $order->order_number }}
                            </h1>
                            <p class="mt-1 text-xs text-muted">
                                Realizado el {{ $order->created_at->format('d/m/Y \a \l\a\s H:i') }}
                                @if ($order->updated_at)
                                    · Última actualización: {{ $order->updated_at->format('d/m/Y H:i') }}
                                @endif
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-hero text-white px-3.5 py-1.5 text-xs font-extrabold">
                                {{ $order->status->label() }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-line/60 bg-bg px-3 py-1.5 text-xs font-bold text-ink">
                                Pago: {{ $inReview ? 'En verificación' : $order->payment_status->label() }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 rounded-xl border border-primary/20 bg-bg p-4 text-sm leading-relaxed text-ink">
                        <p class="font-bold text-ink">Entrega gratuita garantizada</p>
                        <p class="mt-1 text-muted">
                            Como ya sabes, el envío es totalmente gratuito y ya disponemos de tus datos para la entrega.
                            @if ($order->status === OrderStatus::Delivered)
                                Tu pedido figura como entregado.
                            @elseif ($isCancelled)
                                Este pedido ha sido cancelado. Si tienes dudas, contáctanos indicando la referencia <span class="font-bold text-ink">{{ $order->order_number }}</span>.
                            @else
                                Recibirás la llamada del repartidor en el <span class="font-semibold text-ink">{{ $order->customer_phone }}</span> en cuanto tu pedido esté listo.
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Live timeline --}}
                @if ($isCancelled)
                    <div class="rounded-2xl border border-danger/40 bg-danger/5 p-6">
                        <h2 class="text-base font-extrabold text-danger">Pedido cancelado</h2>
                        <p class="mt-1 text-sm text-ink">Este pedido ha quedado cancelado. Si necesitas ayuda o quieres realizar uno nuevo, escríbenos desde <a href="{{ url('/contacto') }}" class="font-bold text-primary underline">Contacto</a>.</p>
                    </div>
                @else
                    <div class="rounded-2xl border border-line/50 bg-bg p-6 sm:p-8">
                        <h2 class="text-lg font-extrabold text-ink mb-6">Estado actual de tu pedido</h2>
                        <ol class="space-y-5">
                            @foreach ($steps as $idx => $step)
                                @php
                                    $completed = $idx <= $stepIndex;
                                    $isCurrent = $idx === $stepIndex;
                                @endphp
                                <li class="flex items-start gap-4">
                                    <span class="shrink-0 w-9 h-9 rounded-full inline-flex items-center justify-center text-xs font-extrabold border transition-colors {{ $completed ? 'bg-primary border-primary text-on-primary' : 'bg-surface border-line/70 text-muted' }}">
                                        @if ($completed)
                                            <x-ui.icon name="check" class="w-4 h-4" />
                                        @else
                                            {{ $idx + 1 }}
                                        @endif
                                    </span>
                                    <div class="flex-1 pt-0.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-sm font-extrabold {{ $completed ? 'text-ink' : 'text-muted' }}">{{ $step['title'] }}</p>
                                            @if ($isCurrent)
                                                <span class="inline-flex items-center rounded-full bg-primary/10 px-2.5 py-0.5 text-[11px] font-bold text-primary">Paso actual</span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-sm text-muted">{{ $step['desc'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                {{-- Delivery summary & itemized breakdown --}}
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="rounded-2xl border border-line/50 bg-bg p-6 space-y-3 text-sm">
                        <h2 class="text-base font-extrabold text-ink">Datos de entrega</h2>
                        <p class="font-semibold text-ink">{{ $order->customer_name }}</p>
                        @if (! empty($address['address_line']))
                            <p class="text-muted">
                                {{ $address['address_line'] }}<br>
                                {{ $address['postal_code'] ?? '' }} {{ $address['city'] ?? '' }}
                                @if (! empty($address['province']))
                                    ({{ $address['province'] }})
                                @endif
                            </p>
                        @endif
                        <p class="text-muted">Teléfono de aviso: <span class="font-semibold text-ink">{{ $order->customer_phone }}</span></p>
                        @if ($order->deliverySlot)
                            <p class="text-xs font-bold text-primary pt-1">
                                Franja reservada: {{ $order->deliverySlot->date?->format('d/m/Y') }} ({{ $order->deliverySlot->start_time }}–{{ $order->deliverySlot->end_time }})
                            </p>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-line/50 bg-bg p-6 space-y-3 text-sm">
                        <h2 class="text-base font-extrabold text-ink">Resumen del pedido</h2>
                        <ul class="divide-y divide-line/40">
                            @foreach ($order->items as $item)
                                <li class="py-2 flex justify-between gap-3">
                                    <span class="text-muted">
                                        {{ $item->quantity }} × <span class="font-semibold text-ink">{{ $item->product_name }}</span>
                                        @if ($item->option_label)
                                            <span class="text-xs">({{ $item->option_label }})</span>
                                        @endif
                                    </span>
                                    <span class="font-bold text-ink tabular-nums shrink-0">{{ $eur($item->total_price) }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="pt-2 border-t border-line/50 space-y-1.5">
                            @if ((float) $order->discount_amount > 0)
                                <div class="flex justify-between text-muted">
                                    <span>Descuentos</span>
                                    <span class="tabular-nums">−{{ $eur($order->discount_amount) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-muted">
                                <span>Envío</span>
                                <span class="font-semibold text-ink">Gratis</span>
                            </div>
                            <div class="flex justify-between text-base font-extrabold text-ink pt-1">
                                <span>Total</span>
                                <span class="tabular-nums">{{ $eur($order->total) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                    <div class="flex flex-wrap gap-3">
                        @if ($order->invoice)
                            <x-ui.button :href="url('/facturas/' . $order->invoice->uuid . '/pdf')" variant="primary" icon="download">
                                Descargar factura PDF ({{ $order->invoice->invoice_number }})
                            </x-ui.button>
                        @endif
                        <x-ui.button :href="url('/')" variant="secondary">Volver a la tienda</x-ui.button>
                    </div>
                    <p class="text-xs text-muted">Guarda este enlace privado para consultar cualquier cambio de estado en cualquier momento.</p>
                </div>
            </div>
        </x-layout.container>
    </section>
</x-layout.app>
