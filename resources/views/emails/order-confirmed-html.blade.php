@php
    $eur = fn ($v) => number_format((float) $v, 2, ',', '.').' €';
    $payment = $order->payments->first();
    $inReview = $order->payment_status === \App\Enums\PaymentStatus::Review;
    $bank = \App\Support\BankDetails::get();
    $trackingUrl = $order->trackingUrl();
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pedido {{ $order->order_number }}</title>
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
                        <p style="margin:0;font-size:22px;font-weight:800;">¡Gracias por tu pedido, {{ $order->customer_name }}!</p>
                        <p style="margin:10px 0 0;font-size:15px;line-height:1.6;color:#3a3330;">
                            Hemos recibido tu pedido <strong>{{ $order->order_number }}</strong>. Como ya sabes, la entrega es <strong>totalmente gratuita</strong> y ya disponemos de todos los datos necesarios para realizar el envío; recibirás la llamada del repartidor en cuanto esté listo.
                        </p>

                        <p style="margin:18px 0 0;padding:14px 16px;background:#fff7f2;border:1px solid #f0d4c2;border-radius:8px;font-size:14px;line-height:1.55;">
                            <strong>Sigue tu pedido en cualquier momento (sin cuenta):</strong><br>
                            Cada actualización que realice nuestro equipo (pendiente, pago validado, en preparación, en reparto o entregado) aparecerá al instante en este enlace:<br>
                            <a href="{{ $trackingUrl }}" style="color:#c24903;font-weight:700;word-break:break-all;">{{ $trackingUrl }}</a>
                        </p>

                        @if ($inReview)
                            <p style="margin:18px 0 0;padding:14px 16px;background:#f7f7f7;border-radius:8px;font-size:14px;line-height:1.5;">
                                <strong>Estamos verificando tu transferencia.</strong> En cuanto la recibamos con la referencia <strong>{{ $order->order_number }}</strong>, preparamos tu pedido y te avisamos.
                            </p>
                        @else
                            <p style="margin:18px 0 0;padding:14px 16px;background:#f7f7f7;border-radius:8px;font-size:14px;line-height:1.5;">
                                <strong>Pendiente de pago.</strong> Realiza la transferencia con la referencia <strong>{{ $order->order_number }}</strong> para que podamos preparar tu pedido.
                            </p>
                        @endif

                        <p style="margin:26px 0 8px;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#6e6e6e;">Tu pedido</p>
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td style="padding:8px 0;border-bottom:1px solid #eeeeee;">
                                        {{ $item->product_name }}@if ($item->option_label) · {{ $item->option_label }}@endif
                                        <span style="color:#6e6e6e;"> × {{ $item->quantity }}</span>
                                    </td>
                                    <td align="right" style="padding:8px 0;border-bottom:1px solid #eeeeee;font-weight:700;white-space:nowrap;">{{ $eur($item->total_price) }}</td>
                                </tr>
                            @endforeach
                            @if ((float) $order->discount_amount > 0)
                                <tr>
                                    <td style="padding:8px 0;color:#6e6e6e;">Descuentos</td>
                                    <td align="right" style="padding:8px 0;white-space:nowrap;">−{{ $eur($order->discount_amount) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td style="padding:8px 0;color:#6e6e6e;">Envío</td>
                                <td align="right" style="padding:8px 0;">Gratis</td>
                            </tr>
                            <tr>
                                <td style="padding:12px 0 0;font-size:16px;font-weight:800;border-top:1px solid #dddddd;">Total</td>
                                <td align="right" style="padding:12px 0 0;font-size:20px;font-weight:800;border-top:1px solid #dddddd;white-space:nowrap;">{{ $eur($order->total) }}</td>
                            </tr>
                        </table>

                        @if (filled($bank['bank_account']))
                            <p style="margin:26px 0 8px;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#6e6e6e;">Datos de la transferencia</p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;line-height:1.6;">
                                <tr><td style="color:#6e6e6e;">Banco</td><td align="right"><strong>{{ $bank['bank_name'] }}</strong></td></tr>
                                <tr><td style="color:#6e6e6e;">Beneficiario</td><td align="right"><strong>{{ $bank['bank_beneficiary'] }}</strong></td></tr>
                                <tr><td style="color:#6e6e6e;">IBAN</td><td align="right"><strong>{{ $bank['bank_account'] }}</strong></td></tr>
                                <tr><td style="color:#6e6e6e;">Importe</td><td align="right"><strong>{{ $eur($order->total) }}</strong></td></tr>
                                <tr><td style="color:#6e6e6e;">Referencia</td><td align="right"><strong style="color:#c24903;">{{ $order->order_number }}</strong></td></tr>
                            </table>
                        @endif

                        <p style="margin:26px 0 8px;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#6e6e6e;">Próximos pasos</p>
                        <ol style="margin:0;padding-left:18px;font-size:14px;line-height:1.7;">
                            <li>Verificamos tu transferencia.</li>
                            <li>Preparamos tu pedido y te confirmamos la entrega.</li>
                            <li>Recibes tu pedido en casa, con envío gratuito.</li>
                        </ol>

                        <p style="margin:28px 0 0;">
                            <a href="{{ $trackingUrl }}" style="display:inline-block;background:#c24903;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;padding:12px 20px;border-radius:8px;">Seguir mi pedido en vivo</a>
                            @if ($order->invoice)
                                <a href="{{ url('/facturas/' . $order->invoice->uuid . '/pdf') }}" style="display:inline-block;margin-left:8px;background:#120c09;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;padding:12px 18px;border-radius:8px;">Descargar factura PDF</a>
                            @endif
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:18px 28px;background:#f7f7f7;font-size:12px;color:#6e6e6e;line-height:1.5;">
                        ¿Alguna duda? Responde a este correo o escríbenos desde {{ url('/contacto') }}.<br>
                        VenaPagar · Leña, pellets, estufas y PlayStation 5.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
