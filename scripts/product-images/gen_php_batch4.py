"""Batch 4 (stoves): PHP entries for RealWoodCatalogSeeder (positions 38-60)."""
import os, sys, json
from decimal import Decimal, ROUND_HALF_UP
sys.stdout.reconfigure(encoding='utf-8')
ROOT = os.path.dirname(os.path.abspath(__file__))
D = json.load(open(os.path.join(ROOT, 'data.json'), encoding='utf-8'))

ALTS = ['{n}', 'Ficha técnica de la {n}', 'Detalle real de la {n}', 'Medidas y datos de la {n}',
        'Ventajas de la {n}', '{n} instalada en un salón', 'Otra vista de la {n}']

def p75(v):
    return float((Decimal(str(v)) * Decimal('0.75')).quantize(Decimal('0.01'), ROUND_HALF_UP))

FLAGTXT = {
    'SISTEMA DE CRISTAL LIMPIO': 'sistema de cristal limpio que mantiene la llama siempre a la vista',
    'TRIPLE COMBUSTIÓN': 'triple combustión para quemar mejor la leña y reducir emisiones',
    'TOMA DE AIRE EXTERIOR': 'toma de aire exterior',
    'DOBLE BLOQUEO': 'cierre de doble bloqueo',
    'LEÑERO': 'leñero integrado',
    'PUERTA DE CRISTAL SERIGRAFIADA': 'puerta de cristal serigrafiado',
}

