import json, os, sys
from decimal import Decimal, ROUND_HALF_UP
ROOT = os.path.dirname(os.path.abspath(__file__))
GLOW = os.path.join(ROOT, 'ps5-glow-scene.jpg')
def p75(v): return float((Decimal(str(v)) * Decimal('0.75')).quantize(Decimal('0.01'), ROUND_HALF_UP))
def eur(v): return f'{v:,.2f}'.replace(',', 'X').replace('.', ',').replace('X', '.') + ' €'
P = []
SPECS = [['Pantalla', 'LCD 8" Full HD 1080p · 60 fps'], ['Controles', 'DualSense: háptica y gatillos adaptativos'], ['Conexión', 'Wi-Fi (mín. 5 Mb/s, rec. 15 Mb/s)'], ['Peso', '540 g'], ['Requiere', 'Consola PS5 y Wi-Fi']]
MEAS = [['ruler', '8"', 'pantalla LCD'], ['check', '1080p', '60 fps'], ['box', '540 g', 'peso'], ['check', 'USB-C', 'carga']]
BEN = [['check', 'Juega sin la tele', 'Tu PS5 en cualquier estancia de casa.'], ['check', 'Sensación DualSense', 'Háptica y gatillos adaptativos integrados.'],
       ['box', 'Ligero: 540 g', 'Cómodo para sesiones largas.'], ['truck', 'Envío gratis', 'Entrega a domicilio en la Península.']]
COMMON = dict(cat='consolas', detail_tag='Detalle real del producto', why='¿Por qué elegir PlayStation Portal?', specs=SPECS, measures=MEAS, benefits=BEN,
              measure_title='Pantalla de 8" Full HD', measure_sub='Juega a tu PS5 por Wi-Fi desde cualquier habitación', scene=GLOW,
              detail_title='Controles DualSense integrados', detail_sub='Retroalimentación háptica y gatillos adaptativos', zoom=[0.2, 0.5, 2.0],
              life_title='Tu PS5, en la palma de tu mano', life_sub='Reproductor remoto oficial de Sony')
def add(**k):
    k = {**COMMON, **k}
    k.setdefault('measure_focus', [0.5, 0.5]); k.setdefault('img', {})
    k['price'] = p75(k['src']); k['price_tag'] = eur(k['price'])
    P.append(k)
add(slug='playstation-portal-reproductor-remoto-blanco', name='PlayStation Portal reproductor remoto (blanco)', short_name='PlayStation Portal blanco', tag='Pantalla 8" · 1080p',
    src=249.99, srcs=['pw-1.jpg'], img={'specs': 'pw-3.jpg', 'detail': 'pw-3.jpg', 'measure': 'pw-4.jpg', 'benefits': 'pw-2.jpg'}, extra=['pw-4.jpg', 'pw-5.jpg', 'pw-6.jpg', 'pw-2.jpg'])
add(slug='playstation-portal-reproductor-remoto-negro-medianoche', name='PlayStation Portal reproductor remoto (negro medianoche)', short_name='PlayStation Portal negro medianoche', tag='Midnight Black · 8"',
    src=249.99, srcs=['pb-1.jpg'], img={'specs': 'pb-2.jpg', 'detail': 'pb-2.jpg', 'measure': 'pb-3.jpg', 'benefits': 'pb-3.jpg'}, extra=['pb-2.jpg', 'pb-3.jpg', 'pb-5.jpg'])
json.dump(P, open(os.path.join(ROOT, 'products.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print(len(P), [(p['slug'], p['price']) for p in P])

# --- PS5 Pro (Sony PlayStation Direct; user approved 3 x 299,99 => 899,99 € on 2026-12-08) ---
P.clear()
COMMON.update(why='¿Por qué elegir PS5 Pro?', life_title='El máximo rendimiento de PlayStation', life_sub='Trazado de rayos avanzado y PSSR', scene=GLOW)
add(slug='consola-playstation-5-pro-2-tb', name='Consola PlayStation 5 Pro 2 TB (edición digital)', short_name='PS5 Pro 2 TB', tag='2 TB · 4K · 120 Hz',
    src=899.99, srcs=['proc-4.jpg'], img={'specs': 'proc-1.jpg', 'detail': 'proc-4.jpg', 'measure': 'proc-2.jpg', 'benefits': 'proc-3.jpg'},
    extra=['proc-1.jpg', 'proc-3.jpg', 'proc-5.jpg'], zoom=[0.35, 0.45, 1.8],
    specs=[['Almacenamiento', 'SSD de 2 TB'], ['Formato', 'Digital, sin lector de discos'], ['Imagen', 'PSSR · trazado de rayos · 4K'], ['Pantallas', 'Compatible 60 Hz y 120 Hz'], ['Modelo', 'CFI-7021 · incluye DualSense']],
    detail_title='Potencia de nueva generación', detail_sub='Trazado de rayos avanzado y resolución mejorada con IA (PSSR)',
    measure_title='Aprox. 388 × 89 × 216 mm', measure_sub='Alto × ancho × fondo · unos 3,1 kg',
    measures=[['box', '2 TB', 'SSD'], ['ruler', '388 mm', 'alto'], ['check', '120 Hz', 'compatible'], ['box', '3,1 kg', 'peso']],
    benefits=[['check', 'Imagen más nítida', 'PSSR: resolución mejorada con IA en TV 4K.'], ['check', 'Más fluidez', 'Fotogramas altos y estables a 60 y 120 Hz.'],
              ['box', '2 TB de SSD', 'Espacio de sobra para tu biblioteca.'], ['truck', 'Envío gratis', 'Entrega a domicilio en la Península.']])
json.dump(P, open(os.path.join(ROOT, 'products.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print(len(P), [(p['slug'], p['price']) for p in P])
