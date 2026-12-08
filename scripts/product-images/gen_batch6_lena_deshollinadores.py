"""Batch 6 (deshollinadores + leña en saco): products.json + PHP seeder entries (positions 88-94)."""
import json, os, sys
from decimal import Decimal, ROUND_HALF_UP
sys.stdout.reconfigure(encoding='utf-8')
ROOT = os.path.dirname(os.path.abspath(__file__))
O = os.path.join(ROOT, 'orig')
MODE = sys.argv[1] if len(sys.argv) > 1 else 'json'


def p75(v):
    return float((Decimal(str(v)) * Decimal('0.75')).quantize(Decimal('0.01'), ROUND_HALF_UP))


def eur(v):
    return f'{v:,.2f}'.replace(',', 'X').replace('.', ',').replace('X', '.') + ' €'


SC_FIRE = 'estufa-lacunza-fuego.jpg'
SC_HOME = 'estufa-lacunza-como-casa.jpg'
SC_MOD = 'estufa-moderna.jpg'
SC_CHIM = 'real-lena-almendro-chimenea.jpg'
SC_BBQ = 'real-lena-almendro-barbacoa.jpg'

SAFETY = ("\n\nProducto químico: lee y sigue siempre las instrucciones de uso y las advertencias de seguridad del envase, y mantenlo fuera del alcance de los niños. "
          "El deshollinador ayuda a mantener el conducto, pero no sustituye a la limpieza periódica por un profesional.")
STORE = "\n\nGuarda la leña en un lugar seco, cubierto y ventilado para que conserve todo su poder calorífico."

P = []


def add(**k):
    k.setdefault('zoom', [0.5, 0.5, 1.6])
    k.setdefault('measure_focus', [0.5, 0.5])
    k.setdefault('extra', [])
    k.setdefault('img', {})
    k.setdefault('stock', 100)
    k['price'] = p75(k['src'])
    k['price_tag'] = eur(k['price'])
    k.setdefault('options', [(k['label'], k['weight'], k['price'], float(k['src']), k['stock'])])
    P.append(k)


DESH = dict(cat='accesorios', detail_tag='Detalle real del producto', why='¿Por qué usar un deshollinador?')
DESH_BEN = [['flame', 'Menos hollín', 'Ayuda a eliminar el hollín acumulado en el conducto.'],
            ['check', 'Más seguridad', 'Reduce el riesgo de fuego de chimenea.'],
            ['box', 'Fácil de usar', 'Se quema en el hogar, sin herramientas ni obras.'],
            ['truck', 'Uso versátil', 'Chimeneas, estufas, hornos y calderas.']]

# 1 Obramat - Cartucho deshollinador
add(slug='cartucho-deshollinador-chimeneas-calderas', name='Cartucho deshollinador para chimeneas, hornos y calderas', short_name='Cartucho deshollinador',
    tag='Limpieza de conductos', src=3.00, weight=0.16, label='1 cartucho', srcs=['ob1-1.jpg'],
    img={'detail': 'ob1-4.jpg', 'measure': 'ob1-3.jpg', 'benefits': 'ob1-2.jpg', 'specs': 'ob1-2.jpg'}, extra=['ob1-2.jpg'], zoom=[0.5, 0.5, 1.3], **DESH,
    specs=[['Uso', 'Chimeneas, hornos y calderas'], ['Composición', 'Nitratos alcalinos y celulosa vegetal'], ['Formato', 'Cartucho individual'],
           ['Función', 'Limpieza de hollín'], ['Venta', 'Por unidad']],
    detail_title='Cartucho de limpieza química', detail_sub='Nitratos alcalinos y celulosa vegetal',
    measure_title='Cartucho individual', measure_sub='Para mantener el conducto limpio',
    measures=[['flame', 'Hollín', 'limpieza'], ['check', '1', 'cartucho'], ['box', 'Fácil', 'de usar'], ['truck', '3 usos', 'chimenea · horno']],
    benefits=DESH_BEN, scene=SC_CHIM, life_title='Un conducto limpio, un fuego más seguro', life_sub='Chimeneas, hornos y calderas',
    short='Cartucho deshollinador para la limpieza de chimeneas, hornos y calderas, a base de nitratos alcalinos y celulosa vegetal. Venta por unidad.',
    desc=("Cartucho deshollinador indicado para la limpieza de chimeneas, hornos, calderas y otros conductos de humo. "
          "Está compuesto a base de nitratos alcalinos y celulosa vegetal, que ayudan a desprender el hollín acumulado.\n\n"
          "Un gesto sencillo para mantener el tiro de tu chimenea y reducir el riesgo de fuego de chimenea." + SAFETY))

