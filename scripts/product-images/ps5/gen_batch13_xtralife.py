"""Batch 13 (2026-12-08): 35 PS5 articles chosen from xtralife (5 consolas, 10 juegos, 10 mandos, 10 accesorios).

Writes products.json (photo generator) and seeder.json (catalogue data). Price = xtralife price x 0.75.
"""
import json, os
from decimal import Decimal, ROUND_HALF_UP

ROOT = os.path.dirname(os.path.abspath(__file__))
GLOW = 'C:/xampp/htdocs/venapagar/scripts/product-images/ps5/ps5-glow-scene.jpg'
SHIP = ['truck', 'Envío gratis', 'Entrega a domicilio en la Península.']


def p75(v): return float((Decimal(str(v)) * Decimal('0.75')).quantize(Decimal('0.01'), ROUND_HALF_UP))
def eur(v): return f'{v:,.2f}'.replace(',', 'X').replace('.', ',').replace('X', '.') + ' €'


P, S = [], []


def add(cat, code, hero, specs_img, detail, measure, benefits_img, extra, specs, measures, ben, *, slug, name, short_name, tag, src,
        short, desc, alt, stock=10, why=None, detail_tag='Detalle real del producto', **k):
    f = lambda n: f'{code}-{n}.jpg'
    extra = extra[:4]
    p = dict(cat=cat, slug=slug, name=name, short_name=short_name, tag=tag, src=src, scene=GLOW, detail_tag=detail_tag,
             srcs=[f(hero)], img={'specs': f(specs_img), 'detail': f(detail), 'measure': f(measure), 'benefits': f(benefits_img)},
             extra=[f(e) for e in extra], specs=specs, measures=measures, benefits=ben + [SHIP],
             life_sub='Envío gratis a domicilio · Península', why=why or {'consolas': '¿Por qué elegir este pack?', 'juegos': '¿Por qué elegir este juego?',
                                                                          'mandos': '¿Por qué elegir este mando?'}.get(cat, '¿Por qué elegir este accesorio?'))
    p.setdefault('zoom', [0.5, 0.5, 1.5]); p.update(k)
    p.setdefault('measure_title', short_name); p['price'] = p75(src); p['price_tag'] = eur(p['price'])
    P.append(p)
    S.append(dict(category=cat, slug=slug, name=name, short_description=short, description=desc, base_price=p['price'],
                  compare_at_price=src, stock=stock, images=6 + len(extra), alt=alt))


# ---------------------------------------------------------------- consolas
DIGI_SPECS = "Sobre la consola PS5 Edición Digital:\n- SSD ultrarrápido de 825 GB: cargas casi instantáneas.\n- Gráficos con trazado de rayos, 4K y hasta 120 fps en juegos compatibles, con HDR.\n- Mando DualSense con retroalimentación háptica y gatillos adaptativos.\n- Audio 3D Tempest para un sonido envolvente.\n- Compatible con más de 8.500 juegos de PS4 (con Game Boost).\n- ASTRO's PLAYROOM preinstalado.\n- Edición digital: sin lector de discos (los juegos se descargan desde PlayStation Store)."
SLIM_SPECS = "Sobre la consola PS5 (modelo Slim):\n- SSD de alta velocidad: tiempos de carga ultrarrápidos.\n- Gráficos en 4K con HDR y trazado de rayos en juegos compatibles.\n- Mando DualSense con retroalimentación háptica y gatillos adaptativos.\n- Audio 3D Tempest.\n- Compatible con el catálogo de juegos de PS4 compatibles."
CON_MEAS = [['check', '4K', 'HDR'], ['check', '120 fps', 'compatibles'], ['box', 'SSD', 'ultrarrápido'], ['check', 'DualSense', 'incluido']]

add('consolas', 'c1', 1, 3, 1, 4, 2, [2, 5, 3],
    [['Consola', 'PS5 Edición Digital 825 GB'], ['Juego', "Marvel: Lobezno (disco)"], ['Mandos', '2 DualSense'], ['Extras', 'Unidad de disco y base DLX'], ['Modelo', 'Chassis E']],
    [['check', '5', 'productos'], ['check', '2 mandos', 'DualSense'], ['box', 'Lector', 'de discos'], ['check', 'Base', 'multifunción']],
    [['check', 'Listo para jugar', 'Consola, segundo mando y juego.'], ['box', 'Lector incluido', 'Añade la unidad de disco a tu PS5 Digital.'], ['check', 'Base DLX', 'Soporte, carga de mandos y refrigeración.']],
    slug='pack-ps5-digital-lobezno-mando-unidad-disco-base-dlx', name='Pack PS5 Edición Digital + Marvel: Lobezno + mando DualSense + unidad de disco + base DLX',
    short_name='Pack PS5 Digital + Lobezno', tag='Pack de inicio · 5 productos', src=999.99, stock=5,
    detail_title='Todo para empezar a jugar', detail_sub='PS5 Digital, juego, mando extra, lector y base', measure_title='Pack de inicio PS5 Digital', measure_sub='Consola + juego + mando + lector + base',
    life_title='Pack de inicio PS5 Digital con Lobezno', zoom=[0.45, 0.6, 1.35],
    short='Pack de inicio con PS5 Edición Digital 825 GB (Chassis E), el juego Marvel: Lobezno en disco, un segundo mando DualSense, la unidad de disco oficial y la base multifunción DLX.',
    desc="Empieza en PS5 con todo lo necesario en un solo pedido: la consola PS5 Edición Digital, un segundo mando para jugar en compañía, la unidad de disco para usar juegos físicos y una base para ordenar, cargar y refrigerar tu equipo.\n\nContenido del pack:\n- Consola PlayStation 5 Edición Digital 825 GB (Chassis E) con su mando DualSense.\n- Juego Marvel: Lobezno para PS5 (disco).\n- Mando inalámbrico DualSense adicional (blanco).\n- Unidad de disco oficial para PS5 Edición Digital.\n- Base DLX multifunción: soporte de consola, carga de mandos, refrigeración y almacenamiento.\n\n" + DIGI_SPECS + "\n\nProducto provisionalmente agotado en origen: lo reservamos y te avisamos con el plazo de entrega.",
    alt='Pack PS5 Digital con Marvel: Lobezno, mando DualSense, unidad de disco y base DLX')

add('consolas', 'c2', 1, 2, 1, 3, 5, [5, 4, 2],
    [['Consola', 'PS5 Edición Digital 825 GB'], ['Mando pro', 'Victrix Pro BFG Reloaded'], ['Audio', 'Auriculares Turtle Beach'], ['Extra', 'Base DLX multifunción'], ['Modelo', 'Chassis E']],
    [['check', '4', 'productos'], ['check', 'Mando', 'pro modular'], ['check', 'Auriculares', 'gaming'], ['check', 'Base', 'multifunción']],
    [['check', 'Equipo competitivo', 'Mando pro Victrix Pro BFG Reloaded.'], ['check', 'Sonido gaming', 'Auriculares Turtle Beach con micro.'], ['box', 'Base DLX', 'Soporte, carga y refrigeración.']],
    slug='pack-ps5-digital-victrix-pro-bfg-auriculares-turtle-beach-base-dlx', name='Pack PS5 Edición Digital + mando Victrix Pro BFG Reloaded + auriculares Turtle Beach + base DLX',
    short_name='Pack PS5 Digital competitivo', tag='Pack de inicio · 4 productos', src=979.99, stock=5,
    detail_title='Preparado para competir', detail_sub='PS5 Digital con mando pro y auriculares gaming', measure_title='Pack de inicio PS5 Digital', measure_sub='Consola + mando pro + auriculares + base',
    life_title='Pack PS5 Digital para jugadores competitivos', zoom=[0.6, 0.6, 1.35],
    short='Pack de inicio con PS5 Edición Digital 825 GB (Chassis E), el mando profesional Victrix Pro BFG Reloaded, auriculares gaming Turtle Beach y la base multifunción DLX.',
    desc="Un pack pensado para quien juega en serio: la consola PS5 Edición Digital junto a un mando profesional modular, unos auriculares gaming con micrófono y una base para cargar y ordenar tu equipo.\n\nContenido del pack:\n- Consola PlayStation 5 Edición Digital 825 GB (Chassis E) con su mando DualSense.\n- Mando Victrix Pro BFG Reloaded (blanco), con licencia oficial PlayStation.\n- Auriculares gaming Turtle Beach con micrófono, licencia oficial PlayStation.\n- Base DLX multifunción: soporte de consola, carga de mandos, refrigeración y almacenamiento.\n\n" + DIGI_SPECS + "\n\nProducto provisionalmente agotado en origen: lo reservamos y te avisamos con el plazo de entrega.",
    alt='Pack PS5 Digital con mando Victrix Pro BFG, auriculares Turtle Beach y base DLX')

