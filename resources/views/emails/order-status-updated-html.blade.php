@php
    $trackingUrl = $order->trackingUrl();
    $statusEs = $order->status->label('es');
    $paymentEs = $order->payment_status === \App\Enums\PaymentStatus::Review ? 'En verificación' : $order->payment_status->label('es');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Actualización de pedido {{ $order->order_number }}</title>
</head>
<body style="margin:0;padding:0;background:#f7f7f7;font-family:Arial,Helvetica,sans-serif;color:#120c09;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7f7f7;padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:12px;overflow:hidden;">
                <tr>
                    <td style="background:#120c09;padding:20px 28px;">
                        <span style="font-size:22px;font-weight:800;font-style:italic;color:#ffffff;letter-spacing:-0.5px;">VENA<span style="color:#f1ae35;">PAGAR</span></span>
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px;">
                        <p style="margin:0;font-size:20px;font-weight:800;">Hola, {{ $order->customer_name }}</p>
                        <p style="margin:10px 0 0;font-size:15px;line-height:1.55;color:#3a3330;">
                            Tu pedido <strong>{{ $order->order_number }}</strong> ha cambiado de estado.
                        </p>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:18px 0 0;background:#f7f7f7;border-radius:8px;font-size:14px;">
                            <tr>
                                <td style="padding:12px 16px;color:#6e6e6e;">Estado del pedido</td>
                                <td align="right" style="padding:12px 16px;font-weight:800;color:#c24903;">{{ $statusEs }}</td>
                            </tr>
                            <tr>
                                <td style="padding:0 16px 12px;color:#6e6e6e;">Estado del pago</td>
                                <td align="right" style="padding:0 16px 12px;font-weight:700;">{{ $paymentEs }}</td>
                            </tr>
                        </table>

                        <p style="margin:18px 0 0;font-size:14px;line-height:1.6;color:#3a3330;">
                            Como ya sabes, el envío es <strong>totalmente gratuito</strong> y ya tenemos todos tus datos para la entrega. Recibirás la llamada del repartidor en cuanto tu pedido esté listo.
                        </p>

                        <p style="margin:24px 0 0;">
                            <a href="{{ $trackingUrl }}" style="display:inline-block;background:#c24903;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;padding:12px 20px;border-radius:8px;">Ver seguimiento del pedido</a>
                        </p>

                        <p style="margin:16px 0 0;font-size:12px;color:#6e6e6e;word-break:break-all;">
                            Enlace directo: <a href="{{ $trackingUrl }}" style="color:#c24903;">{{ $trackingUrl }}</a>
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:18px 28px;background:#f7f7f7;font-size:12px;color:#6e6e6e;line-height:1.5;">
                        VenaPagar · Leña, pellets, estufas y PlayStation 5.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
