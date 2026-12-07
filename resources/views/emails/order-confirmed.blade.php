¡Gracias por tu pedido, {{ $order->customer_name }}!

Hemos recibido tu pedido {{ $order->order_number }} en VenaPagar.
Como ya sabes, la entrega es totalmente gratuita y ya tenemos toda la información necesaria para el envío; recibirás la llamada del repartidor en cuanto esté listo.

Sigue el estado de tu pedido en cualquier momento (sin cuenta) desde este enlace:
{{ $order->trackingUrl() }}

@foreach ($order->items as $item)
- {{ $item->product_name }}{{ $item->option_label ? ' · '.$item->option_label : '' }} x {{ $item->quantity }}: {{ number_format((float) $item->total_price, 2, ',', '.') }} €
@endforeach
@if ((float) $order->discount_amount > 0)
Descuentos: -{{ number_format((float) $order->discount_amount, 2, ',', '.') }} €
@endif
Envío: gratis
Total: {{ number_format((float) $order->total, 2, ',', '.') }} €

@if ($order->payment_status === \App\Enums\PaymentStatus::Review)
Estamos verificando tu transferencia con la referencia {{ $order->order_number }}. En cuanto la recibamos, preparamos tu pedido y te avisamos.
@else
Realiza la transferencia con la referencia {{ $order->order_number }} para que podamos preparar tu pedido.
@endif

@if ($order->invoice)
Descargar factura PDF: {{ url('/facturas/' . $order->invoice->uuid . '/pdf') }}
@endif

Gracias por confiar en VenaPagar.