add('consolas', 'c3', 1, 1, 1, 1, 1, [],
    [['Consola', 'PS5 modelo Slim'], ['Mandos', '2 DualSense incluidos'], ['Imagen', '4K HDR'], ['Audio', 'Audio 3D Tempest'], ['Marca', 'Sony']],
    [['check', '2 mandos', 'DualSense'], ['check', '4K', 'HDR'], ['box', 'SSD', 'ultrarrápido'], ['check', 'Slim', 'más compacta']],
    [['check', 'Dos mandos', 'Juega en compañía desde el primer día.'], ['check', 'Nueva generación', 'Cargas rápidas y gráficos 4K.'], ['box', 'Oficial de Sony', 'Pack original precintado.']],
    slug='pack-ps5-slim-2-mandos-dualsense', name='Consola PS5 modelo Slim + 2 mandos DualSense', short_name='PS5 Slim + 2 DualSense', tag='Pack oficial · 2 mandos', src=699.99, stock=5,
    detail_title='Para jugar en compañía', detail_sub='Consola PS5 Slim con dos mandos DualSense', measure_sub='Pack oficial de Sony', life_title='PS5 Slim con 2 mandos DualSense', zoom=[0.5, 0.5, 1.15],
    short='Pack oficial de Sony con la consola PS5 modelo Slim y dos mandos inalámbricos DualSense, para jugar en compañía desde el primer día.',
    desc="La consola PS5 hace posibles nuevas formas de jugar, y este pack oficial incluye dos mandos DualSense para disfrutarla en compañía desde el primer momento.\n\nContenido del pack:\n- Consola PlayStation 5 modelo Slim.\n- 2 mandos inalámbricos DualSense.\n\n" + SLIM_SPECS + "\n\nProducto provisionalmente agotado en origen: lo reservamos y te avisamos con el plazo de entrega.",
    alt='Consola PS5 Slim con 2 mandos DualSense')

add('consolas', 'c4', 1, 3, 1, 2, 4, [4, 3],
    [['Consola', 'PS5 Slim 1 TB (Chassis E)'], ['Incluye', 'Lote Fortnite Flowering Chaos'], ['Contenido', '8 objetos + 1.000 paVos'], ['Imagen', '4K HDR'], ['Edad', 'PEGI 12 (Fortnite)']],
    [['box', '1 TB', 'SSD'], ['check', '8', 'cosméticos'], ['check', '1.000', 'paVos'], ['check', '4K', 'HDR']],
    [['check', 'Fortnite listo', 'Lote Flowering Chaos con 8 objetos.'], ['check', '1.000 paVos', 'Para la tienda de Fortnite.'], ['box', 'PS5 Slim 1 TB', 'Más compacta y ligera.']],
    slug='pack-ps5-slim-1-tb-fortnite-flowering-chaos', name='Pack consola PS5 Slim 1 TB + Fortnite Flowering Chaos', short_name='PS5 Slim + Fortnite', tag='Pack Fortnite', src=599.99, stock=5,
    detail_title='Entra en Fortnite con ventaja', detail_sub='8 objetos exclusivos y 1.000 paVos', measure_sub='PS5 Slim 1 TB con lote Fortnite Flowering Chaos', life_title='Pack PS5 Slim Fortnite Flowering Chaos', zoom=[0.62, 0.45, 1.5],
    short='PS5 Slim de 1 TB (Chassis E) con el lote Fortnite Flowering Chaos: 8 objetos cosméticos exclusivos y 1.000 paVos.',
    desc="El pack PlayStation 5 1 TB – Fortnite Flowering Chaos reúne la potencia de PS5 con un lote exclusivo para Fortnite: Battle Royale, Cero Construcción, LEGO Fortnite, Rocket Racing, Fortnite Festival y las experiencias creadas por la comunidad.\n\nContenido del pack:\n- Consola PlayStation 5 modelo Slim 1 TB (Chassis E).\n- Mando inalámbrico DualSense.\n- Lote Fortnite Flowering Chaos (código digital): 8 objetos cosméticos exclusivos y 1.000 paVos.\n\n" + SLIM_SPECS + "\n\nFortnite es gratuito y requiere conexión a internet. Los objetos son exclusivos de PlayStation durante el periodo indicado por el editor.\n\nProducto provisionalmente agotado en origen: lo reservamos y te avisamos con el plazo de entrega.",
    alt='Pack PS5 Slim 1 TB Fortnite Flowering Chaos')

add('consolas', 'c5', 1, 3, 1, 2, 4, [4, 3],
    [['Consola', 'PS5 Slim 1 TB'], ['Juego', 'EA SPORTS FC 26 (código)'], ['Imagen', '4K HDR'], ['Mando', 'DualSense incluido'], ['Edad', 'PEGI 3 (FC 26)']],
    [['box', '1 TB', 'SSD'], ['check', 'FC 26', 'incluido'], ['check', '4K', 'HDR'], ['check', 'DualSense', 'incluido']],
    [['check', 'Fútbol incluido', 'Juego completo EA SPORTS FC 26.'], ['check', 'Siente cada jugada', 'Háptica y gatillos adaptativos.'], ['box', 'PS5 Slim 1 TB', 'Espacio para tu colección.']],
    slug='pack-ps5-slim-1-tb-ea-sports-fc-26', name='Pack consola PS5 Slim 1 TB + EA SPORTS FC 26', short_name='PS5 Slim + EA SPORTS FC 26', tag='Pack EA SPORTS FC 26', src=644.95, stock=5,
    detail_title='El club es tuyo', detail_sub='PS5 Slim con el juego completo EA SPORTS FC 26', measure_sub='PS5 Slim 1 TB con EA SPORTS FC 26', life_title='Pack PS5 Slim con EA SPORTS FC 26', zoom=[0.62, 0.45, 1.5],
    short='PS5 Slim de 1 TB con el juego completo EA SPORTS FC 26 en código de descarga: fútbol de nueva generación desde el primer día.',
    desc="El pack PlayStation 5 1 TB – EA SPORTS FC 26 reúne la potencia de la consola PS5 con el fútbol de nueva generación. Siente cada pase, disparo y parada con la retroalimentación háptica y los gatillos adaptativos del mando DualSense.\n\nContenido del pack:\n- Consola PlayStation 5 modelo Slim 1 TB.\n- Mando inalámbrico DualSense.\n- Juego completo EA SPORTS FC 26 (cupón de descarga).\n\n" + SLIM_SPECS + "\n\nProducto provisionalmente agotado en origen: lo reservamos y te avisamos con el plazo de entrega.",
    alt='Pack PS5 Slim 1 TB con EA SPORTS FC 26')


# ---------------------------------------------------------------- juegos
def game(code, cover, shots, pegi, genre, dev, players, ben, **k):
    s = shots
    specs = [['Plataforma', 'PS5'], ['Formato', 'Disco PS5'], ['Género', genre], ['Desarrollo', dev], ['Clasificación', f'PEGI {pegi}']]
    meas = [['check', 'PS5', 'plataforma'], ['box', 'Disco', 'formato'], ['check', f'PEGI {pegi}', 'edad'], ['check', players, 'jugadores']]
    k.setdefault('measure_sub', f'{genre} · {dev}')
    add('juegos', code, cover, cover, s[0], s[1], s[-1], s[1:4], specs, meas, ben, detail_tag='Imagen real del juego', zoom=[0.5, 0.5, 1.05], **k)


