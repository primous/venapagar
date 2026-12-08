import json, os
from decimal import Decimal, ROUND_HALF_UP
ROOT = os.path.dirname(os.path.abspath(__file__))
GLOW = 'C:/xampp/htdocs/venapagar/scripts/product-images/ps5/ps5-glow-scene.jpg'
def p75(v): return float((Decimal(str(v)) * Decimal('0.75')).quantize(Decimal('0.01'), ROUND_HALF_UP))
def eur(v): return f'{v:,.2f}'.replace(',', 'X').replace('.', ',').replace('X', '.') + ' €'
P = []
BASE = dict(cat='juegos', detail_tag='Imagen real del juego', scene=GLOW, zoom=[0.5, 0.5, 1.05], measure_focus=[0.5, 0.5],
            life_sub='Envío gratis a domicilio · Península')
def add(p, cover, shots, pegi, fmt, genre, dev, players, ben, **k):
    k = {**BASE, **k}
    k['srcs'] = [f'{p}-1{cover}']
    s = [f'{p}-{i}.jpg' for i in shots]
    k['img'] = {'specs': k['srcs'][0], 'detail': s[0], 'measure': s[1 % len(s)], 'benefits': s[-1]}
    k['extra'] = k.get('extra', s[1:4] if len(s) > 1 else s)
    rows = [['Plataforma', 'PS5'], ['Formato', fmt], ['Género', genre], ['Desarrollo', dev]]
    if pegi: rows.append(['Clasificación', f'PEGI {pegi}'])
    else: rows.append(['Jugadores', players])
    k['specs'] = rows
    k['measure_title'] = k.get('measure_title', k['short_name'])
    k['measure_sub'] = k.get('measure_sub', f'{genre} · {dev}')
    k['measures'] = [['check', 'PS5', 'plataforma'], ['box', fmt.split(' ')[0], 'formato'], ['check', f'PEGI {pegi}' if pegi else players, 'edad' if pegi else 'jugadores'], ['check', players, 'jugadores'] if pegi else ['check', 'Exclusivo', 'de PS5']]
    k['benefits'] = ben + [['truck', 'Envío gratis', 'Entrega a domicilio en la Península.']]
    k['why'] = k.get('why', '¿Por qué elegir este juego?')
    k['price'] = p75(k['src']); k['price_tag'] = eur(k['price']); P.append(k)
add('gy', '.jpg', [3, 4, 5, 2], 18, 'Disco PS5', 'Acción y aventura', 'Sucker Punch', '1 jugador',
    [['check', 'Mundo abierto', 'Explora los paisajes de Ezo en 1603.'], ['check', 'Historia de venganza', 'Vive la aventura de Atsu.'], ['box', 'Combate con katana', 'Duelos y armas a distancia.']],
    slug='ghost-of-yotei-ps5', name='Ghost of Yōtei PS5', short_name='Ghost of Yotei', tag='PS5 · Edición estándar', src=60.98,
    detail_title='Un viaje de venganza en el Japón de 1603', detail_sub='La nueva aventura de Sucker Punch Productions', life_title='Ghost of Yotei para PS5')
add('ds', '.jpg', [2, 4, 5, 3, 6, 7], 18, 'Disco PS5', 'Acción y aventura', 'Kojima Productions', '1 jugador',
    [['check', 'Lo nuevo de Kojima', 'La secuela de Death Stranding.'], ['check', 'Nuevos territorios', 'Un viaje más allá de las UCA.'], ['box', 'Mundo vivo', 'Paisajes y amenazas cambiantes.']],
    slug='death-stranding-2-on-the-beach-ps5', name='Death Stranding 2: On the Beach PS5', short_name='Death Stranding 2', tag='PS5 · Hideo Kojima', src=64.99,
    detail_title='¿Deberíamos haber conectado?', detail_sub='Sam Porter Bridges vuelve en una nueva expedición', life_title='Death Stranding 2 para PS5')
add('gt', '.jpg', [4, 2, 3, 5], 3, 'Disco PS5', 'Conducción', 'Polyphony Digital', '1-2',
    [['check', 'Simulación real', 'Física y conducción de referencia.'], ['check', 'Trazado de rayos', 'Gráficos HDR ultrarrealistas.'], ['box', 'Volantes compatibles', 'Juega con tu equipo de simulación.']],
    slug='gran-turismo-7-ps5', name='Gran Turismo 7 PS5', short_name='Gran Turismo 7', tag='PS5 · Simulación', src=46.74,
    detail_title='The Real Driving Simulator', detail_sub='Compra, tunea y compite con cientos de coches', life_title='Gran Turismo 7 para PS5')
