<?php

namespace Database\Seeders;

use App\Enums\Universe;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Database\Seeder;

class ProductReviewSeeder extends Seeder
{
    public function run(): void
    {
        $lenaTemplates = [
            'lena' => [
                ['Carlos Mendoza', 'Madrid', 5, 'Enciende rápido y deja muy buena brasa', 'La humedad llegó por debajo del 18 %. Prende enseguida en nuestra estufa y mantiene calor toda la noche. El transportista avisó 30 minutos antes.', '2026-11-26'],
                ['Elena Navarro', 'Segovia', 5, 'Palet muy bien apilado y madera seca de verdad', 'Repito compra por segundo invierno seguido. Los troncos vienen uniformes, limpios y sin restos de tierra ni moho.', '2026-11-18'],
                ['Javier Ruiz', 'Burgos', 5, 'Cita previa cumplida al minuto', 'Elegí franja de mañana y descargaron con transpaleta justo hasta la puerta del garaje. Muy buen rendimiento calorífico.', '2026-11-09'],
                ['Lucía Fernández', 'Ávila', 4, 'Buen poder calorífico y poca ceniza', 'Muy contenta con la duración de la brasa. Como sugerencia, habría agradecido dos cajas de astillas de regalo, pero la madera es de diez.', '2026-10-29'],
                ['Miguel Ángel Soto', 'León', 5, 'Se nota el secado controlado', 'Nada que ver con leña verde de otros sitios. Arranca sin humo en la chimenea y rinde mucho más por kilo.', '2026-10-15'],
            ],
            'pellets' => [
                ['Roberto García', 'Zaragoza', 5, 'Casi sin escoria en el quemador', 'Llevo gastados 20 sacos en caldera automática y el cenicero sigue casi limpio. El calor por kWh compensa muchísimo.', '2026-11-24'],
                ['Marta Domínguez', 'Pamplona', 5, 'Sacos resistentes y cero serrín suelto', 'La entrega con cita fue comodísima. Cada saco viene íntegro, con certificado ENplus A1 visible y combustión muy estable.', '2026-11-14'],
                ['Andrés Lozano', 'Teruel', 5, 'Cristal de la estufa limpio toda la semana', 'Antes tenía que limpiar el cristal a diario con otra marca. Con este pellet la llama es viva y limpia.', '2026-11-02'],
                ['Patricia Herrera', 'Soria', 4, 'Entrega puntual y buen precio por palet', 'Muy buena calidad general y factura descargada al instante en la web. Volveremos a pedir antes de enero.', '2026-10-21'],
                ['David Iglesias', 'Guadalajara', 5, 'Alto rendimiento en invierno duro', 'Apenas genera ceniza fina y calienta el salón de 90 m² en veinte minutos.', '2026-10-11'],
            ],
            'estufas' => [
                ['Fernando Ortega', 'Valladolid', 5, 'Asesoramiento previo clave para acertar con los kW', 'Nos ayudaron por formulario con el diámetro de salida de humos y la potencia. La estufa calienta toda la planta baja sin esfuerzo.', '2026-11-22'],
                ['Sonia Castillo', 'A Coruña', 5, 'Acabados sólidos y cristal amplio', 'Llegó perfectamente protegida en palet y con cita previa. El sistema de doble combustión reduce bastante el consumo de leña.', '2026-11-12'],
                ['Raúl Paredes', 'Asturias', 5, 'Gran rendimiento térmico desde el primer día', 'Fácil de regular el tiro y mantiene la habitación confortable durante horas incluso al mínimo.', '2026-11-01'],
                ['Beatriz Morales', 'Cuenca', 4, 'Muy buen equipo y manual claro en español', 'Instalación sin contratiempos siguiendo las indicaciones técnicas. Estética muy cuidada en el salón.', '2026-10-19'],
                ['Álvaro Serrano', 'Cantabria', 5, 'Robusta, silenciosa y eficiente', 'Se nota la diferencia de un fabricante certificado frente a modelos genéricos.', '2026-10-08'],
            ],
            'briquetas' => [
                ['Carmen Vázquez', 'Toledo', 5, 'Ocupan la mitad que la leña y no ensucian', 'Perfectas para piso con trastero pequeño. Se apilan en paquetes limpios y dan una brasa muy intensa.', '2026-11-25'],
                ['Óscar Muñoz', 'Logroño', 5, 'Combustión lenta y uniforme', 'Con dos briquetas aguanta más de cuatro horas de fuego constante en nuestro insert.', '2026-11-15'],
                ['Nuria Blanco', 'Huesca', 5, 'Cero insectos ni corteza suelta en casa', 'La comodidad de guardar los paquetes junto a la chimenea sin astillas ni polvo merece totalmente la pena.', '2026-11-03'],
                ['Sergio Gil', 'Salamanca', 4, 'Muy prácticas para encender rápido', 'Buen equilibrio entre duración y precio por kilo. Recomendable combinar con leña de encina.', '2026-10-22'],
                ['Isabel Cano', 'Palencia', 5, 'Pack de prueba ideal antes del palet grande', 'Probamos primero un lote y a la semana pedimos el palet completo.', '2026-10-12'],
            ],
            'default' => [
                ['Diego Romero', 'Valencia', 5, 'Calidad excelente y entrega programada', 'Todo llegó conforme al pedido en el día elegido. Muy buena atención al cliente y factura en PDF al momento.', '2026-11-20'],
                ['Laura Prieto', 'Granada', 5, 'Muy recomendable para temporada de frío', 'Cumple exactamente con lo prometido en ficha técnica. Repetiremos seguro.', '2026-11-10'],
                ['Tomás Rubio', 'Albacete', 4, 'Buen producto y trato cercano', 'Resolvieron nuestras dudas antes de confirmar la transferencia y el envío fue muy puntual.', '2026-10-27'],
                ['Ana Belén Cruz', 'Navarra', 5, 'Material cuidado y certificado', 'Se nota la selección del producto y la claridad de costes por kg y kWh.', '2026-10-14'],
            ],
        ];

        $ps5Templates = [
            'consolas' => [
                ['Alejandro Torres', 'Barcelona', 5, 'Precintada, envío 24 h real y factura oficial', 'Llegó al día siguiente por la mañana con su sello oficial intacto y garantía española de 3 años. Embalaje muy protegido.', '2026-11-27'],
                ['Hugo Delgado', 'Madrid', 5, 'Silenciosa y una maravilla en 4K', 'Tiempos de carga prácticamente nulos. Aproveché el descuento de pack del 10 % añadiendo un juego y un segundo mando.', '2026-11-19'],
                ['Lucía Martín', 'Sevilla', 5, 'Compra sin complicaciones y seguimiento claro', 'Todo transparente desde la transferencia hasta la entrega en domicilio. Muy buena experiencia.', '2026-11-08'],
                ['Pablo Navarro', 'Bilbao', 4, 'Consola oficial impecable', 'Producto 100 % original con factura descargable en PDF desde la cuenta desde el primer día.', '2026-10-28'],
                ['Marina López', 'Málaga', 5, 'Regalo perfecto entregado a tiempo', 'Llegó antes de lo esperado y perfectamente protegida para regalo.', '2026-10-16'],
            ],
            'juegos' => [
                ['Iván Carrasco', 'Valencia', 5, 'Edición física española precintada', 'Carátula e idioma en español, disco perfecto y entrega en 24/48 h. El descuento de pack con consola funciona genial.', '2026-11-25'],
                ['Sofía Méndez', 'Madrid', 5, 'Rendimiento espectacular en PS5', 'Gráficos fluidos a 60 fps y aprovechamiento total de los gatillos adaptativos DualSense.', '2026-11-17'],
                ['Adrián Reyes', 'Zaragoza', 5, 'Top ventas totalmente merecido', 'Horas de juego aseguradas. Llegó antes del fin de semana sin ningún golpe en la caja.', '2026-11-05'],
                ['Cristina Vega', 'Murcia', 4, 'Envío rápido y precio competitivo', 'Muy bien embalado en sobre acolchado. Volveré a pedir próximos lanzamientos.', '2026-10-24'],
                ['Daniel Flores', 'Alicante', 5, 'Imprescindible del catálogo PS5', 'Original Sony/editor oficial y factura inmediata en cuenta.', '2026-10-13'],
            ],
            'default' => [
                ['Mateo Sánchez', 'Madrid', 5, 'Accesorio oficial Sony 100 % original', 'Se nota nada más abrir la caja que es producto original precintado. Funciona a la perfección con nuestra PS5.', '2026-11-23'],
                ['Paula Gómez', 'Barcelona', 5, 'Ergonomía y respuesta excepcionales', 'Lo añadimos al pack de 3 artículos y aplicó automáticamente el 10 % de ahorro en el carrito.', '2026-11-11'],
                ['Jorge León', 'Vigo', 5, 'Entrega en 48 horas con seguimiento', 'Todo muy bien protegido y con 3 años de garantía oficial en España.', '2026-10-30'],
                ['Nerea Castro', 'San Sebastián', 4, 'Muy satisfechos con la compra', 'Cumple exactamente con lo descrito y la atención ante dudas fue rapidísima.', '2026-10-18'],
            ],
        ];

        $products = Product::query()->with('category')->get();

        foreach ($products as $pIndex => $product) {
            $slug = $product->category?->slug ?? 'default';
            if ($product->universe === Universe::Ps5) {
                $pool = $ps5Templates[$slug] ?? $ps5Templates['default'];
            } else {
                $pool = $lenaTemplates[$slug] ?? $lenaTemplates['default'];
            }

            // Pick 4 reviews rotated deterministically per product so each product has varied social proof.
            $count = min(4, count($pool));
            for ($i = 0; $i < $count; $i++) {
                $tpl = $pool[($pIndex + $i) % count($pool)];
                ProductReview::query()->firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'author_name' => $tpl[0],
                    ],
                    [
                        'author_city' => $tpl[1],
                        'rating' => $tpl[2],
                        'title' => $tpl[3],
                        'body' => $tpl[4],
                        'is_verified' => true,
                        'is_approved' => true,
                        'reviewed_at' => $tpl[5],
                    ]
                );
            }
        }
    }
}
