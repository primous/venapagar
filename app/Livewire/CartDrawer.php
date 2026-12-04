<?php

namespace App\Livewire;

use App\Actions\CartService;
use Illuminate\View\View;
use Livewire\Component;

class CartDrawer extends Component
{
    public function increment(string $key, CartService $cart): void
    {
        $raw = $cart->raw();
        if (isset($raw[$key])) {
            $cart->updateQuantity($key, $raw[$key]['quantity'] + 1);
        }
        $this->dispatch('cart-updated', count: $cart->count());
    }

    public function decrement(string $key, CartService $cart): void
    {
        $raw = $cart->raw();
        if (isset($raw[$key])) {
            $cart->updateQuantity($key, $raw[$key]['quantity'] - 1);
        }
        $this->dispatch('cart-updated', count: $cart->count());
    }

    public function remove(string $key, CartService $cart): void
    {
        $cart->remove($key);
        $this->dispatch('cart-updated', count: $cart->count());
    }

    public function render(CartService $cart): View
    {
        return view('livewire.cart-drawer', [
            'summary' => $cart->summary(),
        ]);
    }
}
