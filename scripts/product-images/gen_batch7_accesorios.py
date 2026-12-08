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


ACC = dict(cat='accesorios', detail_tag='Detalle real del producto', why='¿Por qué elegir este accesorio?')

# 1 Leroy Merlin - Deshollinador nylon LUKO
add(slug='deshollinador-nylon-7-m-200-mm-luko', name='Deshollinador de nailon 7 m Ø 200 mm LUKO (5 alargadores + cabezal)', short_name='Deshollinador de nailon 7 m LUKO',
    tag='Kit de 7 m · Ø 200 mm', src=29.99, weight=1.15, label='Kit de 5 alargadores + 1 cabezal', srcs=['a1-1.jpg'],
    img={'detail': 'a1-3.jpg', 'measure': 'a1-2.jpg', 'benefits': 'a1-3.jpg', 'specs': 'a1-1.jpg'}, extra=['a1-3.jpg'], zoom=[0.55, 0.5, 1.2], **ACC,
    specs=[['Longitud total', '7 m'], ['Cabezal', 'Ø 200 mm, nailon'], ['Contenido', '5 alargadores + 1 cabezal'], ['Peso', '1,15 kg'], ['Uso', 'Chimeneas y estufas']],
    detail_title='Cabezal de nailon de 200 mm', detail_sub='Frota el conducto sin dañarlo',
    measure_title='Hasta 7 metros de alcance', measure_sub='5 alargadores roscados y 1 cabezal',
    measures=[['ruler', '7 m', 'de alcance'], ['ruler', 'Ø 200', 'mm'], ['box', '6', 'piezas'], ['check', '1,15 kg', 'ligero']],
    benefits=[['check', 'Limpieza a fondo', 'Retira el hollín de todo el conducto.'], ['ruler', '7 m de alcance', 'Alargadores roscados que se suman según tu altura.'],
              ['flame', 'Mejor tiro', 'Un conducto limpio tira mejor y es más seguro.'], ['box', 'Kit completo', 'Listo para usar, sin herramientas.']],
    scene=SC_CHIM, life_title='Tu chimenea limpia, sin llamar a nadie', life_sub='Chimeneas y estufas',
    short='Kit deshollinador LUKO de nailon con cabezal de Ø 200 mm y 5 alargadores roscados: hasta 7 m de alcance para limpiar el conducto de tu chimenea o estufa.',
    desc=("Deshollinador de nailon LUKO para limpiar tú mismo el conducto de humos de tu chimenea o estufa. El kit incluye 5 alargadores y 1 cabezal deshollinador de 200 mm de diámetro, "
          "con un alcance total de hasta 7 metros.\n\n"
          "Las varillas se roscan entre sí para adaptarse a la altura de tu conducto, y el cabezal de nailon retira el hollín sin dañar las paredes. Ligero: solo 1,15 kg.\n\n"
          "Un conducto limpio mejora el tiro y reduce el riesgo de fuego de chimenea. Comprueba que el diámetro del cabezal se adapta a tu conducto."))

# 2 Leroy Merlin - Leñero El Zorro ovalado
add(slug='lenero-el-zorro-acero-ovalado-negro', name='Leñero El Zorro de acero ovalado negro (56 × 40 × 14 cm)', short_name='Leñero de acero ovalado El Zorro',
    tag='Acero negro · 56 cm', src=36.99, weight=8, label='Leñero ovalado negro', srcs=['a2-1.jpg'], img={'measure': 'a2-2.jpg', 'specs': 'a2-2.jpg'},
    extra=['a2-2.jpg'], zoom=[0.5, 0.45, 1.5], stock=20, **ACC,
    specs=[['Material', 'Acero'], ['Color', 'Negro'], ['Medidas', '56 × 40 × 14 cm'], ['Peso', '8 kg'], ['Modelo', 'El Zorro 10154']],
    detail_title='Acero negro de diseño', detail_sub='Forma ovalada que realza la leña',
    measure_title='56 × 40 × 14 cm', measure_sub='Ancho × fondo × alto',
    measures=[['ruler', '56 cm', 'ancho'], ['ruler', '40 cm', 'fondo'], ['ruler', '14 cm', 'alto'], ['box', '8 kg', 'robusto']],
    benefits=[['box', 'Leña siempre a mano', 'Guarda la leña junto a la chimenea.'], ['check', 'Acero robusto', 'Estructura sólida de 8 kg.'],
              ['leaf', 'Diseño decorativo', 'Forma ovalada en negro que viste el salón.'], ['drop', 'Suelo limpio', 'Recoge astillas y restos de corteza.']],
    scene=SC_HOME, life_title='La leña, ordenada y a la vista', life_sub='Junto a tu chimenea o estufa',
    short='Leñero de acero negro con forma ovalada (56 × 40 × 14 cm, 8 kg) para guardar la leña junto a la chimenea de forma cómoda y decorativa.',
    desc=("Leñero El Zorro de acero con forma ovalada y acabado negro: guarda la leña junto a la chimenea o la estufa de forma cómoda, ordenada y decorativa.\n\n"
          "Medidas: 56 × 40 × 14 cm (ancho × fondo × alto). Estructura robusta de acero de 8 kg. Modelo 10154."))

