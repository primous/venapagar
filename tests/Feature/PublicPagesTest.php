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
        $home = $this->get('/')
            ->assertOk()
            ->assertSee('data-universe="lena"', false)
            ->assertSee('AW-18642806044')
            ->assertSee('Pellets · Estufas · Leña')
            ->assertSeeInOrder(['/c/pellets', '/c/estufas', '/c/lena'])
            ->assertSee('Calor que dura todo el invierno');

        $this->assertStringContainsString('Menos ceniza, más calor', $home->getContent());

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
        $this->assertSame(65, Product::query()->where('universe', Universe::Ps5->value)->count());

        $this->get('/buscar?q=PEFC')->assertOk()->assertSee('Leña de Encina');
        $this->get('/ps5/buscar?q=Lobezno')->assertOk()->assertSee('Marvel: Lobezno PS5');

        // Real PS5 catalogue: the demo consoles are retired (soft delete, reviews kept) and replaced.
        $retired = Product::withTrashed()->where('slug', 'ps5-pro')->firstOrFail();
        $this->assertTrue($retired->trashed());
        $this->assertGreaterThan(0, \App\Models\ProductReview::query()->where('product_id', $retired->id)->count());
        $this->get('/ps5/p/ps5-pro')->assertNotFound();
        $portal = Product::query()->where('slug', 'playstation-portal-reproductor-remoto-blanco')->firstOrFail();
        $this->assertSame('187.49', (string) $portal->base_price);
        $this->assertSame('249.99', (string) $portal->compare_at_price);
        $this->assertSame(10, $portal->images()->count());
        $pro = Product::query()->where('slug', 'consola-playstation-5-pro-2-tb')->firstOrFail();
        $this->assertSame('674.99', (string) $pro->base_price);
        $this->assertSame(9, $pro->images()->count());
        $this->get('/ps5/p/consola-playstation-5-pro-2-tb')->assertOk()->assertSee('se venden por separado');
        $this->get('/ps5/p/playstation-portal-reproductor-remoto-negro-medianoche')->assertOk()->assertSee('PlayStation Portal reproductor remoto (negro medianoche)');
        $this->get('/ps5/c/consolas')->assertOk()->assertSee('PlayStation Portal reproductor remoto (blanco)')->assertDontSee('PS5 Slim Standard');

        // Batch 10: xtralife PS5 Pro packs and Fnac PS5 Slim (supplier price -25 %, 9 photos each).
        foreach ([
            'pack-ps5-pro-2-tb-final-fantasy-xvi-auriculares-victrix-gambit' => ['652.49', '869.99'],
            'pack-ps5-pro-2-tb-elden-ring-shadow-of-the-erdtree' => ['637.49', '849.99'],
            'pack-ps5-pro-2-tb-dragon-ball-sparking-zero' => ['637.49', '849.99'],
            'pack-ps5-pro-2-tb-auriculares-victrix-gambit' => ['637.49', '849.99'],
            'consola-ps5-slim-1-tb-lector-chassis-e' => ['487.49', '649.99'],
            'consola-ps5-slim-1-tb-lector-chassis-d' => ['412.49', '549.99'],
        ] as $slug => [$price, $compare]) {
            $item = Product::query()->where('slug', $slug)->firstOrFail();
            $this->assertSame($price, (string) $item->base_price, $slug);
            $this->assertSame($compare, (string) $item->compare_at_price, $slug);
            $this->assertSame(9, $item->images()->count(), $slug);
            $this->get('/ps5/p/'.$slug)->assertOk()->assertSee($item->name);
        }
        $this->get('/ps5/p/pack-ps5-pro-2-tb-elden-ring-shadow-of-the-erdtree')->assertSee('se vende por separado');

        // Batch 11: real games in the "juegos" category (supplier price -25 %).
        foreach ([
            'ghost-of-yotei-ps5' => ['45.74', 9],
            'death-stranding-2-on-the-beach-ps5' => ['48.74', 9],
            'gran-turismo-7-ps5' => ['35.06', 9],
            'marvel-lobezno-ps5' => ['50.06', 9],
            'nba-2k26-ps5-reacondicionado' => ['13.35', 9],
            '007-first-light-ps5' => ['47.24', 9],
            'marvels-spider-man-2-edicion-coleccionista-ps5' => ['112.49', 9],
            'atari-50-the-anniversary-celebration-edicion-expandida-ps5' => ['11.24', 7],
            'marvel-tokon-fighting-souls-ps5' => ['35.96', 8],
        ] as $slug => [$price, $images]) {
            $game = Product::query()->where('slug', $slug)->firstOrFail();
            $this->assertSame('juegos', $game->category->slug, $slug);
            $this->assertSame($price, (string) $game->base_price, $slug);
            $this->assertSame($images, $game->images()->count(), $slug);
            $this->get('/ps5/p/'.$slug)->assertOk();
        }
        $this->get('/ps5/p/nba-2k26-ps5-reacondicionado')->assertSee('reacondicionado');
        $this->get('/ps5/c/juegos')->assertOk()->assertSee('Death Stranding 2: On the Beach PS5');

        // Batch 12: real accessories (supplier price -25 %).
        foreach ([
            'mando-dualsense-edge-blanco-ps5' => ['157.49', 9],
            'mando-dualsense-edge-midnight-black-ps5' => ['157.49', 9],
            'pack-dualsense-edge-midnight-black-base-carga-indeca' => ['157.49', 9],
            'mando-dualsense-edicion-limitada-007-first-light-ps5' => ['58.49', 9],
            'pack-auriculares-pulse-elite-midnight-black-tarjeta-psn-50' => ['142.49', 9],
            'unidad-de-disco-ps5-slim-digital-pro' => ['59.99', 8],
            'playstation-vr2' => ['336.75', 9],
            'adaptador-pc-playstation-vr2' => ['41.24', 6],
            'estacion-de-carga-playstation-vr2-sense' => ['33.74', 7],
            'soporte-vertical-oficial-ps5' => ['22.49', 8],
            'soporte-vertical-rgb-led-blackfire-ps5-slim' => ['9.74', 6],
            'kit-de-carga-modular-powera-playstation-portal' => ['41.62', 9],
        ] as $slug => [$price, $images]) {
            $acc = Product::query()->where('slug', $slug)->firstOrFail();
            $this->assertSame(str_contains($slug, 'dualsense') ? 'mandos' : 'accesorios-ps5', $acc->category->slug, $slug);
            $this->assertSame($price, (string) $acc->base_price, $slug);
            $this->assertSame($images, $acc->images()->count(), $slug);
            $this->get('/ps5/p/'.$slug)->assertOk();
        }

        // Demo accessories are retired (soft delete, reviews kept).
        $demoAcc = Product::withTrashed()->where('slug', 'casco-playstation-vr2')->firstOrFail();
        $this->assertTrue($demoAcc->trashed());
        $this->assertGreaterThan(0, \App\Models\ProductReview::query()->where('product_id', $demoAcc->id)->count());
        $this->get('/ps5/p/casco-playstation-vr2')->assertNotFound();
        $this->assertSame(18, Product::query()->whereHas('category', fn ($q) => $q->where('slug', 'accesorios-ps5'))->count());

        // Batch 13 (xtralife): 5 consoles, 10 games, 10 controllers, 10 accessories, price x 0.75, 6-10 photos each.
        foreach ([
            'pack-ps5-digital-lobezno-mando-unidad-disco-base-dlx' => ['consolas', '749.99', 9],
            'pack-ps5-slim-2-mandos-dualsense' => ['consolas', '524.99', 6],
            'pack-ps5-slim-1-tb-ea-sports-fc-26' => ['consolas', '483.71', 8],
            'ea-sports-fc-26-ps5' => ['juegos', '21.71', 9],
            'resident-evil-requiem-ps5' => ['juegos', '47.96', 9],
            'mando-dualsense-chroma-pearl-ps5' => ['mandos', '57.71', 10],
            'mando-victrix-pro-bfg-reloaded-blanco-ps5' => ['mandos', '142.46', 9],
            'volante-thrustmaster-t248-pedales-ps5' => ['accesorios-ps5', '224.99', 10],
            'estacion-de-carga-dualsense-oficial-ps5' => ['accesorios-ps5', '22.49', 7],
        ] as $slug => [$cat, $price, $images]) {
            $p = Product::query()->where('slug', $slug)->firstOrFail();
            $this->assertSame($cat, $p->category->slug, $slug);
            $this->assertSame($price, (string) $p->base_price, $slug);
            $this->assertSame($images, $p->images()->count(), $slug);
            $this->assertSame(0, $p->reviews()->count(), $slug);
            $this->get('/ps5/p/'.$slug)->assertOk();
        }

        // Mandos category holds only real controllers.
        $this->assertSame(14, Product::query()->whereHas('category', fn ($q) => $q->where('slug', 'mandos'))->count());
        $this->get('/ps5/c/mandos')->assertOk()
            ->assertSee('DualSense Edge')
            ->assertDontSee('PlayStation Portal')
            ->assertDontSee('PS5 Slim');
        $this->get('/ps5')->assertSee('/ps5/c/mandos', false)->assertDontSee('q=DualSense', false);
        $this->get('/ps5')->assertDontSee('q=SSD', false)->assertDontSee('5 mandos oficiales');

        // Demo games are retired too (soft delete, reviews kept).
        $demoGame = Product::withTrashed()->where('slug', 'marvels-wolverine')->firstOrFail();
        $this->assertTrue($demoGame->trashed());
        $this->assertGreaterThan(0, \App\Models\ProductReview::query()->where('product_id', $demoGame->id)->count());
        $this->get('/ps5/p/marvels-wolverine')->assertNotFound();
        $this->get('/ps5')->assertOk()
            ->assertSee('PS5 Pro · 674,99 €')
            ->assertDontSee('Marvel’s Wolverine')
            ->assertDontSee('id="top10"', false)
            ->assertSee('Ver juegos');
        $this->assertSame(19, Product::query()->whereHas('category', fn ($q) => $q->where('slug', 'juegos'))->count());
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

        $this->assertSame(115, Product::query()->where('universe', Universe::Lena->value)->count());
        $this->assertSame(65, Product::query()->where('universe', Universe::Ps5->value)->count());

        $expected = [
            'lena-de-encina-a-granel-paletizada' => [215.99, 2, 8],
            'lena-de-haya-a-granel' => [163.35, 1, 8],
            'lena-de-almendro' => [30.00, 4, 8],
            'palet-lena-de-olivo-2-metros-cubicos' => [266.25, 1, 9],
            'big-bags-lena-de-roble' => [101.25, 3, 7],
            'mezcla-madera-dura-25-cm-palet-3-3-estereos' => [138.94, 1, 6],
            'mezcla-madera-dura-33-cm-palet-2-9-estereos' => [135.00, 1, 6],
            'mezcla-madera-dura-40-cm-palet-2-7-estereos' => [131.25, 1, 6],
            'mezcla-madera-dura-50-cm-palet-2-5-estereos' => [112.50, 1, 6],
            'mezcla-madera-dura-1-m-palet-2-estereos' => [81.75, 1, 6],
            'lena-de-haya-palet-caja-carton-300-600-litros' => [123.68, 2, 8],
            'lena-de-abedul-secada-en-horno' => [120.00, 5, 6],
            'lena-de-haya-seleccionada-secada-en-horno' => [82.50, 1, 6],
            'lena-mixta-bosque-autoctono-33-cm' => [48.75, 1, 6],
            'lena-de-abeto-seca-33-cm-encendido-rapido' => [111.75, 1, 6],
            'lena-de-haya-30-cm-palet-1-7-estereos' => [181.19, 1, 6],
            'lena-de-haya-malla-ventilada-1-65-m3' => [96.56, 1, 6],
            'lena-de-roble-estandar-saca-90x90x90' => [51.09, 1, 6],
            'lena-de-roble-y-haya-secada-en-horno' => [52.50, 1, 6],
            'paquete-lena-encina-y-roble-36-cm' => [4.35, 4, 7],
            'lena-de-roble-taco-troceado-saca-90x90x90' => [58.81, 1, 6],
            'troncos-de-haya-o-carpe-50-cm-1-5-estereos' => [93.75, 1, 6],
            'big-bag-lena-de-haya-astillada-pequena-35-cm' => [109.50, 1, 6],
            'big-bag-lena-de-haya-500-kg' => [101.25, 3, 6],
            'lena-de-haya-en-palet-1-2-m3' => [205.50, 2, 7],
            'lena-de-haya-30-cm-big-bag-1-9-estereos' => [202.37, 1, 6],
            'lena-de-haya-saco-12-kg' => [7.55, 4, 6],
            'fajos-de-astillas-de-haya-6-kg' => [4.96, 1, 6],
            'saco-pellets-enplus-a1-lenas-oliver-15-kg' => [6.19, 3, 6],
            'big-bag-pellets-enplus-a1-1000-kg' => [390.00, 1, 6],
            'palet-77-sacos-pellets-enplus-a1-mansele' => [340.73, 1, 7],
            'palet-42-sacos-pellets-ecomind-enplus-a1' => [243.75, 1, 6],
            'palet-70-sacos-pellets-enan-bio-enplus-a1' => [441.00, 1, 6],
            'pellets-bioforestal-palet-medio-palet-big-bag' => [251.25, 3, 7],
            'saco-pellets-enplus-a1-15-kg-carbon-verde' => [3.75, 2, 7],
            'pellet-saco-15-kg-bajo-en-cenizas' => [4.50, 1, 6],
            'saco-15-kg-pellet-de-madera-de-haya' => [18.71, 1, 6],
            'burpellet-72-sacos' => [380.21, 1, 6],
            'bioforestal-70-sacos' => [390.00, 1, 6],
            'cyl-pellet-77-sacos' => [397.96, 1, 6],
            'pellets-asturias-72-sacos' => [390.00, 1, 6],
            'naturpellet-70-sacos' => [393.74, 1, 6],
            'pellet-madera-certificado-enplus-a1-20-sacos' => [90.75, 1, 6],
            'magnus-pellet-palet-de-20-sacos' => [95.29, 1, 6],
            'pellets-asturias-palet-de-20-sacos' => [97.68, 1, 6],
            'cyl-pellet-pellet-certificado-enplus-a1-y-dinplus-palet-30-sacos' => [142.04, 1, 6],
            'naturpellet-pellet-certificado-enplus-a1-y-dinplus-palet-40-sacos' => [194.33, 1, 6],
            'magnus-pellet-70-sacos' => [298.44, 1, 6],
            'huella-verde-palet-de-pellets-77-sacos' => [402.46, 1, 6],
            'pellet-madera-certificado-enplus-a1-77-sacos' => [396.37, 1, 6],
            'hq-pellet-pellet-certificado-enplus-a1-palet-65-sacos' => [356.65, 1, 6],
            'pellet-madera-certificado-enplus-a1-30-sacos' => [136.13, 1, 6],
            'estufa-de-lena-panadero-suerte-8kw' => [1256.25, 1, 7],
            'estufa-de-lena-panadero-iris-8-3kw' => [1125.75, 1, 7],
            'estufa-de-lena-panadero-fenix-7kw' => [948.75, 1, 7],
            'estufa-de-lena-panadero-onix-3v-7-8kw' => [696.75, 1, 7],
            'estufa-de-lena-panadero-coral-3v-6-8kw' => [659.25, 1, 7],
            'estufa-de-lena-panadero-tahoe-6-7kw' => [1038.75, 1, 6],
            'estufa-de-lena-panadero-allegro-8kw' => [1316.25, 1, 6],
            'estufa-de-lena-panadero-maja-7kw' => [1086.75, 1, 6],
            'estufa-de-lena-panadero-zinc-8-5kw' => [1161.75, 1, 6],
            'estufa-de-lena-panadero-osaka-8kw' => [1056.75, 1, 6],
            'estufa-de-lena-panadero-luna-9-7kw' => [1867.50, 1, 6],
            'estufa-de-pellets-california-8-10-kw' => [498.75, 6, 7],
            'estufa-de-pellets-qubo-9-kw' => [524.25, 6, 7],
            'estufa-de-pellets-alaska-10-kw' => [546.75, 3, 7],
            'estufa-de-pellets-boston-9-kw' => [582.75, 6, 7],
            'estufa-de-pellets-canada-12-kw' => [651.75, 6, 7],
            'estufa-de-pellets-niagara-9-kw' => [672.75, 6, 7],
            'estufa-de-pellets-colonna-8-kw' => [711.75, 3, 7],
            'estufa-de-pellets-super-slim-7-kw' => [899.25, 4, 7],
            'hidroestufa-de-pellets-siberia-15-kw' => [965.25, 3, 7],
            'estufa-de-pellets-ecoforest-bolonia-10-kw-canalizable' => [2713.50, 2, 7],
            'estufa-de-pellets-slim-ekallor-10-kw-canalizable' => [911.25, 2, 7],
            'estufa-de-pellets-eider-biomasa-king-10-kw-canalizable' => [798.00, 3, 6],
            'briquetas-madera-lenas-oliver-7-kg-tipo-nestro' => [3.20, 1, 6],
            'briquetas-ecologicas-pini-kay-9-kg' => [5.56, 1, 6],
            'briquetas-ruf-12-kg' => [6.53, 1, 6],
            'briquetas-carbon-vegetal-encina-3-kg' => [2.66, 1, 6],
            'briquetas-ruf-haya-palet-45-paquetes' => [192.39, 1, 6],
            'briquetas-madera-encina-pino-7-kg' => [2.21, 1, 7],
            'pack-8-briquetas-madera-tipo-nestro-10-kg' => [3.74, 1, 6],
            'pack-briquetas-madera-tipo-nestro-7-kg' => [3.07, 1, 7],
            'pack-briquetas-madera-tipo-nestro-15-kg' => [6.22, 1, 6],
            'pack-briquetas-madera-lenas-oliver-9-kg' => [6.74, 1, 7],
            'palet-briquetas-madera-lenas-oliver-890-kg' => [584.25, 1, 7],
            'pack-briquetas-legua-pino-haya-roble-7-5-kg' => [3.56, 1, 6],
            'briquetas-premium-kingfoc-10-kg' => [4.42, 1, 6],
            'pack-40-paquetes-briquetas-7-5-kg-wood-balls' => [179.25, 1, 7],
            'pack-20-paquetes-briquetas-7-5-kg-wood-balls' => [111.75, 1, 8],
            'briquetas-serrin-madera-7-5-kg-retractiladas' => [3.97, 1, 7],
            'briquetas-serrin-madera-15-kg-retractiladas' => [7.49, 1, 7],
            'caja-briquetas-serrin-madera-10-kg' => [9.74, 1, 6],
            'caja-briquetas-madera-20-kg' => [14.99, 1, 7],
            'briquetas-madera-ecologicas-encina-14-kg' => [23.99, 1, 8],
            'briquetas-madera-ecologicas-encina-7-kg' => [14.99, 1, 8],
            'palet-72-paquetes-briquetas-madera-15-kg-1050-kg' => [389.25, 1, 7],
            'saco-briquetas-weber-4-kg' => [9.22, 1, 8],
            'saco-briquetas-weber-8-kg' => [15.97, 1, 7],
            'briquetas-cascara-coco-weber-4-kg' => [9.74, 1, 7],
            'briquetas-coco-weber-2-kg' => [5.62, 1, 7],
            'saco-briquetas-carbon-vegetal-3-kg-encendido-rapido' => [3.97, 1, 7],
            'cartucho-deshollinador-chimeneas-calderas' => [2.25, 1, 7],
            'cartucho-deshollinador-160-g' => [3.11, 1, 7],
            'leno-deshollinador-1-kg' => [4.95, 1, 7],
            'saco-lena-de-encina-48-l' => [9.41, 1, 6],
            'saco-lena-de-encina-ecologica-8-kg' => [6.59, 1, 6],
            'lena-de-encina-garrotes-10-kg' => [9.71, 1, 8],
            'lena-de-encina-y-roble-saco-14-kg' => [6.76, 3, 6],
            'deshollinador-nylon-7-m-200-mm-luko' => [22.49, 1, 7],
            'lenero-el-zorro-acero-ovalado-negro' => [27.74, 1, 7],
            'escobilla-chimenea-dixneuf-scopa' => [9.74, 1, 7],
            'erizo-deshollinador-acero-200-mm' => [8.78, 1, 7],
            'chimenea-de-encendido-carbon-acero' => [14.99, 1, 7],
            'pastillas-encendido-ecologico-32-unidades' => [1.49, 1, 8],
        ];

        foreach ($expected as $slug => [$price, $optionsCount, $imagesCount]) {
            $product = Product::query()->where('slug', $slug)->with('options', 'images')->firstOrFail();
            $this->assertSame($price, (float) $product->base_price);
            // Every article is listed at the supplier's current price minus 25 %.
            $this->assertEqualsWithDelta(round((float) $product->compare_at_price * 0.75, 2), $price, 0.01);
            $this->assertSame($optionsCount, $product->options->count());
            $this->assertGreaterThanOrEqual(5, $imagesCount);
            $this->assertSame($imagesCount, $product->images->count());
            foreach ($product->images as $image) {
                $this->assertFileExists(public_path($image->path));
            }

            $this->get('/p/'.$slug)->assertOk()->assertSee($product->name);
        }

        $this->get('/p/lena-de-encina-a-granel-paletizada')->assertSee('Certificado PEFC');

        // New articles carry no reviews: no invented score is displayed.
        $this->get('/p/lena-de-abeto-seca-33-cm-encendido-rapido')
            ->assertSee('Sin opiniones todavía')
            ->assertDontSee('opiniones verificadas')
            ->assertDontSee('Madera PEFC');

        // "Lo más pedido" shows one product per category, Troncos included.
        $this->get('/')->assertOk()->assertSee('Leña de encina a granel paletizada')->assertSee('Saco de leña de encina 48 l');
        $this->get('/c/troncos')->assertOk()->assertSee('Leña de encina Garrotes 10 kg');

        // Newly added pellets appear ahead of the older pellet listings on /c/pellets.
        $this->get('/c/pellets')->assertOk()->assertSeeInOrder([
            'Burpellet · Palet 72 sacos ENplus A1 y DINplus (1.080 kg)',
            'VenaPagar · Pellet de madera certificado ENplus A1 (Palet 30 sacos)',
            'Saco de pellets ENplus A1 Leñas Oliver 15 kg',
            'Saco de 15 kg de pellet de madera de haya',
        ]);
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
        $this->assertSame(116, Product::query()->where('universe', Universe::Lena->value)->count());
    }

    public function test_footer_and_all_legal_and_support_pages_are_accessible(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Condiciones y políticas')
            ->assertSee('Ayuda y soporte')
            ->assertSee('VENAPAGAR S.Coop.')
            ->assertSee('ESF45999809');

        foreach ([
            '/paginas/aviso-legal' => 'Ley 34/2002 (LSSI)',
            '/paginas/politica-de-reembolso' => '15 días',
            '/paginas/devoluciones' => '30 días',
            '/paginas/terminos-y-condiciones' => 'Condiciones Generales (CGV)',
            '/paginas/envios-y-entregas' => 'Condiciones de envío y entrega',
            '/paginas/politica-de-desistimiento' => 'catorce (14) días',
            '/paginas/condiciones-de-pago' => 'Condiciones de pago',
            '/paginas/privacidad' => 'Política de privacidad',
            '/paginas/seguimiento-de-pedidos' => 'Seguimiento de pedidos',
            '/paginas/sobre-nosotros' => 'Sobre nosotros',
            '/paginas/politica-de-cookies' => 'Política de cookies',
        ] as $path => $expectedText) {
            $this->get($path)
                ->assertOk()
                ->assertSee($expectedText)
                ->assertSee('VENAPAGAR S.Coop.');
        }
    }

    public function test_product_xml_feed_returns_valid_google_merchant_xml(): void
    {
        $response = $this->get('/productos.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'XML feed must parse without errors');
        $items = $xml->channel->item;
        $this->assertGreaterThan(100, count($items));

        $first = $items[0];
        $g = $first->children('http://base.google.com/ns/1.0');
        $this->assertNotEmpty((string) $g->id);
        $this->assertNotEmpty((string) $g->title);
        $this->assertNotEmpty((string) $g->link);
        $this->assertNotEmpty((string) $g->image_link);
        $this->assertStringEndsWith(' EUR', (string) $g->price);
        $this->assertSame('0.00 EUR', (string) $g->shipping->price);

        $lenaFeed = $this->get('/productos.xml?universo=lena')->assertOk()->getContent();
        $lenaXml = simplexml_load_string($lenaFeed);
        $this->assertNotFalse($lenaXml);
        $this->assertSame(
            Product::query()->forUniverse(Universe::Lena)->active()->whereHas('images')->count(),
            count($lenaXml->channel->item)
        );

        $ps5Feed = $this->get('/productos.xml?universo=ps5')->assertOk()->getContent();
        $ps5Xml = simplexml_load_string($ps5Feed);
        $this->assertNotFalse($ps5Xml);
        $this->assertSame(
            Product::query()->forUniverse(Universe::Ps5)->active()->whereHas('images')->count(),
            count($ps5Xml->channel->item)
        );
    }
}