game('g1', 7, [2, 3, 4, 5, 6], 3, 'Deportes · Fútbol', 'EA SPORTS', 'Multijugador',
     [['check', 'Licencias oficiales', 'Más de 20.000 jugadores y 750 clubes.'], ['check', 'Dos estilos de juego', 'Modo auténtico y modo competitivo.'], ['box', 'Todos los modos', 'Ultimate Team, Carrera y Clubs.']],
     slug='ea-sports-fc-26-ps5', name='EA SPORTS FC 26 PS5', short_name='EA SPORTS FC 26', tag='PS5 · Fútbol', src=28.95,
     detail_title='El club es tuyo', detail_sub='La temporada más completa de EA SPORTS FC', life_title='EA SPORTS FC 26 para PS5',
     short='EA SPORTS FC 26 para PS5: más de 20.000 jugadores reales, 750 clubes y 35 ligas, con UEFA Champions League, LALIGA EA SPORTS y Premier League.',
     desc="El Club es tuyo. Vive el fútbol con una experiencia más auténtica, conectada y competitiva.\n\nEA SPORTS FC 26 es la nueva entrega de la franquicia de fútbol más grande del mundo, rediseñada desde la jugabilidad hasta los modos más populares.\n\n- Más de 20.000 jugadores reales, 750 clubes, 120 estadios y 35 ligas.\n- UEFA Champions League, Premier League, Libertadores, LALIGA EA SPORTS y los grandes torneos femeninos.\n- Jugabilidad en dos estilos: modo auténtico (simulación para el Modo Carrera) y modo competitivo.\n- Ultimate Team, Modo Carrera y Clubs.\n\nFicha: PS5 · disco · PEGI 3 · voces en español. Algunas funciones requieren conexión a internet.",
     alt='EA SPORTS FC 26 para PS5')
game('g2', 1, [2, 3, 4, 5, 6], 18, 'Shooter', 'Treyarch y Raven', 'Online',
     [['check', 'Campaña cooperativa', 'Una historia en el año 2035.'], ['check', 'Zombis por rondas', 'El modo clásico de Black Ops.'], ['box', 'Multijugador', 'Nuevos mapas y armas.']],
     slug='call-of-duty-black-ops-7-ps5', name='Call of Duty: Black Ops 7 PS5', short_name='Call of Duty: Black Ops 7', tag='PS5 · Shooter', src=69.95,
     detail_title='Abraza la locura', detail_sub='El capítulo más ambicioso de Black Ops', life_title='Call of Duty: Black Ops 7 para PS5',
     short='Call of Duty: Black Ops 7 para PS5: campaña cooperativa ambientada en 2035, multijugador y Zombis por rondas, de Treyarch y Raven Software.',
     desc="La saga de acción en primera persona regresa con Call of Duty: Black Ops 7, el capítulo más ambicioso de Treyarch y Raven Software.\n\nAmbientado en 2035, tras los sucesos de Black Ops 2 y Black Ops 6, el mundo se precipita al borde del colapso ante un enemigo que usa el miedo como arma. David Mason vuelve al frente del equipo.\n\n- Campaña cooperativa.\n- Multijugador con nuevos mapas y armas.\n- Zombis por rondas, la esencia del Black Ops clásico.\n\nFicha: PS5 · disco · PEGI 18. Las funciones online requieren conexión a internet y PlayStation Plus para el multijugador.",
     alt='Call of Duty: Black Ops 7 para PS5')
game('g3', 1, [5, 6], 16, 'Shooter', 'Battlefield Studios', 'Online',
     [['check', 'Guerra total', 'Infantería, tanques y combate aéreo.'], ['check', 'Destrucción', 'Cambia el entorno y gana ventaja.'], ['box', 'Juego en patrulla', 'Tu escuadra es tu mejor arma.']],
     slug='battlefield-6-ps5', name='Battlefield 6 PS5', short_name='Battlefield 6', tag='PS5 · Shooter bélico', src=54.95,
     detail_title='La experiencia bélica definitiva', detail_sub='Combate total por tierra y aire', life_title='Battlefield 6 para PS5',
     short='Battlefield 6 para PS5: combate de infantería, vehículos y aviones, destrucción del entorno y el nuevo sistema de combate cinestésico.',
     desc="Ningún campo de batalla volverá a ser igual. Lucha en intensos combates de infantería, atraviesa los cielos en combate aéreo y destruye tu entorno para conseguir una ventaja estratégica.\n\n- Nuevo sistema de combate cinestésico: mayor conexión con tu soldado y el entorno.\n- Tanques, cazas y grandes arsenales.\n- Destrucción del escenario como parte de la estrategia.\n- Juego en patrulla: tu escuadra es el arma más mortífera.\n\nFicha: PS5 · disco · PEGI 16. El multijugador online requiere conexión a internet y PlayStation Plus.",
     alt='Battlefield 6 para PS5')
game('g4', 1, [2, 3, 4, 5, 6], 16, 'Acción y aventura', 'Guerrilla Games', '1 jugador',
     [['check', 'Mundo abierto', 'Explora el Oeste Prohibido.'], ['check', 'Máquinas colosales', 'Combate estratégico con trampas y armas.'], ['box', 'La historia de Aloy', 'Un futuro lejano lleno de misterios.']],
     slug='horizon-forbidden-west-ps5', name='Horizon Forbidden West PS5', short_name='Horizon Forbidden West', tag='PS5 · Mundo abierto', src=49.95,
     detail_title='Regresa al futuro lejano', detail_sub='Una nueva aventura de Aloy en el Oeste Prohibido', life_title='Horizon Forbidden West para PS5',
     short='Horizon Forbidden West para PS5: acompaña a Aloy por un enorme mundo abierto, lucha contra máquinas colosales y descubre los secretos de una Tierra que se muere.',
     desc="Explora páramos remotos, enfréntate a máquinas más grandes e imponentes y descubre nuevas tribus en tu regreso al futuro lejano de Horizon.\n\nLa tierra se muere. Tormentas y una desolación imparable amenazan a lo que queda de la humanidad. Solo Aloy puede descubrir los secretos que hay detrás y restablecer el equilibrio.\n\n- Un enorme mundo abierto: bosques, ciudades hundidas y montañas.\n- Batallas estratégicas contra máquinas y enemigos humanos.\n- Armas, equipo y trampas improvisadas.\n- Una historia que cambiará a Aloy para siempre.\n\nFicha: PS5 · disco · PEGI 16 · Guerrilla Games.",
     alt='Horizon Forbidden West para PS5')
game('g5', 1, [2, 3, 4, 5, 6], 18, 'Acción y aventura', 'Naughty Dog', '1 jugador',
     [['check', 'Rehecho para PS5', 'Gráficos e iluminación mejorados.'], ['check', 'Incluye Left Behind', 'La historia completa y su precuela.'], ['box', 'DualSense', 'Háptica y gatillos en cada arma.']],
     slug='the-last-of-us-parte-i-ps5', name='The Last of Us Parte I PS5', short_name='The Last of Us Parte I', tag='PS5 · Remake', src=69.95,
     detail_title='Resiste y sobrevive', detail_sub='El clásico de Naughty Dog, recreado para PS5', life_title='The Last of Us Parte I para PS5',
     short='The Last of Us Parte I para PS5: el aclamado juego de Naughty Dog recreado desde cero, con la historia completa de Joel y Ellie y el capítulo Left Behind.',
     desc="Revive el aclamado juego que lo cambió todo, creado desde cero para PS5. Disfruta de la emotiva historia de Joel y Ellie, ganadora de más de 200 premios al Juego del Año.\n\nIncluye la historia completa para un jugador y el capítulo previo Left Behind.\n\nVentajas en PS5:\n- Gráficos mejorados con iluminación y ambientes más realistas.\n- Carga rápida gracias al SSD de PS5.\n- Retroalimentación háptica del DualSense al usar las armas.\n- Gatillos adaptativos con el revólver de Joel o el arco de Ellie.\n\nFicha: PS5 · disco · PEGI 18 · voces y textos en español.",
     alt='The Last of Us Parte I para PS5')
