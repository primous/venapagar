@php
    $order = $getRecord();
    $payment = $order?->payments()->latest()->first();
@endphp

@if (! $payment)
    <p class="text-sm text-gray-500">Cette commande n’a aucun paiement enregistré.</p>
@else
    <div class="grid gap-4 sm:grid-cols-2 text-sm">
        <dl class="space-y-2">
            <div><dt class="text-gray-500">Référence</dt><dd class="font-semibold">{{ $payment->reference ?? $order->order_number }}</dd></div>
            <div><dt class="text-gray-500">Montant</dt><dd class="font-semibold">{{ number_format((float) $payment->amount, 2, ',', '.') }} €</dd></div>
            <div><dt class="text-gray-500">Statut</dt><dd class="font-semibold">{{ $payment->status->label() }}</dd></div>
            <div><dt class="text-gray-500">Paiement déclaré par le client</dt><dd class="font-semibold">{{ $payment->customer_confirmed_at?->format('d/m/Y H:i') ?? 'Non' }}</dd></div>
            @if ($payment->reviewed_at)
                <div><dt class="text-gray-500">Vérifié le</dt><dd class="font-semibold">{{ $payment->reviewed_at->format('d/m/Y H:i') }}</dd></div>
            @endif
        </dl>
        <div>
            <p class="text-gray-500 mb-2">Justificatif</p>
            @if ($payment->proof_path)
                @php $url = route('admin.payment-proof', $payment); @endphp
                @if (preg_match('/\.(jpe?g|png|webp)$/i', $payment->proof_path))
                    <a href="{{ $url }}" target="_blank" rel="noopener"><img src="{{ $url }}" alt="Justificatif de paiement" class="max-h-72 rounded-lg border border-gray-200"></a>
                @endif
                <a href="{{ $url }}" target="_blank" rel="noopener" class="mt-2 inline-block font-semibold text-primary-600 underline">Ouvrir le justificatif</a>
            @else
                <p class="font-semibold">Le client n’a joint aucun justificatif.</p>
            @endif
        </div>
    </div>
@endif
