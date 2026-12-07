@php
    $eur = fn ($v) => number_format((float) $v, 2, ',', '.').' €';
    $inReview = $order->payment_status === \App\Enums\PaymentStatus::Review;
    $isPaid = $order->payment_status === \App\Enums\PaymentStatus::Paid;
    $firstName = \Illuminate\Support\Str::of($order->customer_name)->before(' ');
    $trackingUrl = $order->trackingUrl();
@endphp

<x-layout.app title="Pedido recibido — VenaPagar" description="Hemos recibido tu pedido en VenaPagar.">
    <section class="bg-bg py-12">
        <x-layout.container>
            <div class="max-w-2xl mx-auto">
                <x-ui.icon name="check-circle" class="w-10 h-10 text-primary" />
                <h1 class="mt-4 text-[1.75rem] sm:text-[2.125rem] font-extrabold leading-tight tracking-tight text-ink">¡Gracias por tu pedido, {{ $firstName }}!</h1>

                <div class="mt-4 rounded-xl border border-primary/25 bg-surface/80 p-5 text-sm leading-relaxed text-ink space-y-2">
                    <p>
                        Como ya sabes, la entrega es <strong>totalmente gratuita</strong> y ya disponemos de toda la información necesaria para realizar el envío. Recibirás la llamada del repartidor en cuanto tu pedido esté listo.
                    </p>
                    @if ($order->customer_email)
                        <p>
                            Por favor, revisa ahora tu correo electrónico (<span class="font-bold text-ink">{{ $order->customer_email }}</span>): te hemos enviado tu enlace personal de seguimiento del pedido (si no lo ves, revisa la carpeta de correo no deseado).
                        </p>
                    @else
                        <p>
                            Guarda tu enlace personal de seguimiento para consultar en cualquier momento el estado de tu pedido sin necesidad de cuenta.
                        </p>
                    @endif
                </div>

                <div class="mt-6 rounded-xl bg-surface p-5">
                    @if ($isPaid)
                        <p class="text-base font-extrabold text-ink">Pago confirmado</p>
                        <p class="mt-1 text-sm text-ink">Hemos recibido tu transferencia. Estamos preparando tu pedido.</p>
                    @elseif ($inReview)
                        <p class="text-base font-extrabold text-ink">Estamos verificando tu transferencia</p>
                        <p class="mt-1 text-sm text-ink">En cuanto recibamos el pago con la referencia <span class="font-bold">{{ $order->order_number }}</span>, preparamos tu pedido y te avisamos por correo.</p>
                    @else
                        <p class="text-base font-extrabold text-ink">Pendiente de pago</p>
                        <p class="mt-1 text-sm text-ink">Realiza la transferencia con la referencia <span class="font-bold">{{ $order->order_number }}</span> para que podamos preparar tu pedido.</p>
                    @endif
                </div>

                <dl class="mt-8 divide-y divide-line/50 border-y border-line/50 text-sm">
                    <div class="flex justify-between gap-4 py-3"><dt class="text-muted">Número de pedido</dt><dd class="font-bold text-ink">{{ $order->order_number }}</dd></div>
                    <div class="flex justify-between gap-4 py-3"><dt class="text-muted">Método de pago</dt><dd class="font-semibold text-ink">{{ $order->payment_method->label() }}</dd></div>
                    <div class="flex justify-between gap-4 py-3"><dt class="text-muted">Estado del pago</dt><dd class="font-semibold text-ink">{{ $inReview ? 'En verificación' : $order->payment_status->label() }}</dd></div>
                    @if ((float) $order->discount_amount > 0)
                        <div class="flex justify-between gap-4 py-3"><dt class="text-muted">Descuentos aplicados</dt><dd class="font-semibold text-ink tabular-nums">−{{ $eur($order->discount_amount) }}</dd></div>
                    @endif
                    <div class="flex justify-between gap-4 py-3"><dt class="text-muted">Envío</dt><dd class="font-semibold text-ink">Gratis</dd></div>
                    <div class="flex justify-between items-baseline gap-4 py-4"><dt class="text-base font-extrabold text-ink">Total</dt><dd class="text-2xl font-extrabold text-ink tabular-nums">{{ $eur($order->total) }}</dd></div>
                </dl>

                <h2 class="mt-8 text-base font-extrabold text-ink">Próximos pasos</h2>
                <ol class="mt-3 space-y-3">
                    @foreach (['Verificamos tu transferencia.', 'Preparamos tu pedido y te confirmamos la entrega por correo.', 'Recibes tu pedido en casa, con envío gratuito.'] as $i => $stepText)
                        <li class="flex items-start gap-3 text-sm text-ink">
                            <span class="shrink-0 w-7 h-7 rounded-lg bg-ink text-white text-xs font-extrabold inline-flex items-center justify-center tabular-nums">{{ $i + 1 }}</span>
                            <span class="pt-1">{{ $stepText }}</span>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-8 flex flex-col sm:flex-row flex-wrap gap-3">
                    <x-ui.button :href="$trackingUrl" variant="primary" icon="truck">Seguir mi pedido</x-ui.button>
                    @if ($order->invoice)
                        <x-ui.button :href="url('/facturas/' . $order->invoice->uuid . '/pdf')" variant="secondary" icon="download">Descargar factura</x-ui.button>
                    @endif
                    <x-ui.button :href="url(\App\Support\CurrentUniverse::isPs5() ? '/ps5' : '/')" variant="secondary">Seguir comprando</x-ui.button>
                </div>

                <div class="mt-4 rounded-lg border border-line/50 bg-bg px-4 py-3 text-xs text-muted break-all">
                    <span class="font-bold text-ink">Enlace directo de seguimiento:</span>
                    <a href="{{ $trackingUrl }}" class="text-primary hover:underline ml-1">{{ $trackingUrl }}</a>
                </div>
            </div>
        </x-layout.container>
    </section>
</x-layout.app>