game('g6', 1, [2, 3, 4, 5, 6], 7, 'Aventura y plataformas', 'Insomniac Games', '1 jugador',
     [['check', 'Saltos entre mundos', 'Viaja entre dimensiones al instante.'], ['check', 'Arsenal chiflado', 'Armas creativas y muy divertidas.'], ['box', 'Para toda la familia', 'Clasificación PEGI 7.']],
     slug='ratchet-and-clank-una-dimension-aparte-ps5', name='Ratchet & Clank: Una Dimensión Aparte PS5', short_name='Ratchet & Clank: Una Dimensión Aparte', tag='PS5 · Aventura', src=69.95,
     detail_title='Una aventura interdimensional', detail_sub='Salta entre mundos con Ratchet y Clank', life_title='Ratchet & Clank: Una Dimensión Aparte',
     short='Ratchet & Clank: Una Dimensión Aparte para PS5: salta entre dimensiones a toda velocidad con gráficos deslumbrantes y un arsenal de lo más chiflado.',
     desc="Salta de dimensión con Ratchet y Clank mientras se enfrentan a un malvado emperador de otra realidad.\n\n- Viaja entre mundos repletos de acción a velocidades alucinantes.\n- Gráficos deslumbrantes pensados para PS5.\n- Un arsenal de armas creativas y divertidas.\n- Aventura apta para toda la familia (PEGI 7).\n\nFicha: PS5 · disco · PEGI 7 · Insomniac Games.",
     alt='Ratchet & Clank: Una Dimensión Aparte para PS5')
game('g7', 1, [2, 3, 4, 5, 6], 16, 'Rol de acción', 'Avalanche Software', '1 jugador',
     [['check', 'El Hogwarts del siglo XIX', 'Explora el castillo y Hogsmeade.'], ['check', 'Tu propio mago', 'Hechizos, pociones y criaturas.'], ['box', 'Mundo abierto', 'Bosque Prohibido y mucho más.']],
     slug='hogwarts-legacy-ps5', name='Hogwarts Legacy PS5', short_name='Hogwarts Legacy', tag='PS5 · Mundo mágico', src=26.95,
     detail_title='El legado está en tus manos', detail_sub='Vive tu propia aventura en el mundo mágico', life_title='Hogwarts Legacy para PS5',
     short='Hogwarts Legacy para PS5: juego de rol en mundo abierto en el Hogwarts del siglo XIX. Aprende hechizos, elabora pociones y vive tu propia aventura mágica.',
     desc="Hogwarts Legacy es un juego de rol inmersivo en mundo abierto inspirado en el universo de Harry Potter, ambientado en el Hogwarts del siglo XIX.\n\n- Explora libremente el castillo de Hogwarts, Hogsmeade, el Bosque Prohibido y sus alrededores.\n- Elige tu casa y crea el mago o la bruja que quieras ser.\n- Aprende hechizos, elabora pociones, cultiva plantas y cuida de animales fantásticos.\n- Combate contra trols, magos tenebrosos y duendes.\n\nFicha: PS5 · disco · PEGI 16 · Warner Bros. Games.",
     alt='Hogwarts Legacy para PS5')
game('g8', 1, [2, 3, 4, 5, 6], 18, 'Survival horror', 'Capcom', '1 jugador',
     [['check', 'Novena entrega', 'La saga principal de Resident Evil.'], ['check', 'Raccoon City', 'Vuelve a la ciudad de la catástrofe.'], ['box', 'Terror inmersivo', 'Tecnología de última generación.']],
     slug='resident-evil-requiem-ps5', name='Resident Evil Requiem PS5', short_name='Resident Evil Requiem', tag='PS5 · Survival horror', src=63.95,
     detail_title='Pesadilla para los vivos', detail_sub='La novena entrega de Resident Evil', life_title='Resident Evil Requiem para PS5',
     short='Resident Evil Requiem para PS5: la novena entrega de la saga principal te devuelve a Raccoon City en una experiencia de terror que te estremecerá.',
     desc="Réquiem para los muertos. Pesadilla para los vivos.\n\nResident Evil Requiem es la novena entrega de la línea principal de Resident Evil. Prepárate para escapar de la muerte en una experiencia que te estremecerá hasta los huesos.\n\n- Vuelve a Raccoon City, la ciudad de la catástrofe.\n- Una historia con personajes complejos, como Grace Ashcroft.\n- Jugabilidad más inmersiva que nunca con la última tecnología de Capcom.\n\nFicha: PS5 · disco · PEGI 18 · voces en español.",
     alt='Resident Evil Requiem para PS5')
game('g9', 1, [2, 3, 4, 5, 6], 16, 'Acción y rol', 'FromSoftware', '1-3 (coop.)',
     [['check', 'Cooperativo a 3', 'Une fuerzas contra la noche.'], ['check', 'Héroes únicos', 'Cada uno con su estilo de combate.'], ['box', 'Universo Elden Ring', 'Una aventura independiente.']],
     slug='elden-ring-nightreign-ps5', name='Elden Ring Nightreign PS5', short_name='Elden Ring Nightreign', tag='PS5 · Cooperativo', src=36.95,
     detail_title='Asciende con tu equipo', detail_sub='Enfréntate a la noche en cooperativo a tres', life_title='Elden Ring Nightreign para PS5',
     short='Elden Ring Nightreign para PS5: aventura independiente en el universo de Elden Ring con modo cooperativo para 3 jugadores y héroes con habilidades únicas.',
     desc="ELDEN RING NIGHTREIGN es una aventura independiente dentro del universo de ELDEN RING que reimagina el diseño del juego para ofrecer una experiencia nueva.\n\n- Une fuerzas con otros jugadores en un modo cooperativo para 3.\n- Controla héroes con destrezas y estilos propios que crean sinergias en equipo.\n- Supera una amenaza que altera el terreno en cada partida y derrota a jefes imponentes.\n\nFicha: PS5 · disco · PEGI 16 · FromSoftware / Bandai Namco. El modo online requiere conexión a internet y PlayStation Plus.",
     alt='Elden Ring Nightreign para PS5')
game('g10', 1, [3, 4, 5, 6, 2], 18, 'Acción y rol', 'Ubisoft', '1 jugador',
     [['check', 'Japón feudal', 'Un gran mundo abierto con estaciones.'], ['check', 'Dos protagonistas', 'La shinobi Naoe y el samurái Yasuke.'], ['box', 'Tu guarida', 'Personalízala y entrena aliados.']],
     slug='assassins-creed-shadows-ps5', name="Assassin's Creed Shadows PS5", short_name="Assassin's Creed Shadows", tag='PS5 · Japón feudal', src=28.95,
     detail_title='Shinobi y samurái', detail_sub='Una épica aventura en el Japón feudal', life_title="Assassin's Creed Shadows para PS5",
     short="Assassin's Creed Shadows para PS5: vive el Japón feudal en la piel de la shinobi Naoe y del legendario samurái Yasuke en un gran mundo abierto.",
     desc="Sumérgete en una épica historia de acción y aventura ambientada en el Japón feudal.\n\n- Explora un mundo abierto con ciudadelas, puertos y santuarios, con estaciones y clima cambiante.\n- Alterna entre Naoe, una asesina shinobi sigilosa, y Yasuke, un samurái poderoso.\n- Construye tu red de espías para dar caza a tus objetivos.\n- Personaliza tu guarida y entrena a tus aliados.\n\nFicha: PS5 · disco · PEGI 18 · Ubisoft.",
     alt="Assassin's Creed Shadows para PS5")


# ---------------------------------------------------------------- mandos
DS_SPECS = lambda color: [['Tipo', 'Mando inalámbrico DualSense'], ['Color', color], ['Funciones', 'Háptica y gatillos adaptativos'], ['Audio', 'Micrófono integrado'], ['Batería', 'Recargable por USB-C']]
DS_MEAS = [['check', 'Háptica', 'retroalimentación'], ['check', 'Gatillos', 'adaptativos'], ['check', 'Micrófono', 'integrado'], ['check', 'USB-C', 'recargable']]
DS_BEN = [['check', 'Siente el juego', 'Retroalimentación háptica y gatillos adaptativos.'], ['check', 'Micrófono integrado', 'Chatea sin auriculares.'], ['box', 'Oficial de Sony', 'Diseño ergonómico para PS5.']]
DS_DESC = "\n\n- Retroalimentación háptica: siente los impactos y el entorno del juego.\n- Gatillos adaptativos L2 y R2 con resistencia dinámica.\n- Micrófono integrado y botón Crear para compartir tus partidas.\n- Panel táctil, sensor de movimiento y barra de luz.\n- Batería recargable mediante USB-C.\n- Compatible con PS5 (y con PC y otros dispositivos compatibles)."


