<?php

namespace Database\Seeders;

use App\Enums\Universe;
use App\Models\Badge;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * December 2026 PS5 catalogue extension (new releases, editions and controller colours),
 * plus one visual per product taken from public/images/products/ps5/{slug}.(png|jpg) when present.
 * Safe to re-run: products are matched by slug and only images are touched on existing ones.
 */
class Ps5CatalogExtensionSeeder extends Seeder
{
    public function run(): void
    {
        $badge = Badge::query()->firstOrCreate(['slug' => 'nuevo-ps5'], ['name' => 'Oficial PS5', 'variant' => 'active']);
        $juegos = Category::query()->where('slug', 'juegos')->first();
        $accesorios = Category::query()->where('slug', 'accesorios-ps5')->first();
        $consolas = Category::query()->where('slug', 'consolas')->first();

        if (! $juegos || ! $accesorios || ! $consolas) {
            return; // Base PS5 catalogue must be seeded first.
        }

        // [name, price, short description]
        $games = [
            ['God of War Laufey', 68.99, 'Nueva entrega de la saga God of War para PlayStation 5.'],
            ['Tomb Raider: Legacy of Atlantis', 59.99, 'Lara Croft parte en busca de los secretos de la Atlántida.'],
            ['Tomb Raider: Legacy of Atlantis Deluxe Edition', 69.99, 'Edición Deluxe para PlayStation 5.'],
            ['Forza Horizon 6', 69.99, 'Conducción en mundo abierto de la saga Forza Horizon.'],
            ['Fable', 69.99, 'Rol y fantasía en el reino de Albion.'],
            ['Until Dawn 2', 49.99, 'Terror interactivo donde cada decisión cuenta.'],
            ['Metro 2039 Day One Edition', 69.99, 'Edición Day One de la nueva entrega de la saga Metro.'],
            ['Metro 2039 Deluxe Edition', 109.99, 'Edición Deluxe de la nueva entrega de la saga Metro.'],
            ['A.O.T. 3', 69.99, 'Acción basada en el universo de Attack on Titan.'],
            ['A.O.T. 3 Edición SteelBook', 84.99, 'Edición con caja metálica SteelBook de colección.'],
            ['Persona 4 Revival Edición SteelBook', 74.99, 'El clásico de rol en versión Revival, con caja SteelBook.'],
            ['Edge of Memories', 39.99, 'Juego para PlayStation 5, edición física.'],
            ['Edge of Memories Deluxe Edition', 49.99, 'Edición Deluxe para PlayStation 5.'],
            ['Dragon Quest Monsters: Le royaume de Boisflétri', 59.99, 'Nueva entrega de Dragon Quest Monsters para PlayStation 5.'],
            ['Rayman Legends Retold Launch Edition', 39.99, 'Las plataformas de Rayman Legends en versión Retold, edición de lanzamiento.'],
            ['Hela Harmony Edition', 39.99, 'Edición Harmony para PlayStation 5.'],
            ['Oh, Demon! Fix My TV', 29.99, 'Juego para PlayStation 5, edición física.'],
            ['Carmageddon Rogue Shift', 39.99, 'Carreras y destrucción de la saga Carmageddon.'],
            ['Moonlighter 2 The Endless Vault', 39.99, 'Secuela de Moonlighter para PlayStation 5.'],
            ['Hollow Knight: Silksong', 44.99, 'La esperada secuela del metroidvania de culto.'],
            ['Hollow Knight', 39.99, 'Metroidvania de culto en un reino de insectos.'],
            ['Marvel MaXimum Collection', 34.99, 'Recopilación de juegos de Marvel para PlayStation 5.'],
            ['Fallen City Brawl', 34.99, 'Juego para PlayStation 5, edición física.'],
        ];

        $accessories = [
            ['Mando DualSense Grey Camo', 79.99, 'Mando inalámbrico oficial DualSense con acabado camuflaje gris.'],
            ['Mando DualSense Nova Pink', 79.99, 'Mando inalámbrico oficial DualSense en color Nova Pink.'],
            ['Mando DualSense Edición Limitada Gran Turismo', 84.99, 'Edición limitada Gran Turismo en blanco y negro.'],
        ];

        $consoles = [
            ['PlayStation Portal Negro Medianoche', 249.99, 'Reproductor remoto oficial para jugar a tu PS5 desde cualquier estancia, en negro medianoche.'],
        ];

        $groups = [
            [$juegos, $games, 0.15, 30, 100],
            [$accesorios, $accessories, 0.3, 20, 100],
            [$consolas, $consoles, 0.6, 15, 100],
        ];

        foreach ($groups as [$category, $items, $weight, $stock, $positionStart]) {
            foreach ($items as $idx => [$name, $price, $short]) {
                $slug = Str::slug($name);

                if (Product::withTrashed()->where('slug', $slug)->exists()) {
                    continue; // never overwrite edits made from the admin
                }

                Product::query()->create([
                    'universe' => Universe::Ps5,
                    'category_id' => $category->id,
                    'badge_id' => $badge->id,
                    'name' => $name,
                    'slug' => $slug,
                    'short_description' => $short,
                    'description' => $short.' Envío 24/48 h y garantía oficial en España.',
                    'base_price' => $price,
                    'weight_kg' => $weight,
                    'stock' => $stock,
                    'is_featured' => false,
                    'is_active' => true,
                    'position' => $positionStart + $idx,
                ]);
            }
        }

        $this->syncVisuals();
    }

    /** Point every PS5 product to its own generated visual when the file exists. */
    private function syncVisuals(): void
    {
        Product::query()->where('universe', Universe::Ps5->value)->get()->each(function (Product $product) {
            $path = collect(['png', 'jpg', 'webp'])
                ->map(fn ($ext) => "images/products/ps5/{$product->slug}.{$ext}")
                ->first(fn ($p) => file_exists(public_path($p)));

            if (! $path) {
                return;
            }

            ProductImage::query()->updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                ['path' => $path, 'alt' => $product->name, 'position' => 1]
            );
        });
    }
}
