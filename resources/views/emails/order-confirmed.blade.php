¡Gracias, {{ $order->customer_name }}!

Hemos recibido tu pedido {{ $order->order_number }} en VenaPagar.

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

Ver tu pedido: {{ route('orders.confirmation', ['order' => $order->order_number]) }}

Gracias por confiar en VenaPagar.