P = []
pos = 38
for d in D:
    k = d['kind']
    p = dict(slug=d['slug'], badge=None, cat='estufas', ppk=None, kwh=None, pos=pos, nimg=d['nimg'], weight=d.get('weight'))
    pos += 1
    if k == 'pan':
        sp = d['sp']
        nm = d['nice']
        p['name'] = f"Estufa de leña Panadero {nm} {d['kw']}"
        p['alt'] = f"estufa de leña Panadero {nm}"
        tr = next((f.replace('TRONCOS ', '').replace(' CM', ' cm') for f in d['flags'] if f.startswith('TRONCOS')), None)
        chapa = sp.get('CHAPA DE ACERO')
        dims = sp['DIMENSIONES HxWxD'].replace(' mm', '') + ' mm'
        rend = sp['RENDIMIENTO']
        p['short'] = (f"Estufa de leña de {d['kw']} para estancias de hasta {d['m2']}: rendimiento del {rend}"
                      + (f", acero de {chapa}" if chapa else '') + (f" y troncos de hasta {tr}" if tr else '')
                      + ". Fabricada en España, Ecodesign 2022 y 5 años de garantía.")
        extras = [FLAGTXT[f] for f in d['flags'] if f in FLAGTXT]
        p['desc'] = (
            f"La {nm} de Panadero es una estufa de leña de {d['kw']} de potencia nominal, pensada para calentar estancias de hasta {d['m2']} "
            f"(unos {sp['VOLUMEN DE CALEFACCIÓN'].replace('m3', ' m³')}). Está fabricada por Panadero en Albacete, cumple la normativa Ecodesign 2022 y tiene 5 años de garantía del fabricante.\n\n"
            f"Rendimiento del {rend} y emisiones de CO del {sp['EMISIÓN DE CO']}. "
            + (f"Cuerpo de chapa de acero de {chapa}, " if chapa else 'Cuerpo de acero, ')
            + "hogar revestido de vermiculita, parrilla de hierro fundido y pintura anticalórica resistente a 800 °C"
            + (f"; admite troncos de hasta {tr}." if tr else '.') + "\n\n"
            + ("Equipamiento: " + ', '.join(extras) + ".\n\n" if extras else '')
            + f"Medidas (alto × ancho × fondo): {dims}. Puerta de {sp['DIMENSIONES PUERTA']}, salida de humos {sp['SALIDA DE HUMOS'].replace('Top', 'superior')} y peso neto de {d['weight']} kg.")
        price = p75(d['src'])
        p['stock'] = 5
        p['options'] = [('Estándar', d['weight'], None, None, price, d['src'], 5)]
    elif k == 'it':
        nm = d['nice']
        hidro = d['key'] == 'siberia-hidro'
        p['name'] = ('Hidroestufa de pellets ' if hidro else 'Estufa de pellets ') + nm
        p['alt'] = ('hidroestufa de pellets ' if hidro else 'estufa de pellets ') + nm
        s = dict(d['specs'])
        pot_label, pot = d['specs'][0]
        area = s['Calienta hasta']
        dep = s['Depósito / autonomía']
        med = s.get('Medidas (Al × An × Fo)')
        cols = d['colors']
        colstr = ', '.join(cols[:-1]) + ' o ' + cols[-1]
        vers = [v for v, _ in d['versions']]
        canal = 'Canalizable' in vers
        p['short'] = (f"{'Hidroestufa' if hidro else 'Estufa'} de pellets de {pot} que calienta hasta {area}, con eficiencia del {s['Eficiencia']} "
                      f"y depósito de {dep.replace(' · ', ' con autonomía de ')}. Disponible en {colstr.lower()}"
                      + ('; también en versión canalizable.' if canal else '.'))
        txt = (f"La {p['alt']} es una solución eficiente y cómoda para calentar tu casa con pellets: {pot_label.lower()} de {pot}, "
               f"calienta hasta {area} y alcanza una eficiencia del {s['Eficiencia']}.\n\n"
               f"Depósito de {dep.replace(' · ', ', autonomía ')}"
               + (f" y medidas de {med} (alto × ancho × fondo)" if med else '') + ". "
               "Cámara de combustión en acero 310s, resistente a las altas temperaturas, y certificación de 4 estrellas.\n\n")
        if hidro:
            txt += ("Al ser una hidroestufa, calienta también el agua de los radiadores de la vivienda. Incluye bomba de circulación y vaso de expansión de 7 litros.\n\n")
        if canal:
            txt += ("Elige la versión normal o la canalizable, que lleva el aire caliente a otras estancias mediante conductos.\n\n")
        if d['key'] == 'super-slim':
            txt += ("Su formato extraplano de solo 24 cm de fondo la hace perfecta para pasillos y espacios estrechos. Elige salida de humos superior o trasera según tu instalación.\n\n")
        txt += f"Disponible en {colstr.lower()}."
        p['desc'] = txt
        p['options'] = [(f"{v} · {c}", d['weight'], None, None, p75(src), src, 5) for v, src in d['versions'] for c in cols]
        p['stock'] = 5 * len(p['options'])
    else:
        key = d['slug']
        if 'bolonia' in key:
            p['name'] = 'Estufa de pellets Ecoforest Bolonia 10 kW canalizable'
            p['alt'] = 'estufa de pellets Ecoforest Bolonia'
            p['short'] = ('Estufa de pellets canalizable de 10 kW, estrecha y estanca: rendimiento del 92,9 %, tolva de 20 kg (9–19 h), control WiFi '
                          'y policombustible. Fabricación Ecoforest.')
            p['desc'] = ("La Ecoforest Bolonia es una estufa de pellets de 10 kW con formato estrecho, ideal para pasillos y salones donde el espacio cuenta. "
                         "Su frente de cristal templado negro le da un acabado elegante y moderno.\n\n"
                         "Rendimiento del 92,9 %, consumo de 1,0 a 2,2 kg/h y tolva de 20 kg, con una autonomía de 9 a 19 horas. Es estanca (apta para viviendas Passive House) "
                         "y policombustible: funciona con pellet, cáscara de almendra o hueso de aceituna.\n\n"
                         "Canalizable con salida trasera o superior hasta 7 metros para llevar el calor a otras estancias. Control y programación desde el móvil por WiFi. "
                         "Peso: 143 kg. 3 años de garantía.\n\nDisponible en negro o blanco.")
            p['options'] = [(c, 143, None, None, p75(3618), 3618.0, 3) for c in ('Negro', 'Blanco')]
        elif 'ekallor' in key:
            p['name'] = 'Estufa de pellets SLIM Ekallor 10 kW canalizable'
            p['alt'] = 'estufa de pellets SLIM Ekallor'
            p['short'] = ('Estufa de pellets de 10 kW con solo 30 cm de fondo: rendimiento superior al 90 %, depósito de 12,5 kg y clase energética A. '
                          'Kit canalizable opcional.')
            p['desc'] = ("La SLIM de Ekallor es una estufa de pellets de 10 kW con un formato plano de solo 30 cm de fondo: perfecta para pasillos, recibidores y salones "
                         "donde no quieres que la estufa ocupe espacio.\n\n"
                         "Rendimiento superior al 90 % y clase energética A, con cámara de combustión de acero de 5 mm, depósito de 12,5 kg, "
                         "encendido automático, panel digital y programación horaria.\n\n"
                         "Medidas: 96 × 94 × 30 cm (alto × ancho × fondo) y 94 kg de peso. Elige la versión estándar o añade el kit canalizable "
                         "para llevar el calor a otras estancias.")
            p['options'] = [('Estándar', 94, None, None, p75(1215), 1215.0, 5),
                            ('Con kit canalizable', 94, None, None, p75(1390), 1390.0, 5)]
        else:
            p['name'] = 'Estufa de pellets Eider Biomasa King 10 kW canalizable'
            p['alt'] = 'estufa de pellets Eider Biomasa King'
            p['short'] = ('Estufa de pellets canalizable de 10 kW para hasta 80 m²: rendimiento del 90 %, depósito de 13 kg y hasta 16,6 h de autonomía. '
                          'En burdeos, blanco o negro.')
            p['desc'] = ("La Eider Biomasa King es una estufa de pellets canalizable de 10 kW que calienta hasta 80 m² y lleva el aire caliente a otras estancias "
                         "de la vivienda.\n\n"
                         "Rendimiento del 90 % para aprovechar al máximo cada saco de pellet, depósito de 13 kg y hasta 16,6 horas de autonomía.\n\n"
                         "Disponible en burdeos, blanco o negro.")
            p['options'] = [(c, None, None, None, p75(1064), 1064.0, 5) for c in ('Burdeos', 'Blanco', 'Negro')]
        p['stock'] = sum(o[6] for o in p['options'])
    p['price'] = min(o[4] for o in p['options'])
    p['src'] = min(o[5] for o in p['options'])
    P.append(p)

for p in P:
    for o in p['options']:
        assert p75(o[5]) == o[4], (p['slug'], o)
    for i in range(p['nimg']):
        assert os.path.exists(os.path.join(ROOT, 'out', f"real-{p['slug']}-{i + 1:02d}.jpg")), (p['slug'], i)
    assert not os.path.exists(os.path.join(ROOT, 'out', f"real-{p['slug']}-{p['nimg'] + 1:02d}.jpg")), p['slug']

# alt text per product: use the lowercase descriptor
_ALTS = ALTS
exec(open(os.path.join(ROOT, '_tail.py'), encoding='utf-8').read().replace(
    "short = p['name'].split(' (')[0]", "short = p['alt']").replace(
    "alt = ALTS[i].format(n=short)", "alt = _ALTS[i].format(n=short)"))