# 2 Obramat - Cartucho deshollinador 160 g
add(slug='cartucho-deshollinador-160-g', name='Cartucho deshollinador 160 g', short_name='Cartucho deshollinador 160 g',
    tag='160 g · 32,5 cm', src=4.15, weight=0.16, label='1 cartucho de 160 g', srcs=['ob1-2.jpg'],
    img={'detail': 'ob2-4.jpg', 'measure': 'ob1-3.jpg', 'benefits': 'ob1-1.jpg', 'specs': 'ob1-1.jpg'}, extra=['ob1-1.jpg'], zoom=[0.5, 0.5, 1.3], **DESH,
    specs=[['Peso', '160 g'], ['Longitud', 'Aprox. 32,5 cm'], ['Uso', 'Chimeneas, calderas, hornos de leña'], ['Función', 'Limpieza de hollín'], ['Venta', 'Por unidad']],
    detail_title='Cartucho de 160 g', detail_sub='Para chimeneas, calderas y hornos de leña',
    measure_title='Cartucho de 32,5 cm', measure_sub='160 g, fácil de colocar en el hogar',
    measures=[['box', '160 g', 'peso'], ['ruler', '32,5 cm', 'largo'], ['flame', 'Hollín', 'limpieza'], ['check', '1', 'unidad']],
    benefits=DESH_BEN, scene=SC_FIRE, life_title='Mantén tu chimenea a punto', life_sub='Chimeneas, calderas y hornos de leña',
    short='Cartucho deshollinador de 160 g (aprox. 32,5 cm) para chimeneas, calderas y hornos de leña. Ayuda a eliminar el hollín del conducto.',
    desc=("Cartucho deshollinador de 160 g y unos 32,5 cm de largo para chimeneas, calderas, hornos de leña y otros aparatos de combustión.\n\n"
          "Ayuda a desprender el hollín acumulado en el conducto, mejora el tiro y reduce el riesgo de fuego de chimenea." + SAFETY))

# 3 Obramat - Leño deshollinador 1 kg
add(slug='leno-deshollinador-1-kg', name='Leño deshollinador 1 kg para chimeneas y estufas', short_name='Leño deshollinador 1 kg',
    tag='Leño de limpieza · 1 kg', src=6.60, weight=1, label='1 leño de 1 kg', srcs=['ob3-1.jpg'],
    img={'detail': 'ob3-3.jpg', 'benefits': 'ob3-3.jpg'}, extra=['ob3-3.jpg'], zoom=[0.5, 0.4, 1.4], **DESH,
    specs=[['Peso', '1 kg'], ['Acción', 'Deshollinado por catálisis'], ['Composición', 'Combustible + deshollinador químico'],
           ['Envoltorio', 'Papel, fácil de encender'], ['Uso', 'Leña y carbón']],
    detail_title='Elimina los hollines', detail_sub='Reduce los riesgos de fuego de chimenea',
    measure_title='Leño de 1 kg', measure_sub='Envuelto en papel: se enciende y se manipula limpio',
    measures=[['box', '1 kg', 'peso'], ['flame', 'Catálisis', 'acción'], ['check', 'Papel', 'envoltorio'], ['truck', 'Leña', 'y carbón']],
    benefits=[['flame', 'Acción por catálisis', 'Desprende el hollín mientras arde.'], ['check', 'Más seguridad', 'Reduce el riesgo de fuego de chimenea.'],
              ['box', 'Manejo limpio', 'Envuelto en papel que facilita el encendido.'], ['truck', 'Todos los conductos', 'Para chimeneas y estufas de leña o carbón.']],
    scene=SC_HOME, life_title='Limpia tu chimenea mientras arde', life_sub='Chimeneas y estufas de leña y carbón',
    short='Leño deshollinador de 1 kg: tronco combustible con deshollinador químico que actúa por catálisis, envuelto en papel para un encendido fácil y limpio.',
    desc=("Leño deshollinador por catálisis de 1 kg: un tronco compuesto de material combustible y un deshollinador químico que, al arder, ayuda a eliminar los hollines del conducto "
          "y reduce los riesgos de fuego de chimenea.\n\n"
          "Va envuelto en papel, que facilita su encendido y permite un manejo limpio del producto. Apto para chimeneas y estufas de leña y carbón." + SAFETY))

