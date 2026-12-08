<?php

namespace Database\Seeders;

use App\Enums\Universe;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Real PS5 catalogue built from supplier links (price = supplier price -25 %).
 *
 * The first demo consoles are retired with a soft delete: they disappear from the shop
 * but stay in the database together with their reviews, so nothing is lost.
 * Safe to re-run: products are matched by slug.
 */
class Ps5RealCatalogSeeder extends Seeder
{
    /** Demo consoles replaced by the real catalogue (user request, 2026-12-08). */
    private const RETIRED = [
        'ps5-slim-standard-con-lector',
        'ps5-slim-digital',
        'ps5-pro',
        'playstation-portal',
        'playstation-portal-negro-medianoche',
    ];

    public function run(): void
    {
        $consolas = Category::query()->where('slug', 'consolas')->first();

        if (! $consolas) {
            return; // Base PS5 catalogue must be seeded first.
        }

        $portalSpecs = "Especificaciones:\n- Pantalla LCD de 8\" (20,3 cm), 1920 × 1080 píxeles, hasta 60 fps\n- Controles DualSense integrados con retroalimentación háptica y gatillos adaptativos\n- Conexión Wi-Fi (mínimo 5 Mb/s, recomendado 15 Mb/s)\n- Puerto USB-C · batería de iones de litio\n- Peso: 540 g\n- Incluye cable USB\n\nImportante: PlayStation Portal no es una consola independiente. Necesitas una consola PS5 encendida o en modo reposo y una conexión Wi-Fi de banda ancha para jugar a distancia a los juegos instalados en tu PS5 (y a los juegos de PS4 compatibles).";

        $products = [
            [
                'slug' => 'consola-playstation-5-pro-2-tb',
                'name' => 'Consola PlayStation 5 Pro 2 TB (edición digital)',
                'short_description' => 'PS5 Pro con SSD de 2 TB, trazado de rayos avanzado y resolución mejorada con IA (PSSR) para TV 4K. Edición digital sin lector de discos, con mando DualSense.',
                'description' => "Con la consola PlayStation 5 Pro, los creadores de juegos pueden potenciar sus títulos con trazado de rayos avanzado, una imagen supernítida en televisores 4K y partidas con altas velocidades de fotogramas*.\n\n- Superresolución espectral de PlayStation (PSSR): resolución mejorada con IA para jugar con un nivel de detalle asombroso en tu TV 4K*.\n- Rendimiento optimizado: velocidades de fotogramas más altas y estables, compatible con pantallas de 60 Hz y 120 Hz*.\n- Trazado de rayos avanzado: reflejos, sombras e iluminación global de alta calidad*.\n\nPS5 Pro es una consola totalmente digital, sin unidad de disco: los juegos se compran y descargan en PlayStation Store. Se necesita conexión a Internet y una cuenta de PlayStation. La unidad de disco y el soporte vertical se venden por separado.\n\nContenido de la caja: consola PlayStation 5 Pro (modelo CFI-7021), mando inalámbrico DualSense, SSD de 2 TB, 2 soportes de plástico para colocarla en horizontal, cable HDMI, cable de alimentación AC, manual de usuario y ASTRO's PLAYROOM preinstalado (requiere actualización del sistema).\n\nMedidas aprox.: 388 × 89 × 216 mm (alto × ancho × fondo). Peso aprox.: 3,1 kg.\n\n*Solo en determinados juegos de PS5 optimizados para PS5 Pro; las mejoras varían según el juego.",
                'base_price' => 674.99,
                'compare_at_price' => 899.99,
                'weight_kg' => 3.1,
                'stock' => 10,
                'position' => 1,
                'images' => 9,
                'alt' => 'PS5 Pro 2 TB',
            ],
            [
                'slug' => 'playstation-portal-reproductor-remoto-blanco',
                'name' => 'PlayStation Portal reproductor remoto (blanco)',
                'short_description' => 'Reproductor remoto oficial de Sony con pantalla LCD de 8" Full HD a 60 fps y controles DualSense integrados: juega a tu PS5 por Wi-Fi desde cualquier estancia de casa.',
                'description' => "Juega a tus títulos de PS5 sin depender del televisor. PlayStation Portal se conecta a tu PS5 por Wi-Fi y te permite seguir jugando en cualquier habitación de casa, con una imagen nítida en su pantalla LCD de 8\" Full HD a 60 fps.\n\nSus controles integrados tienen las funciones del mando DualSense —retroalimentación háptica y gatillos adaptativos—, así que sientes cada juego igual que con el mando original. Pesa solo 540 g y no necesita suscripciones adicionales para el juego remoto.\n\n".$portalSpecs,
                'base_price' => 187.49,
                'compare_at_price' => 249.99,
                'weight_kg' => 0.54,
                'stock' => 20,
                'position' => 2,
                'images' => 10,
                'alt' => 'PlayStation Portal blanco',
            ],
            [
                'slug' => 'playstation-portal-reproductor-remoto-negro-medianoche',
                'name' => 'PlayStation Portal reproductor remoto (negro medianoche)',
                'short_description' => 'PlayStation Portal en color Midnight Black: pantalla LCD de 8" Full HD a 60 fps y controles DualSense integrados para jugar a tu PS5 por Wi-Fi en cualquier estancia.',
                'description' => "La edición Midnight Black (negro medianoche) del reproductor remoto oficial de Sony. PlayStation Portal se conecta a tu PS5 por Wi-Fi para que juegues en cualquier habitación de casa, con una imagen nítida en su pantalla LCD de 8\" Full HD a 60 fps.\n\nSus controles integrados tienen las funciones del mando DualSense —retroalimentación háptica y gatillos adaptativos—, con un acabado negro con detalles en azul. Pesa solo 540 g y no necesita suscripciones adicionales para el juego remoto.\n\n".$portalSpecs,
                'base_price' => 187.49,
                'compare_at_price' => 249.99,
                'weight_kg' => 0.54,
                'stock' => 20,
                'position' => 3,
                'images' => 9,
                'alt' => 'PlayStation Portal negro medianoche',
            ],
        ];

        $alts = ['{n}', 'Ficha técnica: {n}', 'Detalle real: {n}', 'Formato y medidas: {n}', 'Ventajas: {n}', '{n} en uso', 'Otra vista: {n}', 'Vista adicional: {n}', 'Más detalles: {n}', 'Galería: {n}'];

        DB::transaction(function () use ($consolas, $products, $alts): void {
            Product::query()
                ->where('universe', Universe::Ps5->value)
                ->whereIn('slug', self::RETIRED)
                ->get()
                ->each(fn (Product $p) => $p->delete()); // soft delete: reviews are kept

            foreach ($products as $item) {
                $product = Product::withTrashed()->updateOrCreate(
                    ['slug' => $item['slug']],
                    [
                        'universe' => Universe::Ps5,
                        'category_id' => $consolas->id,
                        'badge_id' => null,
                        'name' => $item['name'],
                        'short_description' => $item['short_description'],
                        'description' => $item['description'],
                        'base_price' => $item['base_price'],
                        'compare_at_price' => $item['compare_at_price'],
                        'weight_kg' => $item['weight_kg'],
                        'stock' => $item['stock'],
                        'is_featured' => false,
                        'is_active' => true,
                        'position' => $item['position'],
                        'deleted_at' => null,
                    ]
                );

                $product->images()->delete();
                for ($i = 1; $i <= $item['images']; $i++) {
                    ProductImage::query()->create([
                        'product_id' => $product->id,
                        'path' => sprintf('images/products/real-%s-%02d.jpg', $item['slug'], $i),
                        'alt' => str_replace('{n}', $item['alt'], $alts[$i - 1]),
                        'is_primary' => $i === 1,
                        'position' => $i,
                    ]);
                }
            }
        });
    }
}