def ds(code, hero, specs_img, measure, extra, color, **k):
    add('mandos', code, hero, specs_img, hero, measure, hero, extra, DS_SPECS(color), DS_MEAS, k.pop('ben', DS_BEN), zoom=[0.5, 0.45, 1.6], **k)


ds('m1', 1, 3, 2, [3, 5, 6, 4], 'Blanco',
   slug='mando-dualsense-blanco-v2-ps5', name='Mando inalámbrico DualSense para PS5 (blanco)', short_name='DualSense blanco', tag='Mando oficial', src=72.95, stock=5,
   detail_title='El mando de PS5', detail_sub='Háptica, gatillos adaptativos y micrófono', measure_title='DualSense blanco', measure_sub='Mando inalámbrico oficial para PS5', life_title='Mando DualSense blanco',
   short='El mando inalámbrico oficial de PS5 en blanco: retroalimentación háptica, gatillos adaptativos, micrófono integrado y botón Crear.',
   desc="El mando inalámbrico DualSense lleva la acción a tus manos con una experiencia de juego más profunda e inmersiva, en el clásico diseño de dos tonos de PS5." + DS_DESC + "\n\nProducto provisionalmente agotado en origen: lo reservamos y te avisamos con el plazo de entrega.",
   alt='Mando DualSense blanco para PS5')
ds('m2', 1, 3, 2, [3, 4, 6, 5], 'Midnight Black',
   slug='mando-dualsense-midnight-black-v3-ps5', name='Mando inalámbrico DualSense para PS5 (Midnight Black)', short_name='DualSense Midnight Black', tag='Mando oficial', src=72.95,
   detail_title='Negro intenso, sensación DualSense', detail_sub='Háptica, gatillos adaptativos y micrófono', measure_title='DualSense Midnight Black', measure_sub='Mando inalámbrico oficial para PS5', life_title='Mando DualSense Midnight Black',
   short='Mando inalámbrico DualSense en negro Midnight Black: retroalimentación háptica, gatillos adaptativos, micrófono integrado y botón Crear.',
   desc="El mando inalámbrico DualSense en acabado Midnight Black, con todas las funciones que hacen única la experiencia de juego en PS5." + DS_DESC,
   alt='Mando DualSense Midnight Black para PS5')
ds('m3', 1, 3, 2, [3, 4, 5, 2], 'Chroma Indigo',
   slug='mando-dualsense-chroma-indigo-ps5', name='Mando inalámbrico DualSense Chroma Indigo para PS5', short_name='DualSense Chroma Indigo', tag='Colección Chroma', src=76.95, stock=5,
   detail_title='Un acabado que cambia con la luz', detail_sub='Colección Chroma · edición especial', measure_title='DualSense Chroma Indigo', measure_sub='Mando inalámbrico oficial para PS5', life_title='DualSense Chroma Indigo',
   short='Mando DualSense de la colección Chroma en Indigo, con un acabado cromático que cambia con la luz y todas las funciones del DualSense.',
   desc="El mando DualSense Chroma Indigo es una edición especial con un llamativo acabado cromático en tonos índigo, que combina elegancia y modernidad." + DS_DESC + "\n\nProducto provisionalmente agotado en origen: lo reservamos y te avisamos con el plazo de entrega.",
   alt='Mando DualSense Chroma Indigo para PS5')
ds('m4', 1, 2, 4, [2, 3, 5, 6], 'Chroma Pearl',
   slug='mando-dualsense-chroma-pearl-ps5', name='Mando inalámbrico DualSense Chroma Pearl para PS5', short_name='DualSense Chroma Pearl', tag='Colección Chroma', src=76.95,
   detail_title='Brillo perlado', detail_sub='Colección Chroma · edición especial', measure_title='DualSense Chroma Pearl', measure_sub='Mando inalámbrico oficial para PS5', life_title='DualSense Chroma Pearl',
   short='Mando DualSense de la colección Chroma en Pearl, con un acabado perlado iridiscente y todas las funciones del DualSense.',
   desc="El mando DualSense Chroma Pearl es una edición especial con un acabado perlado iridiscente que destaca en cualquier setup." + DS_DESC,
   alt='Mando DualSense Chroma Pearl para PS5')
ds('m5', 1, 4, 3, [4, 2, 3], 'Sterling Silver',
   slug='mando-dualsense-sterling-silver-ps5', name='Mando inalámbrico DualSense Sterling Silver para PS5', short_name='DualSense Sterling Silver', tag='Colección Deep Earth', src=76.95,
   detail_title='Acabado metalizado', detail_sub='Colección Deep Earth · Sterling Silver', measure_title='DualSense Sterling Silver', measure_sub='Mando inalámbrico oficial para PS5', life_title='DualSense Sterling Silver',
   short='Mando DualSense Sterling Silver de la colección Deep Earth: elegante acabado plateado metalizado y todas las funciones del DualSense.',
   desc="Dale un toque de clase a tu juego con el mando DualSense Sterling Silver de la colección Deep Earth, inspirada en los tonos de las profundidades del planeta y realzada con un fino acabado metalizado." + DS_DESC,
   alt='Mando DualSense Sterling Silver para PS5')
ds('m6', 1, 3, 2, [3, 4, 5, 2], 'Cosmic Red',
   slug='mando-dualsense-cosmic-red-v2-ps5', name='Mando inalámbrico DualSense Cosmic Red para PS5', short_name='DualSense Cosmic Red', tag='Mando oficial', src=76.95,
   detail_title='Rojo y negro, estilo galáctico', detail_sub='Háptica, gatillos adaptativos y micrófono', measure_title='DualSense Cosmic Red', measure_sub='Mando inalámbrico oficial para PS5', life_title='DualSense Cosmic Red',
   short='Mando DualSense Cosmic Red: diseño rojo y negro inspirado en el espacio, con retroalimentación háptica, gatillos adaptativos y micrófono integrado.',
   desc="El mando DualSense Cosmic Red combina rojo intenso y negro con un sutil patrón inspirado en el espacio." + DS_DESC,
   alt='Mando DualSense Cosmic Red para PS5')
ds('m7', 1, 5, 2, [5, 3, 6, 4], 'Techno Red',
   slug='mando-dualsense-techno-red-ps5', name='Mando inalámbrico DualSense Techno Red para PS5', short_name='DualSense Techno Red', tag='Colección HYPERPOP', src=82.95,
   detail_title='Brilla con Techno Red', detail_sub='Colección HYPERPOP · degradado negro y rojo', measure_title='DualSense Techno Red', measure_sub='Colección HYPERPOP para PS5', life_title='DualSense Techno Red',
   short='Mando DualSense Techno Red de la colección HYPERPOP: degradado de negro a rojo intenso y todas las funciones del DualSense.',
   desc="Destaca en tu juego y dale un toque Techno Red a tu setup. Rápido, preciso y lleno de energía: así es el mando DualSense de la colección HYPERPOP, con un degradado de negro a rojo brillante." + DS_DESC,
   alt='Mando DualSense Techno Red para PS5')
ds('m8', 1, 3, 4, [3, 5, 6, 2], 'Edición ASTRO BOT',
   slug='mando-dualsense-edicion-limitada-astro-bot-ps5', name='Mando inalámbrico DualSense edición limitada ASTRO BOT para PS5', short_name='DualSense ASTRO BOT', tag='Edición limitada', src=105.00, stock=5,
   detail_title='La energía de ASTRO', detail_sub='Edición limitada inspirada en el Dual Speeder', measure_title='DualSense ASTRO BOT', measure_sub='Edición limitada · PS5', life_title='DualSense edición limitada ASTRO BOT',
   ben=[['check', 'Diseño ASTRO BOT', 'Toques azules y ojos en el panel táctil.'], ['check', 'Sensación DualSense', 'Háptica y gatillos adaptativos.'], ['box', 'Para coleccionistas', 'Edición limitada.']],
   short='Mando DualSense de edición limitada ASTRO BOT: detalles azules inspirados en el Dual Speeder, ojos de ASTRO en el panel táctil y todas las funciones del DualSense.',
   desc="Siente cada aventura con la energía de ASTRO. Inspirado en el carismático robot de PlayStation, este mando de edición limitada recupera el diseño del Dual Speeder, con detalles azules en mangos y botones y los ojos de ASTRO en el panel táctil." + DS_DESC + "\n\nEdición limitada: unidades sujetas a disponibilidad. Producto provisionalmente agotado en origen: lo reservamos y te avisamos con el plazo de entrega.",
   alt='Mando DualSense edición limitada ASTRO BOT')
