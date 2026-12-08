<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Factura {{ $invoice->invoice_number }} — VenaPagar</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #120C09; font-size: 12px; line-height: 1.5; margin: 32px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #C24903; padding-bottom: 16px; margin-bottom: 24px; }
        h1 { font-size: 22px; margin: 0 0 4px 0; color: #120C09; }
        .muted { color: #6E6E6E; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #BCBCBC; text-align: left; }
        th { background: #F7F7F7; font-size: 11px; text-transform: uppercase; }
        .num { text-align: right; }
        .totals { margin-top: 20px; width: 45%; margin-left: auto; }
        .totals td { border: none; padding: 4px 8px; }
        .totals .grand { font-weight: bold; font-size: 14px; border-top: 2px solid #120C09; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>VenaPagar</h1>
            <p class="muted">Avenida de la Vega, 2, 28108 Alcobendas (Madrid) · España<br>+34 697 77 42 95 · admin@venapagar.com</p>
        </div>
        <div style="text-align: right;">
            <strong>FACTURA {{ $invoice->invoice_number }}</strong><br>
            <span class="muted">Fecha: {{ $invoice->issued_at->format('d/m/Y') }}</span><br>
            <span class="muted">Pedido: {{ $order->order_number }}</span>
        </div>
    </div>

    <div>
        <strong>Facturar a:</strong><br>
        {{ $order->customer_name }}<br>
        {{ $order->customer_email }} · {{ $order->customer_phone }}<br>
        {{ $order->shipping_address['address_line'] ?? '' }},
        {{ $order->shipping_address['postal_code'] ?? '' }}
        {{ $order->shipping_address['city'] ?? '' }}
        ({{ $order->shipping_address['province'] ?? '' }})
    </div>

    <table>
        <thead>
            <tr>
                <th>Concepto</th>
                <th class="num">Cant.</th>
                <th class="num">Precio ud.</th>
                <th class="num">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }} @if ($item->option_label) ({{ $item->option_label }}) @endif</td>
                    <td class="num">{{ $item->quantity }}</td>
                    <td class="num">{{ number_format((float) $item->unit_price, 2, ',', '.') }} €</td>
                    <td class="num">{{ number_format((float) $item->total_price, 2, ',', '.') }} €</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal</td>
            <td class="num">{{ number_format((float) $order->subtotal, 2, ',', '.') }} €</td>
        </tr>
        @if ((float) $order->discount_amount > 0)
            <tr>
                <td>Descuentos aplicados</td>
                <td class="num">-{{ number_format((float) $order->discount_amount, 2, ',', '.') }} €</td>
            </tr>
        @endif
        <tr>
            <td>Envío</td>
            <td class="num">{{ (float) $order->shipping_cost > 0 ? number_format((float) $order->shipping_cost, 2, ',', '.').' €' : 'Gratis' }}</td>
        </tr>
        <tr class="grand">
            <td>Total factura</td>
            <td class="num">{{ number_format((float) $invoice->total, 2, ',', '.') }} €</td>
        </tr>
    </table>

    <p class="muted" style="margin-top: 28px;">
        Forma de pago: {{ $order->payment_method->label() }} · Referencia: {{ $order->order_number }}<br>
        Gracias por tu compra en VenaPagar.
    </p>
</body>
</html>
