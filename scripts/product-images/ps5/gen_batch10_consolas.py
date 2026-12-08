import json, os
from decimal import Decimal, ROUND_HALF_UP
ROOT = os.path.dirname(os.path.abspath(__file__))
GLOW = 'C:/xampp/htdocs/venapagar/scripts/product-images/ps5/ps5-glow-scene.jpg'
def p75(v): return float((Decimal(str(v)) * Decimal('0.75')).quantize(Decimal('0.01'), ROUND_HALF_UP))
def eur(v): return f'{v:,.2f}'.replace(',', 'X').replace('.', ',').replace('X', '.') + ' €'
P = []
PRO = dict(cat='consolas', detail_tag='Detalle real del producto', why='¿Por qué elegir este pack PS5 Pro?', scene=GLOW,
    life_title='El máximo rendimiento de PlayStation', life_sub='Trazado de rayos avanzado y PSSR',
    specs=[['Almacenamiento', 'SSD de 2 TB'], ['Formato', 'Digital, sin lector de discos'], ['Imagen', 'PSSR · trazado de rayos · 4K'], ['Pantallas', 'Compatible 60 Hz y 120 Hz'], ['Incluye', 'Mando DualSense']],
    detail_title='Potencia de nueva generación', detail_sub='Trazado de rayos avanzado y resolución mejorada con IA (PSSR)', zoom=[0.35, 0.45, 1.8],
    measure_title='Aprox. 388 × 89 × 216 mm', measure_sub='Alto × ancho × fondo · unos 3,1 kg', measure_focus=[0.5, 0.5],
    measures=[['box', '2 TB', 'SSD'], ['ruler', '388 mm', 'alto'], ['check', '120 Hz', 'compatible'], ['box', '3,1 kg', 'peso']])
def add(base, **k):
    k = {**base, **k}; k['price'] = p75(k['src']); k['price_tag'] = eur(k['price']); P.append(k)
def pro_ben(item, item_txt):
    return [['check', 'Imagen más nítida', 'PSSR: resolución mejorada con IA en TV 4K.'], ['check', item, item_txt],
            ['box', '2 TB de SSD', 'Espacio de sobra para tu biblioteca.'], ['truck', 'Envío gratis', 'Entrega a domicilio en la Península.']]
pimg = lambda pk: {'specs': 'proc-1.jpg', 'detail': 'proc-4.jpg', 'measure': 'proc-2.jpg', 'benefits': pk}
add(PRO, slug='pack-ps5-pro-2-tb-final-fantasy-xvi-auriculares-victrix-gambit', name='Pack PS5 Pro 2 TB + Final Fantasy XVI + auriculares Victrix Gambit',
    short_name='PS5 Pro + FF XVI + Victrix Gambit', tag='Pack · juego + auriculares', src=869.99, srcs=['pk-ff.webp'], img=pimg('pk-ff.webp'),
    extra=['proc-3.jpg', 'proc-5.jpg', 'xl-pro.webp'], benefits=pro_ben('Juego y auriculares', 'Final Fantasy XVI y auriculares inalámbricos.'))
add(PRO, slug='pack-ps5-pro-2-tb-elden-ring-shadow-of-the-erdtree', name='Pack PS5 Pro 2 TB + Elden Ring: Shadow of the Erdtree',
    short_name='PS5 Pro + Elden Ring', tag='Pack · Elden Ring', src=849.99, srcs=['pk-elden.webp'], img=pimg('pk-elden.webp'),
    extra=['proc-3.jpg', 'proc-5.jpg', 'xl-pro.webp'], benefits=pro_ben('Elden Ring incluido', 'Shadow of the Erdtree Edition.'))
add(PRO, slug='pack-ps5-pro-2-tb-dragon-ball-sparking-zero', name='Pack PS5 Pro 2 TB + Dragon Ball: Sparking! Zero',
    short_name='PS5 Pro + Dragon Ball: Sparking! Zero', tag='Pack · Dragon Ball', src=849.99, srcs=['pk-dbz.webp'], img=pimg('pk-dbz.webp'),
    extra=['proc-3.jpg', 'proc-5.jpg', 'xl-pro.webp'], benefits=pro_ben('Juego incluido', 'Dragon Ball: Sparking! Zero.'))
add(PRO, slug='pack-ps5-pro-2-tb-auriculares-victrix-gambit', name='Pack PS5 Pro 2 TB + auriculares inalámbricos Victrix Gambit',
    short_name='PS5 Pro + Victrix Gambit', tag='Pack · auriculares', src=849.99, srcs=['pk-victrix.webp'], img=pimg('pk-victrix.webp'),
    extra=['proc-3.jpg', 'proc-5.jpg', 'xl-pro.webp'], benefits=pro_ben('Auriculares incluidos', 'Victrix Gambit inalámbricos.'))
SLIM = dict(cat='consolas', detail_tag='Detalle real del producto', why='¿Por qué elegir PS5 Slim?', scene=GLOW,
    life_title='Juega a lo grande en PS5', life_sub='Con lector de discos Ultra HD Blu-ray',
    specs=[['Almacenamiento', 'SSD de 1 TB'], ['Lector', 'Ultra HD Blu-ray (discos)'], ['Imagen', '4K · hasta 120 fps · HDR'], ['Mando', 'DualSense incluido'], ['Conexión', 'Wi-Fi 6 · Bluetooth 5.1']],
    detail_title='Diseño Slim, más compacto', detail_sub='La misma potencia de PS5 en un formato más pequeño', zoom=[0.5, 0.45, 1.6],
    measure_title='Aprox. 358 × 96 × 216 mm', measure_sub='Alto × ancho × fondo · unos 3,2 kg', measure_focus=[0.5, 0.5],
    measures=[['box', '1 TB', 'SSD'], ['check', 'Blu-ray', 'Ultra HD'], ['check', '4K', '120 fps'], ['box', '3,2 kg', 'peso']],
    benefits=[['check', 'Juegos en disco y digitales', 'Lector Ultra HD Blu-ray integrado.'], ['check', 'Carga ultrarrápida', 'SSD de 1 TB de alta velocidad.'],
              ['box', 'Sensación DualSense', 'Háptica y gatillos adaptativos.'], ['truck', 'Envío gratis', 'Entrega a domicilio en la Península.']])
add(SLIM, slug='consola-ps5-slim-1-tb-lector-chassis-e', name='Consola PS5 Slim 1 TB con lector de discos (Chassis E)',
    short_name='PS5 Slim 1 TB Chassis E', tag='1 TB · con lector', src=649.99, srcs=['e-1505-1.jpg'],
    img={'specs': 'e-1540-1.jpg', 'detail': 'e-1520-3.jpg', 'measure': 'e-1520-2.jpg', 'benefits': 'e-1505-1.jpg'}, extra=['e-1520-2.jpg', 'e-1520-1.jpg', 'e-1520-3.jpg'])
add(SLIM, slug='consola-ps5-slim-1-tb-lector-chassis-d', name='Consola PS5 Slim 1 TB con lector de discos (Chassis D)',
    short_name='PS5 Slim 1 TB Chassis D', tag='1 TB · con lector', src=549.99, srcs=['d-1507-1.jpg'],
    img={'specs': 'd-1507-1.jpg', 'detail': 'd-1520-1.jpg', 'measure': 'd-1520-1.jpg', 'benefits': 'd-1507-1.jpg'}, extra=['d-1520-3.jpg', 'd-1520-2.jpg', 'd-1520-1.jpg'])
json.dump(P, open(os.path.join(ROOT, 'products.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print([(p['slug'], p['price']) for p in P])
