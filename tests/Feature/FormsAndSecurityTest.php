<?php

namespace Tests\Feature;

use App\Mail\FormSubmissionNotificationMail;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FormsAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_contact_form_valid_invalid_and_honeypot(): void
    {
        Mail::fake();

        // Invalid
        $this->post('/contacto', [
            'name' => '',
            'email' => 'not-an-email',
            'universe' => 'invalid',
            'message' => 'short',
        ])->assertSessionHasErrors(['name', 'email', 'universe', 'message']);

        // Honeypot triggered
        $this->post('/contacto', [
            '_hp_website' => 'https://spam.example',
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'universe' => 'lena',
            'message' => 'Mensaje de spam automatizado.',
        ])->assertSessionHasErrors(['_hp_website']);

        // Valid submission
        $this->post('/contacto', [
            '_hp_website' => '',
            'name' => 'María López',
            'email' => 'maria@example.es',
            'universe' => 'lena',
            'message' => 'Quisiera confirmar entrega de un palet de leña en Segovia.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'maria@example.es',
            'universe' => 'lena',
        ]);

        Mail::assertQueued(FormSubmissionNotificationMail::class);
    }

    public function test_stove_advice_and_winter_plan_and_newsletter(): void
    {
        Mail::fake();

        $product = Product::query()->where('universe', 'lena')->firstOrFail();

        $this->post('/asesoramiento-estufas', [
            'name' => 'Pedro Ruiz',
            'email' => 'pedro@example.es',
            'surface_m2' => 140,
            'housing_type' => 'casa_unifamiliar',
            'budget_eur' => 2200,
        ])->assertRedirect();

        $this->assertDatabaseHas('stove_advice_requests', [
            'email' => 'pedro@example.es',
            'surface_m2' => 140,
        ]);

        $this->post('/plan-invierno', [
            'name' => 'Laura Sanz',
            'email' => 'laura@example.es',
            'phone' => '+34 611 222 333',
            'product_id' => $product->id,
            'quantity' => 2,
            'delivery_months' => ['noviembre', 'enero'],
        ])->assertRedirect();

        $this->assertDatabaseHas('winter_plans', [
            'email' => 'laura@example.es',
            'quantity' => 2,
        ]);

        $this->post('/newsletter', [
            'email' => 'news@example.es',
            'universe' => 'ps5',
        ])->assertRedirect();

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'news@example.es',
            'universe' => 'ps5',
        ]);
    }

    public function test_forms_rate_limiter_blocks_excessive_requests(): void
    {
        Mail::fake();

        for ($i = 0; $i < 10; $i++) {
            $this->post('/newsletter', [
                'email' => "user{$i}@example.es",
                'universe' => 'lena',
            ])->assertRedirect();
        }

        $this->post('/newsletter', [
            'email' => 'user11@example.es',
            'universe' => 'lena',
        ])->assertStatus(429);
    }
}
