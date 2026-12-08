<?php

namespace Database\Seeders;

use App\Enums\Universe;
use App\Models\Badge;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class Ps5CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $badgeNew = Badge::query()->firstOrCreate(['slug' => 'nuevo-ps5'], ['name' => 'Oficial PS5', 'variant' => 'active']);
        $badgeTop = Badge::query()->firstOrCreate(['slug' => 'top-espana'], ['name' => 'Top España', 'variant' => 'secondary']);

        $consolas = Category::query()->updateOrCreate(['slug' => 'consolas'], [
            'universe' => Universe::Ps5, 'name' => 'Consolas', 'icon' => 'gamepad', 'image' => 'images/products/ps5-console.jpg', 'position' => 1, 'is_active' => true,
            'description' => 'PS5 Slim, PS5 Digital, PS5 Pro y PlayStation Portal con garantía española.',
        ]);

        $juegos = Category::query()->updateOrCreate(['slug' => 'juegos'], [
            'universe' => Universe::Ps5, 'name' => 'Juegos', 'icon' => 'zap', 'image' => 'images/products/ps5-game.jpg', 'position' => 2, 'is_active' => true,
            'description' => 'Top 10 más jugados en España y clásicos imprescindibles de PlayStation 5.',
        ]);

        $accesorios = Category::query()->updateOrCreate(['slug' => 'accesorios-ps5'], [
            'universe' => Universe::Ps5, 'name' => 'Accesorios', 'icon' => 'sliders', 'image' => 'images/products/ps5-controller.jpg', 'position' => 3, 'is_active' => true,
            'description' => 'Mandos DualSense, DualSense Edge, PS VR2, SSD oficial y auriculares.',
        ]);

        // 1..4 Consoles
        $consoleItems = [
            ['PS5 Slim Standard (con lector)', 549.99, true, 'El modelo más vendido en España con lector de discos Ultra HD Blu-ray.', 'images/products/ps5-slim-standard.jpg'],
            ['PS5 Slim Digital', 449.99, false, 'La consola más accesible para empezar con almacenamiento de 1 TB.', 'images/products/ps5-digital.jpg'],
            ['PS5 Pro', 799.99, true, 'La consola más vendida en España en su lanzamiento, con trazado de rayos avanzado y 2 TB.', 'images/products/ps5-pro.jpg'],
            ['PlayStation Portal', 219.99, false, 'Reproductor remoto oficial para jugar a tu PS5 en cualquier estancia.', 'images/products/ps5-portal.jpg'],
        ];

        foreach ($consoleItems as $idx => [$name, $price, $featured, $desc, $imagePath]) {
            $product = Product::withTrashed()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'universe' => Universe::Ps5,
                    'category_id' => $consolas->id,
                    'badge_id' => $featured ? $badgeTop->id : $badgeNew->id,
                    'name' => $name,
                    'short_description' => $desc,
                    'description' => $desc.' Envío 24/48 h y 3 años de garantía oficial en España.',
                    'base_price' => $price,
                    'weight_kg' => 4.2,
                    'stock' => 20,
                    'is_featured' => $featured,
                    'is_active' => true,
                    'position' => $idx + 1,
                ]
            );

            $this->attachPrimaryImage($product, $imagePath);
        }

        // 5..20 Games (5..14 are Top 10)
        $gamesItems = [
            ['EA Sports FC 27', 79.99, 1, 'images/products/game-fc27.jpg'],
            ['Call of Duty: Modern Warfare 4', 79.99, 2, 'images/products/game-cod.jpg'],
            ['Castlevania: Belmont\'s Curse', 69.99, 3, 'images/products/game-castlevania.jpg'],
            ['Control Resonant', 69.99, 4, 'images/products/game-control.png'],
            ['Final Fantasy Resonance', 79.99, 5, 'images/products/game-ff-rebirth.png'],
            ['Kingdom Hearts Collection I-III', 59.99, 6, 'images/products/game-kingdom-hearts.jpg'],
            ['Hellraiser Revival Day One Edition', 69.99, 7, 'images/products/game-hellraiser.jpg'],
            ['Silent Hill: Townfall', 69.99, 8, 'images/products/game-silent-hill.jpg'],
            ['Star Wars Galactic Racer', 69.99, 9, 'images/products/game-star-wars.png'],
            ['Marvel\'s Wolverine', 79.99, 10, 'images/products/game-wolverine.jpg'],
            ['The Blood of Dawnwalker', 69.99, null, 'images/products/game-dawnwalker.jpg'],
            ['GTA VI', 79.99, null, 'images/products/game-gtavi.jpg'],
            ['GTA V', 24.99, null, 'images/products/game-gta.jpg'],
            ['Minecraft', 29.99, null, 'images/products/game-minecraft.jpg'],
            ['Red Dead Redemption 2', 24.99, null, 'images/products/game-rdr2.jpg'],
            ['Assassin\'s Creed Shadows', 69.99, null, 'images/products/game-ac-shadows.jpg'],
        ];

        foreach ($gamesItems as $idx => [$name, $price, $rank, $imagePath]) {
            $isUbisoft = str_contains($name, 'Assassin');
            $shortDesc = $rank
                ? "Puesto #{$rank} en el Top 10 de ventas PS5 en España."
                : ($isUbisoft ? 'Aventura de acción oficial de Ubisoft para PlayStation 5.' : 'Éxito imprescindible del catálogo PS5 en España.');

            $product = Product::withTrashed()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'universe' => Universe::Ps5,
                    'category_id' => $juegos->id,
                    'badge_id' => $rank ? $badgeTop->id : $badgeNew->id,
                    'name' => $name,
                    'short_description' => $shortDesc,
                    'description' => $isUbisoft ? 'Edición física oficial de Ubisoft para PS5 con envío 24/48 h y garantía en España.' : null,
                    'base_price' => $price,
                    'weight_kg' => 0.15,
                    'stock' => 35,
                    'is_featured' => $rank !== null && $rank <= 5,
                    'is_active' => true,
                    'rank_order' => $rank,
                    'position' => $idx + 1,
                ]
            );

            $this->attachPrimaryImage($product, $imagePath);
        }

        // 21..31 Accessories
        $accessoryItems = [
            ['Mando DualSense Blanco', 74.99, true, 'images/products/ps5-dualsense-white.jpg'],
            ['Mando DualSense Midnight Black', 74.99, true, 'images/products/ps5-dualsense-black.jpg'],
            ['Mando DualSense Galactic Purple', 79.99, false, 'images/products/ps5-dualsense-purple.jpg'],
            ['Mando DualSense Cosmic Red', 79.99, false, 'images/products/ps5-dualsense-cosmic-red.jpg'],
            ['Mando DualSense Edge', 239.99, true, 'images/products/ps5-dualsense-edge.jpg'],
            ['Lector de discos para PS5 Slim Digital', 79.99, true, 'images/products/ps5-disc-drive.jpg'],
            ['Estación de carga DualSense', 29.99, false, 'images/products/ps5-charging-station.jpg'],
            ['Casco PlayStation VR2', 599.99, false, 'images/products/ps5-vr2.jpg'],
            ['SSD Western Digital SN850P 1 TB (oficial PS5)', 119.99, false, 'images/products/ps5-wd-ssd.jpg'],
            ['Soporte vertical PS5', 29.99, false, 'images/products/ps5-vertical-stand.jpg'],
            ['Auriculares Logitech G Astro A30', 229.99, false, 'images/products/ps5-astro-headset.jpg'],
        ];

        foreach ($accessoryItems as $idx => [$name, $price, $featured, $imagePath]) {
            $product = Product::withTrashed()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'universe' => Universe::Ps5,
                    'category_id' => $accesorios->id,
                    'badge_id' => $badgeNew->id,
                    'name' => $name,
                    'short_description' => 'Accesorio oficial y licenciado para PlayStation 5.',
                    'base_price' => $price,
                    'weight_kg' => 0.8,
                    'stock' => 25,
                    'is_featured' => $featured,
                    'is_active' => true,
                    'position' => $idx + 1,
                ]
            );

            $this->attachPrimaryImage($product, $imagePath);
        }
    }

    private function attachPrimaryImage(Product $product, string $path): void
    {
        ProductImage::query()->updateOrCreate(
            ['product_id' => $product->id, 'is_primary' => true],
            ['path' => $path, 'alt' => $product->name, 'position' => 1]
        );
    }
}
