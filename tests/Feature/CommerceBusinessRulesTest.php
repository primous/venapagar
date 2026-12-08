<?php

namespace Tests\Feature;

use App\Enums\Universe;
use App\Mail\OrderConfirmedMail;
use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingZone;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CommerceBusinessRulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_unified_cart_combines_lena_and_ps5_and_applies_pack_discount(): void
    {
        $lena = Product::query()->where('universe', Universe::Lena->value)->whereHas('category', fn ($q) => $q->where('slug', 'estufas'))->firstOrFail();
        $console = Product::query()->where('universe', Universe::Ps5->value)->whereHas('category', fn ($q) => $q->where('slug', 'consolas'))->where('name', 'not like', '%Portal%')->firstOrFail();
        $games = Product::query()->where('universe', Universe::Ps5->value)->whereHas('category', fn ($q) => $q->where('slug', 'juegos'))->take(2)->get();

        $this->post('/carrito/agregar', ['product_id' => $lena->id, 'quantity' => 1])->assertRedirect();

        $this->post('/ps5/pack/agregar', [
            'console_id' => $console->id,
            'game_ids' => $games->pluck('id')->all(),
        ])->assertRedirect('/carrito');

        $this->get('/carrito')
            ->assertOk()
            ->assertSee($lena->name)
            ->assertSee($console->name)
            ->assertSee('Descuento pack PS5');
    }

    public function test_playstation_portal_does_not_count_as_console_for_pack(): void
    {
        $portal = Product::query()->where('slug', 'playstation-portal-reproductor-remoto-blanco')->firstOrFail();
        $games = Product::query()->where('universe', Universe::Ps5->value)->whereHas('category', fn ($q) => $q->where('slug', 'juegos'))->take(2)->get();

        $this->post('/ps5/pack/agregar', [
            'console_id' => $portal->id,
            'game_ids' => $games->pluck('id')->all(),
        ])->assertRedirect('/carrito');

        $this->get('/carrito')->assertOk()->assertSee($portal->name)->assertDontSee('Descuento pack PS5');
    }

    public function test_pack_builder_offers_real_consoles_and_all_games(): void
    {
        $page = $this->get('/ps5')->assertOk();
        $html = $page->getContent();
        $pack = substr($html, strpos($html, 'id="pack"'));

        $this->assertStringNotContainsString('PlayStation Portal', $pack);
        $this->assertStringContainsString('PS5 Slim', $pack);
        $this->assertSame(12, substr_count($pack, 'name="console_id"'));
        $this->assertSame(19, substr_count($pack, 'name="game_ids[]"'));
    }

    public function test_checkout_locks_stock_reserves_slot_and_generates_vat_invoice_pdf(): void
    {
        Mail::fake();

        $product = Product::query()->where('universe', Universe::Ps5->value)->whereHas('category', fn ($q) => $q->where('slug', 'consolas'))->firstOrFail();
        $initialStock = $product->stock;
        $zone = ShippingZone::query()->firstOrFail();
        $slot = DeliverySlot::query()->available()->firstOrFail();

        $this->post('/carrito/agregar', ['product_id' => $product->id, 'quantity' => 2])->assertRedirect();

        $response = $this->post('/checkout', [
            'customer_name' => 'Ana Martín',
            'customer_email' => 'ana@example.es',
            'customer_phone' => '+34 622 333 444',
            'address_line' => 'Calle Mayor 15',
            'postal_code' => '28013',
            'city' => 'Madrid',
            'province' => 'Madrid',
            'shipping_zone_id' => $zone->id,
            'delivery_slot_id' => $slot->id,
            'payment_method' => 'transfer',
            'payment_confirmed' => '1',
        ]);

        $order = Order::query()->with('invoice')->latest()->firstOrFail();
        $response->assertRedirect(route('orders.confirmation', ['order' => $order->order_number]));

        $this->assertSame($initialStock - 2, $product->fresh()->stock);
        $this->assertSame(1, $slot->fresh()->booked_count);
        $this->assertNotNull($order->invoice);
        $this->assertEquals(0.0, (float) $order->invoice->vat_rate);
        $this->assertEquals((float) $order->total, (float) $order->invoice->total);

        Mail::assertSent(OrderConfirmedMail::class);

        // PDF invoice download returns PDF content
        $this->get('/facturas/'.$order->invoice->uuid.'/pdf')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_cannot_overbook_delivery_slot_or_exceed_stock(): void
    {
        $product = Product::query()->where('universe', Universe::Ps5->value)->firstOrFail();
        $product->update(['stock' => 2]);

        $this->post('/carrito/agregar', ['product_id' => $product->id, 'quantity' => 5])
            ->assertSessionHasErrors('quantity');

        // Full delivery slot cannot be booked
        $zone = ShippingZone::query()->firstOrFail();
        $slot = DeliverySlot::query()->available()->firstOrFail();
        $slot->update(['capacity' => 1, 'booked_count' => 1]);

        $this->post('/carrito/agregar', ['product_id' => $product->id, 'quantity' => 1])->assertRedirect();

        $this->post('/checkout', [
            'customer_name' => 'Luis Gómez',
            'customer_email' => 'luis@example.es',
            'customer_phone' => '+34 600 999 888',
            'address_line' => 'Av. Diagonal 100',
            'postal_code' => '08019',
            'city' => 'Barcelona',
            'province' => 'Barcelona',
            'shipping_zone_id' => $zone->id,
            'delivery_slot_id' => $slot->id,
            'payment_method' => 'transfer',
            'payment_confirmed' => '1',
        ])->assertSessionHasErrors('delivery_slot_id');
    }
}
