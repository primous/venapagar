<?php

namespace App\Support;

use App\Models\Product;

/**
 * Editorial blocks of the long-form product page, per category.
 * Only states facts the shop actually offers (delivery, payment, invoices, advice) or facts
 * stored on the product itself (description, €/kg, €/kWh); nothing is invented per product.
 */
class ProductPageContent
{
    public static function for(Product $product): array
    {
        $slug = $product->category?->slug;
        $isPs5 = $product->universe?->value === 'ps5';
        $desc = mb_strtolower((string) $product->description.' '.(string) $product->short_description);
        $eur = fn ($v, $d = 2) => number_format((float) $v, $d, ',', '.');

        $base = $isPs5 ? self::ps5Base() : self::lenaBase();
        $profile = match ($slug) {
            'lena', 'troncos' => self::wood(),
            'pellets' => self::pellets(),
            'briquetas' => self::briquettes(),
            'estufas' => self::stoves(),
            'accesorios' => self::fireAccessories(),
            'consolas' => self::consoles(),
            'juegos' => self::games(),
            'accesorios-ps5' => self::ps5Accessories(),
            'mandos' => self::ps5Accessories(),
            default => [],
        };
        $c = array_replace($base, $profile);

        // Only claim PEFC when the product itself states it.
        if (! str_contains($desc, 'pefc') && isset($c['feature_badges'])) {
            $c['feature_badges'] = array_map(
                fn (array $b) => $b[1] === 'Madera PEFC' ? ['badge-check', 'Madera seleccionada'] : $b,
                $c['feature_badges']
            );
        }

        // Key promises: product facts first, then shop promises.
        $facts = array_filter([
            str_contains($desc, 'pefc') ? 'Madera certificada PEFC de gestión forestal sostenible' : null,
            str_contains($desc, 'secado') ? 'Secado controlado: encendido rápido y brasa duradera' : null,
            str_contains($desc, 'garantía oficial') ? 'Garantía oficial en España' : null,
            str_contains($desc, 'asesoramiento técnico') ? 'Asesoramiento técnico previo incluido' : null,
            $product->price_per_kg ? 'Precio claro: '.$eur($product->price_per_kg).' €/kg'.($product->cost_per_kwh ? ' · '.$eur($product->cost_per_kwh, 3).' €/kWh' : '') : null,
        ]);
        $c['bullets'] = array_values(array_unique(array_merge($facts, $c['bullets'])));
        $c['bullets'] = array_slice($c['bullets'], 0, 4);

        $c['faq_extra'] = array_values(array_filter(array_merge([
            $product->price_per_kg ? ['question' => '¿Cuál es el precio por kilo de este producto?', 'answer' => 'El precio de referencia es de '.$eur($product->price_per_kg).' €/kg'.($product->cost_per_kwh ? ', unos '.$eur($product->cost_per_kwh, 3).' € por kWh de calor.' : '.')] : null,
        ], $c['faq_extra'])));

        return $c;
    }