add('wo', '.jpg', [2, 5, 6, 3, 4], None, 'Disco PS5', 'Acción y aventura', 'Insomniac Games', '1 jugador',
    [['check', 'Combate brutal', 'Garras de adamantium y furia de Lobezno.'], ['check', 'Thriller oscuro', 'Descubre el pasado de Logan.'], ['box', 'De Canadá a Tokio', 'Un viaje por escenarios variados.']],
    slug='marvel-lobezno-ps5', name='Marvel: Lobezno PS5', short_name='Marvel: Lobezno', tag='Exclusivo PS5', src=66.75,
    detail_title='Lobezno en su versión más salvaje', detail_sub='De los creadores de Marvel’s Spider-Man', life_title='Marvel: Lobezno para PS5')
add('nba', '.jpg', [2, 3, 4, 5, 6], 3, 'Disco PS5', 'Deportes', '2K', 'Online',
    [['check', 'Baloncesto NBA', 'Plantillas y estrellas de la NBA y la WNBA.'], ['check', 'Reacondicionado', 'Estado seminuevo, revisado.'], ['box', 'Precio mínimo', 'Ahorra frente al juego nuevo.']],
    slug='nba-2k26-ps5-reacondicionado', name='NBA 2K26 PS5 (reacondicionado, estado seminuevo)', short_name='NBA 2K26 reacondicionado', tag='Reacondicionado · seminuevo', src=17.80,
    detail_title='Vive la NBA desde la pista', detail_sub='Unidad reacondicionada en estado seminuevo', life_title='NBA 2K26 para PS5', why='¿Por qué elegir NBA 2K26?')
add('bd', '.jpg', [2, 7, 5, 3, 4, 6], 16, 'Disco PS5', 'Acción y sigilo', 'IO Interactive', '1 jugador',
    [['check', 'El origen de Bond', 'Un joven James Bond se convierte en 007.'], ['check', 'Libertad de acción', 'Sigilo, ingenio o acción directa.'], ['box', 'De los creadores de Hitman', 'Firmado por IO Interactive.']],
    slug='007-first-light-ps5', name='007 First Light PS5', short_name='007 First Light', tag='PS5 · James Bond', src=62.99,
    detail_title='Gánate el número 007', detail_sub='Una historia original del joven James Bond', life_title='007 First Light para PS5')
add('sm', '.jpg', [3, 4, 5, 2], 16, 'Código digital', 'Acción y aventura', 'Insomniac Games', '1 jugador',
    [['check', 'Estatuilla de 48 cm', 'Peter Parker, Miles Morales y Venom.'], ['check', 'SteelBook incluido', 'Exhibidor SteelBook de coleccionista.'], ['box', 'Juego completo', 'Código del juego y contenido Deluxe.']],
    slug='marvels-spider-man-2-edicion-coleccionista-ps5', name="Marvel's Spider-Man 2 Edición de Coleccionista PS5", short_name="Spider-Man 2 Coleccionista", tag='Edición de Coleccionista', src=149.99,
    detail_title='Ser mejores. Juntos.', detail_sub='Peter Parker y Miles Morales frente a Venom', life_title="Marvel's Spider-Man 2 Edición de Coleccionista",
    measure_title='Caja aprox. 340 × 440 × 370 mm', measure_sub='Alto × ancho × fondo · unos 5,5 kg', extra=['sm-2.jpg', 'sm-3.jpg', 'sm-5.jpg'])
add('at', '.webp', [2], 16, 'Disco PS5', 'Recopilatorio retro', 'Digital Eclipse', '1-2',
    [['check', 'Historia jugable', 'Juegos, vídeos y entrevistas de Atari.'], ['check', 'Edición Expandida', '39 juegos más y dos nuevas líneas temporales.'], ['box', 'Clásicos y joyas', 'De los arcades a las consolas.']],
    slug='atari-50-the-anniversary-celebration-edicion-expandida-ps5', name='Atari 50: The Anniversary Celebration Edición Expandida PS5', short_name='Atari 50 Edición Expandida', tag='PS5 · Clásicos retro', src=14.99,
    detail_title='50 años de videojuegos', detail_sub='Un museo jugable de la historia de Atari', life_title='Atari 50 Edición Expandida para PS5', extra=['at-2.jpg'])
add('tk', '.jpg', [2, 3, 4], 12, 'Disco PS5', 'Lucha', 'Arc System Works', '1-2',
    [['check', 'Equipos de 4', 'Combates por equipos con cambios en directo.'], ['check', '20 personajes', 'Héroes y villanos de Marvel desde el lanzamiento.'], ['box', 'Estilo anime', 'Por los creadores de Guilty Gear.']],
    slug='marvel-tokon-fighting-souls-ps5', name='Marvel Tōkon: Fighting Souls PS5', short_name='Marvel Tokon: Fighting Souls', tag='PS5 · Lucha 4 vs 4', src=47.95,
    detail_title='Lucha por equipos de cuatro', detail_sub='El combate no acaba hasta que caen los cuatro', life_title='Marvel Tokon: Fighting Souls para PS5')
json.dump(P, open(os.path.join(ROOT, 'products.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print([(p['slug'], p['price'], 6 + len(p['extra'])) for p in P])
