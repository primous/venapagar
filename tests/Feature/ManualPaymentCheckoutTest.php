<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\Universe;
use App\Enums\UserRole;
use App\Mail\OrderConfirmedMail;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingZone;
use App\Models\User;
use App\Support\BankDetails;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManualPaymentCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_checkout_shows_admin_bank_details_and_reference(): void
    {
        BankDetails::save([
            'bank_name' => 'Banco Ejemplo',
            'bank_beneficiary' => 'VenaPagar SL',
            'bank_account' => 'ES00 1234 5678 9012 3456 7890',
            'bank_bic' => 'TESTBICX123',
            'bank_instructions' => '',
        ]);
        $product = Product::query()->where('universe', Universe::Ps5->value)->firstOrFail();
        $this->post('/carrito/agregar', ['product_id' => $product->id, 'quantity' => 1]);

        $response = $this->get('/checkout')->assertOk();

        // Checkout combines summary & payment into 3 steps and omits BIC/SWIFT from payment details, showing it in footer instead.
        $response
            ->assertSee('Tus datos')
            ->assertSee('Resumen y pago')
            ->assertSee('Confirmación')
            ->assertSee('Por favor, realiza el pago directamente en nuestra cuenta bancaria.')
            ->assertSee('fiestas de fin de año')
            ->assertSee('skipDiscount()')
            ->assertDontSee('Solo pago por transferencia manual')
            ->assertSee('Banco Ejemplo')
            ->assertSee('VenaPagar SL')
            ->assertSee('ES00 1234 5678 9012 3456 7890')
            ->assertSee(session('checkout_reference'))
            ->assertDontSee('Copiar código')
            ->assertDontSee('Tu código de descuento')
            ->assertDontSee('¿Tienes un código promocional?');

        // BIC/SWIFT appears in the footer, not inside the checkout bank transfer card.
        $html = $response->getContent();
        $footerPos = strpos($html, '<footer');
        $this->assertNotFalse($footerPos);
        $beforeFooter = substr($html, 0, $footerPos);
        $footer = substr($html, $footerPos);
        $this->assertStringNotContainsString('BIC / SWIFT', $beforeFooter);
        $this->assertStringContainsString('BIC / SWIFT', $footer);
        $this->assertStringContainsString('TESTBICX123', $footer);
        // Ensure Alpine x-data attribute on checkout form is intact and not prematurely closed by unescaped quotes.
        $this->assertMatchesRegularExpression('/x-data="[^"]*skipDiscount\(\)[^"]*"/', $beforeFooter);

        $zone = ShippingZone::query()->firstOrFail();
        $this->getJson('/checkout/totales?zone='.$zone->id)
            ->assertOk()
            ->assertJsonStructure(['subtotal', 'pack_discount', 'promo_discount', 'instant_discount', 'shipping', 'total'])
            ->assertJsonMissingPath('bonus_discount');
    }

    public function test_order_keeps_reference_and_stores_payment_proof_for_review(): void
    {
        Mail::fake();
        Storage::fake('local');

        $product = Product::query()->where('universe', Universe::Ps5->value)->firstOrFail();
        $this->post('/carrito/agregar', ['product_id' => $product->id, 'quantity' => 1]);
        $this->get('/checkout')->assertOk();
        $reference = session('checkout_reference');
        $instantCode = session('checkout_instant_code');
        $this->assertNotEmpty($instantCode);

        // A made-up code never gives the automatic discount.
        $this->assertEquals(0, $this->getJson('/checkout/totales?instant=PAGOYA-FAKE')->json('instant_discount'));

        BankDetails::save(['bank_name' => 'Banco Ejemplo', 'bank_beneficiary' => 'VenaPagar SL', 'bank_account' => 'ES00 1234', 'bank_bic' => '', 'bank_instructions' => '']);
        $price = $product->effectiveFromPrice();
        $instantDiscount = round($price * 0.05, 2);
        $expected = round($price - $instantDiscount, 2);

        $this->post('/checkout', [
            'customer_name' => 'Ana Martín',
            'customer_email' => 'ana@example.es',
            'customer_phone' => '+34 622 333 444',
            'address_line' => 'Calle Mayor 15',
            'postal_code' => '28013',
            'city' => 'Madrid',
            'province' => 'Madrid',
            'payment_method' => 'transfer',
            'instant_code' => $instantCode,
            'payment_confirmed' => '1',
            'payment_proof' => UploadedFile::fake()->create('justificante.jpg', 200, 'image/jpeg'),
        ])->assertRedirect(route('orders.confirmation', ['order' => $reference]));

        $order = Order::query()->with('payments')->where('order_number', $reference)->firstOrFail();
        $payment = $order->payments->first();

        Mail::assertSent(OrderConfirmedMail::class, function (OrderConfirmedMail $mail) use ($order): bool {
            $mail->assertSeeInHtml($order->trackingUrl());
            $mail->assertSeeInText($order->trackingUrl());
            $mail->assertSeeInHtml('totalmente gratuita');
            $mail->assertSeeInHtml('llamada del repartidor');

            return $mail->hasTo('ana@example.es');
        });
        $this->assertNotEmpty($order->tracking_token);
        $this->assertEquals($expected, (float) $order->total, 'Automatic immediate-payment discount applies; delivery is free.');
        $this->assertEquals(0.0, (float) $order->shipping_cost);
        $this->assertSame(PaymentStatus::Review, $order->payment_status);
        $this->assertSame($reference, $payment->reference);
        $this->assertNotNull($payment->customer_confirmed_at);
        Storage::disk('local')->assertExists($payment->proof_path);

        // Proofs are private: guests cannot open them.
        $this->get(route('admin.payment-proof', $payment))->assertRedirect();

        $this->get(route('orders.confirmation', ['order' => $reference]))
            ->assertOk()
            ->assertSee('Estamos verificando tu transferencia')
            ->assertSee('totalmente gratuita')
            ->assertSee('llamada del repartidor')
            ->assertSee($order->trackingUrl());

        // Guest can open live tracking link without account and see status updates in real time.
        $this->get($order->trackingUrl())
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Pendiente');

        $order->update(['status' => OrderStatus::Shipped]);

        Mail::assertSent(OrderStatusUpdatedMail::class, fn (OrderStatusUpdatedMail $mail) => $mail->hasTo('ana@example.es'));

        $this->get($order->trackingUrl())
            ->assertOk()
            ->assertSee('En reparto');

        // Staff can open the proof, see it in the order screen and manage bank details.
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($admin)->get(route('admin.payment-proof', $payment))->assertOk();
        $this->actingAs($admin)->get('/admin/orders/'.$order->id.'/edit')->assertOk()->assertSee('Paiement par virement')->assertSee('Valider le paiement')->assertSee('Suivi client');
        $this->actingAs($admin)->get('/admin/datos-bancarios')->assertOk()->assertSee('Coordonnées bancaires');
    }

    public function test_order_requires_payment_confirmation(): void
    {
        $product = Product::query()->where('universe', Universe::Ps5->value)->firstOrFail();
        $this->post('/carrito/agregar', ['product_id' => $product->id, 'quantity' => 1]);

        $this->post('/checkout', [
            'customer_name' => 'Ana Martín',
            'customer_phone' => '+34 622 333 444',
            'address_line' => 'Calle Mayor 15',
            'postal_code' => '28013',
            'city' => 'Madrid',
            'province' => 'Madrid',
            'shipping_zone_id' => ShippingZone::query()->firstOrFail()->id,
            'payment_method' => 'transfer',
        ])->assertSessionHasErrors(['payment_confirmed', 'customer_email']);
    }
}