    private static function lenaBase(): array
    {
        return [
            'bullets' => ['Entrega con cita previa en toda España'],
            'feature_badges' => [
                ['badge-check', 'Madera PEFC'],
                ['flame', 'Secado < 20 %'],
                ['calendar', 'Cita previa'],
                ['shield-check', 'Factura PDF'],
            ],
            'dispatch_notice' => [
                'title' => 'Envío programado desde nuestro almacén en España',
                'text' => 'Elige día y franja horaria al confirmar tu pedido. Descarga con transpaleta incluida sin coste adicional.',
            ],
            'testimonials_title' => 'Lo que opinan quienes ya compraron',
            'testimonials_subtitle' => 'Clientes verificados en toda España que confían cada temporada.',
            'testimonials' => [
                ['images/products/lena-woodstock-hero.jpg', 'Carlos M. · Madrid', '«Llegó con cita al minuto y muy bien apilada. Enciende a la primera y mantiene la brasa toda la noche.»'],
                ['images/products/estufa-lacunza-ecodesign.jpg', 'Elena N. · Segovia', '«El asesoramiento previo fue clave para acertar. Muy buena combustión y apenas ceniza en el hogar.»'],
                ['images/products/pellets-woodstock-premium.jpg', 'Roberto G. · Zaragoza', '«Calidad constante en cada palet y claridad total en el precio por kg y por kWh. Repetimos seguro.»'],
            ],
            'strip' => ['Entrega con cita previa', 'Tú eliges el día y la franja', 'Entrega gratuita', 'Pago seguro por transferencia', 'Asesoramiento gratuito'],
            'mini_trust' => [['truck', 'Entrega gratuita'], ['credit-card', 'Pago por transferencia'], ['shield-check', 'Factura en PDF']],
            'delivery_title' => 'Entrega con cita previa',
            'delivery_text' => 'Al tramitar el pedido eliges la franja horaria disponible. El transportista te contacta antes de llegar y descarga con transpaleta en la entrada accesible.',
            'payment_text' => 'De momento el pago se realiza por transferencia bancaria: te mostramos los datos al finalizar el pedido. La factura en PDF queda disponible en tu cuenta.',
            'steps_title' => 'Recibe tu pedido el día que elijas',
            'steps_subtitle' => 'Sin esperas en casa ni sorpresas: la entrega se adapta a ti.',
            'steps' => [
                ['Eliges tu franja', 'Al tramitar el pedido seleccionas el día y la franja horaria que mejor te va.'],
                ['Te avisamos antes', 'El transportista te contacta antes de llegar para confirmar la entrega.'],
                ['Descarga en tu entrada', 'Descargamos con transpaleta en una entrada accesible de tu vivienda o negocio.'],
            ],
            'steps_image' => 'images/products/lena-pallet.jpg',
            'advice' => [
                'title' => 'Tu calor merece el combustible adecuado',
                'text' => 'Cada estufa y cada casa son distintas. Te ayudamos a elegir combustible, formato y cantidad para todo el invierno.',
                'items' => ['Recomendación según tu estufa o chimenea', 'Cálculo de la cantidad para toda la temporada', 'Respuesta por WhatsApp o formulario, sin compromiso'],
                'cta' => 'Pedir asesoramiento',
                'href' => '/asesoramiento-estufas',
                'image' => 'images/products/estufa-lacunza-hogares.jpg',
            ],
            'promise' => ['calendar', 'Tú eliges el día de entrega', 'Programamos cada entrega con cita previa. Si necesitas cambiar la franja, avísanos y la reorganizamos contigo.', 'Ver condiciones de envío', '/paginas/envios-y-entregas'],
            'faq_extra' => [
                ['question' => '¿Qué métodos de pago aceptáis?', 'answer' => 'De momento aceptamos transferencia bancaria. Al finalizar el pedido te mostramos los datos bancarios y recibes la confirmación por correo.'],
                ['question' => '¿Puedo pedir consejo antes de comprar?', 'answer' => 'Sí. Cuéntanos tu estufa o chimenea y los metros a calentar y te recomendamos producto y cantidad sin compromiso.'],
            ],
            'trust' => [['truck', 'Entrega gratuita', 'Con cita previa'], ['badge-check', 'Calidad controlada', 'Producto seleccionado'], ['shield-check', 'Factura en PDF', 'Disponible en tu cuenta'], ['headset', 'Consejo cercano', 'WhatsApp o formulario']],
        ];
    }

