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
    /** Demo consoles and games replaced by the real catalogue (user request, 2026-12-08). */
    private const RETIRED = [
        'ps5-slim-standard-con-lector',
        'ps5-slim-digital',
        'ps5-pro',
        'playstation-portal',
        'playstation-portal-negro-medianoche',
        // Demo games replaced by the real games below (user request, 2026-12-08).
        'ea-sports-fc-27',
        'call-of-duty-modern-warfare-4',
        'castlevania-belmonts-curse',
        'control-resonant',
        'final-fantasy-resonance',
        'kingdom-hearts-collection-i-iii',
        'hellraiser-revival-day-one-edition',
        'silent-hill-townfall',
        'star-wars-galactic-racer',
        'marvels-wolverine',
        'the-blood-of-dawnwalker',
        'gta-vi',
        'gta-v',
        'minecraft',
        'red-dead-redemption-2',
        'assassins-creed-shadows',
        'god-of-war-laufey',
        'tomb-raider-legacy-of-atlantis',
        'tomb-raider-legacy-of-atlantis-deluxe-edition',
        'forza-horizon-6',
        'fable',
        'until-dawn-2',
        'metro-2039-day-one-edition',
        'metro-2039-deluxe-edition',
        'aot-3',
        'aot-3-edicion-steelbook',
        'persona-4-revival-edicion-steelbook',
        'edge-of-memories',
        'edge-of-memories-deluxe-edition',
        'dragon-quest-monsters-le-royaume-de-boisfletri',
        'rayman-legends-retold-launch-edition',
        'hela-harmony-edition',
        'oh-demon-fix-my-tv',
        'carmageddon-rogue-shift',
        'moonlighter-2-the-endless-vault',
        'hollow-knight-silksong',
        'hollow-knight',
        'marvel-maximum-collection',
        'fallen-city-brawl',
    ];

    public function run(): void
    {
        $consolas = Category::query()->where('slug', 'consolas')->first();
        $juegos = Category::query()->where('slug', 'juegos')->first();

        if (! $consolas || ! $juegos) {
            return; // Base PS5 catalogue must be seeded first.
        }

        $portalSpecs = "Especificaciones:\n- Pantalla LCD de 8\" (20,3 cm), 1920 × 1080 píxeles, hasta 60 fps\n- Controles DualSense integrados con retroalimentación háptica y gatillos adaptativos\n- Conexión Wi-Fi (mínimo 5 Mb/s, recomendado 15 Mb/s)\n- Puerto USB-C · batería de iones de litio\n- Peso: 540 g\n- Incluye cable USB\n\nImportante: PlayStation Portal no es una consola independiente. Necesitas una consola PS5 encendida o en modo reposo y una conexión Wi-Fi de banda ancha para jugar a distancia a los juegos instalados en tu PS5 (y a los juegos de PS4 compatibles).";

        $proBox = "Sobre la consola PS5 Pro:\n- Superresolución espectral de PlayStation (PSSR): imagen más nítida en TV 4K gracias a la IA*.\n- Rendimiento optimizado: velocidades de fotogramas más altas y estables en pantallas de 60 y 120 Hz*.\n- Trazado de rayos avanzado en reflejos, sombras e iluminación*.\n\nContenido de la caja de la consola: consola PS5 Pro con SSD de 2 TB, mando inalámbrico DualSense, soportes para colocarla en horizontal, cable HDMI, cable de alimentación AC, documentación impresa y ASTRO's PLAYROOM preinstalado.\n\nImportante: PS5 Pro es una consola digital, sin unidad de disco. Para jugar a juegos en disco necesitas la unidad de disco compatible, que se vende por separado (igual que el soporte vertical). Se necesita conexión a Internet y una cuenta de PlayStation.\n\nMedidas aprox. de la consola: 388 × 89 × 216 mm (alto × ancho × fondo). Peso aprox.: 3,1 kg.\n\n*Solo en determinados juegos de PS5 optimizados para PS5 Pro; las mejoras varían según el juego.";

        $slimSpecs = "- SSD de 1 TB de alta velocidad: tiempos de carga ultrarrápidos.\n- Lector de discos Ultra HD Blu-ray: juegos de PS5 y PS4 en disco, películas en 4K Ultra HD Blu-ray, Blu-ray y DVD.\n- Juegos en 4K hasta 120 fps en pantallas compatibles, con HDR y trazado de rayos.\n- Mando inalámbrico DualSense: retroalimentación háptica, gatillos adaptativos y micrófono integrado.\n- Audio 3D Tempest con auriculares compatibles.\n- CPU AMD Ryzen Zen 2 de 8 núcleos (hasta 3,5 GHz) y GPU AMD Radeon RDNA 2 (hasta 2,23 GHz, 10,3 TFLOPS).\n- Conexiones: HDMI, USB, Wi-Fi, Ethernet y Bluetooth.\n\nContenido de la caja: consola PS5 Slim con lector de discos, mando inalámbrico DualSense, 2 soportes para colocarla en horizontal, cable HDMI, cable de alimentación AC, cable USB y documentación impresa. El soporte vertical se vende por separado.\n\nMedidas aprox.: 358 × 96 × 216 mm (alto × ancho × fondo). Peso aprox.: 3,2 kg. Se necesita una cuenta de PlayStation y conexión a Internet para descargar actualizaciones y juegos digitales.";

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
            [
                'slug' => 'pack-ps5-pro-2-tb-final-fantasy-xvi-auriculares-victrix-gambit',
                'name' => 'Pack PS5 Pro 2 TB + Final Fantasy XVI + auriculares Victrix Gambit',
                'short_description' => 'Pack con la consola PS5 Pro (SSD de 2 TB, edición digital), el juego Final Fantasy XVI y los auriculares gaming inalámbricos Victrix Gambit. Trazado de rayos avanzado y PSSR para TV 4K.',
                'description' => "Todo lo necesario para empezar con PS5 Pro: la consola, el juego Final Fantasy XVI y unos auriculares gaming inalámbricos Victrix Gambit para escuchar cada detalle de la partida.\n\nEl pack incluye:\n- Consola PS5 Pro con SSD de 2 TB\n- Juego Final Fantasy XVI para PS5\n- Auriculares gaming inalámbricos Victrix Gambit\n\n".$proBox,
                'base_price' => 652.49,
                'compare_at_price' => 869.99,
                'weight_kg' => null,
                'stock' => 5,
                'position' => 4,
                'images' => 9,
                'alt' => 'Pack PS5 Pro + Final Fantasy XVI + Victrix Gambit',
            ],
            [
                'slug' => 'pack-ps5-pro-2-tb-elden-ring-shadow-of-the-erdtree',
                'name' => 'Pack PS5 Pro 2 TB + Elden Ring: Shadow of the Erdtree',
                'short_description' => 'Pack con la consola PS5 Pro (SSD de 2 TB, edición digital) y el juego Elden Ring Shadow of the Erdtree Edition. Trazado de rayos avanzado y PSSR para TV 4K.',
                'description' => "Vive las Tierras Intermedias con la máxima potencia de PlayStation: este pack reúne la consola PS5 Pro y Elden Ring en su edición Shadow of the Erdtree.\n\nEl pack incluye:\n- Consola PS5 Pro con SSD de 2 TB\n- Juego Elden Ring Shadow of the Erdtree Edition para PS5\n\n".$proBox,
                'base_price' => 637.49,
                'compare_at_price' => 849.99,
                'weight_kg' => null,
                'stock' => 5,
                'position' => 5,
                'images' => 9,
                'alt' => 'Pack PS5 Pro + Elden Ring',
            ],
            [
                'slug' => 'pack-ps5-pro-2-tb-dragon-ball-sparking-zero',
                'name' => 'Pack PS5 Pro 2 TB + Dragon Ball: Sparking! Zero',
                'short_description' => 'Pack con la consola PS5 Pro (SSD de 2 TB, edición digital) y el juego Dragon Ball: Sparking! Zero. Trazado de rayos avanzado y PSSR para TV 4K.',
                'description' => "Combates épicos con la máxima potencia de PlayStation: este pack reúne la consola PS5 Pro y el juego Dragon Ball: Sparking! Zero.\n\nEl pack incluye:\n- Consola PS5 Pro con SSD de 2 TB\n- Juego Dragon Ball: Sparking! Zero para PS5\n\n".$proBox,
                'base_price' => 637.49,
                'compare_at_price' => 849.99,
                'weight_kg' => null,
                'stock' => 5,
                'position' => 6,
                'images' => 9,
                'alt' => 'Pack PS5 Pro + Dragon Ball: Sparking! Zero',
            ],
            [
                'slug' => 'pack-ps5-pro-2-tb-auriculares-victrix-gambit',
                'name' => 'Pack PS5 Pro 2 TB + auriculares inalámbricos Victrix Gambit',
                'short_description' => 'Pack con la consola PS5 Pro (SSD de 2 TB, edición digital) y los auriculares gaming inalámbricos Victrix Gambit. Trazado de rayos avanzado y PSSR para TV 4K.',
                'description' => "La consola PS5 Pro junto con unos auriculares gaming inalámbricos Victrix Gambit, para jugar con la mejor imagen y un sonido envolvente sin cables.\n\nEl pack incluye:\n- Consola PS5 Pro con SSD de 2 TB\n- Auriculares gaming inalámbricos Victrix Gambit\n\n".$proBox,
                'base_price' => 637.49,
                'compare_at_price' => 849.99,
                'weight_kg' => null,
                'stock' => 5,
                'position' => 7,
                'images' => 9,
                'alt' => 'Pack PS5 Pro + Victrix Gambit',
            ],
            [
                'slug' => 'consola-ps5-slim-1-tb-lector-chassis-e',
                'name' => 'Consola PS5 Slim 1 TB con lector de discos (Chassis E)',
                'short_description' => 'PS5 Slim con lector de discos Ultra HD Blu-ray y SSD de 1 TB, revisión Chassis E. Juegos en 4K hasta 120 fps, mando DualSense incluido.',
                'description' => "La PS5 Slim en su revisión Chassis E: la misma potencia de PlayStation 5 en un diseño más compacto, con lector de discos para jugar a tus juegos en disco o descargarlos en PlayStation Store.\n\n".$slimSpecs,
                'base_price' => 487.49,
                'compare_at_price' => 649.99,
                'weight_kg' => 3.2,
                'stock' => 10,
                'position' => 8,
                'images' => 9,
                'alt' => 'PS5 Slim 1 TB Chassis E',
            ],
            [
                'slug' => 'consola-ps5-slim-1-tb-lector-chassis-d',
                'name' => 'Consola PS5 Slim 1 TB con lector de discos (Chassis D)',
                'short_description' => 'PS5 Slim con lector de discos Ultra HD Blu-ray y SSD de 1 TB, revisión Chassis D. Juegos en 4K hasta 120 fps, mando DualSense incluido.',
                'description' => "La PS5 Slim en su revisión Chassis D: la misma potencia de PlayStation 5 en un diseño más compacto, con lector de discos para jugar a tus juegos en disco o descargarlos en PlayStation Store.\n\n".$slimSpecs,
                'base_price' => 412.49,
                'compare_at_price' => 549.99,
                'weight_kg' => 3.2,
                'stock' => 10,
                'position' => 9,
                'images' => 9,
                'alt' => 'PS5 Slim 1 TB Chassis D',
            ],
            [
                'category' => 'juegos',
                'slug' => 'ghost-of-yotei-ps5',
                'name' => 'Ghost of Yōtei PS5',
                'short_description' => 'La nueva aventura de mundo abierto de Sucker Punch Productions: acompaña a Atsu en su viaje de venganza por las tierras de Ezo en 1603. Edición estándar en disco para PS5.',
                'description' => "Año 1603. Más allá de las fronteras de Japón, en las tierras salvajes de Ezo, una guerrera solitaria llamada Atsu emprende un viaje de venganza contra quienes destruyeron a su familia.\n\nGhost of Yōtei es la nueva aventura de acción en mundo abierto de Sucker Punch Productions, los creadores de Ghost of Tsushima.\n\n- Explora libremente paisajes enormes, desde praderas nevadas hasta el monte Yōtei.\n- Combate con katana y otras armas cuerpo a cuerpo y a distancia.\n- Decide tu propio camino y descubre historias secundarias por todo el mapa.\n\nFicha: juego para PS5 · edición estándar en disco · 1 jugador · PEGI 18 · desarrollado por Sucker Punch Productions y editado por Sony Interactive Entertainment.",
                'base_price' => 45.74,
                'compare_at_price' => 60.98,
                'weight_kg' => null,
                'stock' => 25,
                'position' => 0,
                'images' => 9,
                'alt' => 'Ghost of Yōtei PS5',
            ],
            [
                'category' => 'juegos',
                'slug' => 'death-stranding-2-on-the-beach-ps5',
                'name' => 'Death Stranding 2: On the Beach PS5',
                'short_description' => 'La secuela de Hideo Kojima: Sam Porter Bridges emprende una nueva expedición para salvar a la humanidad de la extinción. Juego en disco para PS5.',
                'description' => "Del legendario creador Hideo Kojima llega una experiencia que vuelve a cambiar las reglas. Acompaña a Sam y a sus compañeros en una nueva expedición para salvar a la humanidad de la extinción, más allá de las fronteras de las UCA.\n\n- Recorre un mundo lleno de obstáculos sobrenaturales y paisajes que cambian a tu paso.\n- Crea conexiones con otros jugadores y con el mundo que te rodea.\n- Una historia cinematográfica con un reparto de primer nivel.\n\nFicha: juego para PS5 · edición estándar en disco · 1 jugador · PEGI 18 · desarrollado por Kojima Productions y editado por Sony Interactive Entertainment.",
                'base_price' => 48.74,
                'compare_at_price' => 64.99,
                'weight_kg' => null,
                'stock' => 25,
                'position' => 0,
                'images' => 9,
                'alt' => 'Death Stranding 2 PS5',
            ],
            [
                'category' => 'juegos',
                'slug' => 'gran-turismo-7-ps5',
                'name' => 'Gran Turismo 7 PS5',
                'short_description' => 'El simulador de conducción de Polyphony Digital: compra, tunea y compite con cientos de coches con gráficos HDR y trazado de rayos. Juego en disco para PS5.',
                'description' => "Tanto si te gusta competir como si prefieres coleccionar, personalizar tus coches, sacar fotos o simplemente conducir, Gran Turismo 7 reúne lo mejor de la saga.\n\n- Simulación de conducción avanzada para auténticos aficionados al motor.\n- Gráficos HDR con trazado de rayos y audio 3D de alta definición.\n- Compatible con volantes y equipos de simulación.\n- Modos para todos: Simulación GT, carreras, competiciones online, modo foto y mucho más.\n\nEl multijugador online competitivo requiere suscripción a PlayStation Plus.\n\nFicha: juego para PS5 · edición estándar en disco · PEGI 3 · desarrollado por Polyphony Digital y editado por Sony Interactive Entertainment.",
                'base_price' => 35.06,
                'compare_at_price' => 46.74,
                'weight_kg' => null,
                'stock' => 25,
                'position' => 0,
                'images' => 9,
                'alt' => 'Gran Turismo 7 PS5',
            ],
            [
                'category' => 'juegos',
                'slug' => 'marvel-lobezno-ps5',
                'name' => 'Marvel: Lobezno PS5',
                'short_description' => 'Insomniac Games presenta a Lobezno en su versión más salvaje: combate brutal con garras de adamantium y un thriller oscuro sobre el pasado de Logan. Exclusivo de PS5.',
                'description' => "De los creadores de Marvel's Spider-Man llega la historia de Lobezno, el mutante más feroz de Marvel, en una aventura de acción exclusiva de PS5.\n\n- Combate brutal y ágil con las garras de adamantium de Logan.\n- Un thriller oscuro que se adentra en el pasado de Lobezno.\n- Viaja desde el Canadá helado hasta las calles de Tokio.\n- Incluye funciones de accesibilidad.\n\nFicha: juego para PS5 · edición estándar · 1 jugador · desarrollado por Insomniac Games y editado por Sony Interactive Entertainment.",
                'base_price' => 50.06,
                'compare_at_price' => 66.75,
                'weight_kg' => null,
                'stock' => 25,
                'position' => 0,
                'images' => 9,
                'alt' => 'Marvel: Lobezno PS5',
            ],
            [
                'category' => 'juegos',
                'slug' => 'nba-2k26-ps5-reacondicionado',
                'name' => 'NBA 2K26 PS5 (reacondicionado, estado seminuevo)',
                'short_description' => 'NBA 2K26 para PS5 en unidad reacondicionada, estado seminuevo: el simulador de baloncesto de 2K con las estrellas de la NBA y la WNBA al mejor precio.',
                'description' => "Unidad reacondicionada de NBA 2K26 para PS5, en estado seminuevo: el juego ha sido revisado y funciona correctamente, aunque puede presentar ligeras marcas de uso en la caja.\n\n- El simulador de baloncesto de referencia, con equipos y jugadores de la NBA y la WNBA.\n- Modos de carrera, gestión de franquicia y partidos rápidos.\n- Juega solo o compite online.\n\nFicha: juego para PS5 · disco · PEGI 3 · desarrollado por Visual Concepts y editado por 2K. Producto reacondicionado (no nuevo).",
                'base_price' => 13.35,
                'compare_at_price' => 17.80,
                'weight_kg' => null,
                'stock' => 5,
                'position' => 0,
                'images' => 9,
                'alt' => 'NBA 2K26 PS5 reacondicionado',
            ],
            [
                'category' => 'juegos',
                'slug' => '007-first-light-ps5',
                'name' => '007 First Light PS5',
                'short_description' => 'Una historia original de IO Interactive, los creadores de Hitman: vive los inicios de un joven James Bond hasta ganarse el número 007. Juego en disco para PS5.',
                'description' => "Descubre cómo un joven James Bond se gana su licencia para matar en una historia original creada por IO Interactive, el estudio de la saga Hitman.\n\n- Una aventura de acción y espionaje con libertad para resolver cada situación a tu manera: sigilo, ingenio o acción directa.\n- Persecuciones, gadgets y escenarios espectaculares por todo el mundo.\n- Un nuevo Bond con una historia de origen inédita.\n\nFicha: juego para PS5 · edición estándar en disco · 1 jugador · PEGI 16 · desarrollado y editado por IO Interactive.",
                'base_price' => 47.24,
                'compare_at_price' => 62.99,
                'weight_kg' => null,
                'stock' => 25,
                'position' => 0,
                'images' => 9,
                'alt' => '007 First Light PS5',
            ],
            [
                'category' => 'juegos',
                'slug' => 'marvels-spider-man-2-edicion-coleccionista-ps5',
                'name' => "Marvel's Spider-Man 2 Edición de Coleccionista PS5",
                'short_description' => "Edición de Coleccionista de Marvel's Spider-Man 2: código del juego completo, exhibidor SteelBook y estatuilla de 48 cm con Peter Parker, Miles Morales y Venom.",
                'description' => "Ser mejores. Juntos. Alterna entre Peter Parker y Miles Morales, explora la Nueva York de Marvel con las nuevas alas de telaraña y enfréntate al icónico villano Venom en esta aventura para un jugador de Insomniac Games.\n\nLa Edición de Coleccionista incluye:\n- Código para descargar el juego completo de Marvel's Spider-Man 2 en PS5.\n- Exhibidor SteelBook.\n- Estatuilla de 48 cm de la Edición de Coleccionista: Spider-Man Peter Parker, Spider-Man Miles Morales y Venom.\n- Contenido de la Edición Digital Deluxe: 10 trajes únicos (cinco para Peter y cinco para Miles), elementos adicionales del modo fotográfico y +2 puntos de habilidad.\n- Desbloqueo anticipado de los trajes Caballero araña y Araña de las sombras (tres variantes de color cada uno), del accesorio Telaraña de captura y +3 puntos de habilidad.\n\nImportante: el juego se entrega como código de descarga digital (no incluye disco). Se necesita una cuenta de PlayStation Network y conexión a Internet para canjearlo. Mejorado para PS5 Pro.\n\nMedidas aprox. de la caja: 340 × 440 × 370 mm (alto × ancho × fondo). Peso aprox.: 5,5 kg. PEGI 16.",
                'base_price' => 112.49,
                'compare_at_price' => 149.99,
                'weight_kg' => 5.5,
                'stock' => 5,
                'position' => 0,
                'images' => 9,
                'alt' => "Marvel's Spider-Man 2 Edición de Coleccionista",
            ],
            [
                'category' => 'juegos',
                'slug' => 'atari-50-the-anniversary-celebration-edicion-expandida-ps5',
                'name' => 'Atari 50: The Anniversary Celebration Edición Expandida PS5',
                'short_description' => 'El museo jugable de Atari en su Edición Expandida: el recopilatorio original más 39 juegos y dos nuevas líneas temporales, con vídeos, entrevistas y material histórico.',
                'description' => "Atari y Digital Eclipse amplían su aclamado recopilatorio de 2022. Atari 50: The Anniversary Celebration – Edición Expandida incluye la versión original y añade dos nuevas líneas temporales y 39 juegos más a este recorrido jugable por la historia de Atari.\n\n- Clásicos de arcade, consolas y ordenadores de Atari, listos para jugar.\n- Líneas temporales interactivas con vídeos, entrevistas, anuncios de época y documentos históricos.\n- La nueva línea temporal del amplio mundo de Atari muestra cómo la marca inspiró a creadores y jugadores durante décadas.\n\nFicha: juego para PS5 · edición estándar en disco · PEGI 16 · desarrollado por Digital Eclipse y editado por Atari.",
                'base_price' => 11.24,
                'compare_at_price' => 14.99,
                'weight_kg' => null,
                'stock' => 15,
                'position' => 0,
                'images' => 7,
                'alt' => 'Atari 50 Edición Expandida PS5',
            ],
            [
                'category' => 'juegos',
                'slug' => 'marvel-tokon-fighting-souls-ps5',
                'name' => 'Marvel Tōkon: Fighting Souls PS5',
                'short_description' => 'Juego de lucha por equipos de cuatro con héroes y villanos de Marvel, creado por Arc System Works con su estilo anime. 20 personajes desde el lanzamiento. Disco para PS5.',
                'description' => "Marvel Tōkon: Fighting Souls es un juego de lucha para PS5 en el que formas equipos de cuatro personajes del universo Marvel y los intercambias durante el combate. Lo ha desarrollado Arc System Works, el estudio conocido por su estilo visual anime en los juegos de lucha.\n\n- No es un duelo uno contra uno: el combate no termina hasta que caen los cuatro luchadores de un equipo.\n- El orden de tus personajes y el momento de cada cambio tienen un peso táctico real.\n- 20 personajes disponibles desde el lanzamiento.\n\nFicha: juego para PS5 · edición estándar en disco Blu-ray · PEGI 12 · desarrollado por Arc System Works y editado por Sony Interactive Entertainment.",
                'base_price' => 35.96,
                'compare_at_price' => 47.95,
                'weight_kg' => null,
                'stock' => 25,
                'position' => 0,
                'images' => 8,
                'alt' => 'Marvel Tōkon: Fighting Souls PS5',
            ],
        ];

        $alts = ['{n}', 'Ficha técnica: {n}', 'Detalle real: {n}', 'Formato y medidas: {n}', 'Ventajas: {n}', '{n} en uso', 'Otra vista: {n}', 'Vista adicional: {n}', 'Más detalles: {n}', 'Galería: {n}'];

        DB::transaction(function () use ($consolas, $juegos, $products, $alts): void {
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
                        'category_id' => ($item['category'] ?? 'consolas') === 'juegos' ? $juegos->id : $consolas->id,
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