WOOD = dict(cat='lena')

# 4 El Corte Inglés - Saco leña de encina 48 l
add(slug='saco-lena-de-encina-48-l', name='Saco de leña de encina 48 l (aprox. 20 kg)', short_name='Saco de leña de encina 48 l',
    tag='Encina · 48 l', src=12.55, weight=20, label='Saco de 48 l (aprox. 20 kg)', srcs=['eci4-1.jpg'], zoom=[0.5, 0.45, 1.4], **WOOD,
    specs=[['Madera', 'Encina'], ['Formato', 'Saco de 48 litros'], ['Peso', 'Aprox. 20 kg'], ['Troncos', 'De diámetros variados'], ['Uso', 'Chimeneas, estufas y barbacoas']],
    detail_title='Leña de encina en saco', detail_sub='Troncos de diámetros variados',
    measure_title='Saco de 48 litros', measure_sub='Unos 20 kg de leña de encina',
    measures=[['box', '48 l', 'saco'], ['box', '20 kg', 'aprox.'], ['leaf', 'Encina', 'madera'], ['flame', 'Alto', 'poder calorífico']],
    benefits=[['flame', 'Gran poder calorífico', 'La encina es una de las leñas que más calientan.'], ['check', 'Brasa duradera', 'Combustión lenta y constante.'],
              ['box', 'Saco manejable', 'Fácil de llevar y de guardar.'], ['leaf', 'Uso versátil', 'Chimenea, estufa o barbacoa.']],
    scene=SC_CHIM, life_title='Encina para tu chimenea', life_sub='Chimeneas, estufas y barbacoas',
    short='Saco de 48 litros con unos 20 kg de leña de encina en troncos de diámetros variados. Gran poder calorífico y brasa duradera.',
    desc=("Saco de leña de encina de 48 litros, con unos 20 kg de troncos de diámetros variados.\n\n"
          "La encina es una de las leñas más valoradas: madera dura, con gran poder calorífico, combustión lenta y brasas muy duraderas. "
          "Ideal para chimeneas, estufas de leña y barbacoas." + STORE))