ds('m9', 1, 2, 4, [2, 3, 5, 6], 'Edición God of War',
   slug='mando-dualsense-edicion-limitada-god-of-war-20-aniversario-ps5', name='Mando inalámbrico DualSense edición limitada 20.º aniversario de God of War para PS5', short_name='DualSense God of War 20.º aniv.', tag='Edición limitada', src=169.95,
   detail_title='Desata tu ira espartana', detail_sub='Gris ceniza y el tatuaje carmesí de Kratos', measure_title='DualSense God of War', measure_sub='Edición limitada 20.º aniversario', life_title='DualSense God of War 20.º aniversario',
   ben=[['check', 'Diseño de Kratos', 'Gris ceniza y tatuaje carmesí.'], ['check', 'Sensación DualSense', 'Háptica y gatillos adaptativos.'], ['box', 'Para coleccionistas', 'Edición limitada de aniversario.']],
   short='Mando DualSense de edición limitada por los 20 años de God of War, con el gris ceniza y el tatuaje carmesí de Kratos.',
   desc="Celebra dos décadas de God of War con este mando DualSense de edición limitada, con un diseño que recuerda a la piel ceniza y el tatuaje escarlata del Fantasma de Esparta." + DS_DESC + "\n\nEdición limitada: unidades sujetas a disponibilidad.",
   alt='Mando DualSense edición limitada God of War 20.º aniversario')
add('mandos', 'm10', 1, 2, 2, 3, 1, [2, 3, 4],
    [['Tipo', 'Mando pro modular'], ['Sticks', 'Hall-Effect, sin drift'], ['Gatillos', 'Clutch de 5 posiciones'], ['Extras', '4 botones traseros'], ['Compatible', 'PS5, PS4 y PC']],
    [['check', 'Hall', 'Effect'], ['check', '4', 'botones traseros'], ['check', '3', 'perfiles'], ['box', 'Modular', 'Fightpad incluido']],
    [['check', 'Sin drift', 'Sticks Hall-Effect duraderos.'], ['check', 'Modular', 'Fightpad de 6 botones incluido.'], ['box', 'Licencia oficial', 'Para PS5, PS4 y PC.']],
    slug='mando-victrix-pro-bfg-reloaded-blanco-ps5', name='Mando Victrix Pro BFG Reloaded para PS5 (blanco)', short_name='Victrix Pro BFG Reloaded', tag='Mando pro · licencia oficial', src=189.95,
    detail_title='Precisión de nivel profesional', detail_sub='Mando modular con sticks Hall-Effect', measure_title='Victrix Pro BFG Reloaded', measure_sub='Turtle Beach · PS5, PS4 y PC', life_title='Victrix Pro BFG Reloaded blanco', zoom=[0.5, 0.45, 1.4],
    short='Mando competitivo modular Victrix Pro BFG Reloaded de Turtle Beach, con sticks Hall-Effect, Fightpad de 6 botones, 4 botones traseros y licencia oficial PlayStation.',
    desc="El Victrix Pro BFG Reloaded de Turtle Beach es un mando competitivo modular para PS5, PS4 y PC.\n\n- Sticks con tecnología Hall-Effect: precisión sin drift y mayor durabilidad.\n- Tres módulos intercambiables, entre ellos un Fightpad de 6 botones con microinterruptores Kailh para juegos de lucha.\n- Módulo de stick optimizado para shooters.\n- Gatillos Clutch de 5 posiciones con modo de disparo rápido.\n- Cuatro botones traseros asignables y tres perfiles.\n- Licencia oficial PlayStation.",
    alt='Mando Victrix Pro BFG Reloaded blanco para PS5')


# ---------------------------------------------------------------- accesorios
def acc(code, hero, specs_img, detail, measure, benefits_img, extra, specs, measures, ben, **k):
    add('accesorios-ps5', code, hero, specs_img, detail, measure, benefits_img, extra, specs, measures, ben, **k)


acc('a1', 1, 2, 2, 2, 1, [2],
    [['Tipo', 'Estación de carga'], ['Para', 'Mandos DualSense'], ['Capacidad', '2 mandos a la vez'], ['Conexión', 'Encaje por clic'], ['Marca', 'Sony']],
    [['check', '2 mandos', 'a la vez'], ['check', 'Clic', 'sin cables'], ['check', 'USB', 'puertos libres'], ['box', 'Oficial', 'Sony']],
    [['check', 'Carga doble', 'Dos mandos DualSense a la vez.'], ['check', 'Libera puertos USB', 'Carga tan rápida como en la consola.'], ['box', 'Diseño de clic', 'Encájalos y listo.']],
    slug='estacion-de-carga-dualsense-oficial-ps5', name='Estación de carga oficial para mandos DualSense', short_name='Estación de carga DualSense', tag='Oficial Sony', src=29.99,
    detail_title='Tus mandos siempre listos', detail_sub='Carga dos DualSense a la vez', measure_title='Estación de carga DualSense', measure_sub='Para mandos inalámbricos DualSense', life_title='Estación de carga DualSense', zoom=[0.5, 0.5, 1.2],
    short='Estación de carga oficial de Sony para cargar dos mandos DualSense a la vez con un simple clic, sin ocupar los puertos USB de la consola.',
    desc="Carga hasta dos mandos inalámbricos DualSense al mismo tiempo y acóplalos de forma rápida y sencilla con el diseño de clic de la estación.\n\n- Carga dos mandos sin conectarlos a la consola.\n- Se cargan tan rápido como conectados a la PS5, y liberas puertos USB.\n- Diseño de clic: encaja los mandos y déjalos cargar.\n\nLos mandos DualSense se venden por separado.",
    alt='Estación de carga oficial DualSense')
acc('a2', 1, 4, 6, 2, 5, [4, 6, 3],
    [['Tipo', 'Auriculares de botón inalámbricos'], ['Conexión', 'PlayStation Link y Bluetooth'], ['Micrófono', 'Dual con cancelación por IA'], ['Incluye', 'Estuche de carga y cable'], ['Color', 'Midnight Black']],
    [['check', 'PS Link', 'sin pérdidas'], ['check', 'BT', 'Bluetooth'], ['check', 'IA', 'anti-ruido'], ['box', 'Estuche', 'de carga']],
    [['check', 'Audio sin pérdidas', 'Con PlayStation Link.'], ['check', 'Micrófonos con IA', 'Filtran el ruido de fondo.'], ['box', 'Estuche de carga', 'Siempre listos para jugar.']],
    slug='auriculares-pulse-explore-midnight-black', name='Auriculares de botón inalámbricos PULSE Explore Midnight Black', short_name='PULSE Explore Midnight Black', tag='Oficial Sony', src=169.99,
    detail_title='Sonido realista, en casa y fuera', detail_sub='Auriculares de botón oficiales en Midnight Black', measure_title='PULSE Explore Midnight Black', measure_sub='PlayStation Link y Bluetooth', life_title='PULSE Explore Midnight Black', zoom=[0.5, 0.5, 1.3],
    short='Auriculares de botón inalámbricos oficiales PULSE Explore en Midnight Black: audio sin pérdidas con PlayStation Link, Bluetooth y micrófonos con cancelación de ruido por IA.',
    desc="Disfruta del sonido más realista con estilo, en casa y fuera, con los auriculares de botón inalámbricos PULSE Explore en Midnight Black.\n\n- Conexión PlayStation Link con audio sin pérdidas y baja latencia en PS5 y PlayStation Portal.\n- Bluetooth para tu móvil y otros dispositivos.\n- Micrófonos duales con cancelación de ruido mejorada por IA.\n- Estuche de carga a juego, cable USB y adaptador PlayStation Link incluidos.\n- Combinan con PlayStation Portal, cubiertas de PS5 y mandos DualSense en Midnight Black.",
    alt='Auriculares PULSE Explore Midnight Black')
