<?php

namespace Tests\Feature;

use App\Enums\Universe;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RealWoodCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_return_200_with_correct_universe(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-universe="lena"', false)
            ->assertSee('Calor que dura todo el invierno');

        $this->get('/ps5')
            ->assertOk()
            ->assertSee('data-universe="ps5"', false)
            ->assertSee('Más potencia, más juego');

        $this->get('/c/lena')->assertOk()->assertSee('data-universe="lena"', false);
        $this->get('/c/pellets')->assertOk();
        $this->get('/c/estufas')->assertOk();
        $this->get('/ps5/c/consolas')->assertOk()->assertSee('data-universe="ps5"', false);
        $this->get('/ps5/c/juegos')->assertOk();
        $this->get('/ps5/c/accesorios-ps5')->assertOk();

        $lenaProduct = Product::query()->where('universe', Universe::Lena->value)->firstOrFail();
        $ps5Product = Product::query()->where('universe', Universe::Ps5->value)->firstOrFail();

        $this->get('/p/'.$lenaProduct->slug)->assertOk()->assertSee('data-universe="lena"', false);
        $this->get('/ps5/p/'.$ps5Product->slug)->assertOk()->assertSee('data-universe="ps5"', false);

        $this->get('/carrito')->assertOk();
        $this->get('/plan-invierno')->assertOk();
        $this->get('/asesoramiento-estufas')->assertOk();
        $this->get('/contacto')->assertOk();
        $this->get('/faq')->assertOk();
        $this->get('/paginas/aviso-legal')->assertOk();
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function test_shared_pages_keep_the_universe_the_visitor_comes_from(): void
    {
        // Coming from PS5: cart, checkout-related and help pages stay blue.
        $this->get('/ps5')->assertOk();
        foreach (['/carrito', '/faq', '/contacto', '/entrar'] as $path) {
            $this->get($path)->assertOk()->assertSee('data-universe="ps5"', false);
        }

        // Back on a Leña page: shared pages switch back to Leña.
        $this->get('/c/lena')->assertOk();
        $this->get('/carrito')->assertOk()->assertSee('data-universe="lena"', false);

        // Universe pages always use their own colours.
        $this->get('/ps5/c/juegos')->assertSee('data-universe="ps5"', false);
        $this->get('/plan-invierno')->assertSee('data-universe="lena"', false);
    }

    public function test_seeded_product_counts_match_brief(): void
    {
        $this->assertSame(110, Product::query()->where('universe', Universe::Lena->value)->count());
        $this->assertSame(58, Product::query()->where('universe', Universe::Ps5->value)->count());

        $this->get('/buscar?q=PEFC')->assertOk()->assertSee('Leña de Encina');
        $this->get('/ps5/buscar?q=Ubisoft')->assertOk()->assertSee('Shadows');
    }

    public function test_product_detail_displays_stars_and_customer_reviews_and_accepts_submission(): void
    {
        $product = Product::query()->where('universe', Universe::Lena->value)->firstOrFail();

        $this->get('/p/'.$product->slug)
            ->assertOk()
            ->assertSee('Opiniones de clientes')
            ->assertSee('Compra verificada')
            ->assertSee('Escribir una opinión');

        $this->post('/productos/'.$product->id.'/opiniones', [
            'author_name' => 'Lucía Prueba',
            'author_city' => 'Valencia',
            'rating' => 5,
            'title' => 'Muy buena calidad y entrega rápida',
            'body' => 'Todo perfecto desde la reserva de franja hasta la descarga.',
        ])->assertRedirect();

        $this->assertDatabaseHas('product_reviews', [
            'product_id' => $product->id,
            'author_name' => 'Lucía Prueba',
            'rating' => 5,
        ]);
    }

    public function test_real_wood_catalog_seeder_replaces_demo_wood_products_with_discounted_real_items(): void
    {
        $this->seed(RealWoodCatalogSeeder::class);

        $this->assertSame(5, Product::query()->where('universe', Universe::Lena->value)->count());
        $this->assertSame(58, Product::query()->where('universe', Universe::Ps5->value)->count());

        $expected = [
            'lena-de-encina-a-granel-paletizada' => [215.99, 2, 5],
            'lena-de-haya-a-granel' => [163.35, 1, 6],
            'lena-de-almendro' => [30.00, 4, 6],
            'palet-lena-de-olivo-2-metros-cubicos' => [266.25, 1, 6],
            'big-bags-lena-de-roble' => [101.25, 3, 7],
        ];

        foreach ($expected as $slug => [$price, $optionsCount, $imagesCount]) {
            $product = Product::query()->where('slug', $slug)->with('options', 'images')->firstOrFail();
            $this->assertSame($price, (float) $product->base_price);
            $this->assertSame($optionsCount, $product->options->count());
            $this->assertGreaterThanOrEqual(5, $imagesCount);
            $this->assertSame($imagesCount, $product->images->count());

            $this->get('/p/'.$slug)->assertOk()->assertSee('Certificado PEFC');
        }

        $this->get('/')->assertOk()->assertSee('Leña de encina a granel paletizada')->assertSee('Leña de haya a granel');
    }

    public function test_rerunning_real_wood_seeder_keeps_articles_created_in_admin(): void
    {
        $this->seed(RealWoodCatalogSeeder::class);

        $adminProduct = Product::query()->create([
            'universe' => Universe::Lena,
            'category_id' => Product::query()->where('universe', Universe::Lena->value)->value('category_id'),
            'name' => 'Leña creada en admin',
            'slug' => 'lena-creada-en-admin',
            'base_price' => 99.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->seed(RealWoodCatalogSeeder::class);

        $this->assertDatabaseHas('products', ['id' => $adminProduct->id, 'deleted_at' => null]);
        $this->assertSame(6, Product::query()->where('universe', Universe::Lena->value)->count());
    }
}