# 7 Leroy Merlin - Saco de leña 8 kg
add(slug='saco-lena-de-encina-ecologica-8-kg', name='Saco de leña de encina ecológica 8 kg', short_name='Saco de leña de encina 8 kg',
    tag='Encina · 8 kg', src=8.79, weight=8, label='Saco de 8 kg', srcs=['lm7-1.jpg'], zoom=[0.5, 0.45, 1.5], **WOOD,
    specs=[['Madera', 'Encina, 100 % natural'], ['Peso', '8 kg'], ['Humedad', '25 %'], ['Cenizas', '2,5 %'], ['Origen', 'España']],
    detail_title='Leña ecológica de encina', detail_sub='Combustión lenta y constante',
    measure_title='Saco de 8 kg', measure_sub='Medidas: 41 × 54 × 17 cm',
    measures=[['box', '8 kg', 'por saco'], ['drop', '25 %', 'humedad'], ['leaf', '2,5 %', 'cenizas'], ['check', 'ES', 'origen']],
    benefits=[['flame', 'Alto poder calorífico', 'Combustión lenta y constante.'], ['leaf', '100 % natural', 'Sin sustancias peligrosas.'],
              ['box', 'Formato práctico', 'Un saco de 8 kg fácil de llevar.'], ['check', 'Leña española', 'Encina de origen nacional.']],
    scene=SC_FIRE, life_title='Un saco a mano para cada fuego', life_sub='Chimeneas, estufas y barbacoas',
    short='Saco de 8 kg de leña de encina ecológica 100 % natural, de origen español: alto poder calorífico y combustión lenta y constante.',
    desc=("Saco de leña ecológica de encina, 100 % natural, con alto poder calorífico y una combustión lenta y constante. "
          "No contiene sustancias peligrosas para las personas ni para el medio ambiente.\n\n"
          "Saco de 8 kg (41 × 54 × 17 cm) de origen español, con un 25 % de humedad y un 2,5 % de cenizas." + STORE))

# 9 Garrotes - Leña de encina 10 kg
add(slug='lena-de-encina-garrotes-10-kg', name='Leña de encina Garrotes 10 kg (troncos de 30–40 cm)', short_name='Leña de encina Garrotes 10 kg',
    tag='Encina · 10 kg', src=12.95, weight=10, label='Caja de 10 kg', srcs=['ga9-1.png'],
    img={'detail': 'ga9-5.jpg', 'measure': 'ga9-2.png', 'benefits': 'ga9-3.png', 'specs': 'ga9-7.png'}, extra=['ga9-2.png', 'ga9-6.png'],
    zoom=[0.5, 0.5, 1.2], scene=os.path.join(O, 'ga9-4.jpg'), **WOOD,
    specs=[['Madera', 'Encina de poda ecológica'], ['Peso', '10 kg'], ['Troncos', '30–40 cm'], ['Humedad', 'Inferior al 20 %'], ['Origen', 'España']],
    detail_title='Encina de poda ecológica', detail_sub='Seca y lista para usar',
    measure_title='Caja de 10 kg', measure_sub='Troncos de 30 a 40 cm',
    measures=[['box', '10 kg', 'por caja'], ['ruler', '30–40', 'cm'], ['drop', '<20 %', 'humedad'], ['leaf', 'Poda', 'ecológica']],
    benefits=[['flame', 'Alto poder calorífico', 'Combustión prolongada y fuego vivo más tiempo.'], ['drop', 'Seca y lista', 'Menos del 20 % de humedad, enciende rápido.'],
              ['leaf', 'Origen responsable', 'Poda ecológica de encinas.'], ['check', 'Para todo', 'Barbacoas, chimeneas, hornos y estufas.']],
    life_title='Fuego de encina, largo y acogedor', life_sub='Barbacoas, chimeneas, hornos y estufas',
    short='Caja de 10 kg de leña de encina de poda ecológica en troncos de 30–40 cm, seca (menos del 20 % de humedad) y lista para usar.',
    desc=("Leña de encina Garrotes, seleccionada y procedente de poda ecológica y responsable de encinas. Troncos de 30 a 40 cm, perfectos para barbacoas, chimeneas, hornos y estufas.\n\n"
          "Su alto poder calorífico asegura una combustión prolongada para mantener el fuego vivo durante más tiempo, y su baja humedad (menos del 20 %) facilita un encendido rápido. "
          "Leña 100 % natural de España, seca y lista para usar, en caja de 10 kg." + STORE))