# 3 Leroy Merlin - Escobilla Dixneuf Scopa
add(slug='escobilla-chimenea-dixneuf-scopa', name='Escobilla para chimenea Dixneuf Scopa (bambú y coco)', short_name='Escobilla para chimenea Scopa',
    tag='Bambú y coco', src=12.99, weight=0.16, label='1 escobilla', srcs=['a3-1.jpg'], img={'benefits': 'a3-3.jpg'},
    extra=['a3-3.jpg'], zoom=[0.62, 0.55, 1.9], scene=os.path.join(O, 'a3-2.jpg'), **ACC,
    specs=[['Mango', 'Bambú'], ['Cerdas', 'Fibra de coco incombustible'], ['Medidas', '5 × 9 × 34 cm'], ['Peso', '160 g'], ['Uso', 'Cenizas de chimenea y estufa']],
    detail_title='Bambú y fibra de coco', detail_sub='Cerdas incombustibles para las cenizas',
    measure_title='34 cm de largo', measure_sub='Ligera y manejable: 160 g',
    measures=[['ruler', '34 cm', 'largo'], ['box', '160 g', 'peso'], ['leaf', 'Bambú', 'mango'], ['flame', 'Coco', 'incombustible']],
    benefits=[['flame', 'Cerdas incombustibles', 'Fibra de coco que aguanta las cenizas calientes.'], ['leaf', 'Materiales naturales', 'Mango de bambú y cerdas de coco.'],
              ['drop', 'Hogar impecable', 'Recoge las cenizas alrededor de la chimenea.'], ['box', 'Diseño cuidado', 'Bonita junto a la chimenea.']],
    life_title='Cenizas recogidas en un momento', life_sub='Chimeneas y estufas',
    short='Escobilla Dixneuf Scopa con mango de bambú y cerdas de coco incombustibles (34 cm) para limpiar las cenizas alrededor de la chimenea.',
    desc=("Escobilla para cenizas Dixneuf Scopa, con mango de bambú y cerdas de fibra de coco. Sirve para limpiar las cenizas alrededor de la chimenea o la estufa.\n\n"
          "Las cerdas son incombustibles. Medidas: 5 × 9 × 34 cm; peso: 160 g."))

# 4 Obramat - Erizo deshollinador acero 200 mm
add(slug='erizo-deshollinador-acero-200-mm', name='Erizo deshollinador de acero Ø 200 mm (rosca M12)', short_name='Erizo deshollinador de acero 200 mm',
    tag='Acero · Ø 200 mm', src=11.70, weight=0.3, label='1 erizo de 200 mm', srcs=['a4-1.jpg'], img={'detail': 'a4-2.jpg', 'measure': 'a4-2.jpg', 'benefits': 'a4-2.jpg'},
    extra=['a4-2.jpg'], zoom=[0.55, 0.45, 1.8], **ACC,
    specs=[['Diámetro', '200 mm'], ['Forma', 'Redonda'], ['Material', 'Acero'], ['Rosca', 'M12/175 con anilla'], ['Uso', 'Conductos de humo']],
    detail_title='Púas de acero en estrella', detail_sub='Arrastra el hollín adherido al conducto',
    measure_title='Erizo de Ø 200 mm', measure_sub='Rosca M12/175 con anilla para cuerda o varillas',
    measures=[['ruler', 'Ø 200', 'mm'], ['check', 'M12', 'rosca'], ['box', 'Acero', 'resistente'], ['flame', 'Hollín', 'limpieza']],
    benefits=[['check', 'Limpieza enérgica', 'Púas de acero para hollín muy adherido.'], ['ruler', 'Rosca M12', 'Compatible con varillas estándar.'],
              ['box', 'Con anilla', 'Úsalo también con cuerda desde el tejado.'], ['flame', 'Conducto seguro', 'Menos hollín, menos riesgo de fuego.']],
    scene=SC_FIRE, life_title='Un conducto limpio, un fuego seguro', life_sub='Chimeneas y estufas de leña',
    short='Erizo deshollinador redondo de acero de Ø 200 mm, con rosca M12/175 y anilla: para varillas o cuerda. Retira el hollín adherido del conducto.',
    desc=("Erizo para deshollinar redondo, de acero y con 200 mm de diámetro. Incorpora rosca M12/175 para montarlo en varillas deshollinadoras y una anilla para usarlo con cuerda.\n\n"
          "Sus púas de acero arrastran el hollín adherido a las paredes del conducto de humos. Comprueba que el diámetro se adapta a tu conducto antes de usarlo."))

