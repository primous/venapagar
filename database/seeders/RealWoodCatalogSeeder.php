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
        $badgeDry = Badge::query()->firstOrCreate(
            ['slug' => 'seca-en-camara'],
            ['name' => 'Seca <20%', 'variant' => 'default']
        );

        $categories = [
            'lena' => Category::query()->updateOrCreate(['slug' => 'lena'], [
                'universe' => Universe::Lena, 'name' => 'Leña', 'icon' => 'flame', 'image' => 'images/products/real-lena-encina-palet-2m3.jpg', 'position' => 1, 'is_active' => true,
                'description' => 'Leña seca de encina, haya, almendro y olivo con envío gratuito en toda España.',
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
            [
                'slug' => 'lena-de-haya-a-granel',
                'category' => 'lena',
                'badge_id' => $badgeDry->id,
                'name' => 'Leña de haya a granel',
                'short_description' => 'Leña 100 % de haya seca al aire durante 6 meses y cortada a 35–40 cm, madera certificada PEFC por tonelada con envío gratuito.',
                'description' => "Nuestra leña de haya a granel es la solución ideal para abastecer chimeneas, estufas y sistemas de calefacción con una combustión limpia y uniforme.\n\nSecado natural al aire durante 6 meses para reducir su nivel de humedad y garantizar un encendido ágil con alto poder calorífico (madera certificada PEFC).\n\nPiezas troceadas con corteza en longitud de 35–40 cm, formato cómodo a granel por tonelada (1.000 kg) listo para descargar en tu domicilio con cita previa gratuita.",
                // Garcia Varona TTC price: 217.80 € (-25% => 163.35 €)
                'base_price' => 163.35,
                'compare_at_price' => 217.80,
                'price_per_kg' => 0.1634,
                'cost_per_kwh' => 0.0390,
                'weight_kg' => 1000,
                'stock' => 25,
                'is_featured' => true,
                'position' => 2,
                'options' => [
                    [
                        'label' => '1 tonelada (1.000 kg · corte 35–40 cm)',
                        'weight_kg' => 1000,
                        'volume_m3' => 1.80,
                        'length_cm' => 38,
                        'price' => 163.35,
                        'compare_at_price' => 217.80,
                        'stock' => 25,
                    ],
                ],
                'images' => [
                    ['images/products/real-lena-haya-granel.jpg', 'Leña de haya troceada secada al aire', true],
                    ['images/products/real-lena-haya-bulk-pile.jpg', 'Leña seca de haya apilada lista para entrega', false],
                    ['images/products/real-lena-haya-malla.jpg', 'Leña de haya limpia preparada', false],
                    ['images/products/real-lena-haya-aserradero.jpg', 'Troncos de haya seleccionados en aserradero', false],
                    ['images/products/real-lena-haya-troncos-monte.jpg', 'Madera de haya de montes sostenibles', false],
                    ['images/products/real-lena-haya-stove.jpg', 'Combustión limpia de leña de haya en estufa', false],
                ],
                'reviews' => [
                    ['Andrés Lozano', 'Pamplona', 5, 'Haya bien curada y corte uniforme de 35-40 cm', 'Entra perfecta en nuestra estufa sin necesidad de recortar nada. Enciende rapidísimo y deja muy poca ceniza.', '2026-12-02'],
                    ['Patricia Herrera', 'Logroño', 5, 'Excelente rendimiento por tonelada', 'Con una tonelada bien seca hemos notado muchísimo ahorro frente a sacos pequeños. Entrega puntual en la franja elegida.', '2026-11-21'],
                    ['Fernando Ortega', 'Burgos', 5, 'Madera limpia y sin humedad', 'Se nota el secado de 6 meses al aire desde la primera carga: llama clara y cristal limpio.', '2026-11-12'],
                    ['Sonia Castillo', 'Vitoria', 4, 'Muy recomendable para estufa cerrada', 'Buena densidad y entrega gratuita sin sorpresas.', '2026-11-04'],
                ],
            ],
            [
                'slug' => 'lena-de-almendro',
                'category' => 'lena',
                'badge_id' => $badgeTop->id,
                'name' => 'Leña de Almendro',
                'short_description' => 'Leña dura nacional de almendro seco (Montes de Toledo y La Mancha), madera certificada PEFC en cajas de 20/40 kg o palets de 250/500 kg.',
                'description' => "Leña de almendro de origen nacional (Montes de Toledo y La Mancha) procedente de talas sostenibles y podas controladas (madera certificada PEFC).\n\nTroncos de unos 30–40 cm con secado controlado listos para usar: combinación de diámetros pequeños para facilitar el encendido y troncos medios y grandes para lograr brasas duraderas y combustión lenta.\n\nMuy apreciada tanto en chimeneas, estufas y cassettes como en cocina, barbacoas, paelleras y hornos de leña por su aroma característico y capacidad de mantener el calor.",
                // AfuegoMaderas prices (-25%): 20kg 40->30, 40kg 56->42, 250kg 180->135, 500kg 320->240
                'base_price' => 30.00,
                'compare_at_price' => 40.00,
                'price_per_kg' => 0.4800,
                'cost_per_kwh' => 0.1050,
                'weight_kg' => 20,
                'stock' => 40,
                'is_featured' => true,
                'position' => 3,
                'options' => [
                    [
                        'label' => 'Caja 20 kg (corte 30–40 cm)',
                        'weight_kg' => 20,
                        'volume_m3' => null,
                        'length_cm' => 35,
                        'price' => 30.00,
                        'compare_at_price' => 40.00,
                        'stock' => 40,
                    ],
                    [
                        'label' => 'Caja 40 kg (corte 30–40 cm)',
                        'weight_kg' => 40,
                        'volume_m3' => null,
                        'length_cm' => 35,
                        'price' => 42.00,
                        'compare_at_price' => 56.00,
                        'stock' => 35,
                    ],
                    [
                        'label' => 'Caja paletizada 250 kg',
                        'weight_kg' => 250,
                        'volume_m3' => 0.50,
                        'length_cm' => 35,
                        'price' => 135.00,
                        'compare_at_price' => 180.00,
                        'stock' => 25,
                    ],
                    [
                        'label' => 'Caja paletizada 500 kg',
                        'weight_kg' => 500,
                        'volume_m3' => 1.00,
                        'length_cm' => 35,
                        'price' => 240.00,
                        'compare_at_price' => 320.00,
                        'stock' => 20,
                    ],
                ],
                'images' => [
                    ['images/products/real-lena-almendro-main.jpg', 'Leña seca de almendro en troncos seleccionados', true],
                    ['images/products/real-lena-almendro-box.jpg', 'Caja reciclable de leña de almendro lista para entrega', false],
                    ['images/products/real-lena-almendro-closeup.jpg', 'Detalle cercano de madera dura de almendro seca', false],
                    ['images/products/real-lena-almendro-chimenea.jpg', 'Leña de almendro para chimeneas del hogar', false],
                    ['images/products/real-lena-almendro-barbacoa.jpg', 'Brasas duraderas de almendro para barbacoa', false],
                    ['images/products/real-lena-almendro-horno.jpg', 'Leña de almendro para hornos de leña y cocina', false],
                ],
                'reviews' => [
                    ['Carmen Vázquez', 'Toledo', 5, 'La caja de 40 kg llega súper limpia y lista para quemar', 'Ideal para tener junto a la chimenea sin manchar nada. El almendro prende fácil y deja muy buenas brasas.', '2026-12-03'],
                    ['Sergio Gil', 'Valencia', 5, 'Perfecta para paellas y horno de leña', 'Aroma buenísimo al cocinar y llama constante. Con el descuento de la caja paletizada compensa muchísimo.', '2026-11-26'],
                    ['Nuria Blanco', 'Madrid', 5, 'Seca de verdad y tamaños variados', 'Vienen troncos finos para encender rápido y más gruesos para mantener el calor toda la tarde.', '2026-11-17'],
                    ['Raúl Paredes', 'Cuenca', 4, 'Entrega rápida y embalaje cuidado', 'Muy práctica la caja de cartón reciclado en pisos.', '2026-11-05'],
                ],
            ],
            [
                'slug' => 'palet-lena-de-olivo-2-metros-cubicos',
                'category' => 'lena',
                'badge_id' => $badgeDry->id,
                'name' => 'Palet leña de Olivo 2 metros cúbicos',
                'short_description' => 'Palet de leña de olivo (2 m³, 120×100×165 cm) secada al menos 9 meses (<20 % humedad), madera certificada PEFC ideal para estufas, chimeneas y cocina.',
                'description' => "Leña dura de olivo secada durante al menos 9 meses para garantizar una humedad inferior al 20 %, con un alto poder calorífico y menor producción de ceniza que otras maderas.\n\nGracias a su menor contenido de gas interior, la madera de olivo genera muchas menos chispas que la encina y ofrece una llama viva ideal tanto para estufas y chimeneas como para cocinar arroces y platos al aire libre.\n\nMadera certificada PEFC troceada y servida en palet jaula de 2 metros cúbicos (medidas aprox.: ancho 120 cm · fondo 100 cm · alto 165 cm) con entrega gratuita con transpaleta y cita previa.",
                // TiendaLena price: 355.00 € (-25% => 266.25 €)
                'base_price' => 266.25,
                'compare_at_price' => 355.00,
                'price_per_kg' => 0.2420,
                'cost_per_kwh' => 0.0540,
                'weight_kg' => 1100,
                'stock' => 20,
                'is_featured' => true,
                'position' => 4,
                'options' => [
                    [
                        'label' => 'Palet 2 m³ (~1.100 kg · 120×100×165 cm)',
                        'weight_kg' => 1100,
                        'volume_m3' => 2.00,
                        'length_cm' => 35,
                        'price' => 266.25,
                        'compare_at_price' => 355.00,
                        'stock' => 20,
                    ],
                ],
                'images' => [
                    ['images/products/real-lena-olivo-2m-main.jpg', 'Palet de leña de olivo de 2 metros cúbicos', true],
                    ['images/products/real-lena-olivo-2m-lado.jpg', 'Vista lateral del palet jaula de olivo 2 m³', false],
                    ['images/products/real-lena-olivo-1m.jpg', 'Troncos troceados de olivo en palet', false],
                    ['images/products/real-lena-olivo-troncos.jpg', 'Detalle de madera de olivo curada <20 % humedad', false],
                    ['images/products/real-lena-olivo-pallet-home.jpg', 'Palet jaula de leña de olivo entregado a domicilio', false],
                    ['images/products/real-lena-olivo-embers.jpg', 'Brasas vivas de leña de olivo sin apenas chispas', false],
                ],
                'reviews' => [
                    ['Diego Romero', 'Granada', 5, 'Poca ceniza, cero chispas y muchísima fuerza calorífica', 'Secada 9 meses de verdad. El transportista metió el palet con transpaleta justo dentro del garaje sin coste.', '2026-12-02'],
                    ['Laura Prieto', 'Jaén', 5, 'Palet de 2 m³ muy compacto y bien colocado', 'Trae troncos manejables perfectos para nuestra estufa de salón y apenas genera humo.', '2026-11-23'],
                    ['Tomás Rubio', 'Albacete', 5, 'Llama excelente para chimenea y arroces', 'Da un calor constante durante horas y al fuego abierto apenas chispea.', '2026-11-14'],
                    ['Ana Belén Cruz', 'Sevilla', 4, 'Muy buena compra con entrega gratuita', 'Medidas exactas del palet jaula y entrega rápida tras confirmar el envío.', '2026-11-06'],
                ],
            ],
            [
                'slug' => 'big-bags-lena-de-roble',
                'category' => 'lena',
                'badge_id' => $badgeDry->id,
                'name' => 'Big Bags Leña de Roble Seca 500 kg',
                'short_description' => 'Leña de roble seca certificada PEFC (18 % humedad) en Big Bag 80×80×90 cm de 500 kg. Longitudes a elegir: 30, 35 o 40 cm. Hecha a mano y de alta densidad.',
                'description' => "Leña de roble (género Quercus) seleccionada y trabajada a mano, reconocida por su gran densidad, encendido uniforme y brasas estables de larga duración para estufas, chimeneas y hogares cerrados.\n\nProducto con secado natural controlado hasta un 18 % de humedad, listo para quemar desde el primer día con alto rendimiento térmico y mínima emisión de humo.\n\nSe entrega en formato Big Bag de 80 × 80 × 90 cm con 500 kg al envasar, procedente de aprovechamientos forestales sostenibles con certificación PEFC. Disponible en tres longitudes de corte (30 cm, 35 cm y 40 cm) para adaptarse a todo tipo de cámaras de combustión.",
                'base_price' => 101.25,
                'compare_at_price' => 135.00,
                'price_per_kg' => 0.20,
                'cost_per_kwh' => 0.05,
                'weight_kg' => 500.00,
                'stock' => 60,
                'is_featured' => true,
                'position' => 5,
                'options' => [
                    [
                        'label' => 'Big Bag 500 kg · Corte 30 cm',
                        'weight_kg' => 500.00,
                        'volume_m3' => 0.58,
                        'length_cm' => 30,
                        'price' => 101.25,
                        'compare_at_price' => 135.00,
                        'stock' => 25,
                    ],
                    [
                        'label' => 'Big Bag 500 kg · Corte 35 cm',
                        'weight_kg' => 500.00,
                        'volume_m3' => 0.58,
                        'length_cm' => 35,
                        'price' => 101.25,
                        'compare_at_price' => 135.00,
                        'stock' => 20,
                    ],
                    [
                        'label' => 'Big Bag 500 kg · Corte 40 cm',
                        'weight_kg' => 500.00,
                        'volume_m3' => 0.58,
                        'length_cm' => 40,
                        'price' => 101.25,
                        'compare_at_price' => 135.00,
                        'stock' => 15,
                    ],
                ],
                'images' => [
                    ['images/products/real-lena-roble-01.jpg', 'Big Bag Leña de Roble seca de 500 kg en formato paletizado', true],
                    ['images/products/real-lena-roble-02.jpg', 'Vista lateral de leña de roble hendida lista para estufa y chimenea', false],
                    ['images/products/real-lena-roble-03.jpg', 'Detalle frontal de troncos de roble seco con 18 % de humedad', false],
                    ['images/products/real-lena-roble-04.jpg', 'Lote de leña de roble preparada en almacén con corte uniforme', false],
                    ['images/products/real-lena-roble-05.jpg', 'Almacenamiento cubierto de roble seco para combustión limpia', false],
                    ['images/products/real-lena-roble-06.jpg', 'Paletización reforzada para descarga gratuita a domicilio', false],
                    ['images/products/real-lena-roble-07.jpg', 'Presentación compacta Big Bag 80x80x90 cm de leña de roble', false],
                ],
                'reviews' => [
                    ['Jordi Puig', 'Barcelona', 5, 'Roble muy seco y corte de 30 cm exacto', 'Llegó con el 18 % de humedad prometido. Prende rápido y deja una brasa limpia que aguanta toda la noche.', '2026-12-04'],
                    ['Cristina Navarro', 'Girona', 5, 'Formato muy cómodo de 500 kg y entrega puntual', 'Elegimos corte de 35 cm para nuestra estufa insertable y entra perfecto sin tener que partir troncos.', '2026-11-27'],
                    ['Alberto Méndez', 'Zaragoza', 5, 'Excelente relación calidad-precio con el 25 % de descuento', 'Madera densa de roble auténtico, muy bien curada y descarga gratuita justo en el patio.', '2026-11-19'],
                    ['Mónica Serrano', 'Lleida', 4, 'Corte de 40 cm ideal para chimenea grande', 'Muy buena densidad calorífica y casi nada de humo al encender. Repetiremos pedido.', '2026-11-11'],
                ],
            ],
            [
                'slug' => 'mezcla-madera-dura-25-cm-palet-3-3-estereos',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Mezcla de madera dura 25 cm · Palet de 3,3 estéreos',
                'short_description' => 'Roble, carpe, haya y fresno en troncos de 25 cm, humedad <20 % y cenizas <1,5 %. Palet de 3,3 estéreos, calidad H1 G1, listo para quemar.',
                'description' => "Mezcla de las mejores maderas duras —roble, carpe, haya y fresno— en troncos partidos y en gran parte descortezados, de origen 100 % francés y calidad Grupo H1 G1, para sacar el máximo rendimiento de tu estufa o chimenea.\n\nLongitud de 25 cm (±5 %), poder calorífico de al menos 3,9 kWh/kg, humedad inferior al 20 % y cenizas por debajo del 1,5 %: uso inmediato, encendido rápido y calor desde el primer momento.\n\nSe sirve en palet de 3,3 estéreos. Corte ideal para estufas compactas e insertables pequeñas. Envío gratuito a domicilio en la península con camión y transpaleta.",
                // Precio origen 185.25 € (-25% => 138.94 €)
                'base_price' => 138.94,
                'compare_at_price' => 185.25,
                'price_per_kg' => null,
                'cost_per_kwh' => null,
                'weight_kg' => null,
                'stock' => 20,
                'is_featured' => false,
                'position' => 6,
                'options' => [
                    ['label' => 'Palet 3,3 estéreos · corte 25 cm', 'weight_kg' => null, 'volume_m3' => null, 'length_cm' => 25, 'price' => 138.94, 'compare_at_price' => 185.25, 'stock' => 20],
                ],
                'images' => [
                    ['images/products/real-mezcla-madera-dura-25-cm-palet-3-3-estereos-01.jpg', 'Mezcla de madera dura 25 cm · Palet de 3,3 estéreos', true],
                    ['images/products/real-mezcla-madera-dura-25-cm-palet-3-3-estereos-02.jpg', 'Ficha técnica de Mezcla de madera dura 25 cm · Palet de 3,3 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-25-cm-palet-3-3-estereos-03.jpg', 'Detalle real de la madera: Mezcla de madera dura 25 cm · Palet de 3,3 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-25-cm-palet-3-3-estereos-04.jpg', 'Medidas y formato de Mezcla de madera dura 25 cm · Palet de 3,3 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-25-cm-palet-3-3-estereos-05.jpg', 'Ventajas de Mezcla de madera dura 25 cm · Palet de 3,3 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-25-cm-palet-3-3-estereos-06.jpg', 'Mezcla de madera dura 25 cm · Palet de 3,3 estéreos para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'mezcla-madera-dura-33-cm-palet-2-9-estereos',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Mezcla de madera dura 33 cm · Palet de 2,9 estéreos',
                'short_description' => 'Roble, carpe, haya y fresno en troncos de 33 cm, humedad <20 % y cenizas <1,5 %. Palet de 2,9 estéreos, calidad H1 G1, listo para quemar.',
                'description' => "Mezcla de las mejores maderas duras —roble, carpe, haya y fresno— en troncos partidos y en gran parte descortezados, de origen 100 % francés y calidad Grupo H1 G1, para sacar el máximo rendimiento de tu estufa o chimenea.\n\nLongitud de 33 cm (±5 %), poder calorífico de al menos 3,9 kWh/kg, humedad inferior al 20 % y cenizas por debajo del 1,5 %: uso inmediato, encendido rápido y calor desde el primer momento.\n\nSe sirve en palet de 2,9 estéreos. El corte más versátil para la mayoría de estufas e insertables. Envío gratuito a domicilio en la península con camión y transpaleta.",
                // Precio origen 180.00 € (-25% => 135.00 €)
                'base_price' => 135.00,
                'compare_at_price' => 180.00,
                'price_per_kg' => null,
                'cost_per_kwh' => null,
                'weight_kg' => null,
                'stock' => 20,
                'is_featured' => false,
                'position' => 7,
                'options' => [
                    ['label' => 'Palet 2,9 estéreos · corte 33 cm', 'weight_kg' => null, 'volume_m3' => null, 'length_cm' => 33, 'price' => 135.00, 'compare_at_price' => 180.00, 'stock' => 20],
                ],
                'images' => [
                    ['images/products/real-mezcla-madera-dura-33-cm-palet-2-9-estereos-01.jpg', 'Mezcla de madera dura 33 cm · Palet de 2,9 estéreos', true],
                    ['images/products/real-mezcla-madera-dura-33-cm-palet-2-9-estereos-02.jpg', 'Ficha técnica de Mezcla de madera dura 33 cm · Palet de 2,9 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-33-cm-palet-2-9-estereos-03.jpg', 'Detalle real de la madera: Mezcla de madera dura 33 cm · Palet de 2,9 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-33-cm-palet-2-9-estereos-04.jpg', 'Medidas y formato de Mezcla de madera dura 33 cm · Palet de 2,9 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-33-cm-palet-2-9-estereos-05.jpg', 'Ventajas de Mezcla de madera dura 33 cm · Palet de 2,9 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-33-cm-palet-2-9-estereos-06.jpg', 'Mezcla de madera dura 33 cm · Palet de 2,9 estéreos para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'mezcla-madera-dura-40-cm-palet-2-7-estereos',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Mezcla de madera dura 40 cm · Palet de 2,7 estéreos',
                'short_description' => 'Roble, carpe, haya y fresno en troncos de 40 cm, humedad <20 % y cenizas <1,5 %. Palet de 2,7 estéreos, calidad H1 G1, listo para quemar.',
                'description' => "Mezcla de las mejores maderas duras —roble, carpe, haya y fresno— en troncos partidos y en gran parte descortezados, de origen 100 % francés y calidad Grupo H1 G1, para sacar el máximo rendimiento de tu estufa o chimenea.\n\nLongitud de 40 cm (±5 %), poder calorífico de al menos 3,9 kWh/kg, humedad inferior al 20 % y cenizas por debajo del 1,5 %: uso inmediato, encendido rápido y calor desde el primer momento.\n\nSe sirve en palet de 2,7 estéreos. Pensado para estufas grandes, cassettes y chimeneas. Envío gratuito a domicilio en la península con camión y transpaleta.",
                // Precio origen 175.00 € (-25% => 131.25 €)
                'base_price' => 131.25,
                'compare_at_price' => 175.00,
                'price_per_kg' => null,
                'cost_per_kwh' => null,
                'weight_kg' => null,
                'stock' => 20,
                'is_featured' => false,
                'position' => 8,
                'options' => [
                    ['label' => 'Palet 2,7 estéreos · corte 40 cm', 'weight_kg' => null, 'volume_m3' => null, 'length_cm' => 40, 'price' => 131.25, 'compare_at_price' => 175.00, 'stock' => 20],
                ],
                'images' => [
                    ['images/products/real-mezcla-madera-dura-40-cm-palet-2-7-estereos-01.jpg', 'Mezcla de madera dura 40 cm · Palet de 2,7 estéreos', true],
                    ['images/products/real-mezcla-madera-dura-40-cm-palet-2-7-estereos-02.jpg', 'Ficha técnica de Mezcla de madera dura 40 cm · Palet de 2,7 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-40-cm-palet-2-7-estereos-03.jpg', 'Detalle real de la madera: Mezcla de madera dura 40 cm · Palet de 2,7 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-40-cm-palet-2-7-estereos-04.jpg', 'Medidas y formato de Mezcla de madera dura 40 cm · Palet de 2,7 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-40-cm-palet-2-7-estereos-05.jpg', 'Ventajas de Mezcla de madera dura 40 cm · Palet de 2,7 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-40-cm-palet-2-7-estereos-06.jpg', 'Mezcla de madera dura 40 cm · Palet de 2,7 estéreos para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'mezcla-madera-dura-50-cm-palet-2-5-estereos',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Mezcla de madera dura 50 cm · Palet de 2,5 estéreos',
                'short_description' => 'Roble, carpe, haya y fresno en troncos de 50 cm, humedad <20 % y cenizas <1,5 %. Palet de 2,5 estéreos, calidad H1 G1, listo para quemar.',
                'description' => "Mezcla de las mejores maderas duras —roble, carpe, haya y fresno— en troncos partidos y en gran parte descortezados, de origen 100 % francés y calidad Grupo H1 G1, para sacar el máximo rendimiento de tu estufa o chimenea.\n\nLongitud de 50 cm (±5 %), poder calorífico de al menos 3,9 kWh/kg, humedad inferior al 20 % y cenizas por debajo del 1,5 %: uso inmediato, encendido rápido y calor desde el primer momento.\n\nSe sirve en palet de 2,5 estéreos. Perfecto para chimeneas abiertas y hogares de gran tamaño. Envío gratuito a domicilio en la península con camión y transpaleta.",
                // Precio origen 150.00 € (-25% => 112.50 €)
                'base_price' => 112.50,
                'compare_at_price' => 150.00,
                'price_per_kg' => null,
                'cost_per_kwh' => null,
                'weight_kg' => null,
                'stock' => 20,
                'is_featured' => false,
                'position' => 9,
                'options' => [
                    ['label' => 'Palet 2,5 estéreos · corte 50 cm', 'weight_kg' => null, 'volume_m3' => null, 'length_cm' => 50, 'price' => 112.50, 'compare_at_price' => 150.00, 'stock' => 20],
                ],
                'images' => [
                    ['images/products/real-mezcla-madera-dura-50-cm-palet-2-5-estereos-01.jpg', 'Mezcla de madera dura 50 cm · Palet de 2,5 estéreos', true],
                    ['images/products/real-mezcla-madera-dura-50-cm-palet-2-5-estereos-02.jpg', 'Ficha técnica de Mezcla de madera dura 50 cm · Palet de 2,5 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-50-cm-palet-2-5-estereos-03.jpg', 'Detalle real de la madera: Mezcla de madera dura 50 cm · Palet de 2,5 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-50-cm-palet-2-5-estereos-04.jpg', 'Medidas y formato de Mezcla de madera dura 50 cm · Palet de 2,5 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-50-cm-palet-2-5-estereos-05.jpg', 'Ventajas de Mezcla de madera dura 50 cm · Palet de 2,5 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-50-cm-palet-2-5-estereos-06.jpg', 'Mezcla de madera dura 50 cm · Palet de 2,5 estéreos para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'mezcla-madera-dura-1-m-palet-2-estereos',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Mezcla de madera dura 1 m · Palet de 2 estéreos',
                'short_description' => 'Roble, carpe, haya y fresno en troncos de 1 m, humedad <20 % y cenizas <1,5 %. Palet de 2 estéreos, calidad H1 G1, listo para quemar.',
                'description' => "Mezcla de las mejores maderas duras —roble, carpe, haya y fresno— en troncos partidos y en gran parte descortezados, de origen 100 % francés y calidad Grupo H1 G1, para sacar el máximo rendimiento de tu estufa o chimenea.\n\nLongitud de 1 m (±5 %), poder calorífico de al menos 3,9 kWh/kg, humedad inferior al 20 % y cenizas por debajo del 1,5 %: uso inmediato, encendido rápido y calor desde el primer momento.\n\nSe sirve en palet de 2 estéreos. Troncos de 1 m para cortar a tu medida y ahorrar al máximo. Envío gratuito a domicilio en la península con camión y transpaleta.\n\nLeña procedente exclusivamente de bosques franceses con certificación PEFC (gestión forestal sostenible), secada de forma natural al aire con baja huella de carbono.",
                // Precio origen 109.00 € (-25% => 81.75 €)
                'base_price' => 81.75,
                'compare_at_price' => 109.00,
                'price_per_kg' => null,
                'cost_per_kwh' => null,
                'weight_kg' => null,
                'stock' => 20,
                'is_featured' => false,
                'position' => 10,
                'options' => [
                    ['label' => 'Palet 2 estéreos · corte 1 m', 'weight_kg' => null, 'volume_m3' => null, 'length_cm' => 100, 'price' => 81.75, 'compare_at_price' => 109.00, 'stock' => 20],
                ],
                'images' => [
                    ['images/products/real-mezcla-madera-dura-1-m-palet-2-estereos-01.jpg', 'Mezcla de madera dura 1 m · Palet de 2 estéreos', true],
                    ['images/products/real-mezcla-madera-dura-1-m-palet-2-estereos-02.jpg', 'Ficha técnica de Mezcla de madera dura 1 m · Palet de 2 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-1-m-palet-2-estereos-03.jpg', 'Detalle real de la madera: Mezcla de madera dura 1 m · Palet de 2 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-1-m-palet-2-estereos-04.jpg', 'Medidas y formato de Mezcla de madera dura 1 m · Palet de 2 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-1-m-palet-2-estereos-05.jpg', 'Ventajas de Mezcla de madera dura 1 m · Palet de 2 estéreos', false],
                    ['images/products/real-mezcla-madera-dura-1-m-palet-2-estereos-06.jpg', 'Mezcla de madera dura 1 m · Palet de 2 estéreos para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-haya-palet-caja-carton-300-600-litros',
                'category' => 'lena',
                'badge_id' => $badgeDry->id,
                'name' => 'Leña de haya en palet con caja de cartón (300 L / 600 L)',
                'short_description' => 'Leña 100 % de haya seca (<20 % humedad) en palet con caja de cartón de 300 o 600 litros. Llama limpia, encendido fácil y envío gratis a la península.',
                'description' => "Leña 100 % de haya, seca, limpia y lista para usar: encendido rápido incluso con poca base de brasa, llama clara y uniforme y muy buen rendimiento térmico para calefacción, hornos de leña y pizzas.\n\nTroncos troceados y astillados sin raíces, con un tamaño máximo aproximado de 20 × 40 cm, secados de forma natural al menos 6 meses al sol mediterráneo hasta una humedad inferior al 20 %. Procede de podas controladas y aprovechamiento forestal responsable.\n\nSe entrega en caja de cartón sobre palet de 60 × 80 cm: 300 litros (unos 80 cm de alto, aprox. 150 kg) o 600 litros (unos 140 cm de alto, aprox. 300 kg). Envío gratuito a la península con camión con plataforma elevadora y transpaleta, a pie de calle.",
                // Precio origen 164.90 € (-25% => 123.68 €)
                'base_price' => 123.68,
                'compare_at_price' => 164.90,
                'price_per_kg' => 0.8245,
                'cost_per_kwh' => 0.2061,
                'weight_kg' => 150.00,
                'stock' => 30,
                'is_featured' => false,
                'position' => 11,
                'options' => [
                    ['label' => 'Palet caja 300 L (aprox. 150 kg)', 'weight_kg' => 150.00, 'volume_m3' => 0.30, 'length_cm' => 40, 'price' => 123.68, 'compare_at_price' => 164.90, 'stock' => 15],
                    ['label' => 'Palet caja 600 L (aprox. 300 kg)', 'weight_kg' => 300.00, 'volume_m3' => 0.60, 'length_cm' => 40, 'price' => 164.93, 'compare_at_price' => 219.91, 'stock' => 15],
                ],
                'images' => [
                    ['images/products/real-lena-de-haya-palet-caja-carton-300-600-litros-01.jpg', 'Leña de haya en palet con caja de cartón', true],
                    ['images/products/real-lena-de-haya-palet-caja-carton-300-600-litros-02.jpg', 'Ficha técnica de Leña de haya en palet con caja de cartón', false],
                    ['images/products/real-lena-de-haya-palet-caja-carton-300-600-litros-03.jpg', 'Detalle real de la madera: Leña de haya en palet con caja de cartón', false],
                    ['images/products/real-lena-de-haya-palet-caja-carton-300-600-litros-04.jpg', 'Medidas y formato de Leña de haya en palet con caja de cartón', false],
                    ['images/products/real-lena-de-haya-palet-caja-carton-300-600-litros-05.jpg', 'Ventajas de Leña de haya en palet con caja de cartón', false],
                    ['images/products/real-lena-de-haya-palet-caja-carton-300-600-litros-06.jpg', 'Leña de haya en palet con caja de cartón para estufa y chimenea en casa', false],
                    ['images/products/real-lena-de-haya-palet-caja-carton-300-600-litros-07.jpg', 'Vista del formato de Leña de haya en palet con caja de cartón', false],
                    ['images/products/real-lena-de-haya-palet-caja-carton-300-600-litros-08.jpg', 'Embalaje de Leña de haya en palet con caja de cartón listo para la entrega', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-abedul-secada-en-horno',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Leña de abedul secada en horno',
                'short_description' => 'Leña de abedul europeo secada en horno (<20 % humedad), de encendido muy rápido gracias a su corteza rica en betulina. Por toneladas, desde 1 t hasta un camión completo.',
                'description' => "El abedul (Betula pendula y Betula pubescens) es una de las leñas más apreciadas de Europa: se enciende rápido, arde con una llama brillante y estable y desprende un aroma suave y agradable.\n\nSu corteza contiene aceites naturales como la betulina, que actúan como encendedor natural incluso con algo de humedad ambiente. Secada en horno hasta una humedad inferior al 20 % (a menudo por debajo del 15 %), arde con poco humo y mínima acumulación de creosota.\n\nTroncos de tamaño uniforme procedentes de bosques europeos gestionados de forma responsable, listos para quemar al recibirlos en estufas, chimeneas abiertas o braseros. Para mayor duración, combínala con haya o roble. Disponible por toneladas: 1, 3, 5 o 10 t, o camión completo de 22 t.",
                // Precio origen 160.00 € (-25% => 120.00 €)
                'base_price' => 120.00,
                'compare_at_price' => 160.00,
                'price_per_kg' => 0.1200,
                'cost_per_kwh' => 0.0300,
                'weight_kg' => 1000.00,
                'stock' => 20,
                'is_featured' => false,
                'position' => 12,
                'options' => [
                    ['label' => '1 tonelada (1.000 kg)', 'weight_kg' => 1000.00, 'volume_m3' => null, 'length_cm' => null, 'price' => 120.00, 'compare_at_price' => 160.00, 'stock' => 20],
                    ['label' => '3 toneladas (3.000 kg)', 'weight_kg' => 3000.00, 'volume_m3' => null, 'length_cm' => null, 'price' => 315.00, 'compare_at_price' => 420.00, 'stock' => 10],
                    ['label' => '5 toneladas (5.000 kg)', 'weight_kg' => 5000.00, 'volume_m3' => null, 'length_cm' => null, 'price' => 540.00, 'compare_at_price' => 720.00, 'stock' => 8],
                    ['label' => '10 toneladas (10.000 kg)', 'weight_kg' => 10000.00, 'volume_m3' => null, 'length_cm' => null, 'price' => 1125.00, 'compare_at_price' => 1500.00, 'stock' => 5],
                    ['label' => 'Camión completo 22 t (22.000 kg)', 'weight_kg' => 22000.00, 'volume_m3' => null, 'length_cm' => null, 'price' => 2250.00, 'compare_at_price' => 3000.00, 'stock' => 3],
                ],
                'images' => [
                    ['images/products/real-lena-de-abedul-secada-en-horno-01.jpg', 'Leña de abedul secada en horno', true],
                    ['images/products/real-lena-de-abedul-secada-en-horno-02.jpg', 'Ficha técnica de Leña de abedul secada en horno', false],
                    ['images/products/real-lena-de-abedul-secada-en-horno-03.jpg', 'Detalle real de la madera: Leña de abedul secada en horno', false],
                    ['images/products/real-lena-de-abedul-secada-en-horno-04.jpg', 'Medidas y formato de Leña de abedul secada en horno', false],
                    ['images/products/real-lena-de-abedul-secada-en-horno-05.jpg', 'Ventajas de Leña de abedul secada en horno', false],
                    ['images/products/real-lena-de-abedul-secada-en-horno-06.jpg', 'Leña de abedul secada en horno para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-haya-seleccionada-secada-en-horno',
                'category' => 'lena',
                'badge_id' => $badgeDry->id,
                'name' => 'Leña de haya seleccionada secada en horno (humedad <18 %)',
                'short_description' => 'Haya de primera selección secada en horno con humedad inferior al 18 %: encendido fácil, llama viva y brasas duraderas, sin exceso de cenizas ni creosota.',
                'description' => "La leña de haya seleccionada secada en horno es el combustible idóneo para disfrutar de la belleza, el aroma y el poder calorífico de un fuego de leña tradicional. Procede de bosques gestionados de forma sostenible.\n\nGracias a su humedad controlada, inferior al 18 %, arde sin humaredas, alcanza rápido su temperatura óptima y forma una cama de brasas compacta que mantiene el calor durante horas. Madera dura de gran inercia térmica, sin acumulación excesiva de hollín ni creosota en el tiro.\n\nTroncos de corte limpio y homogéneo, fáciles de manipular y recargar. Consérvala en un lugar techado y ventilado, elevada del suelo. Entrega a pie de calle con camión con plataforma elevadora y transpaleta en 3–5 días laborables en la península.",
                // Precio origen 110.00 € (-25% => 82.50 €)
                'base_price' => 82.50,
                'compare_at_price' => 110.00,
                'price_per_kg' => null,
                'cost_per_kwh' => null,
                'weight_kg' => null,
                'stock' => 25,
                'is_featured' => false,
                'position' => 13,
                'options' => [
                    ['label' => 'Palet de haya secada en horno', 'weight_kg' => null, 'volume_m3' => null, 'length_cm' => null, 'price' => 82.50, 'compare_at_price' => 110.00, 'stock' => 25],
                ],
                'images' => [
                    ['images/products/real-lena-de-haya-seleccionada-secada-en-horno-01.jpg', 'Leña de haya seleccionada secada en horno', true],
                    ['images/products/real-lena-de-haya-seleccionada-secada-en-horno-02.jpg', 'Ficha técnica de Leña de haya seleccionada secada en horno', false],
                    ['images/products/real-lena-de-haya-seleccionada-secada-en-horno-03.jpg', 'Detalle real de la madera: Leña de haya seleccionada secada en horno', false],
                    ['images/products/real-lena-de-haya-seleccionada-secada-en-horno-04.jpg', 'Medidas y formato de Leña de haya seleccionada secada en horno', false],
                    ['images/products/real-lena-de-haya-seleccionada-secada-en-horno-05.jpg', 'Ventajas de Leña de haya seleccionada secada en horno', false],
                    ['images/products/real-lena-de-haya-seleccionada-secada-en-horno-06.jpg', 'Leña de haya seleccionada secada en horno para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-mixta-bosque-autoctono-33-cm',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Leña mixta de bosque autóctono 33 cm (roble, carpe, haya y fresno)',
                'short_description' => 'Mezcla de roble, carpe, haya y fresno en troncos de 33 cm, secada con rigor para un encendido fácil y brasas duraderas en estufas y chimeneas.',
                'description' => "Leña mixta de bosque autóctono de primera selección: roble y carpe para una combustión larga, haya y fresno para un encendido ágil. Procede de bosques gestionados de forma sostenible.\n\nSu secado riguroso con humedad controlada permite que arda sin humaredas, alcance rápido su temperatura óptima y deje una cama de brasas compacta y duradera. Madera dura de gran inercia térmica, sin exceso de cenizas ni creosota.\n\nTroncos de 33 cm, el tamaño estándar para la mayoría de estufas, chimeneas e insertables. Entrega a pie de calle con camión con plataforma elevadora y transpaleta en 3–5 días laborables en la península.",
                // Precio origen 65.00 € (-25% => 48.75 €)
                'base_price' => 48.75,
                'compare_at_price' => 65.00,
                'price_per_kg' => null,
                'cost_per_kwh' => null,
                'weight_kg' => null,
                'stock' => 30,
                'is_featured' => false,
                'position' => 14,
                'options' => [
                    ['label' => 'Lote leña mixta · troncos de 33 cm', 'weight_kg' => null, 'volume_m3' => null, 'length_cm' => 33, 'price' => 48.75, 'compare_at_price' => 65.00, 'stock' => 30],
                ],
                'images' => [
                    ['images/products/real-lena-mixta-bosque-autoctono-33-cm-01.jpg', 'Leña mixta de bosque autóctono 33 cm', true],
                    ['images/products/real-lena-mixta-bosque-autoctono-33-cm-02.jpg', 'Ficha técnica de Leña mixta de bosque autóctono 33 cm', false],
                    ['images/products/real-lena-mixta-bosque-autoctono-33-cm-03.jpg', 'Detalle real de la madera: Leña mixta de bosque autóctono 33 cm', false],
                    ['images/products/real-lena-mixta-bosque-autoctono-33-cm-04.jpg', 'Medidas y formato de Leña mixta de bosque autóctono 33 cm', false],
                    ['images/products/real-lena-mixta-bosque-autoctono-33-cm-05.jpg', 'Ventajas de Leña mixta de bosque autóctono 33 cm', false],
                    ['images/products/real-lena-mixta-bosque-autoctono-33-cm-06.jpg', 'Leña mixta de bosque autóctono 33 cm para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-abeto-seca-33-cm-encendido-rapido',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Leña de abeto seca 33 cm · encendido rápido',
                'short_description' => 'Leña de abeto y coníferas de 33 cm, secado natural de 12 meses (humedad <18 %). 2 m³ apilados (aprox. 500 kg), perfecta para encender el fuego en segundos.',
                'description' => "La leña de abeto y coníferas es perfecta para encender el fuego gracias a sus resinas naturales: llama viva y alegre, crepitar agradable y un aroma resinoso que llena la estancia.\n\nTroncos de 33 cm con secado natural de al menos 12 meses y humedad inferior al 18 %. Ideal como leña de encendido antes de añadir haya o roble, para chimeneas, uso ocasional y fines de semana, barbacoas y parrillas, o como complemento de pellets y briquetas.\n\nSe sirve en 2 metros cúbicos apilados (aprox. 500 kg). Importante: las coníferas pueden producir más chispas que las maderas duras, por lo que se recomienda su uso en chimeneas cerradas o con protección.",
                // Precio origen 149.00 € (-25% => 111.75 €)
                'base_price' => 111.75,
                'compare_at_price' => 149.00,
                'price_per_kg' => 0.2235,
                'cost_per_kwh' => 0.0532,
                'weight_kg' => 500.00,
                'stock' => 25,
                'is_featured' => false,
                'position' => 15,
                'options' => [
                    ['label' => '2 m³ apilados (aprox. 500 kg) · corte 33 cm', 'weight_kg' => 500.00, 'volume_m3' => 2.00, 'length_cm' => 33, 'price' => 111.75, 'compare_at_price' => 149.00, 'stock' => 25],
                ],
                'images' => [
                    ['images/products/real-lena-de-abeto-seca-33-cm-encendido-rapido-01.jpg', 'Leña de abeto seca 33 cm · encendido rápido', true],
                    ['images/products/real-lena-de-abeto-seca-33-cm-encendido-rapido-02.jpg', 'Ficha técnica de Leña de abeto seca 33 cm · encendido rápido', false],
                    ['images/products/real-lena-de-abeto-seca-33-cm-encendido-rapido-03.jpg', 'Detalle real de la madera: Leña de abeto seca 33 cm · encendido rápido', false],
                    ['images/products/real-lena-de-abeto-seca-33-cm-encendido-rapido-04.jpg', 'Medidas y formato de Leña de abeto seca 33 cm · encendido rápido', false],
                    ['images/products/real-lena-de-abeto-seca-33-cm-encendido-rapido-05.jpg', 'Ventajas de Leña de abeto seca 33 cm · encendido rápido', false],
                    ['images/products/real-lena-de-abeto-seca-33-cm-encendido-rapido-06.jpg', 'Leña de abeto seca 33 cm · encendido rápido para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-haya-30-cm-palet-1-7-estereos',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Leña de haya 30 cm · Palet 1,7 estéreos',
                'short_description' => 'Haya 100 % en troncos de 30 cm secados en horno (humedad <25 %). 1 m³ apilado en palet (aprox. 1,7 estéreos y 600 kg): buen lecho de brasas y una llama preciosa.',
                'description' => "Leña 100 % de haya, una madera dura muy apreciada por su llama bonita y regular y por el buen lecho de brasas que deja, ideal para mantener el calor durante horas.\n\nTroncos de 30 cm, el corte perfecto para estufas, insertables y chimeneas, secados en horno hasta una humedad inferior al 25 %.\n\nSe sirve en 1 m³ apilado sobre palet perdido (aprox. 1,7 estéreos y unos 600 kg). Envío a domicilio en la península con camión y transpaleta.",
                // Precio origen 241.58 € (-25% => 181.19 €)
                'base_price' => 181.19,
                'compare_at_price' => 241.58,
                'price_per_kg' => 0.3020,
                'cost_per_kwh' => 0.0839,
                'weight_kg' => 600.00,
                'stock' => 20,
                'is_featured' => false,
                'position' => 16,
                'options' => [
                    ['label' => 'Palet 1 m³ apilado (aprox. 1,7 estéreos) · corte 30 cm', 'weight_kg' => 600.00, 'volume_m3' => 1.00, 'length_cm' => 30, 'price' => 181.19, 'compare_at_price' => 241.58, 'stock' => 20],
                ],
                'images' => [
                    ['images/products/real-lena-de-haya-30-cm-palet-1-7-estereos-01.jpg', 'Leña de haya 30 cm · Palet 1,7 estéreos', true],
                    ['images/products/real-lena-de-haya-30-cm-palet-1-7-estereos-02.jpg', 'Ficha técnica de Leña de haya 30 cm · Palet 1,7 estéreos', false],
                    ['images/products/real-lena-de-haya-30-cm-palet-1-7-estereos-03.jpg', 'Detalle real de la madera: Leña de haya 30 cm · Palet 1,7 estéreos', false],
                    ['images/products/real-lena-de-haya-30-cm-palet-1-7-estereos-04.jpg', 'Medidas y formato de Leña de haya 30 cm · Palet 1,7 estéreos', false],
                    ['images/products/real-lena-de-haya-30-cm-palet-1-7-estereos-05.jpg', 'Ventajas de Leña de haya 30 cm · Palet 1,7 estéreos', false],
                    ['images/products/real-lena-de-haya-30-cm-palet-1-7-estereos-06.jpg', 'Leña de haya 30 cm · Palet 1,7 estéreos para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-haya-malla-ventilada-1-65-m3',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Leña de haya en malla ventilada (1,65 m³)',
                'short_description' => 'Haya troceada de 35–40 cm con corteza, secada al aire durante 6 meses. Palet de 1,65 m³ (aprox. 560 kg) en malla ventilada.',
                'description' => "Leña de haya troceada con corteza, en piezas de 35 a 40 cm, secada al aire durante 6 meses para ofrecer un alto poder calorífico.\n\nSe presenta en palet de 120 × 100 × 150 cm envuelto en malla ventilada: la leña respira, se mantiene seca y no coge humedad durante el almacenamiento.\n\nCada palet contiene 1,65 m³ de leña, aproximadamente 560 kg. Perfecta para chimeneas, estufas y calefacción de leña.",
                // Precio origen 128.74 € (-25% => 96.56 €)
                'base_price' => 96.56,
                'compare_at_price' => 128.74,
                'price_per_kg' => 0.1724,
                'cost_per_kwh' => null,
                'weight_kg' => 560.00,
                'stock' => 20,
                'is_featured' => false,
                'position' => 17,
                'options' => [
                    ['label' => 'Palet malla 1,65 m³ (aprox. 560 kg) · corte 35–40 cm', 'weight_kg' => 560.00, 'volume_m3' => 1.65, 'length_cm' => 40, 'price' => 96.56, 'compare_at_price' => 128.74, 'stock' => 20],
                ],
                'images' => [
                    ['images/products/real-lena-de-haya-malla-ventilada-1-65-m3-01.jpg', 'Leña de haya en malla ventilada', true],
                    ['images/products/real-lena-de-haya-malla-ventilada-1-65-m3-02.jpg', 'Ficha técnica de Leña de haya en malla ventilada', false],
                    ['images/products/real-lena-de-haya-malla-ventilada-1-65-m3-03.jpg', 'Detalle real de la madera: Leña de haya en malla ventilada', false],
                    ['images/products/real-lena-de-haya-malla-ventilada-1-65-m3-04.jpg', 'Medidas y formato de Leña de haya en malla ventilada', false],
                    ['images/products/real-lena-de-haya-malla-ventilada-1-65-m3-05.jpg', 'Ventajas de Leña de haya en malla ventilada', false],
                    ['images/products/real-lena-de-haya-malla-ventilada-1-65-m3-06.jpg', 'Leña de haya en malla ventilada para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-roble-estandar-saca-90x90x90',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Leña de roble estándar en saca 90 × 90 × 90',
                'short_description' => 'Recortes de tabla de roble 100 % sin corteza en saca de 90 × 90 × 90 cm (aprox. 450 kg). Leña verde de forma regular, fácil de apilar: 4.600 kcal/kg al 15 % de humedad.',
                'description' => "Leña de roble 100 % procedente de recortes de tabla del aserradero, sin corteza y de forma regular: se apila y se almacena con orden y aprovecha al máximo la madera de bosques gestionados de forma responsable.\n\nEl roble es una de las maderas con más poder calorífico: unas 4.600 kcal/kg una vez seco al 15 % de humedad, con un calor intenso y duradero.\n\nSe sirve en saca de 90 × 90 × 90 cm, aproximadamente 450 kg.\n\nImportante: es leña verde, recién cortada y sin secar. Almacénala en un lugar ventilado y protegido de la lluvia durante varios meses antes de quemarla; así aprovecharás todo su poder calorífico.",
                // Precio origen 68.12 € (-25% => 51.09 €)
                'base_price' => 51.09,
                'compare_at_price' => 68.12,
                'price_per_kg' => 0.1135,
                'cost_per_kwh' => null,
                'weight_kg' => 450.00,
                'stock' => 30,
                'is_featured' => false,
                'position' => 18,
                'options' => [
                    ['label' => 'Saca 90 × 90 × 90 cm (aprox. 450 kg)', 'weight_kg' => 450.00, 'volume_m3' => 0.73, 'length_cm' => null, 'price' => 51.09, 'compare_at_price' => 68.12, 'stock' => 30],
                ],
                'images' => [
                    ['images/products/real-lena-de-roble-estandar-saca-90x90x90-01.jpg', 'Leña de roble estándar en saca 90 × 90 × 90', true],
                    ['images/products/real-lena-de-roble-estandar-saca-90x90x90-02.jpg', 'Ficha técnica de Leña de roble estándar en saca 90 × 90 × 90', false],
                    ['images/products/real-lena-de-roble-estandar-saca-90x90x90-03.jpg', 'Detalle real de la madera: Leña de roble estándar en saca 90 × 90 × 90', false],
                    ['images/products/real-lena-de-roble-estandar-saca-90x90x90-04.jpg', 'Medidas y formato de Leña de roble estándar en saca 90 × 90 × 90', false],
                    ['images/products/real-lena-de-roble-estandar-saca-90x90x90-05.jpg', 'Ventajas de Leña de roble estándar en saca 90 × 90 × 90', false],
                    ['images/products/real-lena-de-roble-estandar-saca-90x90x90-06.jpg', 'Leña de roble estándar en saca 90 × 90 × 90 para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-roble-y-haya-secada-en-horno',
                'category' => 'lena',
                'badge_id' => $badgeDry->id,
                'name' => 'Leña de roble y haya secada en horno',
                'short_description' => 'Roble y haya de primera selección secados en horno con humedad inferior al 18 %: encendido fácil, llama viva y brasas duraderas, sin exceso de ceniza ni creosota.',
                'description' => "La pareja perfecta para tu estufa o chimenea: la haya prende con facilidad y da una llama viva, y el roble aporta brasas compactas que mantienen el calor durante horas.\n\nSecada en horno con humedad controlada inferior al 18 %: arde sin humaredas, alcanza rápido su temperatura óptima y no deja exceso de ceniza ni de creosota en el tiro.\n\nConsérvala en un lugar techado y ventilado, elevada del suelo. Entrega a pie de calle con camión con plataforma elevadora y transpaleta en la península.",
                // Precio origen 70.00 € (-25% => 52.50 €)
                'base_price' => 52.50,
                'compare_at_price' => 70.00,
                'price_per_kg' => null,
                'cost_per_kwh' => null,
                'weight_kg' => null,
                'stock' => 25,
                'is_featured' => false,
                'position' => 19,
                'options' => [
                    ['label' => 'Palet de roble y haya secados en horno', 'weight_kg' => null, 'volume_m3' => null, 'length_cm' => null, 'price' => 52.50, 'compare_at_price' => 70.00, 'stock' => 25],
                ],
                'images' => [
                    ['images/products/real-lena-de-roble-y-haya-secada-en-horno-01.jpg', 'Leña de roble y haya secada en horno', true],
                    ['images/products/real-lena-de-roble-y-haya-secada-en-horno-02.jpg', 'Ficha técnica de Leña de roble y haya secada en horno', false],
                    ['images/products/real-lena-de-roble-y-haya-secada-en-horno-03.jpg', 'Detalle real de la madera: Leña de roble y haya secada en horno', false],
                    ['images/products/real-lena-de-roble-y-haya-secada-en-horno-04.jpg', 'Medidas y formato de Leña de roble y haya secada en horno', false],
                    ['images/products/real-lena-de-roble-y-haya-secada-en-horno-05.jpg', 'Ventajas de Leña de roble y haya secada en horno', false],
                    ['images/products/real-lena-de-roble-y-haya-secada-en-horno-06.jpg', 'Leña de roble y haya secada en horno para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'paquete-lena-encina-y-roble-36-cm',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Paquete de leña de encina y roble 36 cm',
                'short_description' => 'Paquetes de 14 litros de leña de encina (carrasca) y roble, astillada y seca, en troncos de 36 cm. Por unidad o en palet de 60, 120 o 150 paquetes.',
                'description' => "La leña de siempre en un paquete cómodo: encina (carrasca) y roble, dos de las maderas más duras y caloríficas, astilladas y secas para que prendan mejor y dejen muchas brasas consistentes.\n\nCada paquete contiene 14 litros de leña en troncos de 36 cm, que entran en cualquier estufa, chimenea, barbacoa o paellero. Fácil de transportar y de guardar en casa.\n\nCómpralo por unidad o ahorra por palet: 60, 120 o 150 paquetes.",
                // Precio origen 5.80 € (-25% => 4.35 €)
                'base_price' => 4.35,
                'compare_at_price' => 5.80,
                'price_per_kg' => null,
                'cost_per_kwh' => null,
                'weight_kg' => null,
                'stock' => 200,
                'is_featured' => false,
                'position' => 20,
                'options' => [
                    ['label' => '1 paquete de 14 L', 'weight_kg' => null, 'volume_m3' => null, 'length_cm' => 36, 'price' => 4.35, 'compare_at_price' => 5.80, 'stock' => 200],
                    ['label' => 'Palet de 60 paquetes', 'weight_kg' => null, 'volume_m3' => 0.84, 'length_cm' => 36, 'price' => 261.00, 'compare_at_price' => 348.00, 'stock' => 10],
                    ['label' => 'Palet de 120 paquetes', 'weight_kg' => null, 'volume_m3' => 1.68, 'length_cm' => 36, 'price' => 495.90, 'compare_at_price' => 661.20, 'stock' => 10],
                    ['label' => 'Palet de 150 paquetes', 'weight_kg' => null, 'volume_m3' => 2.10, 'length_cm' => 36, 'price' => 562.50, 'compare_at_price' => 750.00, 'stock' => 10],
                ],
                'images' => [
                    ['images/products/real-paquete-lena-encina-y-roble-36-cm-01.jpg', 'Paquete de leña de encina y roble 36 cm', true],
                    ['images/products/real-paquete-lena-encina-y-roble-36-cm-02.jpg', 'Ficha técnica de Paquete de leña de encina y roble 36 cm', false],
                    ['images/products/real-paquete-lena-encina-y-roble-36-cm-03.jpg', 'Detalle real de la madera: Paquete de leña de encina y roble 36 cm', false],
                    ['images/products/real-paquete-lena-encina-y-roble-36-cm-04.jpg', 'Medidas y formato de Paquete de leña de encina y roble 36 cm', false],
                    ['images/products/real-paquete-lena-encina-y-roble-36-cm-05.jpg', 'Ventajas de Paquete de leña de encina y roble 36 cm', false],
                    ['images/products/real-paquete-lena-encina-y-roble-36-cm-06.jpg', 'Paquete de leña de encina y roble 36 cm para estufa y chimenea en casa', false],
                    ['images/products/real-paquete-lena-encina-y-roble-36-cm-07.jpg', 'Vista del formato de Paquete de leña de encina y roble 36 cm', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-roble-taco-troceado-saca-90x90x90',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Leña de roble taco troceado en saca 90 × 90 × 90',
                'short_description' => 'Roble 100 % en taco troceado de 30–40 cm, en saca de 90 × 90 × 90 cm (aprox. 450 kg). Leña verde de calor intenso: 4.600 kcal/kg al 15 % de humedad.',
                'description' => "Leña de roble 100 % en taco troceado de 30 a 40 cm, un corte cómodo para la mayoría de estufas y chimeneas.\n\nEl roble ofrece un calor prolongado y unas brasas duraderas: unas 4.600 kcal/kg una vez seco al 15 % de humedad. Madera de montes gestionados de forma sostenible.\n\nSe sirve en saca resistente de 90 × 90 × 90 cm, aproximadamente 450 kg, fácil de transportar y almacenar.\n\nImportante: es leña verde, recién cortada y sin secar. Almacénala en un lugar ventilado y protegido de la lluvia durante varios meses antes de quemarla; así aprovecharás todo su poder calorífico.",
                // Precio origen 78.41 € (-25% => 58.81 €)
                'base_price' => 58.81,
                'compare_at_price' => 78.41,
                'price_per_kg' => 0.1307,
                'cost_per_kwh' => null,
                'weight_kg' => 450.00,
                'stock' => 30,
                'is_featured' => false,
                'position' => 21,
                'options' => [
                    ['label' => 'Saca 90 × 90 × 90 cm (aprox. 450 kg) · taco 30–40 cm', 'weight_kg' => 450.00, 'volume_m3' => 0.73, 'length_cm' => 40, 'price' => 58.81, 'compare_at_price' => 78.41, 'stock' => 30],
                ],
                'images' => [
                    ['images/products/real-lena-de-roble-taco-troceado-saca-90x90x90-01.jpg', 'Leña de roble taco troceado en saca 90 × 90 × 90', true],
                    ['images/products/real-lena-de-roble-taco-troceado-saca-90x90x90-02.jpg', 'Ficha técnica de Leña de roble taco troceado en saca 90 × 90 × 90', false],
                    ['images/products/real-lena-de-roble-taco-troceado-saca-90x90x90-03.jpg', 'Detalle real de la madera: Leña de roble taco troceado en saca 90 × 90 × 90', false],
                    ['images/products/real-lena-de-roble-taco-troceado-saca-90x90x90-04.jpg', 'Medidas y formato de Leña de roble taco troceado en saca 90 × 90 × 90', false],
                    ['images/products/real-lena-de-roble-taco-troceado-saca-90x90x90-05.jpg', 'Ventajas de Leña de roble taco troceado en saca 90 × 90 × 90', false],
                    ['images/products/real-lena-de-roble-taco-troceado-saca-90x90x90-06.jpg', 'Leña de roble taco troceado en saca 90 × 90 × 90 para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'troncos-de-haya-o-carpe-50-cm-1-5-estereos',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Troncos de haya o carpe 50 cm · 1,5 estéreos',
                'short_description' => 'Troncos de haya o carpe de 50 cm con secado mínimo de 18 meses, de bosques del Franco Condado, Vosgos y Jura. 1,5 estéreos (aprox. 400 kg).',
                'description' => "Haya o carpe en troncos de 50 cm, maderas duras de llama clara y regular y aroma agradable, ideales para chimeneas abiertas y hogares grandes.\n\nProceden de bosques del Franco Condado, los Vosgos y el Jura y tienen un secado mínimo de 18 meses: arden con poco humo y cuidan tu instalación gracias a su baja humedad.\n\nSe sirven en 1,5 estéreos, aproximadamente 400 kg. Brasas duraderas que facilitan la recarga.",
                // Precio origen 125.00 € (-25% => 93.75 €)
                'base_price' => 93.75,
                'compare_at_price' => 125.00,
                'price_per_kg' => 0.2344,
                'cost_per_kwh' => null,
                'weight_kg' => 400.00,
                'stock' => 20,
                'is_featured' => false,
                'position' => 22,
                'options' => [
                    ['label' => '1,5 estéreos (aprox. 400 kg) · corte 50 cm', 'weight_kg' => 400.00, 'volume_m3' => null, 'length_cm' => 50, 'price' => 93.75, 'compare_at_price' => 125.00, 'stock' => 20],
                ],
                'images' => [
                    ['images/products/real-troncos-de-haya-o-carpe-50-cm-1-5-estereos-01.jpg', 'Troncos de haya o carpe 50 cm · 1,5 estéreos', true],
                    ['images/products/real-troncos-de-haya-o-carpe-50-cm-1-5-estereos-02.jpg', 'Ficha técnica de Troncos de haya o carpe 50 cm · 1,5 estéreos', false],
                    ['images/products/real-troncos-de-haya-o-carpe-50-cm-1-5-estereos-03.jpg', 'Detalle real de la madera: Troncos de haya o carpe 50 cm · 1,5 estéreos', false],
                    ['images/products/real-troncos-de-haya-o-carpe-50-cm-1-5-estereos-04.jpg', 'Medidas y formato de Troncos de haya o carpe 50 cm · 1,5 estéreos', false],
                    ['images/products/real-troncos-de-haya-o-carpe-50-cm-1-5-estereos-05.jpg', 'Ventajas de Troncos de haya o carpe 50 cm · 1,5 estéreos', false],
                    ['images/products/real-troncos-de-haya-o-carpe-50-cm-1-5-estereos-06.jpg', 'Troncos de haya o carpe 50 cm · 1,5 estéreos para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'big-bag-lena-de-haya-astillada-pequena-35-cm',
                'category' => 'lena',
                'badge_id' => $badgeDry->id,
                'name' => 'Big Bag leña de haya astillada pequeña 35 cm',
                'short_description' => 'Haya 100 % astillada en piezas pequeñas de 35 cm, humedad 18 %, hecha a mano. Big Bag de 80 × 80 × 90 cm con 500 kg al envasar: especial pizzerías, asadores y cocinas.',
                'description' => "Leña de haya astillada en piezas pequeñas, preparada a mano: prende rápido y da una llama viva, perfecta para hornos de pizza, asadores, parrillas, cocinas económicas, paellas y calçots.\n\nTroncos de 35 cm con una humedad del 18 %, listos para usar.\n\nSe sirve en Big Bag de 80 × 80 × 90 cm con 500 kg al envasar. El peso puede variar ligeramente con el tiempo por la pérdida natural de humedad.",
                // Precio origen 146.00 € (-25% => 109.50 €)
                'base_price' => 109.50,
                'compare_at_price' => 146.00,
                'price_per_kg' => 0.2190,
                'cost_per_kwh' => null,
                'weight_kg' => 500.00,
                'stock' => 20,
                'is_featured' => false,
                'position' => 23,
                'options' => [
                    ['label' => 'Big Bag 500 kg · corte 35 cm', 'weight_kg' => 500.00, 'volume_m3' => null, 'length_cm' => 35, 'price' => 109.50, 'compare_at_price' => 146.00, 'stock' => 20],
                ],
                'images' => [
                    ['images/products/real-big-bag-lena-de-haya-astillada-pequena-35-cm-01.jpg', 'Big Bag leña de haya astillada pequeña 35 cm', true],
                    ['images/products/real-big-bag-lena-de-haya-astillada-pequena-35-cm-02.jpg', 'Ficha técnica de Big Bag leña de haya astillada pequeña 35 cm', false],
                    ['images/products/real-big-bag-lena-de-haya-astillada-pequena-35-cm-03.jpg', 'Detalle real de la madera: Big Bag leña de haya astillada pequeña 35 cm', false],
                    ['images/products/real-big-bag-lena-de-haya-astillada-pequena-35-cm-04.jpg', 'Medidas y formato de Big Bag leña de haya astillada pequeña 35 cm', false],
                    ['images/products/real-big-bag-lena-de-haya-astillada-pequena-35-cm-05.jpg', 'Ventajas de Big Bag leña de haya astillada pequeña 35 cm', false],
                    ['images/products/real-big-bag-lena-de-haya-astillada-pequena-35-cm-06.jpg', 'Big Bag leña de haya astillada pequeña 35 cm para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'big-bag-lena-de-haya-500-kg',
                'category' => 'lena',
                'badge_id' => $badgeDry->id,
                'name' => 'Big Bag leña de haya 500 kg',
                'short_description' => 'Haya 100 % con 18 % de humedad en Big Bag de 80 × 80 × 90 cm (500 kg al envasar). Elige tu corte: 30, 35 o 40 cm.',
                'description' => "Leña 100 % de haya seleccionada y preparada a mano, con alto poder calorífico y baja humedad (18 %): calor constante y brasas que mantienen la temperatura durante horas.\n\nElige el corte que mejor se adapta a tu estufa, insertable o chimenea: 30, 35 o 40 cm.\n\nSe sirve en Big Bag de 80 × 80 × 90 cm con 500 kg al envasar. El peso puede variar ligeramente con el tiempo por la pérdida natural de humedad.",
                // Precio origen 135.00 € (-25% => 101.25 €)
                'base_price' => 101.25,
                'compare_at_price' => 135.00,
                'price_per_kg' => 0.2025,
                'cost_per_kwh' => null,
                'weight_kg' => 500.00,
                'stock' => 30,
                'is_featured' => false,
                'position' => 24,
                'options' => [
                    ['label' => 'Big Bag 500 kg · corte 30 cm', 'weight_kg' => 500.00, 'volume_m3' => null, 'length_cm' => 30, 'price' => 101.25, 'compare_at_price' => 135.00, 'stock' => 10],
                    ['label' => 'Big Bag 500 kg · corte 35 cm', 'weight_kg' => 500.00, 'volume_m3' => null, 'length_cm' => 35, 'price' => 101.25, 'compare_at_price' => 135.00, 'stock' => 10],
                    ['label' => 'Big Bag 500 kg · corte 40 cm', 'weight_kg' => 500.00, 'volume_m3' => null, 'length_cm' => 40, 'price' => 101.25, 'compare_at_price' => 135.00, 'stock' => 10],
                ],
                'images' => [
                    ['images/products/real-big-bag-lena-de-haya-500-kg-01.jpg', 'Big Bag leña de haya 500 kg', true],
                    ['images/products/real-big-bag-lena-de-haya-500-kg-02.jpg', 'Ficha técnica de Big Bag leña de haya 500 kg', false],
                    ['images/products/real-big-bag-lena-de-haya-500-kg-03.jpg', 'Detalle real de la madera: Big Bag leña de haya 500 kg', false],
                    ['images/products/real-big-bag-lena-de-haya-500-kg-04.jpg', 'Medidas y formato de Big Bag leña de haya 500 kg', false],
                    ['images/products/real-big-bag-lena-de-haya-500-kg-05.jpg', 'Ventajas de Big Bag leña de haya 500 kg', false],
                    ['images/products/real-big-bag-lena-de-haya-500-kg-06.jpg', 'Big Bag leña de haya 500 kg para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-haya-en-palet-1-2-m3',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Leña de haya en palet 1 m³ / 2 m³',
                'short_description' => 'Haya 100 % de Navarra secada al sol durante al menos 6 meses, troncos de máx. 40 × 20 cm. Palet precintado a granel de 1 m³ (aprox. 500 kg) o 2 m³ (aprox. 1.000 kg).',
                'description' => "Leña de haya de Navarra, una madera dura y pesada que da mucha llama y un gran poder calorífico, con pocas cenizas.\n\nTroncos troceados de un tamaño máximo de 40 × 20 cm, secados de forma natural al sol durante un mínimo de 6 meses.\n\nSe sirve a granel en palet precintado de base 100 × 120 cm: 1 m³ (altura aprox. 100 cm, unos 500 kg) o 2 m³ (altura aprox. 180 cm, unos 1.000 kg).",
                // Precio origen 274.00 € (-25% => 205.50 €)
                'base_price' => 205.50,
                'compare_at_price' => 274.00,
                'price_per_kg' => 0.4110,
                'cost_per_kwh' => null,
                'weight_kg' => 500.00,
                'stock' => 20,
                'is_featured' => false,
                'position' => 25,
                'options' => [
                    ['label' => 'Palet 1 m³ (aprox. 500 kg)', 'weight_kg' => 500.00, 'volume_m3' => 1.00, 'length_cm' => 40, 'price' => 205.50, 'compare_at_price' => 274.00, 'stock' => 10],
                    ['label' => 'Palet 2 m³ (aprox. 1.000 kg)', 'weight_kg' => 1000.00, 'volume_m3' => 2.00, 'length_cm' => 40, 'price' => 312.00, 'compare_at_price' => 416.00, 'stock' => 10],
                ],
                'images' => [
                    ['images/products/real-lena-de-haya-en-palet-1-2-m3-01.jpg', 'Leña de haya en palet 1 m³ / 2 m³', true],
                    ['images/products/real-lena-de-haya-en-palet-1-2-m3-02.jpg', 'Ficha técnica de Leña de haya en palet 1 m³ / 2 m³', false],
                    ['images/products/real-lena-de-haya-en-palet-1-2-m3-03.jpg', 'Detalle real de la madera: Leña de haya en palet 1 m³ / 2 m³', false],
                    ['images/products/real-lena-de-haya-en-palet-1-2-m3-04.jpg', 'Medidas y formato de Leña de haya en palet 1 m³ / 2 m³', false],
                    ['images/products/real-lena-de-haya-en-palet-1-2-m3-05.jpg', 'Ventajas de Leña de haya en palet 1 m³ / 2 m³', false],
                    ['images/products/real-lena-de-haya-en-palet-1-2-m3-06.jpg', 'Leña de haya en palet 1 m³ / 2 m³ para estufa y chimenea en casa', false],
                    ['images/products/real-lena-de-haya-en-palet-1-2-m3-07.jpg', 'Vista del formato de Leña de haya en palet 1 m³ / 2 m³', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-haya-30-cm-big-bag-1-9-estereos',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Leña de haya 30 cm · Big Bag 1,9 estéreos',
                'short_description' => 'Haya 100 % presecada en troncos de 30 cm, aprox. 1,9 estéreos a granel (unos 800 kg) en Big Bag sobre palet. Sácala de la bolsa y quémala, sin apilar.',
                'description' => "Leña 100 % de haya en troncos de 30 cm, el corte más cómodo para estufas e insertables.\n\nPresecada y servida a granel en Big Bag sobre palet: aproximadamente 1,9 estéreos y unos 800 kg. Comodidad total: no hace falta apilarla, sácala directamente de la bolsa y llévala a la estufa.\n\nEnvío a domicilio en la península con camión y transpaleta.",
                // Precio origen 269.82 € (-25% => 202.37 €)
                'base_price' => 202.37,
                'compare_at_price' => 269.82,
                'price_per_kg' => 0.2530,
                'cost_per_kwh' => null,
                'weight_kg' => 800.00,
                'stock' => 20,
                'is_featured' => false,
                'position' => 26,
                'options' => [
                    ['label' => 'Big Bag aprox. 1,9 estéreos (800 kg) · corte 30 cm', 'weight_kg' => 800.00, 'volume_m3' => null, 'length_cm' => 30, 'price' => 202.37, 'compare_at_price' => 269.82, 'stock' => 20],
                ],
                'images' => [
                    ['images/products/real-lena-de-haya-30-cm-big-bag-1-9-estereos-01.jpg', 'Leña de haya 30 cm · Big Bag 1,9 estéreos', true],
                    ['images/products/real-lena-de-haya-30-cm-big-bag-1-9-estereos-02.jpg', 'Ficha técnica de Leña de haya 30 cm · Big Bag 1,9 estéreos', false],
                    ['images/products/real-lena-de-haya-30-cm-big-bag-1-9-estereos-03.jpg', 'Detalle real de la madera: Leña de haya 30 cm · Big Bag 1,9 estéreos', false],
                    ['images/products/real-lena-de-haya-30-cm-big-bag-1-9-estereos-04.jpg', 'Medidas y formato de Leña de haya 30 cm · Big Bag 1,9 estéreos', false],
                    ['images/products/real-lena-de-haya-30-cm-big-bag-1-9-estereos-05.jpg', 'Ventajas de Leña de haya 30 cm · Big Bag 1,9 estéreos', false],
                    ['images/products/real-lena-de-haya-30-cm-big-bag-1-9-estereos-06.jpg', 'Leña de haya 30 cm · Big Bag 1,9 estéreos para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'lena-de-haya-saco-12-kg',
                'category' => 'lena',
                'badge_id' => null,
                'name' => 'Leña de haya en saco de 12 kg',
                'short_description' => 'Haya 100 % con secado natural mínimo de 6 meses, en sacos de 12 kg cómodos de llevar y guardar. Por unidad o en palet de 21, 40 o 70 sacos.',
                'description' => "Leña de haya en sacos de 12 kg, siempre a mano: cómodos de llevar en el coche, de subir a casa y de guardar en cualquier rincón.\n\nSecado natural durante un mínimo de 6 meses: llama viva y luminosa, pocas cenizas y gran poder calorífico. La favorita de las pizzerías y perfecta para estufas, chimeneas y hornos de leña.\n\nCómprala por unidad o ahorra por palet: 21, 40 o 70 sacos.",
                // Precio origen 10.07 € (-25% => 7.55 €)
                'base_price' => 7.55,
                'compare_at_price' => 10.07,
                'price_per_kg' => 0.6292,
                'cost_per_kwh' => null,
                'weight_kg' => 12.00,
                'stock' => 200,
                'is_featured' => false,
                'position' => 27,
                'options' => [
                    ['label' => '1 saco de 12 kg', 'weight_kg' => 12.00, 'volume_m3' => null, 'length_cm' => null, 'price' => 7.55, 'compare_at_price' => 10.07, 'stock' => 200],
                    ['label' => 'Palet de 21 sacos (252 kg)', 'weight_kg' => 252.00, 'volume_m3' => null, 'length_cm' => null, 'price' => 158.60, 'compare_at_price' => 211.47, 'stock' => 10],
                    ['label' => 'Palet de 40 sacos (480 kg)', 'weight_kg' => 480.00, 'volume_m3' => null, 'length_cm' => null, 'price' => 259.20, 'compare_at_price' => 345.60, 'stock' => 10],
                    ['label' => 'Palet de 70 sacos (840 kg)', 'weight_kg' => 840.00, 'volume_m3' => null, 'length_cm' => null, 'price' => 395.85, 'compare_at_price' => 527.80, 'stock' => 10],
                ],
                'images' => [
                    ['images/products/real-lena-de-haya-saco-12-kg-01.jpg', 'Leña de haya en saco de 12 kg', true],
                    ['images/products/real-lena-de-haya-saco-12-kg-02.jpg', 'Ficha técnica de Leña de haya en saco de 12 kg', false],
                    ['images/products/real-lena-de-haya-saco-12-kg-03.jpg', 'Detalle real de la madera: Leña de haya en saco de 12 kg', false],
                    ['images/products/real-lena-de-haya-saco-12-kg-04.jpg', 'Medidas y formato de Leña de haya en saco de 12 kg', false],
                    ['images/products/real-lena-de-haya-saco-12-kg-05.jpg', 'Ventajas de Leña de haya en saco de 12 kg', false],
                    ['images/products/real-lena-de-haya-saco-12-kg-06.jpg', 'Leña de haya en saco de 12 kg para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
            [
                'slug' => 'fajos-de-astillas-de-haya-6-kg',
                'category' => 'lena',
                'badge_id' => $badgeDry->id,
                'name' => 'Fajos de astillas de haya 6 kg',
                'short_description' => 'Astillas de haya 100 % naturales, sin resinas, hechas a mano. Fajo de 6 kg (20 L) con 18 % de humedad: encendido en segundos, mucha llama y poco humo.',
                'description' => "El arranque perfecto para tu fuego: astillas finas de haya que prenden al instante, con mucha llama, poco humo y pocas cenizas.\n\nLeña 100 % natural y sin resinas, preparada a mano, con una humedad del 18 %. Combustión limpia, uniforme y duradera.\n\nCada fajo pesa 6 kg (unos 20 litros), fácil de manipular, transportar y almacenar. Ideal para chimeneas, estufas, barbacoas, paellas y calçots.",
                // Precio origen 6.61 € (-25% => 4.96 €)
                'base_price' => 4.96,
                'compare_at_price' => 6.61,
                'price_per_kg' => 0.8267,
                'cost_per_kwh' => null,
                'weight_kg' => 6.00,
                'stock' => 200,
                'is_featured' => false,
                'position' => 28,
                'options' => [
                    ['label' => 'Fajo de 6 kg (20 L)', 'weight_kg' => 6.00, 'volume_m3' => 0.02, 'length_cm' => null, 'price' => 4.96, 'compare_at_price' => 6.61, 'stock' => 200],
                ],
                'images' => [
                    ['images/products/real-fajos-de-astillas-de-haya-6-kg-01.jpg', 'Fajos de astillas de haya 6 kg', true],
                    ['images/products/real-fajos-de-astillas-de-haya-6-kg-02.jpg', 'Ficha técnica de Fajos de astillas de haya 6 kg', false],
                    ['images/products/real-fajos-de-astillas-de-haya-6-kg-03.jpg', 'Detalle real de la madera: Fajos de astillas de haya 6 kg', false],
                    ['images/products/real-fajos-de-astillas-de-haya-6-kg-04.jpg', 'Medidas y formato de Fajos de astillas de haya 6 kg', false],
                    ['images/products/real-fajos-de-astillas-de-haya-6-kg-05.jpg', 'Ventajas de Fajos de astillas de haya 6 kg', false],
                    ['images/products/real-fajos-de-astillas-de-haya-6-kg-06.jpg', 'Fajos de astillas de haya 6 kg para estufa y chimenea en casa', false],
                ],
                'reviews' => [],
            ],
        ];

        DB::transaction(function () use ($categories, $realProducts): void {
            $keepSlugs = array_column($realProducts, 'slug');

            // Demo wood products are removed only on the very first install of the real
            // catalog. Once real products exist (as on production), this seeder is purely
            // additive: articles created in /admin are never deleted.
            $firstInstall = ! Product::withTrashed()->whereIn('slug', $keepSlugs)->exists();

            if ($firstInstall) {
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

                // Update options in place (keyed by label) so existing orders keep their option link.
                $product->options()->whereNotIn('label', array_column($item['options'], 'label'))->delete();
                foreach ($item['options'] as $optIdx => $opt) {
                    ProductOption::query()->updateOrCreate([
                        'product_id' => $product->id,
                        'label' => $opt['label'],
                    ], [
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
