<?php

namespace Database\Seeders;

use App\Enums\Universe;
use App\Models\Badge;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductOption;
use App\Models\ProductReview;
use App\Models\WinterPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RealWoodCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $badgeTop = Badge::query()->firstOrCreate(
            ['slug' => 'mas-pedido'],
            ['name' => 'Más pedido', 'variant' => 'secondary']
        );

        $categories = [
            'lena' => Category::query()->updateOrCreate(['slug' => 'lena'], [
                'universe' => Universe::Lena, 'name' => 'Leña', 'icon' => 'flame', 'image' => 'images/products/real-lena-encina-palet-2m3.jpg', 'position' => 1, 'is_active' => true,
                'description' => 'Leña seca de encina y madera seleccionada en palets con envío gratuito.',
            ]),
            'pellets' => Category::query()->updateOrCreate(['slug' => 'pellets'], [
                'universe' => Universe::Lena, 'name' => 'Pellets', 'icon' => 'zap', 'image' => 'images/products/pellets-pack.jpg', 'position' => 2, 'is_active' => true,
                'description' => 'Pellets certificados ENplus A1 y DINplus en palets completos.',
            ]),
            'estufas' => Category::query()->updateOrCreate(['slug' => 'estufas'], [
                'universe' => Universe::Lena, 'name' => 'Estufas', 'icon' => 'sliders', 'image' => 'images/products/estufa-moderna.jpg', 'position' => 3, 'is_active' => true,
                'description' => 'Estufas de leña, pellets, hidroestufas y cocinas con horno.',
            ]),
            'briquetas' => Category::query()->updateOrCreate(['slug' => 'briquetas'], [
                'universe' => Universe::Lena, 'name' => 'Briquetas', 'icon' => 'package', 'image' => 'images/products/briquetas-pack.jpg', 'position' => 4, 'is_active' => true,
                'description' => 'Briquetas compactas de alto poder calorífico.',
            ]),
            'troncos' => Category::query()->updateOrCreate(['slug' => 'troncos'], [
                'universe' => Universe::Lena, 'name' => 'Troncos', 'icon' => 'truck', 'image' => 'images/products/troncos-pack.jpg', 'position' => 5, 'is_active' => true,
                'description' => 'Troncos y madera seleccionada para calefacción.',
            ]),
            'accesorios' => Category::query()->updateOrCreate(['slug' => 'accesorios'], [
                'universe' => Universe::Lena, 'name' => 'Accesorios', 'icon' => 'sparkles', 'image' => 'images/products/accesorios-fuego.jpg', 'position' => 6, 'is_active' => true,
                'description' => 'Astillas, encendedores y accesorios para chimenea.',
            ]),
        ];

        $realProducts = [
            [
                'slug' => 'lena-de-encina-a-granel-paletizada',
                'category' => 'lena',
                'badge_id' => $badgeTop->id,
                'name' => 'Leña de encina a granel paletizada',
                'short_description' => 'Leña de encina / carrasca seca a granel paletizada y cortada a 40×20 cm, madera certificada PEFC ideal para estufas, chimeneas y barbacoas.',
                'description' => "La leña de encina / carrasca a granel paletizada ofrece larga duración, gran poder calorífico y brasas muy duraderas.\n\nToda la madera procede de podas y aclareos de montes controlados (madera certificada PEFC), elaborada únicamente con troncos de encina sin raíces, troceados a 40 cm de largo por 20 cm de ancho máximo (la mayoría con diámetro ≤ 10 cm) y con secado controlado lista para usar en chimeneas, estufas y barbacoas.\n\nEl paletizado a granel permite transportar y almacenar la leña de forma cómoda y limpia en casa sin ensuciar: basta con cortar el plástico por la parte superior para ir retirando los troncos con total comodidad.",
                // TiendaBiomasa prices: 1m3 = 287.98 € (-25% => 215.99 €), 2m3 = 439.00 € (-25% => 329.25 €)
                'base_price' => 215.99,
                'compare_at_price' => 287.98,
                'price_per_kg' => 0.4320,
                'cost_per_kwh' => 0.0950,
                'weight_kg' => 500,
                'stock' => 30,
                'is_featured' => true,
                'position' => 1,
                'options' => [
                    [
                        'label' => 'Palet 1 m³ (~500 kg · corte 40 cm)',
                        'weight_kg' => 500,
                        'volume_m3' => 1.00,
                        'length_cm' => 40,
                        'price' => 215.99,
                        'compare_at_price' => 287.98,
                        'stock' => 25,
                    ],
                    [
                        'label' => 'Palet 2 m³ (~1.000 kg · corte 40 cm)',
                        'weight_kg' => 1000,
                        'volume_m3' => 2.00,
                        'length_cm' => 40,
                        'price' => 329.25,
                        'compare_at_price' => 439.00,
                        'stock' => 25,
                    ],
                ],
                'images' => [
                    ['images/products/real-lena-encina-palet-2m3.jpg', 'Leña de encina a granel paletizada', true],
                    ['images/products/real-lena-encina-palet-1m3.jpg', 'Palet de leña de encina de 1 m³', false],
                    ['images/products/real-lena-encina-palet-1m3-etiqueta.jpg', 'Formato palet 1 m³ (~500 kg)', false],
                    ['images/products/real-lena-encina-palet-2m3-etiqueta.jpg', 'Formato palet 2 m³ (~1.000 kg)', false],
                    ['images/products/real-lena-encina-tronco.jpg', 'Tronco seco de encina troceado', false],
                ],
                'reviews' => [
                    ['Carlos Mendoza', 'Madrid', 5, 'Palet muy cómodo y encina seca de verdad', 'Pedimos el palet de 2 m³ y la comodidad de cortar el plástico por arriba para sacar los troncos es una maravilla. Cero raíces y brasa larguísima.', '2026-12-01'],
                    ['Elena Navarro', 'Segovia', 5, 'Corte perfecto para estufa y chimenea', 'Los troncos vienen bien troceados en torno a 40 cm y prenden rápido. El reparto avisó por teléfono antes de llegar y todo fue rapidísimo.', '2026-11-24'],
                    ['Javier Ruiz', 'Zaragoza', 5, 'Gran poder calorífico y muy limpia', 'El formato paletizado evita ensuciar el garaje y mantiene la leña ordenada. Muy buena relación calidad-precio con el descuento.', '2026-11-16'],
                    ['Lucía Fernández', 'Ávila', 4, 'Buenas brasas también para barbacoa', 'La usamos tanto en la estufa del salón como en la barbacoa del fin de semana. Muy contentos con el secado.', '2026-11-08'],
                ],
            ],
        ];

        DB::transaction(function () use ($categories, $realProducts): void {
            $keepSlugs = array_column($realProducts, 'slug');

            $oldLenaIds = Product::withTrashed()
                ->where('universe', Universe::Lena->value)
                ->whereNotIn('slug', $keepSlugs)
                ->pluck('id');

            if ($oldLenaIds->isNotEmpty()) {
                WinterPlan::query()->whereIn('product_id', $oldLenaIds)->update(['product_id' => null]);

                Product::withTrashed()
                    ->whereIn('id', $oldLenaIds)
                    ->get()
                    ->each(fn (Product $p) => $p->forceDelete());
            }

            foreach ($realProducts as $item) {
                $product = Product::withTrashed()->updateOrCreate(
                    ['slug' => $item['slug']],
                    [
                        'universe' => Universe::Lena,
                        'category_id' => $categories[$item['category']]->id,
                        'badge_id' => $item['badge_id'],
                        'name' => $item['name'],
                        'short_description' => $item['short_description'],
                        'description' => $item['description'],
                        'base_price' => $item['base_price'],
                        'compare_at_price' => $item['compare_at_price'],
                        'price_per_kg' => $item['price_per_kg'],
                        'cost_per_kwh' => $item['cost_per_kwh'],
                        'weight_kg' => $item['weight_kg'],
                        'stock' => $item['stock'],
                        'is_featured' => $item['is_featured'],
                        'is_active' => true,
                        'position' => $item['position'],
                        'deleted_at' => null,
                    ]
                );

                $product->options()->delete();
                foreach ($item['options'] as $optIdx => $opt) {
                    ProductOption::query()->create([
                        'product_id' => $product->id,
                        'label' => $opt['label'],
                        'weight_kg' => $opt['weight_kg'],
                        'volume_m3' => $opt['volume_m3'],
                        'length_cm' => $opt['length_cm'],
                        'price' => $opt['price'],
                        'compare_at_price' => $opt['compare_at_price'],
                        'stock' => $opt['stock'],
                        'position' => $optIdx + 1,
                    ]);
                }

                $product->images()->delete();
                foreach ($item['images'] as $imgIdx => [$path, $alt, $primary]) {
                    ProductImage::query()->create([
                        'product_id' => $product->id,
                        'path' => $path,
                        'alt' => $alt,
                        'is_primary' => $primary,
                        'position' => $imgIdx + 1,
                    ]);
                }

                foreach ($item['reviews'] as [$author, $city, $rating, $title, $body, $date]) {
                    ProductReview::query()->updateOrCreate(
                        ['product_id' => $product->id, 'author_name' => $author],
                        [
                            'author_city' => $city,
                            'rating' => $rating,
                            'title' => $title,
                            'body' => $body,
                            'is_verified' => true,
                            'is_approved' => true,
                            'reviewed_at' => $date,
                        ]
                    );
                }
            }
        });
    }
}