acc('a3', 2, 2, 2, 1, 2, [1],
    [['Tipo', 'Auriculares de botón inalámbricos'], ['Conexión', 'PlayStation Link y Bluetooth'], ['Micrófono', 'Dual con cancelación por IA'], ['Incluye', 'Estuche de carga y cable'], ['Color', 'Blanco']],
    [['check', 'PS Link', 'sin pérdidas'], ['check', 'BT', 'Bluetooth'], ['check', 'IA', 'anti-ruido'], ['box', 'Estuche', 'de carga']],
    [['check', 'Audio sin pérdidas', 'Con PlayStation Link.'], ['check', 'Micrófonos con IA', 'Filtran el ruido de fondo.'], ['box', 'Estuche de carga', 'Llévalos a todas partes.']],
    slug='auriculares-pulse-explore-blanco', name='Auriculares de botón inalámbricos PULSE Explore (blanco)', short_name='PULSE Explore blanco', tag='Oficial Sony', src=169.99,
    detail_title='Audio portátil de primera calidad', detail_sub='Auriculares de botón oficiales de PlayStation', measure_title='PULSE Explore', measure_sub='PlayStation Link y Bluetooth', life_title='Auriculares PULSE Explore', zoom=[0.5, 0.5, 1.3],
    short='Auriculares de botón inalámbricos oficiales PULSE Explore: audio sin pérdidas con PlayStation Link, Bluetooth, micrófonos duales con IA y estuche de carga.',
    desc="Los PULSE Explore ofrecen una experiencia de audio portátil de primera calidad para PS5 y para tu día a día.\n\n- Audio sin pérdidas con PlayStation Link (PS5, PlayStation Portal y PC/Mac con el adaptador).\n- Conexión Bluetooth para el móvil.\n- Micrófonos duales con rechazo de ruido mejorado por IA.\n- Estuche de carga y cable USB incluidos.",
    alt='Auriculares PULSE Explore')
acc('a4', 1, 4, 2, 5, 3, [4, 6, 2, 3],
    [['Tipo', 'Auriculares inalámbricos'], ['Conexión', 'PlayStation Link y Bluetooth'], ['Sonido', 'Transductores magnéticos planos'], ['Audio', 'Ajustados para Audio 3D'], ['Color', 'Blanco']],
    [['check', 'PS Link', 'baja latencia'], ['check', 'BT', 'simultáneo'], ['check', '3D', 'Audio PS5'], ['box', 'Oficial', 'Sony']],
    [['check', 'Sonido de alta fidelidad', 'Bajos profundos y mayor volumen.'], ['check', 'Dos conexiones a la vez', 'PlayStation Link y Bluetooth.'], ['box', 'Audio 3D', 'Ajustados para PS5.']],
    slug='auriculares-inalambricos-playstation-pulse-blanco', name='Auriculares inalámbricos PlayStation PULSE (blanco)', short_name='Auriculares PlayStation PULSE', tag='Novedad · Oficial Sony', src=99.99,
    detail_title='Sonido rico en matices', detail_sub='Transductores magnéticos planos para PS5', measure_title='Auriculares PlayStation PULSE', measure_sub='PlayStation Link y Bluetooth', life_title='Auriculares PlayStation PULSE', zoom=[0.5, 0.45, 1.3],
    short='Auriculares inalámbricos oficiales PlayStation PULSE: transductores magnéticos planos, Audio 3D de PS5 y conexión simultánea PlayStation Link y Bluetooth.',
    desc="Disfruta de un sonido rico en matices y de alta fidelidad, con bajos profundos, mayor volumen y chat de voz simultáneo gracias a las conexiones Bluetooth y PlayStation Link.\n\n- Transductores magnéticos planos personalizados, ajustados para el Audio 3D de PS5.\n- Conexión a varios dispositivos a la vez, sin cambiar manualmente.\n- Atiende llamadas o escucha música por Bluetooth mientras juegas.\n- Auriculares oficiales de PlayStation.",
    alt='Auriculares inalámbricos PlayStation PULSE')
acc('a5', 1, 3, 2, 2, 3, [2, 3],
    [['Tipo', 'Adaptador USB PlayStation Link'], ['Para', 'PULSE Elite y PULSE Explore'], ['Uso', 'PS5, PC y Mac'], ['Audio', 'Sin pérdidas, baja latencia'], ['Marca', 'Sony']],
    [['check', 'PS Link', 'oficial'], ['check', 'PC/Mac', 'compatible'], ['check', 'USB', 'conexión'], ['box', 'Oficial', 'Sony']],
    [['check', 'Cambia de dispositivo', 'Sin desconectar ni mover adaptadores.'], ['check', 'Audio sin pérdidas', 'Conexión ultrarrápida.'], ['box', 'Oficial de Sony', 'Para auriculares PULSE.']],
    slug='adaptador-usb-playstation-link', name='Adaptador USB PlayStation Link', short_name='Adaptador PlayStation Link', tag='Oficial Sony', src=24.99, stock=5,
    detail_title='Tus PULSE en más dispositivos', detail_sub='Adaptador USB PlayStation Link oficial', measure_title='Adaptador PlayStation Link', measure_sub='Para PULSE Elite y PULSE Explore', life_title='Adaptador USB PlayStation Link', zoom=[0.5, 0.5, 1.2],
    short='Adaptador USB oficial PlayStation Link para usar tus auriculares PULSE Elite o PULSE Explore con audio sin pérdidas en PS5, PC o Mac.',
    desc="Varios adaptadores USB PlayStation Link facilitan disfrutar de una conexión de audio ultrarrápida y sin pérdidas en más dispositivos.\n\nEmpareja tus auriculares inalámbricos PULSE Elite o PULSE Explore con dos adaptadores, conecta uno a tu PS5 y otro a tu PC o Mac, y cambia de dispositivo sin desconectar ni mover los adaptadores.\n\nProducto en reserva: te avisamos con el plazo de entrega.",
    alt='Adaptador USB PlayStation Link')
acc('a6', 1, 6, 6, 1, 2, [6, 3, 4, 5],
    [['Tipo', 'Volante con pedales'], ['Force Feedback', 'Hybrid Drive, 3 modos'], ['Pantalla', 'Más de 20 visualizaciones'], ['Pedales', 'Magnéticos, 3 pedales'], ['Compatible', 'PS5, PS4 y PC']],
    [['check', 'FFB', '3 modos'], ['check', '25', 'botones'], ['check', 'Levas', 'magnéticas'], ['box', 'Pedalera', 'incluida']],
    [['check', 'Force Feedback', 'Siente bordillos y derrapes.'], ['check', 'Pantalla integrada', 'Telemetría y ajustes en el volante.'], ['box', 'Licencia oficial', 'Para PS5, PS4 y PC.']],
    slug='volante-thrustmaster-t248-pedales-ps5', name='Volante Thrustmaster T248 con pedales para PS5, PS4 y PC', short_name='Thrustmaster T248', tag='Licencia oficial PlayStation', src=299.99,
    detail_title='Siente cada curva', detail_sub='Force Feedback Hybrid Drive y pantalla integrada', measure_title='Thrustmaster T248 + pedales', measure_sub='Para PS5, PS4 y PC', life_title='Volante Thrustmaster T248', zoom=[0.5, 0.5, 1.15],
    short='Volante de carreras Thrustmaster T248 con pedalera magnética: Force Feedback Hybrid Drive, pantalla con telemetría, 25 botones y licencia oficial para PS5, PS4 y PC.',
    desc="T248 es un volante de carreras con licencia oficial para PlayStation 5 y PlayStation 4, compatible también con PC, pensado para quien busca rendimiento e inmersión.\n\n- Pantalla integrada con más de 20 visualizaciones: ajustes de Force Feedback, ángulo de giro o telemetría (marcha, RPM, mejor vuelta).\n- Force Feedback dinámico con 3 modos preestablecidos, modificables durante la carrera.\n- Sistema Hybrid Drive: hasta un 70 % más de potencia que el T150.\n- 25 botones de acción y levas de cambio magnéticas.\n- Pedalera magnética de 3 pedales incluida.",
    alt='Volante Thrustmaster T248 con pedales')
