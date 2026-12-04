<?php

namespace Database\Seeders;

use App\Enums\Universe;
use App\Models\Badge;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductOption;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LenaCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $badgeTop = Badge::query()->firstOrCreate(['slug' => 'mas-pedido'], ['name' => 'Más pedido', 'variant' => 'secondary']);
        $badgeDry = Badge::query()->firstOrCreate(['slug' => 'seca-en-camara'], ['name' => 'Seca <20%', 'variant' => 'default']);

        $categories = [
            'lena' => Category::query()->updateOrCreate(['slug' => 'lena'], [
                'universe' => Universe::Lena, 'name' => 'Leña', 'icon' => 'flame', 'image' => 'images/products/lena-pallet.jpg', 'position' => 1, 'is_active' => true,
                'description' => 'Leña seca de encina, haya, roble, olivo y almendro en palets y BigBags.',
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
                'description' => 'Briquetas RUF, Nestro y lotes ahorro de alto poder calorífico.',
            ]),
            'troncos' => Category::query()->updateOrCreate(['slug' => 'troncos'], [
                'universe' => Universe::Lena, 'name' => 'Troncos', 'icon' => 'truck', 'image' => 'images/products/troncos-pack.jpg', 'position' => 5, 'is_active' => true,
                'description' => 'Grumes de madera en camión completo de 50 m³.',
            ]),
            'accesorios' => Category::query()->updateOrCreate(['slug' => 'accesorios'], [
                'universe' => Universe::Lena, 'name' => 'Accesorios', 'icon' => 'sparkles', 'image' => 'images/products/accesorios-fuego.jpg', 'position' => 6, 'is_active' => true,
                'description' => 'Astillas, encendedores, troncos cerámicos y accesorios para chimenea.',
            ]),
        ];

        // 1. Leña (33 products)
        $lenaProducts = [
            ['Leña de Encina (0,10 €/kg)', 300.00, 0.10, 0.032, true, [['3.000 kg', 300.00, 3000], ['4.500 kg', 440.00, 4500]]],
            ['Leña de Almendro (0,10 €/kg)', 300.00, 0.10, 0.032, false, [['3.000 kg', 300.00, 3000]]],
            ['Leña de Haya (0,10 €/kg)', 300.00, 0.10, 0.033, false, [['3.000 kg', 300.00, 3000]]],
            ['Leña de Olivo (0,10 €/kg)', 300.00, 0.10, 0.032, true, [['3.000 kg', 300.00, 3000]]],
            ['Leña de Roble (0,10 €/kg)', 300.00, 0.10, 0.033, false, [['3.000 kg', 300.00, 3000]]],
            ['Palet de leña 25 cm, 3,3 m³', 250.00, 0.15, 0.036, true, [['25 cm · 3,3 m³', 250.00, 1500]]],
            ['Palet de leña 30 cm, 3 m³', 220.00, 0.14, 0.035, false, [['30 cm · 3 m³', 220.00, 1400]]],
            ['Palet de leña 33 cm, 2,9 m³', 220.00, 0.14, 0.035, true, [['33 cm · 2,9 m³', 220.00, 1350]]],
            ['Palet de leña 40 cm, 2,7 m³', 210.00, 0.14, 0.035, false, [['40 cm · 2,7 m³', 210.00, 1300]]],
            ['Palet de leña 45 cm, 2,6 m³', 165.00, 0.12, 0.034, false, [['45 cm · 2,6 m³', 165.00, 1250]]],
            ['Palet de leña 50 cm, 2,5 m³', 200.00, 0.14, 0.035, false, [['50 cm · 2,5 m³', 200.00, 1200]]],
            ['Palet de leña 1 m para cortar, 2 m³', 180.00, 0.12, 0.033, false, [['1 m · 2 m³', 180.00, 1100]]],
            ['Palet de leña mini 120 kg', 89.00, 0.74, 0.095, false, [['120 kg', 89.00, 120]]],
            ['Madera de abedul lista para horno', 200.00, 0.16, 0.039, false, [['Palet horno', 200.00, 1100]]],
            ['Leña de haya lista para horno', 200.00, 0.16, 0.038, false, [['Palet horno', 200.00, 1150]]],
            ['Mezcla de madera dura lista para horno', 190.00, 0.15, 0.037, false, [['Palet mezcla', 190.00, 1150]]],
            ['Madera de abeto lista para horno', 140.00, 0.13, 0.036, false, [['Palet abeto', 140.00, 950]]],
            ['Haya secada en cámara', 145.00, 0.15, 0.037, false, [['Cámara estándar', 145.00, 900]]],
            ['Haya fresca', 130.00, 0.13, 0.035, false, [['Palet fresco', 130.00, 950]]],
            ['Leña fresca', 90.00, 0.11, 0.033, false, [['1 m³', 90.00, 750], ['2 m³', 175.00, 1500]]],
            ['Leña secada al horno', 90.00, 0.13, 0.035, false, [['1 m³', 90.00, 650], ['2 m³', 175.00, 1300]]],
            ['Paquete de madera regional', 125.00, 0.15, 0.038, false, [['Regional', 125.00, 800]]],
            ['Mezcla de residuos de madera BigBag 425 kg', 159.00, 0.37, 0.065, false, [['BigBag 425 kg', 159.00, 425]]],
            ['Leña haya larga 420 kg', 159.00, 0.38, 0.067, false, [['420 kg', 159.00, 420]]],
            ['Leña haya larga 280 kg', 129.00, 0.46, 0.075, false, [['280 kg', 129.00, 280]]],
            ['Leña haya larga 140 kg', 89.00, 0.64, 0.092, false, [['140 kg', 89.00, 140]]],
            ['Leña haya 425 kg', 229.00, 0.54, 0.082, false, [['425 kg', 229.00, 425]]],
            ['Leña de haya 1,8 RM secado natural', 325.99, 0.24, 0.049, false, [['1,8 RM natural', 325.99, 1350]]],
            ['Leña de haya 1,8 RM secada en cámara', 345.49, 0.25, 0.051, false, [['1,8 RM cámara', 345.49, 1350]]],
            ['Leña de haya 1 m³ (entrega especial)', 235.99, 0.26, 0.052, false, [['1 m³', 235.99, 900]]],
            ['Leña de haya 28 dm³', 7.99, 0.44, 0.078, false, [['28 dm³', 7.99, 18], ['56 dm³', 14.99, 36]]],
            ['Madera de encendido 16 dm³', 7.49, 0.75, 0.099, false, [['16 dm³', 7.49, 10]]],
            ['Leña en una caja práctica', 12.00, 0.60, 0.089, false, [['Caja 20 kg', 12.00, 20]]],
        ];

        $this->seedGroup($categories['lena'], $lenaProducts, $badgeTop, $badgeDry);

        // 2. Pellets (16 products)
        $pelletsProducts = [
            ['Woodstock Premium 990 kg', 255.00, 0.26, 0.053, true, [['990 kg (66 sacos)', 255.00, 990]]],
            ['Woodstock Premium 1.170 kg', 300.00, 0.26, 0.052, false, [['1.170 kg (78 sacos)', 300.00, 1170]]],
            ['Leña de Pellets (0,10 €/kg)', 300.00, 0.10, 0.025, true, [['3.000 kg', 300.00, 3000]]],
            ['SunPower Pellets 1.050 kg', 360.00, 0.34, 0.068, false, [['1.050 kg', 360.00, 1050]]],
            ['Pellets de Tejón (Bélgica) 975 kg', 275.00, 0.28, 0.057, false, [['975 kg', 275.00, 975]]],
            ['Natural Pellets de Tejón 990 kg', 305.00, 0.31, 0.062, false, [['990 kg', 305.00, 990]]],
            ['Natural Energy Pellets 1.050 kg', 285.00, 0.27, 0.055, false, [['1.050 kg', 285.00, 1050]]],
            ['Valboval Premium 975 kg', 315.00, 0.32, 0.064, false, [['975 kg', 315.00, 975]]],
            ['HELIOS Pellets 975 kg', 370.00, 0.38, 0.075, false, [['975 kg', 370.00, 975]]],
            ['Moulin Bois Energie 975 kg', 400.00, 0.41, 0.081, false, [['975 kg', 400.00, 975]]],
            ['Crépito Premium 1.080 kg', 410.00, 0.38, 0.075, false, [['1.080 kg', 410.00, 1080]]],
            ['Van Roje Premium 975 kg', 305.00, 0.31, 0.062, false, [['975 kg', 305.00, 975]]],
            ['Piveteau HP+ 1.080 kg', 380.00, 0.35, 0.070, false, [['1.080 kg', 380.00, 1080]]],
            ['TotalEnergies Premium DINplus/ENplus A1 990 kg', 340.00, 0.34, 0.068, true, [['990 kg', 340.00, 990]]],
            ['TotalEnergies Premium 990 kg', 305.00, 0.31, 0.062, false, [['990 kg', 305.00, 990]]],
            ['Starforest Premium DINplus 1.050 kg', 385.00, 0.37, 0.073, false, [['1.050 kg', 385.00, 1050]]],
        ];

        $this->seedGroup($categories['pellets'], $pelletsProducts, $badgeTop, $badgeDry);

        // 3. Estufas (34 products)
        $estufasProducts = [
            ['Edilkamin Blade2 12 UP canalizable', 3999.00, true],
            ['Hidro Estufa Freedom 16 kW', 1934.79, false],
            ['Hidroestufa Generosa 21 kW', 2418.79, false],
            ['FM BP-100 R de esquina 9 kW', 2129.00, false],
            ['FM BP-300 de pasillo 9 kW', 2462.00, false],
            ['FM BP-400 K de pasillo 12 kW', 2399.00, false],
            ['Edilkamin Idropoint 11/10 kW', 1999.00, false],
            ['Edilkamin Milla H 12 UP', 3399.00, false],
            ['Edilkamin Blade H 15', 4897.00, false],
            ['Teba TP-30 con horno', 4839.00, false],
            ['Cocina de leña Supernova 38 kW', 2826.00, false],
            ['Termochimenea Edilkamin Widro 85', 5505.50, false],
            ['Insert de pellets IP-160K', 2487.00, false],
            ['Insert de pellets IP-170K', 2884.00, false],
            ['Edilkamin Lille 8 UP', 4199.48, false],
            ['Edilkamin estanca Zone80', 1899.00, false],
            ['Edilkamin Lena Plus canalizable', 3858.00, false],
            ['Lacunza Atlantic 603', 1197.00, true],
            ['Lacunza Atlantic 613', 1499.00, false],
            ['Lacunza Atlantic 611-R', 1549.00, false],
            ['Hidrochimenea Edilkamin Maxi', 1999.00, false],
            ['Cocina de leña Viena 12 kW', 1571.79, false],
            ['Cocina de fundición Clásica 11 kW', 1299.99, true],
            ['Estufa de fundición con horno Antares', 1398.00, false],
            ['Estufa sin electricidad Cero REM', 1099.00, false],
            ['Insert hidro Hidro 20', 3675.10, false],
            ['Hidroestufa de leña Odesa', 999.00, false],
            ['Estufa de leña Aston', 999.00, false],
            ['Edilkamin Chip2 Plus', 1399.49, false],
            ['Edilkamin Idrochip2', 1799.24, false],
            ['Estufa Mercedes 10 kW pasillo', 999.53, false],
            ['Estufa Vega 10 kW', 895.00, true],
            ['Edilkamin Milla H 15 kW UP', 3599.00, false],
            ['Edilkamin Monday 230 H 22,8 kW', 3399.00, false],
        ];

        foreach ($estufasProducts as $idx => [$name, $price, $featured]) {
            $product = Product::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'universe' => Universe::Lena,
                    'category_id' => $categories['estufas']->id,
                    'badge_id' => $featured ? $badgeTop->id : null,
                    'name' => $name,
                    'short_description' => 'Estufa de alto rendimiento con garantía oficial en España.',
                    'description' => "Modelo {$name}. Incluye asesoramiento técnico previo para salida de humos y dimensionamiento térmico.",
                    'base_price' => $price,
                    'weight_kg' => 115,
                    'stock' => 10,
                    'is_featured' => $featured,
                    'is_active' => true,
                    'position' => $idx + 1,
                ]
            );

            $this->attachPrimaryImage($product, $this->resolveProductImage('estufas', $name, $idx));
        }

        // 4. Briquetas (10 products)
        $briquetasProducts = [
            ['Briquetas RUF BigBag 600 kg', 199.00, 0.33, 0.068, true, [['BigBag 600 kg', 199.00, 600]]],
            ['Briquetas Palet grande 432 kg', 179.00, 0.41, 0.082, false, [['Palet 432 kg', 179.00, 432]]],
            ['Briquetas Palet pequeño 216 kg', 139.00, 0.64, 0.118, false, [['Palet 216 kg', 139.00, 216]]],
            ['Briquetas Mini palet 108 kg', 89.00, 0.82, 0.145, false, [['Mini palet 108 kg', 89.00, 108]]],
            ['Pack de prueba Briquetas 2 × 13,5 kg', 24.00, 0.89, 0.160, false, [['27 kg', 24.00, 27]]],
            ['Lote ahorro 5 palets Briquetas', 795.00, 0.36, 0.072, false, [['5 palets', 795.00, 2160]]],
            ['Lote ahorro 3 palets Briquetas', 507.00, 0.39, 0.077, false, [['3 palets', 507.00, 1296]]],
            ['Briquetas BigBag 620 kg', 229.00, 0.37, 0.074, false, [['BigBag 620 kg', 229.00, 620]]],
            ['Briquetas BigBag 670 kg', 229.00, 0.34, 0.069, false, [['BigBag 670 kg', 229.00, 670]]],
            ['Briquetas Haya Nestro 960 kg', 349.99, 0.36, 0.072, true, [['960 kg', 349.99, 960]]],
        ];

        $this->seedGroup($categories['briquetas'], $briquetasProducts, $badgeTop, $badgeDry);

        // 5. Troncos (7 products)
        $troncosProducts = [
            ['Troncos de Roble (camión 50 m³)', 770.00, 0.12, 0.032, false, [['Camión base', 770.00, 6000]]],
            ['Troncos de Haya / madera dura mezclada', 599.00, 0.10, 0.030, false, [['Camión base', 599.00, 6000]]],
            ['Troncos de Abedul (camión 50 m³)', 585.00, 0.10, 0.031, false, [['Camión base', 585.00, 5800]]],
            ['Troncos de Fresno (camión 50 m³)', 520.00, 0.09, 0.029, false, [['Camión base', 520.00, 5600]]],
            ['Troncos de madera blanda (camión 50 m³)', 515.00, 0.09, 0.030, false, [['Camión base', 515.00, 5400]]],
            ['Troncos de Abeto (camión 50 m³)', 480.00, 0.09, 0.031, false, [['Camión base', 480.00, 5200]]],
            ['Troncos de Pino (camión 50 m³)', 450.00, 0.09, 0.031, false, [['Camión base', 450.00, 5000]]],
        ];

        $this->seedGroup($categories['troncos'], $troncosProducts, $badgeTop, $badgeDry);

        // 6. Accesorios (10 products)
        $accesoriosProducts = [
            ['Leños decorativos de cerámica Modelo A', 76.00, false],
            ['Leños decorativos de cerámica Modelo B', 76.00, false],
            ['Leños decorativos de cerámica Modelo C', 76.00, false],
            ['Leñero de cerámica imitación abedul', 76.00, false],
            ['Astillas de encendido naturales', 7.50, false],
            ['Virutas de madera a granel', 45.00, false],
            ['Antorcha sueca en tronco de madera', 9.00, false],
            ['Pastillas de encendido ecológicas', 4.00, false],
            ['Caja de leña lista para usar', 12.00, false],
            ['Taco de corte en madera maciza', 45.00, false],
        ];

        foreach ($accesoriosProducts as $idx => [$name, $price, $featured]) {
            $product = Product::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'universe' => Universe::Lena,
                    'category_id' => $categories['accesorios']->id,
                    'name' => $name,
                    'short_description' => 'Accesorio práctico para chimenea, estufa u horno de leña.',
                    'base_price' => $price,
                    'weight_kg' => 8,
                    'stock' => 30,
                    'is_featured' => $featured,
                    'is_active' => true,
                    'position' => $idx + 1,
                ]
            );

            $this->attachPrimaryImage($product, $this->resolveProductImage('accesorios', $name, $idx));
        }
    }

    private function seedGroup(Category $category, array $items, Badge $badgeTop, Badge $badgeDry): void
    {
        foreach ($items as $idx => [$name, $price, $priceKg, $costKwh, $featured, $options]) {
            $product = Product::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'universe' => Universe::Lena,
                    'category_id' => $category->id,
                    'badge_id' => $featured ? $badgeTop->id : $badgeDry->id,
                    'name' => $name,
                    'short_description' => 'Madera certificada PEFC · Entrega con cita previa en toda España.',
                    'description' => "{$name}. Madera certificada PEFC de gestión forestal sostenible. Secado controlado para ofrecer un encendido rápido, brasa duradera y máximo aprovechamiento energético.",
                    'base_price' => $price,
                    'price_per_kg' => $priceKg,
                    'cost_per_kwh' => $costKwh,
                    'weight_kg' => $options[0][2] ?? 500,
                    'stock' => 25,
                    'is_featured' => $featured,
                    'is_active' => true,
                    'position' => $idx + 1,
                ]
            );

            $this->attachPrimaryImage($product, $this->resolveProductImage($category->slug, $name, $idx));

            foreach ($options as $optIdx => [$optLabel, $optPrice, $optWeight]) {
                ProductOption::query()->updateOrCreate(
                    ['product_id' => $product->id, 'label' => $optLabel],
                    [
                        'weight_kg' => $optWeight,
                        'price' => $optPrice,
                        'stock' => 25,
                        'position' => $optIdx + 1,
                    ]
                );
            }
        }
    }

    private function resolveProductImage(string $categorySlug, string $name, int $idx): string
    {
        $lower = Str::lower($name);

        if ($categorySlug === 'estufas') {
            if (str_contains($lower, 'cocina')) {
                $pool = ['images/products/estufa-lacunza-cocina.png', 'images/products/estufa-lacunza-ecodesign.jpg'];

                return $pool[$idx % count($pool)];
            }

            if (str_contains($lower, 'insert') || str_contains($lower, 'chimenea') || str_contains($lower, 'termochimenea')) {
                $pool = ['images/products/estufa-lacunza-hogares.jpg', 'images/products/estufa-lacunza-doblecara.jpg'];

                return $pool[$idx % count($pool)];
            }

            $pool = [
                'images/products/estufa-lacunza-ecodesign.jpg',
                'images/products/estufa-moderna.jpg',
                'images/products/estufa-lacunza-diseno.jpg',
                'images/products/estufa-lacunza-como-casa.jpg',
                'images/products/estufa-lacunza-fuego.jpg',
                'images/products/estufa-lacunza-tecnologia.jpg',
                'images/products/estufa-lacunza-eficiencia.jpg',
                'images/products/estufa-lacunza-salidatrasera.png',
            ];

            return $pool[$idx % count($pool)];
        }

        if ($categorySlug === 'pellets') {
            if (str_contains($lower, 'woodstock')) {
                return $idx % 2 === 0 ? 'images/products/pellets-woodstock-premium.jpg' : 'images/products/pellets-woodstock-pros.png';
            }

            if (str_contains($lower, 'piveteau')) {
                return 'images/products/pellets-piveteau-pack.jpg';
            }

            $pool = [
                'images/products/pellets-pack.jpg',
                'images/products/pellets-woodstock-premium.jpg',
                'images/products/pellets-woodstock-pros.png',
                'images/products/pellets-piveteau-pack.jpg',
            ];

            return $pool[$idx % count($pool)];
        }

        if ($categorySlug === 'briquetas') {
            if (str_contains($lower, 'prueba') || str_contains($lower, 'bigbag')) {
                $pool = ['images/products/briquetas-woodstock-5.png', 'images/products/briquetas-woodstock-brutes.png', 'images/products/briquetas-pack.jpg'];

                return $pool[$idx % count($pool)];
            }

            $pool = [
                'images/products/briquetas-woodstock-gamme.jpg',
                'images/products/briquetas-pack.jpg',
                'images/products/briquetas-woodstock-8.png',
                'images/products/briquetas-woodstock-5.png',
                'images/products/briquetas-woodstock-brutes.png',
            ];

            return $pool[$idx % count($pool)];
        }

        if ($categorySlug === 'troncos') {
            $pool = [
                'images/products/troncos-pack.jpg',
                'images/products/troncos-lacunza-bosque.jpg',
                'images/products/lena-woodstock-hero.jpg',
                'images/products/lena-lacunza-sostenibilidad.jpg',
            ];

            return $pool[$idx % count($pool)];
        }

        if ($categorySlug === 'accesorios') {
            $pool = [
                'images/products/accesorios-fuego.jpg',
                'images/products/accesorios-lacunza.jpg',
                'images/products/briquetas-woodstock-brutes.png',
            ];

            return $pool[$idx % count($pool)];
        }

        $pool = [
            'images/products/lena-pallet.jpg',
            'images/products/lena-woodstock-hero.jpg',
            'images/products/lena-lacunza-sostenibilidad.jpg',
            'images/products/troncos-pack.jpg',
            'images/products/troncos-lacunza-bosque.jpg',
        ];

        return $pool[$idx % count($pool)];
    }

    private function attachPrimaryImage(Product $product, string $path): void
    {
        ProductImage::query()->updateOrCreate(
            ['product_id' => $product->id, 'is_primary' => true],
            ['path' => $path, 'alt' => $product->name, 'position' => 1]
        );
    }
}
