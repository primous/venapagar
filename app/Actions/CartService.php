<?php

namespace App\Actions;

use App\Enums\Universe;
use App\Models\PackRule;
use App\Models\Product;
use App\Models\ProductOption;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const SESSION_KEY = 'venapagar_cart';

    public function raw(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }

    public function count(): int
    {
        return array_sum(array_column($this->raw(), 'quantity'));
    }

    public function add(int $productId, ?int $optionId = null, int $quantity = 1): void
    {
        $quantity = max(1, $quantity);
        $product = Product::query()->active()->with('options')->findOrFail($productId);

        $option = null;
        if ($optionId) {
            $option = $product->options->firstWhere('id', $optionId);
            if (! $option) {
                throw ValidationException::withMessages(['option_id' => 'La opción seleccionada no es válida.']);
            }
        } elseif ($product->options->isNotEmpty()) {
            $option = $product->options->first();
        }

        $availableStock = $option ? $option->stock : $product->stock;
        $key = $this->makeKey($product->id, $option?->id);
        $cart = $this->raw();
        $newQty = ($cart[$key]['quantity'] ?? 0) + $quantity;

        if ($newQty > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' => "Solo quedan {$availableStock} unidades disponibles de {$product->name}.",
            ]);
        }

        $cart[$key] = [
            'key' => $key,
            'product_id' => $product->id,
            'option_id' => $option?->id,
            'quantity' => $newQty,
        ];

        session()->put(self::SESSION_KEY, $cart);
    }

    public function updateQuantity(string $key, int $quantity): void
    {
        $cart = $this->raw();
        if (! isset($cart[$key])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$key]);
            session()->put(self::SESSION_KEY, $cart);

            return;
        }

        $item = $cart[$key];
        $product = Product::query()->active()->find($item['product_id']);
        $option = $item['option_id'] ? ProductOption::query()->find($item['option_id']) : null;
        $available = $option ? $option->stock : ($product?->stock ?? 0);

        if ($quantity > $available) {
            throw ValidationException::withMessages([
                'quantity' => "Stock máximo disponible: {$available} unidades.",
            ]);
        }

        $cart[$key]['quantity'] = $quantity;
        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(string $key): void
    {
        $cart = $this->raw();
        unset($cart[$key]);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function summary(): array
    {
        $raw = $this->raw();
        if (empty($raw)) {
            return [
                'items' => [],
                'subtotal' => 0.0,
                'pack_discount' => 0.0,
                'net_subtotal' => 0.0,
                'vat_amount' => 0.0,
                'total' => 0.0,
                'total_weight_kg' => 0.0,
            ];
        }

        $productIds = array_unique(array_column($raw, 'product_id'));
        $products = Product::query()
            ->with(['category', 'options'])
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0.0;
        $ps5Subtotal = 0.0;
        $ps5ItemsCount = 0;
        $hasConsole = false;
        $hasController = false;
        $totalWeightKg = 0.0;

        foreach ($raw as $key => $entry) {
            $product = $products->get($entry['product_id']);
            if (! $product || ! $product->is_active) {
                continue;
            }

            $option = $entry['option_id']
                ? $product->options->firstWhere('id', $entry['option_id'])
                : null;

            $unitPrice = $option ? (float) $option->price : (float) $product->base_price;
            $qty = max(1, (int) $entry['quantity']);
            $lineTotal = round($unitPrice * $qty, 2);
            $weight = $option?->weight_kg ? (float) $option->weight_kg : (float) ($product->weight_kg ?? 0);

            $subtotal += $lineTotal;
            $totalWeightKg += $weight * $qty;

            if ($product->universe === Universe::Ps5) {
                $ps5Subtotal += $lineTotal;
                $ps5ItemsCount += $qty;
                if ($product->category?->slug === 'consolas') {
                    $hasConsole = true;
                }
                if (str_contains(strtolower($product->name), 'dualsense')) {
                    $hasController = true;
                }
            }

            $items[] = [
                'key' => $key,
                'product_id' => $product->id,
                'option_id' => $option?->id,
                'universe' => $product->universe->value,
                'name' => $product->name,
                'option_label' => $option?->label,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'weight_kg' => $weight * $qty,
            ];
        }

        $packDiscount = 0.0;
        $packRule = PackRule::query()->active()->where('universe', Universe::Ps5->value)->first();
        if ($packRule && $ps5ItemsCount >= $packRule->min_items) {
            $meetsConsole = ! $packRule->requires_console || $hasConsole;
            $meetsController = ! $packRule->requires_controller || $hasController;
            if ($meetsConsole && $meetsController) {
                $packDiscount = round($ps5Subtotal * ((float) $packRule->discount_percent / 100), 2);
            }
        }

        $total = max(0.0, round($subtotal - $packDiscount, 2));
        $netSubtotal = round($total / 1.21, 2);
        $vatAmount = round($total - $netSubtotal, 2);

        return [
            'items' => $items,
            'subtotal' => round($subtotal, 2),
            'pack_discount' => $packDiscount,
            'net_subtotal' => $netSubtotal,
            'vat_amount' => $vatAmount,
            'total' => $total,
            'total_weight_kg' => round($totalWeightKg, 2),
        ];
    }

    private function makeKey(int $productId, ?int $optionId): string
    {
        return $productId.':'.($optionId ?? 0);
    }
}
