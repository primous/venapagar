Hola, {{ $order->customer_name }}

Tu pedido {{ $order->order_number }} en VenaPagar se ha actualizado:
- Estado del pedido: {{ $order->status->label('es') }}
- Estado del pago: {{ $order->payment_status === \App\Enums\PaymentStatus::Review ? 'En verificación' : $order->payment_status->label('es') }}

Como ya sabes, el envío es totalmente gratuito y ya tenemos todos tus datos para la entrega. Recibirás la llamada del repartidor en cuanto tu pedido esté listo.

Sigue el estado de tu pedido en cualquier momento desde aquí:
{{ $order->trackingUrl() }}

Gracias por confiar en VenaPagar.
