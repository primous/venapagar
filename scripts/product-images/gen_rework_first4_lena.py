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

L = dict(cat='lena', detail_tag='Detalle real del producto', why='¿Por qué elegir esta leña?')

add(slug='lena-de-encina-a-granel-paletizada', short_name='Leña de encina a granel paletizada', tag='Palet 1 m³ o 2 m³', src=287.98, weight=500, label='x',
    srcs=['real-lena-encina-palet-2m3.jpg'], img={'detail': 'real-lena-encina-tronco.jpg', 'measure': 'real-lena-encina-palet-1m3.jpg', 'benefits': 'real-lena-encina-palet-1m3.jpg'},
    extra=['real-lena-encina-palet-1m3.jpg', 'real-lena-encina-tronco.jpg'], zoom=[0.6, 0.45, 1.5], **L,
    specs=[['Madera', 'Encina / carrasca'], ['Corte', '40 cm · Ø máx. 20 cm'], ['Formatos', 'Palet 1 m³ o 2 m³'], ['Peso', '~500 kg / ~1.000 kg'], ['Certificación', 'PEFC']],
    detail_title='Encina seca, sin raíces', detail_sub='Troncos de 40 cm, la mayoría ≤ 10 cm de diámetro',
    measure_title='Palet de 1 m³ o 2 m³', measure_sub='Cortas el plástico por arriba y sacas la leña',
    measures=[['ruler', '40 cm', 'de largo'], ['box', '1 o 2 m³', 'palet'], ['truck', '~1.000 kg', 'palet 2 m³'], ['leaf', 'PEFC', 'certificada']],
    benefits=[['flame', 'Gran poder calorífico', 'Brasas muy duraderas y larga combustión.'], ['leaf', 'Madera PEFC', 'De podas y aclareos de montes controlados.'],
              ['box', 'Limpia y cómoda', 'Paletizada: guárdala sin ensuciar.'], ['truck', 'Envío gratis', 'Entrega a domicilio en la Península.']],
    scene=SC_FIRE, life_title='Calor que dura toda la noche', life_sub='Estufas, chimeneas y barbacoas')

add(slug='lena-de-haya-a-granel', short_name='Leña de haya a granel', tag='1 tonelada · 35–40 cm', src=217.80, weight=1000, label='x',
    srcs=['real-lena-haya-bulk-pile.jpg'], img={'detail': 'real-lena-haya-granel.jpg', 'measure': 'real-lena-haya-malla.jpg', 'benefits': 'real-lena-haya-granel.jpg'},
    extra=['real-lena-haya-malla.jpg', 'real-lena-haya-granel.jpg'], zoom=[0.5, 0.55, 1.4], **L,
    specs=[['Madera', '100 % haya'], ['Secado', '6 meses al aire'], ['Corte', '35–40 cm, con corteza'], ['Formato', 'A granel, 1.000 kg'], ['Certificación', 'PEFC']],
    detail_title='Haya seca al aire 6 meses', detail_sub='Encendido ágil y combustión uniforme',
    measure_title='1 tonelada a granel', measure_sub='Troncos de 35–40 cm listos para la estufa',
    measures=[['ruler', '35–40', 'cm'], ['box', '1.000 kg', 'a granel'], ['drop', '6 meses', 'secado'], ['leaf', 'PEFC', 'certificada']],
    benefits=[['flame', 'Llama limpia', 'Combustión uniforme y poca ceniza.'], ['drop', 'Bien seca', 'Secado natural al aire durante 6 meses.'],
              ['box', 'Ahorro por tonelada', 'Mejor precio que en sacos pequeños.'], ['truck', 'Envío gratis', 'Descarga en tu domicilio con cita previa.']],
    scene='real-lena-haya-stove.jpg', life_title='Llama clara, cristal limpio', life_sub='Chimeneas, estufas y calefacción')

add(slug='lena-de-almendro', short_name='Leña de almendro', tag='Cajas y palets', src=40.00, weight=20, label='x',
    srcs=['real-lena-almendro-box.jpg'], img={'detail': 'real-lena-almendro-closeup.jpg', 'measure': 'real-lena-almendro-box.jpg', 'benefits': 'real-lena-almendro-closeup.jpg', 'specs': 'real-lena-almendro-closeup.jpg'},
    extra=['real-lena-almendro-barbacoa.jpg', 'real-lena-almendro-horno.jpg'], zoom=[0.5, 0.5, 1.5], **L,
    specs=[['Madera', 'Almendro nacional'], ['Origen', 'Montes de Toledo y La Mancha'], ['Corte', '30–40 cm'], ['Formatos', 'Caja 20/40 kg · palet 250/500 kg'], ['Certificación', 'PEFC']],
    detail_title='Madera dura de almendro', detail_sub='Troncos finos para encender y gruesos para la brasa',
    measure_title='Cajas de 20 o 40 kg', measure_sub='O caja paletizada de 250 o 500 kg',
    measures=[['ruler', '30–40', 'cm'], ['box', '20 / 40', 'kg caja'], ['truck', '250 / 500', 'kg palet'], ['leaf', 'PEFC', 'certificada']],
    benefits=[['flame', 'Brasas duraderas', 'Combustión lenta que mantiene el calor.'], ['leaf', 'Aroma único', 'Ideal para barbacoas, paellas y hornos.'],
              ['box', 'Caja limpia', 'Cómoda en pisos, sin manchar.'], ['truck', 'Envío gratis', 'Entrega a domicilio en la Península.']],
    scene='real-lena-almendro-chimenea.jpg', life_title='Del salón a la barbacoa', life_sub='Chimeneas, estufas, hornos y paelleras')

add(slug='palet-lena-de-olivo-2-metros-cubicos', short_name='Palet de leña de olivo 2 m³', tag='Palet jaula 2 m³', src=355.00, weight=1100, label='x',
    srcs=['real-lena-olivo-2m-main.jpg'], img={'detail': 'real-lena-olivo-troncos.jpg', 'measure': 'real-lena-olivo-2m-lado.jpg', 'benefits': 'real-lena-olivo-troncos.jpg'},
    extra=['real-lena-olivo-2m-lado.jpg', 'real-lena-olivo-1m.jpg', 'real-lena-olivo-pallet-home.jpg'], zoom=[0.5, 0.5, 1.4], **L,
    specs=[['Madera', 'Olivo'], ['Secado', 'Mínimo 9 meses'], ['Humedad', 'Menos del 20 %'], ['Palet jaula', '120 × 100 × 165 cm'], ['Peso', '~1.100 kg']],
    detail_title='Olivo seco, menos del 20 % de humedad', detail_sub='Pocas chispas y poca ceniza',
    measure_title='Palet jaula de 2 m³', measure_sub='120 × 100 × 165 cm (ancho × fondo × alto)',
    measures=[['ruler', '120×100', 'cm base'], ['ruler', '165 cm', 'alto'], ['box', '2 m³', 'volumen'], ['drop', '< 20 %', 'humedad']],
    benefits=[['flame', 'Alto poder calorífico', 'Calor constante durante horas.'], ['check', 'Pocas chispas', 'Menos chispas que la encina.'],
              ['leaf', 'Poca ceniza', 'Menos limpieza de la estufa.'], ['truck', 'Envío gratis', 'Entrega con transpaleta y cita previa.']],
    scene='real-lena-olivo-embers.jpg', life_title='Llama viva para el hogar y la cocina', life_sub='Estufas, chimeneas y arroces')

for p in P:
    p['name'] = p['short_name']
json.dump(P, open(os.path.join(ROOT, 'products.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print(len(P))