# 13 Tienda Biomasa - Encina y roble 14 kg
add(slug='lena-de-encina-y-roble-saco-14-kg', name='Leña de encina y roble en saco de 14 kg', short_name='Leña de encina y roble 14 kg',
    tag='Encina y roble · 14 kg', src=9.01, weight=14, label='1 saco de 14 kg', srcs=['tb13-1.jpg'], zoom=[0.5, 0.5, 1.6], stock=200, **WOOD,
    options=[('1 saco de 14 kg', 14, p75(9.01), 9.01, 200), ('Palet de 40 sacos (560 kg)', 560, p75(360.40), 360.40, 10),
             ('Palet de 70 sacos (980 kg)', 980, p75(549.50), 549.50, 10)],
    specs=[['Madera', 'Encina y roble (Quercus)'], ['Peso', '14 kg por saco'], ['Uso', 'Estufas, chimeneas y barbacoas'], ['Palet', '40 o 70 sacos'], ['Brasa', 'Muy duradera']],
    detail_title='Encina y roble, las mejores leñas', detail_sub='Gran poder calorífico y larga duración',
    measure_title='Saco de 14 kg', measure_sub='Por unidad o en palet de 40 o 70 sacos',
    measures=[['box', '14 kg', 'por saco'], ['box', '40/70', 'sacos/palet'], ['leaf', 'Quercus', 'encina y roble'], ['flame', 'Alto', 'poder calorífico']],
    benefits=[['flame', 'Gran poder calorífico', 'Superior al de otras leñas.'], ['check', 'Fuego constante', 'Calienta toda la casa durante horas.'],
              ['leaf', 'Brasas duraderas', 'Ideal para cocinar más a la barbacoa.'], ['box', 'Ahorra por palet', 'Mejor precio por saco en palet de 70.']],
    scene=SC_MOD, life_title='Las mejores leñas para tu hogar', life_sub='Estufas, chimeneas y barbacoas',
    short='Saco de 14 kg de leña de encina y roble, dos de las leñas más caloríficas: fuego constante y brasas duraderas. Por saco o en palet de 40 o 70 sacos.',
    desc=("La leña de encina y la de roble pertenecen al mismo género de árboles (Quercus) y están consideradas de las mejores leñas para calefacción, con un poder calorífico superior a otras leñas.\n\n"
          "Ambas tienen una larga duración: producen un fuego constante que calienta toda la casa, y unas brasas con gran aguante, ideales para cocinar a la barbacoa.\n\n"
          "Cómpralo por sacos de 14 kg o ahorra con un palet de 40 o 70 sacos." + STORE))

assert len(P) == 7 and len({p['slug'] for p in P}) == 7

if MODE == 'json':
    json.dump(P, open(os.path.join(ROOT, 'products.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    print(len(P))
else:
    pos = 88
    for p in P:
        p.update(badge=None, pos=pos, nimg=6 + len(p['extra']), kwh=None)
        pos += 1
        p['ppk'] = round(p['price'] / p['weight'], 4) if p['cat'] == 'lena' else None
        p['options'] = [(lab, w, None, None, pr, cmp_, st) for lab, w, pr, cmp_, st in p['options']]
        for o in p['options']:
            assert p75(o[5]) == o[4], (p['slug'], o)
        p['src'] = float(p['src'])
        p['stock'] = sum(o[6] for o in p['options'])
        p['short_alt'] = p['short_name']
        for i in range(p['nimg']):
            assert os.path.exists(os.path.join(ROOT, 'out', f"real-{p['slug']}-{i + 1:02d}.jpg")), (p['slug'], i)
        assert not os.path.exists(os.path.join(ROOT, 'out', f"real-{p['slug']}-{p['nimg'] + 1:02d}.jpg")), p['slug']
    _ALTS = ['{n}', 'Ficha técnica: {n}', 'Detalle real: {n}', 'Formato y medidas: {n}', 'Ventajas: {n}', '{n} en uso', 'Otra vista: {n}', 'Vista adicional: {n}']
    exec(open(os.path.join(ROOT, '_tail.py'), encoding='utf-8').read().replace(
        "short = p['name'].split(' (')[0]", "short = p['short_alt']").replace(
        "alt = ALTS[i].format(n=short)", "alt = _ALTS[i].format(n=short)"))
