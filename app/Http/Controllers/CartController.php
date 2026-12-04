<?php

namespace App\Http\Controllers;

use App\Actions\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index(): View
    {
        $summary = $this->cartService->summary();

        return view('pages.cart', [
            'items' => $summary['items'],
            'subtotal' => $summary['subtotal'],
            'packDiscount' => $summary['pack_discount'],
            'total' => $summary['total'],
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'option_id' => ['nullable', 'integer', 'exists:product_options,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $this->cartService->add(
            (int) $validated['product_id'],
            ! empty($validated['option_id']) ? (int) $validated['option_id'] : null,
            (int) ($validated['quantity'] ?? 1)
        );

        // "Comprar ahora" skips the cart and opens the order form directly.
        if ($request->boolean('buy_now')) {
            return redirect()->to('/checkout');
        }

        return back()->with('status', 'Producto añadido a tu carrito VenaPagar.');
    }

    public function addPack(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'console_id' => ['required', 'integer', 'exists:products,id'],
            'game_ids' => ['nullable', 'array'],
            'game_ids.*' => ['integer', 'exists:products,id'],
            'include_controller' => ['nullable', 'boolean'],
            'controller_id' => ['nullable', 'integer', 'exists:products,id'],
        ]);

        $this->cartService->add((int) $validated['console_id'], null, 1);

        foreach ($validated['game_ids'] ?? [] as $gameId) {
            $this->cartService->add((int) $gameId, null, 1);
        }

        if (! empty($validated['include_controller']) && ! empty($validated['controller_id'])) {
            $this->cartService->add((int) $validated['controller_id'], null, 1);
        }

        return redirect()->to('/carrito')->with('status', 'Pack PS5 añadido al carrito.');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:40'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->cartService->updateQuantity($validated['key'], (int) $validated['quantity']);

        return back()->with('status', 'Carrito actualizado.');
    }

    public function remove(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:40'],
        ]);

        $this->cartService->remove($validated['key']);

        return back()->with('status', 'Artículo eliminado del carrito.');
    }
}
