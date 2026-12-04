@php
    $order = $getRecord();
    $payment = $order?->payments()->latest()->first();
@endphp

@if (! $payment)
    <p class="text-sm text-gray-500">Este pedido no tiene pago registrado.</p>
@else
    <div class="grid gap-4 sm:grid-cols-2 text-sm">
        <dl class="space-y-2">
            <div><dt class="text-gray-500">Referencia</dt><dd class="font-semibold">{{ $payment->reference ?? $order->order_number }}</dd></div>
            <div><dt class="text-gray-500">Importe</dt><dd class="font-semibold">{{ number_format((float) $payment->amount, 2, ',', '.') }} €</dd></div>
            <div><dt class="text-gray-500">Estado</dt><dd class="font-semibold">{{ $payment->status->label() }}</dd></div>
            <div><dt class="text-gray-500">Pago declarado por el cliente</dt><dd class="font-semibold">{{ $payment->customer_confirmed_at?->format('d/m/Y H:i') ?? 'No' }}</dd></div>
            @if ($payment->reviewed_at)
                <div><dt class="text-gray-500">Revisado</dt><dd class="font-semibold">{{ $payment->reviewed_at->format('d/m/Y H:i') }}</dd></div>
            @endif
        </dl>
        <div>
            <p class="text-gray-500 mb-2">Justificante</p>
            @if ($payment->proof_path)
                @php $url = route('admin.payment-proof', $payment); @endphp
                @if (preg_match('/\.(jpe?g|png|webp)$/i', $payment->proof_path))
                    <a href="{{ $url }}" target="_blank" rel="noopener"><img src="{{ $url }}" alt="Justificante de pago" class="max-h-72 rounded-lg border border-gray-200"></a>
                @endif
                <a href="{{ $url }}" target="_blank" rel="noopener" class="mt-2 inline-block font-semibold text-primary-600 underline">Abrir justificante</a>
            @else
                <p class="font-semibold">El cliente no ha adjuntado justificante.</p>
            @endif
        </div>
    </div>
@endif