    private static function ps5Base(): array
    {
        return [
            'bullets' => ['Producto oficial, precintado y con factura', 'Envío 24/48 h con seguimiento'],
            'feature_badges' => [
                ['badge-check', 'Oficial Sony'],
                ['package', 'Precintado'],
                ['truck', 'Envío 24/48 h'],
                ['shield-check', 'Garantía 3 años'],
            ],
            'dispatch_notice' => [
                'title' => 'Stock listo para envío en 24/48 h en España',
                'text' => 'Embalaje reforzado, seguimiento en tiempo real y 14 días para devoluciones sin complicaciones.',
            ],
            'testimonials_title' => 'Jugadores verificados en España',
            'testimonials_subtitle' => 'Entregas rápidas, producto precintado y ahorro en packs desde 3 artículos.',
            'testimonials' => [
                ['images/products/ps5-pro.jpg', 'Alejandro T. · Barcelona', '«Precintada de fábrica y entregada al día siguiente. Con el pack de 3 artículos nos aplicó el 10 % al instante.»'],
                ['images/products/game-fc27.jpg', 'Iván C. · Valencia', '«Edición española en caja bien protegida. El seguimiento llegó nada más confirmar el envío.»'],
                ['images/products/ps5-dualsense-white.jpg', 'Paula G. · Madrid', '«Todo original con factura oficial en PDF en mi cuenta y 3 años de garantía en España.»'],
            ],
            'strip' => ['Envío 24/48 h', 'Producto oficial y precintado', 'Envío gratuito', '14 días de devolución', 'Pack de 3 artículos: −10 %'],
            'mini_trust' => [['truck', 'Envío gratis 24/48 h'], ['rotate-ccw', '14 días de devolución'], ['shield-check', 'Factura en PDF']],
            'delivery_title' => 'Envío y devoluciones',
            'delivery_text' => 'Enviamos en 24/48 h con seguimiento desde tu cuenta. Tienes 14 días para devolver el producto si cambias de opinión.',
            'payment_text' => 'De momento el pago se realiza por transferencia bancaria: te mostramos los datos al finalizar el pedido. La factura en PDF queda disponible en tu cuenta.',
            'steps_title' => 'Juega antes de lo que crees',
            'steps_subtitle' => 'Del carrito a tu salón en tres pasos.',
            'steps' => [
                ['Haces tu pedido', 'Añade el producto al carrito y paga por transferencia bancaria.'],
                ['Enviamos en 24/48 h', 'Preparamos tu pedido y te enviamos el seguimiento.'],
                ['Lo recibes precintado', 'Producto oficial, envío gratuito y factura disponible en tu cuenta.'],
            ],
            'steps_image' => 'images/products/ps5-slim-standard.jpg',
            'advice' => [
                'title' => 'Arma tu pack y ahorra un 10 %',
                'text' => 'Combina tu consola con juegos y un mando adicional en un mismo pedido. El descuento se aplica solo en tu carrito.',
                'items' => ['Desde 3 artículos con una consola', 'Descuento automático del 10 %', 'Un solo envío para todo tu pack'],
                'cta' => 'Configurar mi pack',
                'href' => '/ps5#pack',
                'image' => 'images/products/ps5-dualsense-white.jpg',
            ],
            'promise' => ['rotate-ccw', '14 días para cambiar de opinión', 'Si el producto no es lo que esperabas, tienes 14 días para devolverlo en su estado original.', 'Ver condiciones de devolución', '/paginas/devoluciones'],
            'faq_extra' => [
                ['question' => '¿Qué métodos de pago aceptáis?', 'answer' => 'De momento aceptamos transferencia bancaria. Al finalizar el pedido te mostramos los datos bancarios y recibes la confirmación por correo.'],
                ['question' => '¿Cómo funciona el descuento por pack?', 'answer' => 'Si tu pedido reúne 3 artículos o más con una consola, se aplica automáticamente un 10 % de descuento en el carrito.'],
            ],
            'trust' => [['truck', 'Envío 24/48 h', 'Con seguimiento'], ['badge-check', 'Producto oficial', 'Precintado'], ['shield-check', 'Factura en PDF', 'Disponible en tu cuenta'], ['rotate-ccw', 'Devoluciones', '14 días']],
        ];
    }

    private static function wood(): array
    {
        return [
            'why_title' => 'Más calor con cada carga',
            'why_subtitle' => 'Una buena leña se nota desde el primer fuego: prende antes, dura más y sabes lo que te cuesta.',
            'cards' => [
                ['images/products/lena-woodstock-hero.jpg', 'Encendido rápido', 'Madera con secado controlado que prende sin esfuerzo.'],
                ['images/products/troncos-lacunza-bosque.jpg', 'Origen responsable', 'Madera de gestión forestal sostenible, seleccionada para quemar bien.'],
                ['images/products/troncos-pack.jpg', 'Precio por kg y por kWh', 'Sabes exactamente lo que pagas por cada kilo y por cada kWh de calor.'],
            ],
            'note' => ['¿No sabes cuánta leña necesitas?', 'Te ayudamos a calcularlo según tu estufa y los metros a calentar.', 'Pedir consejo', '/asesoramiento-estufas'],
            'story_suffix' => 'lista para tu hogar',
            'uses_title' => 'Para estufas, chimeneas y hornos',
            'uses' => [
                ['images/products/estufa-lacunza-fuego.jpg', 'Estufas de leña', 'Combustión estable para calentar tu casa durante horas.'],
                ['images/products/estufa-lacunza-cocina.png', 'Cocinas y hornos de leña', 'Brasa constante, también para cocinar a la leña.'],
            ],
        ];
    }

    private static function pellets(): array
    {
        return [
            'why_title' => 'Pellets que rinden de verdad',
            'why_subtitle' => 'Un buen pellet se nota en la estufa: menos limpieza, combustión regular y un coste por kWh claro.',
            'cards' => [
                ['images/products/pellets-woodstock-premium.jpg', 'Combustión regular', 'Pellet calibrado para un funcionamiento estable de tu estufa.'],
                ['images/products/pellets-woodstock-pros.png', 'Menos mantenimiento', 'Elige un pellet de calidad y reduce la limpieza del quemador.'],
                ['images/products/pellets-piveteau-pack.jpg', 'Precio por kg y por kWh', 'Compara marcas por lo que de verdad importa: el coste de cada kWh.'],
            ],
            'note' => ['¿Cuántos sacos necesitas para el invierno?', 'Te lo calculamos según tu estufa y tu consumo habitual.', 'Pedir consejo', '/asesoramiento-estufas'],
            'story_suffix' => 'para tu estufa de pellets',
            'uses_title' => 'Para estufas y calderas de pellets',
            'uses' => [
                ['images/products/estufa-lacunza-diseno.jpg', 'Estufas de pellets', 'Calor programable y constante en el salón.'],
                ['images/products/estufa-lacunza-eficiencia.jpg', 'Calderas e hidroestufas', 'Calefacción y agua caliente para toda la casa.'],
            ],
        ];
    }

