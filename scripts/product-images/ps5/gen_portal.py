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