acc('a7', 1, 4, 2, 3, 5, [2, 4, 5],
    [['Tipo', 'Auriculares gaming con cable'], ['Transductores', 'Nanoclear de 50 mm'], ['Audio', 'Optimizados para Tempest 3D'], ['Comodidad', 'Almohadillas ProSpecs'], ['Color', 'Negro']],
    [['check', '50 mm', 'transductores'], ['check', '3D', 'Tempest'], ['check', 'Gafas', 'compatibles'], ['box', 'Licencia', 'oficial']],
    [['check', 'Sonido detallado', 'Transductores Nanoclear de 50 mm.'], ['check', 'Cómodos', 'Ligeros y aptos para gafas.'], ['box', 'Licencia oficial', 'PlayStation.']],
    slug='auriculares-turtle-beach-atlas-200-negro-ps5', name='Auriculares gaming Turtle Beach Atlas 200 para PS5 (negro)', short_name='Turtle Beach Atlas 200', tag='Licencia oficial PlayStation', src=56.95,
    detail_title='Sonido de nueva generación', detail_sub='Transductores Nanoclear de 50 mm', measure_title='Turtle Beach Atlas 200', measure_sub='Auriculares con cable para PS5', life_title='Turtle Beach Atlas 200', zoom=[0.5, 0.45, 1.3],
    short='Auriculares gaming con cable Turtle Beach Atlas 200 para PS5: transductores Nanoclear de 50 mm optimizados para Tempest 3D y almohadillas aptas para gafas.',
    desc="El Turtle Beach Atlas 200 ofrece audio de alta fidelidad pensado para los jugadores de PS5.\n\n- Transductores Nanoclear de 50 mm para un sonido detallado.\n- Optimizado para Tempest 3D AudioTech, ideal para el audio posicional.\n- Diseño ligero y ergonómico.\n- Almohadillas ProSpecs para usuarios con gafas.\n- Micrófono para chat y conexión con cable.\n- Licencia oficial PlayStation.",
    alt='Auriculares Turtle Beach Atlas 200 negro')
acc('a8', 1, 5, 6, 6, 3, [5, 6, 4],
    [['Tipo', 'Auriculares inalámbricos'], ['Conexión', 'CrossPlay: PS5, PC y Bluetooth'], ['Altavoces', 'Eclipse Dual Drivers 60 mm'], ['Batería', 'Hasta 80 horas'], ['Color', 'Blanco']],
    [['check', '60 mm', 'drivers'], ['check', '80 h', 'batería'], ['check', 'IA', 'micrófono'], ['check', 'BT', 'Bluetooth']],
    [['check', 'CrossPlay', 'Cambia entre PS5, PC y móvil.'], ['check', 'Hasta 80 horas', '15 min de carga = 3 horas.'], ['box', 'Micrófono con IA', 'Cancelación de ruido.']],
    slug='auriculares-turtle-beach-stealth-700-gen-3-blanco-ps5', name='Auriculares inalámbricos Turtle Beach Stealth 700 Gen 3 para PS5 (blanco)', short_name='Turtle Beach Stealth 700 Gen 3', tag='Inalámbricos · 80 h', src=189.95,
    detail_title='Audio de juego al siguiente nivel', detail_sub='Drivers de 60 mm y hasta 80 horas de batería', measure_title='Stealth 700 Gen 3', measure_sub='Turtle Beach · PS5, PS4, PC y móvil', life_title='Turtle Beach Stealth 700 Gen 3', zoom=[0.5, 0.45, 1.3],
    short='Auriculares inalámbricos Turtle Beach Stealth 700 Gen 3 en blanco: audio CrossPlay para PS5, PC y móvil, drivers de 60 mm, micrófono con IA y hasta 80 horas de batería.',
    desc="El Turtle Beach Stealth 700 de tercera generación ofrece una experiencia sonora envolvente y conectividad total.\n\n- Sistema CrossPlay Wireless Audio: alterna entre PS5, PS4, PC y dispositivos Bluetooth sin cambiar cables ni transmisores.\n- Altavoces Eclipse Dual Drivers de 60 mm: bajos potentes y agudos detallados.\n- Micrófono flip-to-mute con cancelación de ruido por IA.\n- Batería de hasta 80 horas con carga rápida (15 minutos = 3 horas).",
    alt='Auriculares Turtle Beach Stealth 700 Gen 3 blanco')
acc('a9', 1, 5, 3, 4, 6, [5, 6, 2],
    [['Tipo', 'Base de carga doble'], ['Para', 'Mandos DualSense'], ['Indicadores', 'LED individuales'], ['Acoplamiento', 'Rápido, sin forzar puertos'], ['Marca', 'DLX']],
    [['check', '2 mandos', 'a la vez'], ['check', 'LED', 'indicadores'], ['check', 'PS5', 'diseño a juego'], ['box', 'Base', 'estable']],
    [['check', 'Carga doble', 'Dos DualSense listos siempre.'], ['check', 'Indicadores LED', 'Estado de carga de un vistazo.'], ['box', 'Diseño PS5', 'Ordena tu setup con estilo.']],
    slug='base-de-carga-dlx-mandos-ps5', name='Base de carga DLX para 2 mandos DualSense', short_name='Base de carga DLX', tag='Carga doble', src=24.99,
    detail_title='Mandos cargados y ordenados', detail_sub='Base de carga doble para DualSense', measure_title='Base de carga DLX', measure_sub='Para 2 mandos DualSense', life_title='Base de carga DLX para PS5', zoom=[0.5, 0.5, 1.2],
    short='Base de carga doble DLX para mandos DualSense, con acoplamiento rápido, indicadores LED individuales y un diseño a juego con PS5.',
    desc="La base de carga DLX es una estación de carga doble para jugadores que buscan una solución elegante y eficiente.\n\n- Carga dos mandos DualSense a la vez.\n- Acoplamiento rápido con un solo gesto, sin desgastar los puertos.\n- Indicadores LED individuales.\n- Estructura robusta y diseño que encaja con las líneas de PS5.\n\nLos mandos se venden por separado.",
    alt='Base de carga DLX para mandos DualSense')
acc('a10', 1, 3, 2, 5, 4, [2, 3, 4],
    [['Tipo', 'Funda de silicona'], ['Compatible', 'PS5 Slim'], ['Diseño', 'Goku y Vegeta Super Saiyan'], ['Protección', 'Golpes, arañazos y polvo'], ['Marca', 'Blade']],
    [['check', 'PS5', 'Slim'], ['check', 'Silicona', 'flexible'], ['check', 'Ventilación', 'libre'], ['box', 'Licencia', 'Dragon Ball']],
    [['check', 'Protección completa', 'Frente a golpes, arañazos y polvo.'], ['check', 'Ajuste preciso', 'Sin tapar la ventilación.'], ['box', 'Estilo Saiyan', 'Goku y Vegeta en tu consola.']],
    slug='funda-silicona-dragon-ball-ps5-slim', name='Funda de silicona Dragon Ball para PS5 Slim (Goku y Vegeta)', short_name='Funda Dragon Ball PS5 Slim', tag='Licencia oficial', src=29.99,
    detail_title='Energía Saiyan para tu PS5 Slim', detail_sub='Goku y Vegeta en plena transformación', measure_title='Funda Dragon Ball', measure_sub='Silicona para PS5 Slim', life_title='Funda Dragon Ball para PS5 Slim', zoom=[0.5, 0.5, 1.2],
    short='Funda de silicona con licencia Dragon Ball para PS5 Slim: protege la consola de golpes, arañazos y polvo con Goku y Vegeta en modo Super Saiyan.',
    desc="Protección y energía Saiyan para tu PS5 Slim. Esta funda de silicona flexible protege la consola frente a golpes, arañazos y polvo con un diseño protagonizado por Goku y Vegeta en plena transformación Super Saiyan.\n\n- Silicona flexible de alta calidad.\n- Ajuste preciso para PS5 Slim, sin interferir con la ventilación.\n- Superficie antideslizante para mayor estabilidad.\n- Licencia oficial Dragon Ball.",
    alt='Funda de silicona Dragon Ball para PS5 Slim')

json.dump(P, open(os.path.join(ROOT, 'products.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
json.dump(S, open(os.path.join(ROOT, 'seeder.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print(len(P), [(p['slug'], p['price'], 6 + len(p['extra'])) for p in P])
