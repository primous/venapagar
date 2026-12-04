<?php

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\StockMovementType;
use App\Mail\OrderConfirmedMail;
use App\Models\DeliverySlot;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductOption;
use App\Models\PromoCode;
use App\Models\ShippingZone;
use App\Models\StockMovement;
use App\Support\BankDetails;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PlaceOrderAction
{
    public function __construct(private CartService $cartService) {}

    public function execute(array $data, ?int $userId = null): Order
    {
        [$data['promo_code'], $data['bonus_code']] = $this->splitCodes($data['promo_code'] ?? null, $data['bonus_code'] ?? null);

        $summary = $this->cartService->summary();

        if (empty($summary['items'])) {
            throw ValidationException::withMessages(['cart' => 'Tu carrito está vacío.']);
        }

        $order = DB::transaction(function () use ($data, $summary, $userId): Order {
            $slot = null;
            if (! empty($data['delivery_slot_id'])) {
                $slot = DeliverySlot::query()
                    ->whereKey($data['delivery_slot_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $slot || ! $slot->is_active || $slot->booked_count >= $slot->capacity) {
                    throw ValidationException::withMessages([
                        'delivery_slot_id' => 'La franja de entrega elegida ya está completa. Elige otra disponible.',
                    ]);
                }

                $slot->increment('booked_count');
            }

            $promo = null;
            $promoDiscount = 0.0;
            if (! empty($data['promo_code'])) {
                $promo = PromoCode::query()
                    ->where('code', strtoupper(trim($data['promo_code'])))
                    ->validNow()
                    ->lockForUpdate()
                    ->first();

                if (! $promo) {
                    throw ValidationException::withMessages([
                        'promo_code' => 'El código promocional no es válido o ha caducado.',
                    ]);
                }

                $promoDiscount = $promo->calculateDiscount($summary['subtotal'] - $summary['pack_discount']);
                $promo->increment('uses_count');
            }

            // Delivery is free everywhere.
            $shippingCost = 0.0;
            $zone = ! empty($data['shipping_zone_id']) ? ShippingZone::query()->find($data['shipping_zone_id']) : null;

            $bonusDiscount = $this->bonusDiscount($data['bonus_code'] ?? null, $summary['subtotal'] - $summary['pack_discount'] - $promoDiscount);

            $instantDiscount = $this->instantDiscount($data['instant_code'] ?? null, $data['instant_expected'] ?? null, $summary['subtotal'] - $summary['pack_discount'] - $promoDiscount - $bonusDiscount);

            $totalDiscount = round($summary['pack_discount'] + $promoDiscount + $bonusDiscount + $instantDiscount, 2);
            $grandTotal = max(0.0, round($summary['subtotal'] - $totalDiscount + $shippingCost, 2));
            // Prices are final: no VAT is broken down on orders or invoices.
            $netAmount = $grandTotal;
            $vatAmount = 0.0;

            $paymentMethod = PaymentMethod::from($data['payment_method']);

            $order = Order::query()->create([
                'order_number' => $this->orderNumber($data['order_number'] ?? null),
                'user_id' => $userId,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'] ?? null,
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => [
                    'address_line' => $data['address_line'],
                    'postal_code' => $data['postal_code'],
                    'city' => $data['city'],
                    'province' => $data['province'],
                ],
                'shipping_zone_id' => $zone?->id,
                'delivery_slot_id' => $slot?->id,
                'promo_code_id' => $promo?->id,
                'status' => OrderStatus::Pending,
                'payment_method' => $paymentMethod,
                'payment_status' => ! empty($data['payment_confirmed']) ? PaymentStatus::Review : PaymentStatus::Pending,
                'subtotal' => $summary['subtotal'],
                'discount_amount' => $totalDiscount,
                'shipping_cost' => $shippingCost,
                'vat_amount' => $vatAmount,
                'total' => $grandTotal,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($summary['items'] as $item) {
                $product = Product::query()->whereKey($item['product_id'])->lockForUpdate()->firstOrFail();

                if ($item['option_id']) {
                    $option = ProductOption::query()->whereKey($item['option_id'])->lockForUpdate()->firstOrFail();
                    if ($option->stock < $item['quantity']) {
                        throw ValidationException::withMessages([
                            'cart' => "Stock insuficiente para {$product->name} ({$option->label}).",
                        ]);
                    }
                    $option->decrement('stock', $item['quantity']);
                } else {
                    if ($product->stock < $item['quantity']) {
                        throw ValidationException::withMessages([
                            'cart' => "Stock insuficiente para {$product->name}.",
                        ]);
                    }
                    $product->decrement('stock', $item['quantity']);
                }

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_option_id' => $item['option_id'],
                    'universe' => $item['universe'],
                    'product_name' => $item['name'],
                    'option_label' => $item['option_label'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['line_total'],
                ]);

                StockMovement::query()->create([
                    'product_id' => $product->id,
                    'product_option_id' => $item['option_id'],
                    'type' => StockMovementType::Sale,
                    'quantity_delta' => -$item['quantity'],
                    'reason' => 'Pedido '.$order->order_number,
                    'user_id' => $userId,
                ]);
            }

            Payment::query()->create([
                'order_id' => $order->id,
                'method' => $paymentMethod,
                'status' => ! empty($data['payment_confirmed']) ? PaymentStatus::Review : PaymentStatus::Pending,
                'amount' => $grandTotal,
                'reference' => $order->order_number,
                'proof_path' => $data['payment_proof_path'] ?? null,
                'customer_confirmed_at' => ! empty($data['payment_confirmed']) ? now() : null,
            ]);

            Invoice::query()->create([
                'uuid' => (string) Str::uuid(),
                'invoice_number' => 'FAC-'.now()->format('Y').'-'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT),
                'order_id' => $order->id,
                'subtotal_net' => $netAmount,
                'vat_rate' => 0,
                'vat_amount' => $vatAmount,
                'total' => $grandTotal,
                'issued_at' => now(),
            ]);

            return $order->load(['items', 'invoice']);
        });

        $this->cartService->clear();

        // Sent right away (no queue worker needed); a mail failure must never cancel the order.
        if (filled($order->customer_email)) {
            try {
                Mail::to($order->customer_email)->send(new OrderConfirmedMail($order->load(['items', 'invoice', 'payments'])));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $order;
    }

    /**
     * Totals shown in the checkout summary step, computed with the same rules as execute() but without side effects.
     *
     * @return array{subtotal: float, pack_discount: float, promo_discount: float, promo_error: ?string, shipping: float, total: float}
     */
    public function quote(?int $zoneId, ?string $promoCode, ?string $bonusCode = null, ?string $instantCode = null, ?string $instantExpected = null): array
    {
        $summary = $this->cartService->summary();
        [$promoCode, $bonusCode] = $this->splitCodes($promoCode, $bonusCode);
        $promoDiscount = 0.0;
        $promoError = null;

        if (filled($promoCode)) {
            $promo = PromoCode::query()->where('code', strtoupper(trim($promoCode)))->validNow()->first();
            if ($promo) {
                $promoDiscount = $promo->calculateDiscount($summary['subtotal'] - $summary['pack_discount']);
                if ($promoDiscount <= 0) {
                    $promoError = 'El pedido no alcanza el importe mínimo de este código.';
                }
            } else {
                $promoError = 'El código promocional no es válido o ha caducado.';
            }
        }

        $bonusDiscount = $this->bonusDiscount($bonusCode, $summary['subtotal'] - $summary['pack_discount'] - $promoDiscount);
        $instantDiscount = $this->instantDiscount($instantCode, $instantExpected, $summary['subtotal'] - $summary['pack_discount'] - $promoDiscount - $bonusDiscount);
        $total = max(0.0, round($summary['subtotal'] - $summary['pack_discount'] - $promoDiscount - $bonusDiscount - $instantDiscount, 2));

        return [
            'subtotal' => (float) $summary['subtotal'],
            'pack_discount' => (float) $summary['pack_discount'],
            'promo_discount' => round($promoDiscount, 2),
            'promo_error' => $promoError,
            'bonus_discount' => $bonusDiscount,
            'bonus_error' => filled($bonusCode) && $bonusDiscount <= 0 ? 'Este código de descuento no es válido.' : null,
            'instant_discount' => $instantDiscount,
            'shipping' => 0.0,
            'total' => $total,
        ];
    }

    /** Fixed immediate-payment discount, independent from the admin settings. */
    public const INSTANT_PERCENT = 5;

    /** Code generated for each checkout and shown on the payment step. */
    public static function newInstantCode(): string
    {
        return 'PAGOYA-'.strtoupper(Str::random(4));
    }

    /** Applies only when the customer sends back the code generated for their own checkout. */
    private function instantDiscount(?string $code, ?string $expected, float $base): float
    {
        if (! filled($code) || ! filled($expected) || ! hash_equals(strtoupper($expected), strtoupper(trim($code)))) {
            return 0.0;
        }

        return round(max(0.0, $base) * self::INSTANT_PERCENT / 100, 2);
    }

    /** The admin discount code may be pasted in the promo field: route it to the bonus. */
    private function splitCodes(?string $promo, ?string $bonus): array
    {
        $bonusConfig = BankDetails::bonus();

        if ($bonusConfig && filled($promo) && strtoupper(trim($promo)) === $bonusConfig['code']) {
            return [null, $promo];
        }

        return [$promo, $bonus];
    }

    /** Immediate-payment discount configured by the admin (Datos bancarios). */
    private function bonusDiscount(?string $code, float $base): float
    {
        $bonus = BankDetails::bonus();

        if (! $bonus || ! filled($code) || strtoupper(trim($code)) !== $bonus['code']) {
            return 0.0;
        }

        return round(max(0.0, $base) * $bonus['percent'] / 100, 2);
    }

    /** Use the reference already shown to the customer when it is still free; otherwise generate one. */
    private function orderNumber(?string $reserved): string
    {
        if ($reserved && preg_match('/^VP-\d{8}-[A-Z0-9]{5}$/', $reserved) && ! Order::query()->withTrashed()->where('order_number', $reserved)->exists()) {
            return $reserved;
        }

        return self::newReference();
    }

    public static function newReference(): string
    {
        return 'VP-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
    }

    private function calculateShipping(ShippingZone $zone, array $summary): float
    {
        $hasLena = collect($summary['items'])->contains('universe', 'lena');
        $hasPs5 = collect($summary['items'])->contains('universe', 'ps5');
        $cost = 0.0;

        if ($hasLena) {
            $rate = $zone->rates
                ->where('universe.value', 'lena')
                ->first(function ($r) use ($summary) {
                    return $summary['total_weight_kg'] >= (float) $r->min_weight_kg
                        && ($r->max_weight_kg === null || $summary['total_weight_kg'] <= (float) $r->max_weight_kg);
                });

            if ($rate && (! $rate->free_above || $summary['subtotal'] < (float) $rate->free_above)) {
                $cost += (float) $rate->price;
            }
        }

        if ($hasPs5) {
            $rate = $zone->rates->where('universe.value', 'ps5')->first();
            if ($rate && (! $rate->free_above || $summary['subtotal'] < (float) $rate->free_above)) {
                $cost += (float) $rate->price;
            }
        }

        return round($cost, 2);
    }
}