# 5 Leroy Merlin - Chimenea de encendido
add(slug='chimenea-de-encendido-carbon-acero', name='Chimenea de encendido de carbón de acero', short_name='Chimenea de encendido de carbón',
    tag='Carbón listo en 10 min', src=19.99, weight=0.77, label='1 chimenea de encendido', srcs=['a5-1.jpg'], img={'detail': 'a5-2.jpg', 'benefits': 'a5-2.jpg'},
    extra=['a5-2.jpg'], zoom=[0.45, 0.5, 1.4], **ACC,
    specs=[['Material', 'Acero'], ['Capacidad', 'Hasta 1,8 kg de carbón'], ['Encendido', 'Unos 10 minutos'], ['Sin líquido', 'No necesita líquido de arranque'], ['Color', 'Gris con mango negro']],
    detail_title='Carbón encendido en 10 minutos', detail_sub='Sin líquido de arranque ni olores',
    measure_title='Hasta 1,8 kg de carbón', measure_sub='Cuerpo de acero con mango aislante',
    measures=[['flame', '10 min', 'encendido'], ['box', '1,8 kg', 'carbón'], ['check', '0', 'líquidos'], ['drop', 'Acero', 'cuerpo']],
    benefits=[['flame', 'Encendido rápido', 'Brasas listas en unos 10 minutos.'], ['leaf', 'Sin líquidos', 'Sin productos químicos ni sabores extraños.'],
              ['check', 'Fácil de usar', 'Llena, enciende y vierte en la parrilla.'], ['box', 'Gran capacidad', 'Hasta 1,8 kg de carbón por carga.']],
    scene=SC_BBQ, life_title='Brasas listas en 10 minutos', life_sub='Barbacoas de carbón',
    short='Chimenea de encendido de acero: enciende hasta 1,8 kg de carbón en unos 10 minutos, sin líquido de arranque.',
    desc=("Chimenea de encendido GrillPro de acero: este iniciador de carbón tipo chimenea enciende el carbón en unos 10 minutos sin usar líquido de arranque.\n\n"
          "Admite hasta 1,8 kg de carbón por carga. Cuerpo gris de acero con mango negro. Solo tienes que llenarla, encender por debajo y verter las brasas en la parrilla."))

# 6 Leroy Merlin - Pastillas de encendido ecológico
add(slug='pastillas-encendido-ecologico-32-unidades', name='Pastillas de encendido ecológico 32 unidades (madera y cera vegetal)', short_name='Pastillas de encendido ecológico 32 uds',
    tag='32 pastillas · FSC', src=1.99, weight=0.19, label='Caja de 32 pastillas', srcs=['a6-1.jpg'], img={'detail': 'a6-3.jpg', 'measure': 'a6-2.jpg', 'benefits': 'a6-4.jpg'},
    extra=['a6-3.jpg', 'a6-5.jpg'], zoom=[0.5, 0.5, 1.3], stock=200, **ACC,
    specs=[['Contenido', '32 pastillas'], ['Composición', 'Madera y cera vegetal'], ['Olor', 'Inodoras'], ['Certificación', 'Sello FSC'], ['Uso', 'Chimeneas de leña y barbacoas']],
    detail_title='Madera y cera vegetal', detail_sub='Encendido natural y sin olores',
    measure_title='Caja de 32 pastillas', measure_sub='Peso: 190 g · 19 × 13 × 2,5 cm',
    measures=[['box', '32', 'pastillas'], ['leaf', 'FSC', 'madera'], ['check', 'Inodoras', 'sin olor'], ['flame', '2 usos', 'leña y BBQ']],
    benefits=[['leaf', 'Ecológicas', 'Madera de bosques gestionados de forma sostenible (FSC).'], ['check', 'Sin olores', 'No dejan olor en casa ni en la comida.'],
              ['flame', 'Encendido fácil', 'Prenden la leña o el carbón sin esfuerzo.'], ['box', '32 encendidos', 'Una caja para muchos fuegos.']],
    scene=SC_FIRE, life_title='Enciende el fuego sin esfuerzo', life_sub='Chimeneas de leña y barbacoas',
    short='Caja de 32 pastillas de encendido ecológico de madera y cera vegetal, inodoras y con sello FSC. Para chimeneas de leña y barbacoas.',
    desc=("Pastillas de encendido ecológico indicadas para chimeneas de leña y barbacoas. La caja contiene 32 unidades de madera y cera vegetal, inodoras.\n\n"
          "Cuentan con el sello FSC, que certifica que la madera procede de bosques gestionados de forma sostenible y respetuosa con el medio ambiente."))

assert len(P) == 6 and len({p['slug'] for p in P}) == 6

if MODE == 'json':
    json.dump(P, open(os.path.join(ROOT, 'products.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    print(len(P))
else:
    pos = 95
    for p in P:
        p.update(badge=None, pos=pos, nimg=6 + len(p['extra']), kwh=None)
        pos += 1
        p['ppk'] = None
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