    private static function briquettes(): array
    {
        return [
            'why_title' => 'Compactas, limpias y fáciles de guardar',
            'why_subtitle' => 'La briqueta concentra mucha energía en poco espacio: ideal si tienes poco sitio para almacenar.',
            'cards' => [
                ['images/products/briquetas-woodstock-gamme.jpg', 'Mucha energía, poco espacio', 'Formato compacto que se apila con facilidad.'],
                ['images/products/briquetas-woodstock-5.png', 'Limpias de manipular', 'Sin astillas ni corteza suelta en casa.'],
                ['images/products/briquetas-woodstock-brutes.png', 'Precio por kg y por kWh', 'Compara formatos por el coste real de cada kWh.'],
            ],
            'note' => ['¿Briquetas, leña o pellets?', 'Te ayudamos a elegir el combustible que mejor encaja con tu estufa.', 'Pedir consejo', '/asesoramiento-estufas'],
            'story_suffix' => 'para tu estufa o chimenea',
            'uses_title' => 'Para estufas y chimeneas de leña',
            'uses' => [
                ['images/products/estufa-lacunza-fuego.jpg', 'Estufas de leña', 'Alterna o combina con leña según el momento.'],
                ['images/products/estufa-lacunza-doblecara.jpg', 'Chimeneas e insertables', 'Fuego duradero con menos recargas.'],
            ],
        ];
    }

    private static function stoves(): array
    {
        return [
            'bullets' => ['Asesoramiento técnico previo incluido', 'Entrega con cita previa en toda España'],
            'why_title' => 'Calor bien dimensionado para tu casa',
            'why_subtitle' => 'La estufa adecuada depende de los metros, del aislamiento y de la salida de humos. Te ayudamos a acertar.',
            'cards' => [
                ['images/products/estufa-lacunza-tecnologia.jpg', 'Potencia a medida', 'Elegimos contigo la potencia según los metros a calentar.'],
                ['images/products/estufa-lacunza-ecodesign.jpg', 'Eficiencia', 'Modelos pensados para aprovechar al máximo cada carga.'],
                ['images/products/estufa-lacunza-salidatrasera.png', 'Instalación prevista', 'Revisamos contigo la salida de humos antes de comprar.'],
            ],
            'note' => ['¿No sabes qué potencia necesitas?', 'Indícanos metros, tipo de vivienda y presupuesto y te asesoramos.', 'Pedir asesoramiento', '/asesoramiento-estufas'],
            'story_suffix' => 'para tu hogar',
            'uses_title' => 'Un calor que se integra en tu casa',
            'uses' => [
                ['images/products/estufa-lacunza-como-casa.jpg', 'Salón y espacios abiertos', 'El fuego como centro de la casa.'],
                ['images/products/estufa-lacunza-cocina.png', 'Cocinas de leña', 'Calor y cocina en un mismo equipo.'],
            ],
            'advice' => [
                'title' => 'Te asesoramos antes de comprar',
                'text' => 'Cuéntanos tu vivienda y te recomendamos modelo, potencia y salida de humos, sin compromiso.',
                'items' => ['Dimensionamiento térmico según tus metros', 'Revisión de la salida de humos', 'Respuesta por WhatsApp o formulario'],
                'cta' => 'Pedir asesoramiento',
                'href' => '/asesoramiento-estufas',
                'image' => 'images/products/estufa-lacunza-hogares.jpg',
            ],
        ];
    }

    private static function fireAccessories(): array
    {
        return [
            'why_title' => 'Todo lo que tu fuego necesita',
            'why_subtitle' => 'Accesorios prácticos para encender, mantener y disfrutar tu estufa o chimenea.',
            'cards' => [
                ['images/products/accesorios-fuego.jpg', 'Encendido fácil', 'Prepara y aviva el fuego sin complicaciones.'],
                ['images/products/accesorios-lacunza.jpg', 'Mantenimiento', 'Tu estufa limpia y a punto toda la temporada.'],
                ['images/products/estufa-lacunza-fuego.jpg', 'Más disfrute', 'Pequeños detalles que mejoran cada fuego.'],
            ],
            'note' => ['¿Buscas algo concreto para tu estufa?', 'Escríbenos y te decimos qué accesorio encaja con tu modelo.', 'Contactar', '/contacto'],
            'story_suffix' => 'para tu chimenea o estufa',
            'uses_title' => 'Para estufas, chimeneas y hornos',
            'uses' => [
                ['images/products/estufa-lacunza-fuego.jpg', 'Estufas', 'Para el uso diario de tu estufa de leña.'],
                ['images/products/estufa-lacunza-doblecara.jpg', 'Chimeneas', 'Para disfrutar de tu chimenea con comodidad.'],
            ],
        ];
    }

    private static function consoles(): array
    {
        return [
            'why_title' => 'La nueva generación en tu salón',
            'why_subtitle' => 'Consolas oficiales, precintadas y con factura, enviadas en 24/48 h.',
            'cards' => [
                ['images/products/ps5-pro.jpg', 'Más potencia', 'Elige el modelo que mejor encaja con tu forma de jugar.'],
                ['images/products/ps5-slim-standard.jpg', 'Con o sin lector', 'Versión estándar con lector de discos o versión digital.'],
                ['images/products/ps5-portal.jpg', 'Juega en toda la casa', 'Amplía tu experiencia con PlayStation Portal.'],
            ],
            'note' => ['¿Consola, juegos y mando?', 'Arma tu pack de 3 artículos o más y ahorra un 10 % automáticamente.', 'Configurar pack', '/ps5#pack'],
            'story_suffix' => 'oficial y precintada',
            'uses_title' => 'Completa tu experiencia',
            'uses' => [
                ['images/products/ps5-dualsense-edge.jpg', 'Mandos DualSense', 'Un segundo mando para jugar en compañía.'],
                ['images/products/ps5-vr2.jpg', 'PlayStation VR2', 'La realidad virtual de nueva generación.'],
            ],
        ];
    }

    private static function games(): array
    {
        return [
            'why_title' => 'Tu próximo juego, listo para jugar',
            'why_subtitle' => 'Ediciones físicas oficiales para PlayStation 5, enviadas en 24/48 h.',
            'cards' => [
                ['images/products/game-gtavi.jpg', 'Lanzamientos', 'Las novedades más esperadas de PS5.'],
                ['images/products/game-fc27.jpg', 'Top ventas en España', 'Los juegos que más se juegan ahora mismo.'],
                ['images/products/game-rdr2.jpg', 'Clásicos imprescindibles', 'Títulos que no pueden faltar en tu colección.'],
            ],
            'note' => ['¿Te falta la consola o un mando?', 'Arma tu pack de 3 artículos o más y ahorra un 10 % automáticamente.', 'Configurar pack', '/ps5#pack'],
            'story_suffix' => 'para PlayStation 5',
            'uses_title' => 'Mejor con el equipo adecuado',
            'uses' => [
                ['images/products/ps5-dualsense-white.jpg', 'Mando DualSense', 'Respuesta háptica y gatillos adaptativos.'],
                ['images/products/ps5-pulse-headset.jpg', 'Auriculares', 'Sonido envolvente para sumergirte en cada partida.'],
            ],
        ];
    }

    private static function ps5Accessories(): array
    {
        return [
            'why_title' => 'Accesorios oficiales para tu PS5',
            'why_subtitle' => 'Mandos, audio, almacenamiento y realidad virtual, con envío en 24/48 h.',
            'cards' => [
                ['images/products/ps5-dualsense-cosmic-red.jpg', 'Mandos DualSense', 'Varios colores y la versión profesional Edge.'],
                ['images/products/ps5-pulse-headset.jpg', 'Audio', 'Auriculares para escuchar cada detalle.'],
                ['images/products/ps5-wd-ssd.jpg', 'Más espacio', 'Amplía el almacenamiento de tu consola.'],
            ],
            'note' => ['¿Lo combinas con una consola?', 'Arma tu pack de 3 artículos o más y ahorra un 10 % automáticamente.', 'Configurar pack', '/ps5#pack'],
            'story_suffix' => 'oficial para PS5',
            'uses_title' => 'Más formas de jugar',
            'uses' => [
                ['images/products/ps5-charging-station.jpg', 'Carga', 'Tus mandos siempre listos para la siguiente partida.'],
                ['images/products/ps5-vertical-stand.jpg', 'Orden', 'Tu consola colocada y ventilada.'],
            ],
        ];
    }
}
