"""Batch 5 (briquetas): products.json for make_images.py + PHP seeder entries (positions 61-87)."""
import json, os, sys
from decimal import Decimal, ROUND_HALF_UP
sys.stdout.reconfigure(encoding='utf-8')
ROOT = os.path.dirname(os.path.abspath(__file__))
O = os.path.join(ROOT, 'orig')
MODE = sys.argv[1] if len(sys.argv) > 1 else 'json'


def p75(v):
    return float((Decimal(str(v)) * Decimal('0.75')).quantize(Decimal('0.01'), ROUND_HALF_UP))


def eur(v):
    s = f'{v:,.2f}'.replace(',', 'X').replace('.', ',').replace('X', '.')
    return s + ' €'


SC_FIRE = 'estufa-lacunza-fuego.jpg'
SC_HOME = 'estufa-lacunza-como-casa.jpg'
SC_MOD = 'estufa-moderna.jpg'
SC_HOG = 'estufa-lacunza-como-casa.jpg'
SC_CHIM = 'real-lena-almendro-chimenea.jpg'
SC_BBQ = 'real-lena-almendro-barbacoa.jpg'

B_NAT = ['leaf', '100 % natural', 'Solo serrín y astillas de madera, sin aditivos ni aglutinantes.']
B_LONG = ['flame', 'Arden más tiempo', 'Madera compactada a alta presión: más duración que la leña.']
B_CLEAN = ['drop', 'Limpias y secas', 'Baja humedad y poca ceniza: menos limpieza del hogar.']
B_STORE = ['box', 'Fáciles de guardar', 'Formato compacto y apilable, ocupa menos que la leña.']
B_ESP = ['check', 'Fabricadas en España', 'Producción nacional con calidad constante.']
B_TRUCK = ['truck', 'Entrega en palet', 'Recíbelas paletizadas a pie de calle.']
B_BBQ_FAST = ['flame', 'Encendido rápido', 'Listas para cocinar en unos 20 minutos.']
B_BBQ_LONG = ['check', 'Brasa duradera', 'Calor constante durante horas, sin reponer.']

WOOD_LIFE = 'Calor de leña, sin el desorden de la leña'
WOOD_SUB = 'Estufas, chimeneas, insertables y calderas'

STORE = ("\n\nGuárdalas en un lugar seco y cubierto, protegidas de la humedad: así conservan intacto su poder calorífico.")

P = []


def add(**k):
    k.setdefault('zoom', [0.5, 0.5, 1.6])
    k.setdefault('measure_focus', [0.5, 0.5])
    k.setdefault('extra', [])
    k.setdefault('img', {})
    k.setdefault('detail_tag', 'Detalle real de la briqueta')
    k.setdefault('why', '¿Por qué elegir estas briquetas?')
    k.setdefault('stock', 100)
    k['price'] = p75(k['src'])
    k['price_tag'] = eur(k['price'])
    k['ship_note'] = 'Envío gratis a domicilio · Península' if k['price'] >= 300 else 'Envío gratis desde 300 € · Península'
    k.setdefault('short_name', k['name'])
    k.setdefault('label', k['name'])
    P.append(k)


# 1 Tienda Biomasa - Oliver 7 kg
add(slug='briquetas-madera-lenas-oliver-7-kg-tipo-nestro', name='Briquetas de madera Leñas Oliver 7 kg (tipo Nestro)',
    short_name='Briquetas Leñas Oliver 7 kg', tag='Tipo Nestro · 7 kg', src=4.26, weight=7, kcal=4500, label='Paquete de 7 kg (5 briquetas)',
    srcs=['tb1-1.jpg'], zoom=[0.35, 0.55, 1.7],
    specs=[['Formato', '5 briquetas tipo Nestro'], ['Peso', '7 kg por paquete'], ['Poder calorífico', '4.500 kcal/kg'],
           ['Composición', 'Serrín y astillas 100 % naturales'], ['Fabricante', 'Leñas Oliver (España)']],
    detail_title='Madera prensada de alta densidad', detail_sub='Combustión regular y de larga duración',
    measure_title='Paquete de 7 kg', measure_sub='5 troncos compactos, fáciles de manipular',
    measures=[['box', '7 kg', 'por paquete'], ['box', '5', 'briquetas'], ['flame', '4.500', 'kcal/kg'], ['leaf', '100 %', 'natural']],
    benefits=[B_LONG, B_NAT, B_CLEAN, B_STORE], scene=SC_FIRE, life_title=WOOD_LIFE, life_sub=WOOD_SUB,
    short='Paquete de 7 kg con 5 briquetas tipo Nestro de serrín y astillas 100 % naturales, sin aditivos: 4.500 kcal/kg, poca ceniza y larga duración.',
    desc=("Las briquetas de madera Leñas Oliver de 7 kg son una forma práctica, limpia y eficiente de calentar tu casa con chimeneas, estufas, insertables y calderas de combustibles sólidos. "
          "Están fabricadas en España por Leñas Oliver, empresa especializada en leña y biomasa desde 1950.\n\n"
          "Cada paquete contiene 5 briquetas tipo Nestro, hechas solo con serrín y astillas de madera 100 % naturales, sin aditivos ni aglutinantes. "
          "Su alta densidad les da una combustión regular, buena duración y un poder calorífico de unas 4.500 kcal/kg.\n\n"
          "Más calor y menos ceniza que la leña convencional, y un formato de 7 kg fácil de transportar, apilar y almacenar." + STORE))

# 2 Tienda Biomasa - Ecológicas 9 kg (Pini Kay)
add(slug='briquetas-ecologicas-pini-kay-9-kg', name='Briquetas ecológicas tipo Pini Kay 9 kg (12 tubos)',
    short_name='Briquetas ecológicas Pini Kay 9 kg', tag='12 tubos · 9 kg', src=7.41, weight=9, kcal=4800, label='Paquete de 9 kg (12 tubos)',
    srcs=['tb2-1.jpg'], zoom=[0.5, 0.45, 1.6],
    specs=[['Formato', '12 tubos con agujero central'], ['Peso', '9 kg por paquete'], ['Poder calorífico', '4.800 kcal'],
           ['Humedad / cenizas', '5–7 % · 3 %'], ['Composición', 'Serrín 100 % natural']],
    detail_title='Briqueta con tratamiento térmico', detail_sub='Más compacta, más duradera y más calorífica',
    measure_title='Paquete de 9 kg', measure_sub='12 tubos que caben en cualquier estufa o casete',
    measures=[['box', '9 kg', 'por paquete'], ['box', '12', 'tubos'], ['flame', '4.800', 'kcal'], ['drop', '5–7 %', 'humedad']],
    benefits=[['flame', 'Más calor', 'El agujero central aviva la combustión y da más calor.'], B_LONG, B_NAT,
              ['box', 'Retractiladas', 'Plástico transparente: limpias de manipular y guardar.']],
    scene=SC_HOME, life_title='Calor intenso en cualquier estufa', life_sub=WOOD_SUB,
    short='Paquete de 9 kg con 12 briquetas tipo Pini Kay (con agujero central) de serrín 100 % natural: 4.800 kcal, 5–7 % de humedad y gran duración.',
    desc=("El paquete de briquetas ecológicas de 9 kg está compuesto por 12 tubos de gran poder calorífico y larga duración, con un tamaño pensado para entrar en cualquier estufa, casete o chimenea.\n\n"
          "A diferencia de las briquetas clásicas tipo Nestro, estas briquetas tipo Pini Kay pasan por un tratamiento térmico durante su fabricación: quedan más compactas, duran más y dan más calor. "
          "El agujero central facilita el encendido y aviva la combustión.\n\n"
          "Datos técnicos: poder calorífico de 4.800 kcal, humedad entre el 5 % y el 7 %, cenizas del 3 % y serrín natural 100 % sin aditivos químicos. "
          "Vienen retractiladas en plástico transparente, limpias de manipular y fáciles de almacenar." + STORE))

# 3 Tienda Biomasa - RUF 12 kg
add(slug='briquetas-ruf-12-kg', name='Briquetas RUF 12 kg (6 lingotes)', short_name='Briquetas RUF 12 kg', tag='6 lingotes · 12 kg',
    src=8.70, weight=12, kcal=5000, label='Paquete de 12 kg (6 briquetas)', srcs=['tb3-1.jpg'], zoom=[0.5, 0.5, 1.5],
    specs=[['Formato', '6 briquetas tipo lingote'], ['Peso', 'Aprox. 12 kg por paquete'], ['Poder calorífico', '5.000 kcal'],
           ['Composición', 'Serrín, virutas y astillas'], ['Calidad', 'Prensa RUF, sello alemán']],
    detail_title='Lingotes de madera prensada', detail_sub='Comprimidos a muy alta presión con prensa RUF',
    measure_title='Paquete de 12 kg', measure_sub='6 lingotes precintados en plástico',
    measures=[['box', '12 kg', 'por paquete'], ['box', '6', 'lingotes'], ['flame', '5.000', 'kcal'], ['leaf', '100 %', 'madera']],
    benefits=[['flame', 'Gran poder calorífico', '5.000 kcal y combustión larga y estable.'], B_NAT, B_STORE,
              ['check', 'Calidad RUF', 'Fabricadas con prensa RUF, referencia en Europa.']],
    scene=SC_MOD, life_title='Lingotes de calor para todo el invierno', life_sub=WOOD_SUB,
    short='Paquete de unos 12 kg con 6 briquetas RUF en forma de lingote: madera 100 % prensada a alta presión, 5.000 kcal y combustión muy duradera.',
    desc=("El paquete de briquetas RUF de unos 12 kg contiene 6 briquetas en forma de lingote, con un gran poder calorífico y una combustión muy duradera.\n\n"
          "Se fabrican con una prensa RUF, sello de calidad alemán reconocido en toda Europa, a partir de subproductos de la madera (serrín, virutas y astillas) comprimidos a muy alta presión. "
          "Un combustible 100 % ecológico con un poder calorífico de unas 5.000 kcal.\n\n"
          "Todos los paquetes van precintados en plástico transparente: fáciles de almacenar y limpios de manipular." + STORE))

# 4 Tienda Biomasa - carbón vegetal 3 kg
add(slug='briquetas-carbon-vegetal-encina-3-kg', name='Briquetas de carbón vegetal de encina 3 kg', short_name='Briquetas de carbón vegetal 3 kg',
    tag='Barbacoa · 3 kg', src=3.55, weight=3, label='Bolsa de 3 kg', srcs=['tb4-1.jpg'], zoom=[0.5, 0.55, 1.5],
    detail_tag='Detalle real del producto', why='¿Por qué elegir estas briquetas?',
    specs=[['Uso', 'Barbacoas, asados y parrillas'], ['Formato', 'Bolsa de papel de 3 kg'], ['Materia prima', 'Carbón vegetal de encina'],
           ['Aglutinante', 'Natural (almidón)'], ['Origen', 'Fabricadas en España']],
    detail_title='Brasa uniforme y constante', detail_sub='Forma ovalada que reparte bien el calor',
    measure_title='Bolsa de 3 kg', measure_sub='Envase de papel limpio, sin polvo de carbón',
    measures=[['box', '3 kg', 'por bolsa'], ['leaf', 'Encina', 'carbón vegetal'], ['check', '100 %', 'natural'], ['flame', 'BBQ', 'parrilla']],
    benefits=[['flame', 'Calor estable', 'Temperatura constante para una cocción uniforme.'], ['check', 'Fuego controlado', 'Brasas regulares, sin llamaradas.'],
              ['leaf', 'Más sostenibles', 'Aprovechan restos de carbón vegetal.'], ['box', 'Apilables', 'Formato regular que mejora el flujo de aire.']],
    scene=SC_BBQ, life_title='La barbacoa perfecta, sin sorpresas', life_sub='Barbacoas, asados y parrillas', stock=100,
    short='Bolsa de 3 kg de briquetas de carbón vegetal de encina con aglutinante natural: brasa uniforme, calor estable y sin humos molestos. Para barbacoa.',
    desc=("Las briquetas de carbón vegetal son pequeños bloques uniformes hechos con polvo y fragmentos de carbón vegetal de encina, compactados a alta presión con un aglutinante natural (almidón). "
          "Su forma ovalada da un rendimiento más constante que el carbón tradicional.\n\n"
          "Mantienen una temperatura estable durante más tiempo, producen brasas regulares sin llamaradas inesperadas y se apilan con facilidad para repartir bien el calor. "
          "Fabricadas en España, sin químicos añadidos.\n\n"
          "Vienen en una bolsa de papel de 3 kg, cómoda y limpia, diseñada para evitar la salida del polvo de carbón. "
          "Para encenderlas, usa astillas o pastillas de encendido naturales."))

# 5 Mi Pellet y Más - RUF haya 45 paquetes
add(slug='briquetas-ruf-haya-palet-45-paquetes', name='Briquetas RUF de haya · palet de 45 paquetes x 6 uds (525 kg)',
    short_name='Briquetas RUF de haya · 45 paquetes', tag='45 paquetes · 525 kg', src=256.52, weight=525, kcal=5000, stock=10,
    label='Palet de 45 paquetes x 6 briquetas (525 kg)', srcs=['tb3-1.jpg'], zoom=[0.6, 0.6, 2.0],
    specs=[['Madera', 'Haya (madera dura)'], ['Contenido', '45 paquetes x 6 briquetas'], ['Poder calorífico', 'Aprox. 5.000 kcal/kg'],
           ['Humedad / cenizas', '< 9 % · < 0,5 %'], ['Densidad', 'Más de 1.000 kg/m³']],
    detail_title='Haya prensada a 1.754 kg/cm²', detail_sub='Combustión homogénea y prolongada',
    measure_title='Palet de 525 kg', measure_sub='45 paquetes plastificados de 6 briquetas',
    measures=[['box', '45', 'paquetes'], ['flame', '5.000', 'kcal/kg'], ['drop', '<9 %', 'humedad'], ['leaf', '<0,5 %', 'cenizas']],
    benefits=[['flame', 'Madera dura de haya', 'Más densidad: más calor y más rendimiento.'], ['drop', 'Casi sin ceniza', 'Menos del 0,5 %: chimenea limpia más tiempo.'],
              ['box', 'Paquetes plastificados', 'No cogen humedad, no ensucian ni atraen insectos.'], ['leaf', '100 % ecológicas', 'Subproductos de aserradero, sin aglutinantes químicos.']],
    scene=SC_HOG, life_title='Un palet de haya para todo el invierno', life_sub=WOOD_SUB,
    short='Palet de 45 paquetes de 6 briquetas RUF de haya (525 kg): madera dura de alta densidad, unas 5.000 kcal/kg, humedad <9 % y cenizas <0,5 %.',
    desc=("Las briquetas RUF de haya de Harimasa son una elección perfecta para una calefacción eficiente y respetuosa con el medio ambiente. "
          "Este palet incluye 45 paquetes de 6 briquetas, unos 525 kg en total.\n\n"
          "Fabricadas con subproductos de aserradero de haya, sin aglutinantes químicos, y prensadas a 1.754 kg/cm²: su densidad, de más de 1.000 kg/m³, asegura una combustión homogénea y prolongada y ocupa muy poco espacio de almacenaje. "
          "Poder calorífico de unas 5.000 kcal por kilo (aprox. 2 kg de briquetas equivalen a 1 litro de gasóleo), humedad inferior al 9 % y menos del 0,5 % de cenizas.\n\n"
          "Los paquetes plastificados protegen las briquetas de la humedad, la suciedad y los insectos, y facilitan su manejo." + STORE))

# 6 Obramat - 7 kg encina/pino
add(slug='briquetas-madera-encina-pino-7-kg', name='Briquetas de madera de encina y pino 7 kg', short_name='Briquetas de encina y pino 7 kg',
    tag='Encina y pino · 7 kg', src=2.95, weight=7, label='Paquete de 7 kg', srcs=['obr-5763623.jpg'],
    img={'detail': 'obr-5763624.jpg', 'benefits': 'obr-5763625.jpg'}, extra=['obr-5763624.jpg'], zoom=[0.5, 0.5, 1.5],
    specs=[['Composición', '80 % serrín de encina · 20 % pino'], ['Peso', '7 kg por paquete'], ['Tipo', 'Briqueta de madera prensada'],
           ['Origen', 'Fabricadas en España'], ['Sustituye a', 'Leña y carbón']],
    detail_title='Serrín de encina prensado', detail_sub='Muy denso y con elevado poder calorífico',
    measure_title='Paquete de 7 kg', measure_sub='Briquetas compactas listas para usar',
    measures=[['box', '7 kg', 'por paquete'], ['leaf', '80 %', 'encina'], ['leaf', '20 %', 'pino'], ['check', 'ES', 'fabricación']],
    benefits=[['flame', 'Mucho calor', 'Encina compactada a muy alta presión: gran densidad.'], ['leaf', 'Madera reciclada', 'Aprovecha la madera sobrante de la industria.'], B_STORE, B_ESP],
    scene=SC_CHIM, life_title='La fuerza de la encina en tu chimenea', life_sub=WOOD_SUB,
    short='Paquete de 7 kg de briquetas de madera prensada: 80 % serrín de encina y 20 % pino, fabricadas en España. Densas y de elevado poder calorífico.',
    desc=("Briquetas de madera de 7 kg fabricadas en España a partir de madera sobrante de la industria: 80 % serrín de encina y 20 % serrín de pino.\n\n"
          "Las briquetas son bloques de madera triturada y compactada a una presión muy elevada. Al estar tan compactadas, resultan muy densas y con un elevado poder calorífico, "
          "y sustituyen a la leña, al carbón y a otros combustibles más nocivos para el medio ambiente." + STORE))

NESTRO_DESC = ("Briquetas de madera prensada tipo Nestro fabricadas en España con serrines y astillas de pino y roble, 100 % naturales, sin aglutinantes ni aditivos.\n\n"
               "Su baja humedad (7 %) y su bajo contenido en cenizas (0,7 %) proporcionan una combustión limpia y uniforme, con buena brasa. "
               "Aptas para estufas, chimeneas, calderas, cocinas y hornos de leña.")
NESTRO_SPECS = lambda fmt, kg: [['Formato', fmt], ['Peso', f'{kg} kg por paquete'], ['Madera', 'Pino y roble'], ['Humedad / cenizas', '7 % · 0,7 %'], ['Origen', 'Fabricadas en España']]
NESTRO_BEN = [['flame', 'Buena brasa', 'Combustión limpia y uniforme, con brasa duradera.'], B_NAT, B_CLEAN,
              ['check', 'Uso versátil', 'Estufas, chimeneas, calderas, cocinas y hornos.']]

# 7 LM - 8 briquetas 10 kg
add(slug='pack-8-briquetas-madera-tipo-nestro-10-kg', name='Pack de 8 briquetas de madera tipo Nestro 10 kg', short_name='Pack de 8 briquetas Nestro 10 kg',
    tag='8 briquetas · 10 kg', src=4.99, weight=10, label='Pack de 10 kg (8 briquetas)', srcs=['lm7-1.jpg'], zoom=[0.45, 0.55, 1.6],
    specs=NESTRO_SPECS('8 briquetas tipo Nestro', 10), detail_title='Pino y roble prensados', detail_sub='Sin aglutinantes ni aditivos',
    measure_title='Pack de 10 kg', measure_sub='8 briquetas · 27 × 20 × 21,5 cm',
    measures=[['box', '10 kg', 'por pack'], ['box', '8', 'briquetas'], ['drop', '7 %', 'humedad'], ['leaf', '0,7 %', 'cenizas']],
    benefits=NESTRO_BEN, scene=SC_FIRE, life_title=WOOD_LIFE, life_sub='Estufas, chimeneas, calderas y hornos de leña',
    short='Pack de 10 kg con 8 briquetas tipo Nestro de pino y roble, 100 % naturales: 7 % de humedad y solo 0,7 % de cenizas. Fabricadas en España.',
    desc='Pack de 8 briquetas de 10 kg en total. ' + NESTRO_DESC + STORE)

# 8 LM - 7 kg
add(slug='pack-briquetas-madera-tipo-nestro-7-kg', name='Pack de briquetas de madera tipo Nestro 7 kg', short_name='Pack de briquetas Nestro 7 kg',
    tag='Tipo Nestro · 7 kg', src=4.09, weight=7, label='Pack de 7 kg', srcs=['lm8-1.jpg'], img={'detail': 'lm8-2.jpg', 'benefits': 'lm8-2.jpg'},
    extra=['lm8-2.jpg'], zoom=[0.5, 0.5, 1.4], specs=NESTRO_SPECS('Briquetas tipo Nestro', 7),
    detail_title='Troncos compactos de madera', detail_sub='Pino y roble 100 % naturales',
    measure_title='Pack de 7 kg', measure_sub='Medidas del pack: 27 × 14 × 25 cm',
    measures=[['box', '7 kg', 'por pack'], ['drop', '7 %', 'humedad'], ['leaf', '0,7 %', 'cenizas'], ['check', 'ES', 'fabricación']],
    benefits=NESTRO_BEN, scene=SC_HOME, life_title='Fuego limpio y uniforme', life_sub='Estufas, chimeneas, calderas y hornos de leña',
    short='Pack de 7 kg de briquetas tipo Nestro de pino y roble, sin aglutinantes ni aditivos: 7 % de humedad y 0,7 % de cenizas.',
    desc='Pack de briquetas de madera de 7 kg. ' + NESTRO_DESC + STORE)

# 9 LM - 15 kg
add(slug='pack-briquetas-madera-tipo-nestro-15-kg', name='Pack de briquetas de madera tipo Nestro 15 kg', short_name='Pack de briquetas Nestro 15 kg',
    tag='Tipo Nestro · 15 kg', src=8.29, weight=15, label='Pack de 15 kg', srcs=['lm9-1.jpg'], zoom=[0.5, 0.5, 1.5],
    specs=NESTRO_SPECS('Briquetas tipo Nestro', 15), detail_title='Briquetas de pino y roble', detail_sub='Combustión limpia con buena brasa',
    measure_title='Pack de 15 kg', measure_sub='Medidas del pack: 31,6 × 29,9 × 23,5 cm',
    measures=[['box', '15 kg', 'por pack'], ['drop', '7 %', 'humedad'], ['leaf', '0,7 %', 'cenizas'], ['check', 'ES', 'fabricación']],
    benefits=NESTRO_BEN, scene=SC_MOD, life_title='Más briquetas, más días de calor', life_sub='Estufas, chimeneas, calderas y hornos de leña',
    short='Pack de 15 kg de briquetas tipo Nestro de pino y roble, 100 % naturales: 7 % de humedad y 0,7 % de cenizas. Fabricadas en España.',
    desc='Pack de briquetas de madera de 15 kg. ' + NESTRO_DESC + STORE)

# 10 LM - Leñas Oliver 9 kg
add(slug='pack-briquetas-madera-lenas-oliver-9-kg', name='Pack de briquetas de madera Leñas Oliver 9 kg', short_name='Briquetas Leñas Oliver 9 kg',
    tag='Leñas Oliver · 9 kg', src=8.99, weight=9, label='Saco de 9 kg', srcs=['tb2-1.jpg'], extra=['lm10-1.jpg'], zoom=[0.5, 0.45, 1.6],
    specs=[['Madera', 'Pino, 100 % natural'], ['Peso', 'Aprox. 9 kg por saco'], ['Humedad', '6 %'], ['Cenizas', '3 %'], ['Origen', 'Fabricadas en España']],
    detail_title='Madera natural sin aditivos', detail_sub='Sin sustancias peligrosas para ti ni para el medio ambiente',
    measure_title='Saco de 9 kg', measure_sub='Medidas: 38,5 × 13,5 × 21 cm',
    measures=[['box', '9 kg', 'por saco'], ['drop', '6 %', 'humedad'], ['leaf', '3 %', 'cenizas'], ['check', 'ES', 'fabricación']],
    benefits=[B_NAT, ['drop', 'Muy secas', 'Solo un 6 % de humedad para un encendido rápido.'], B_LONG, B_ESP],
    scene=SC_CHIM, life_title='Briquetas ecológicas para tu hogar', life_sub='Calderas, hogares y estufas de leña',
    short='Saco de unos 9 kg de briquetas de madera natural ecológica de pino, sin aditivos: 6 % de humedad. Para calderas, hogares y estufas de leña.',
    desc=("Saco de briquetas de madera natural ecológica de unos 9 kg, para calderas, hogares y estufas de leña. "
          "Madera de pino 100 % natural, sin ningún aditivo y sin sustancias peligrosas para las personas ni para el medio ambiente.\n\n"
          "Humedad del 6 % y cenizas del 3 %. Fabricadas en España por Leñas Oliver." + STORE))

# 11 LM - Palet Leñas Oliver 890 kg
add(slug='palet-briquetas-madera-lenas-oliver-890-kg', name='Palet de briquetas de madera Leñas Oliver 890 kg (99 sacos)',
    short_name='Palet de briquetas Leñas Oliver 890 kg', tag='99 sacos · 890 kg', src=779, weight=890, stock=10,
    label='Palet de 99 sacos (890 kg)', srcs=['lm11-2.jpg'], img={'measure': 'lm10-1.jpg'}, extra=['lm10-1.jpg'], zoom=[0.5, 0.4, 1.9],
    specs=[['Contenido', '99 sacos de briquetas'], ['Peso total', 'Aprox. 890 kg'], ['Madera', 'Pino, 100 % natural'],
           ['Medidas del palet', '120 × 80 × 130 cm'], ['Entrega', 'A pie de vehículo (península)']],
    detail_title='Palet completo de briquetas', detail_sub='Combustible para toda la temporada en un solo pedido',
    measure_title='Palet de 890 kg', measure_sub='99 sacos · 120 × 80 × 130 cm',
    measures=[['box', '99', 'sacos'], ['truck', '890', 'kg'], ['ruler', '130 cm', 'de alto'], ['check', 'ES', 'fabricación']],
    benefits=[['box', 'Toda la temporada', 'Un único pedido y briquetas para meses.'], B_NAT, B_STORE, B_TRUCK],
    scene=SC_HOG, life_title='Un palet y te olvidas del frío', life_sub='Calderas, hogares y estufas de leña',
    short='Palet de 99 sacos de briquetas de madera Leñas Oliver, unos 890 kg: madera natural sin sustancias peligrosas, para toda la temporada.',
    desc=("Palet de briquetas de madera Leñas Oliver de unos 890 kg, con 99 sacos: combustible para buena parte del invierno en un solo pedido.\n\n"
          "Briquetas de madera natural, sin sustancias peligrosas para las personas ni para el medio ambiente, fabricadas en España. "
          "El palet mide aproximadamente 120 × 80 × 130 cm.\n\n"
          "Entrega a pie de vehículo, exclusivamente en la península." + STORE))

# 12 LM - Legua 7,5 kg
add(slug='pack-briquetas-legua-pino-haya-roble-7-5-kg', name='Pack de briquetas Leguá de pino, haya y roble 7,5 kg',
    short_name='Briquetas Leguá pino, haya y roble 7,5 kg', tag='Pino · haya · roble', src=4.75, weight=7.5, label='Pack de 7,5 kg',
    srcs=['lm12-1.jpg'], zoom=[0.6, 0.6, 1.8],
    specs=[['Madera', 'Pino, haya y roble'], ['Peso', '7,5 kg por pack'], ['Humedad', '7 %'], ['Cenizas', '2 %'], ['Origen', 'Fabricadas en España']],
    detail_title='Mezcla de tres maderas', detail_sub='Haya y roble para la brasa, pino para el encendido',
    measure_title='Pack de 7,5 kg', measure_sub='Medidas: 31 × 33 × 10 cm',
    measures=[['box', '7,5 kg', 'por pack'], ['drop', '7 %', 'humedad'], ['leaf', '2 %', 'cenizas'], ['check', 'ES', 'fabricación']],
    benefits=[['leaf', '3 maderas naturales', 'Haya, roble y pino 100 % naturales.'], ['check', 'Calidad controlada', 'Estricto control de calidad y trazabilidad.'], B_LONG, B_STORE],
    scene=SC_FIRE, life_title='Rendimiento excelente en cada pack', life_sub=WOOD_SUB,
    short='Pack de 7,5 kg de briquetas 100 % naturales de haya, roble y pino: 7 % de humedad y 2 % de cenizas, con estricto control de calidad.',
    desc=("Briquetas 100 % naturales elaboradas con madera de haya, roble y pino, bajo un estricto control de calidad que garantiza un excelente rendimiento y trazabilidad.\n\n"
          "Pack de 7,5 kg con una humedad del 7 % y un 2 % de cenizas. Fabricadas en España." + STORE))

# 13 LM - Kingfoc 10 kg
add(slug='briquetas-premium-kingfoc-10-kg', name='Briquetas premium Kingfoc 10 kg (5 unidades)', short_name='Briquetas premium Kingfoc 10 kg',
    tag='Premium · 10 kg', src=5.89, weight=10, label='Pack de 10 kg (5 briquetas)', srcs=['lm13-1.jpg'], zoom=[0.5, 0.45, 1.5],
    specs=[['Formato', '5 briquetas densificadas'], ['Peso', '10 kg por pack'], ['Madera', '100 % natural'], ['Humedad / cenizas', '10 % · 1 %'], ['Origen', 'Fabricadas en España']],
    detail_title='Briqueta densificada premium', detail_sub='Alto poder calorífico y poca ceniza',
    measure_title='Pack de 10 kg', measure_sub='5 briquetas · 40 × 25 × 10 cm',
    measures=[['box', '10 kg', 'por pack'], ['box', '5', 'briquetas'], ['leaf', '1 %', 'cenizas'], ['check', 'ES', 'fabricación']],
    benefits=[['flame', 'Alto poder calorífico', 'Briqueta densificada que da mucho calor.'], ['drop', 'Poca ceniza', 'Solo un 1 %: menos limpieza.'], B_NAT, B_ESP],
    scene=SC_MOD, life_title='Calor premium en tu salón', life_sub=WOOD_SUB,
    short='Pack de 10 kg con 5 briquetas densificadas premium de madera 100 % natural: alto poder calorífico y solo un 1 % de cenizas.',
    desc=("Pack de 5 briquetas premium Kingfoc de 10 kg en total. Briqueta densificada de madera 100 % natural, con alto poder calorífico y muy poca ceniza (1 %).\n\n"
          "Humedad del 10 %. Fabricadas en España." + STORE))

LEGUA_PACK = ("Pack Leñas Leguá de briquetas de leño comprimido de 7,5 kg de haya, pino y roble, más una bolsa de 1 kg de Wood Balls. "
              "Poder calorífico inferior (PCI) de 5,33 kWh/kg, humedad del 7 % y un 2 % de cenizas. Fabricado en España.\n\n"
              "Su combustión controlada y eficiente libera un calor constante, con poco mantenimiento para tu estufa o chimenea. "
              "Cada briqueta mide 33 cm de largo, un formato compacto que optimiza el espacio de almacenaje.")
# 14 LM - 40 paquetes + wood balls
add(slug='pack-40-paquetes-briquetas-7-5-kg-wood-balls', name='40 paquetes de briquetas de 7,5 kg + bolsa de Wood Balls de 1 kg',
    short_name='40 paquetes de briquetas + Wood Balls', tag='40 x 7,5 kg + 1 kg', src=239, weight=301, kwh=5.33, stock=10,
    label='40 paquetes de 7,5 kg + 1 kg de Wood Balls', srcs=['lm14-1.jpg'], img={'detail': 'lm14-2.jpg', 'benefits': 'lm14-2.jpg'},
    extra=['lm14-2.jpg'], zoom=[0.5, 0.5, 1.6],
    specs=[['Contenido', '40 paquetes de 7,5 kg'], ['Regalo', 'Bolsa de 1 kg de Wood Balls'], ['Madera', 'Haya, pino y roble'],
           ['Poder calorífico', '5,33 kWh/kg'], ['Humedad / cenizas', '7 % · 2 %']],
    detail_title='Haya, pino y roble comprimidos', detail_sub='Combustión controlada y calor constante',
    measure_title='300 kg de briquetas', measure_sub='40 paquetes de 7,5 kg · aprox. 0,7 m³',
    measures=[['box', '40', 'paquetes'], ['flame', '5,33', 'kWh/kg'], ['drop', '7 %', 'humedad'], ['leaf', '2 %', 'cenizas']],
    benefits=[['flame', 'Gran poder calorífico', '5,33 kWh/kg: más calor con menos carga.'], ['box', 'Toda la temporada', 'Combustible para meses en un solo pedido.'],
              ['check', 'Wood Balls incluidas', 'Bolsa de 1 kg para encender fácilmente.'], B_STORE],
    scene=SC_HOG, life_title='Calor para todo el invierno', life_sub=WOOD_SUB,
    short='40 paquetes de 7,5 kg de briquetas de haya, pino y roble (300 kg) + bolsa de 1 kg de Wood Balls: 5,33 kWh/kg, 7 % de humedad y 2 % de cenizas.',
    desc='Lote de 40 paquetes de briquetas de 7,5 kg (300 kg) con una bolsa de Wood Balls de 1 kg. ' + LEGUA_PACK + STORE)

# 15 LM - 20 paquetes + wood balls
add(slug='pack-20-paquetes-briquetas-7-5-kg-wood-balls', name='20 paquetes de briquetas de 7,5 kg + bolsa de Wood Balls de 1 kg',
    short_name='20 paquetes de briquetas + Wood Balls', tag='20 x 7,5 kg + 1 kg', src=149, weight=151, kwh=5.33, stock=10,
    label='20 paquetes de 7,5 kg + 1 kg de Wood Balls', srcs=['lm15-1.jpg'], img={'detail': 'lm15-2.jpg', 'benefits': 'lm15-3.jpg'},
    extra=['lm15-2.jpg', 'lm15-3.jpg'], zoom=[0.5, 0.5, 1.6],
    specs=[['Contenido', '20 paquetes de 7,5 kg'], ['Regalo', 'Bolsa de 1 kg de Wood Balls'], ['Madera', 'Haya, pino y roble'],
           ['Poder calorífico', '5,33 kWh/kg'], ['Volumen', 'Aprox. 0,4 m³ (1,3 estéreos)']],
    detail_title='Haya, pino y roble comprimidos', detail_sub='Combustión eficiente y prolongada',
    measure_title='150 kg de briquetas', measure_sub='20 paquetes de 7,5 kg · aprox. 0,4 m³',
    measures=[['box', '20', 'paquetes'], ['flame', '5,33', 'kWh/kg'], ['drop', '7 %', 'humedad'], ['leaf', '2 %', 'cenizas']],
    benefits=[['flame', 'Gran poder calorífico', '5,33 kWh/kg: más calor con menos carga.'], ['drop', 'Poco mantenimiento', 'Baja humedad y cenizas: estufa más limpia.'],
              ['check', 'Wood Balls incluidas', 'Bolsa de 1 kg para encender fácilmente.'], B_STORE],
    scene=SC_FIRE, life_title='Calor constante, mes tras mes', life_sub=WOOD_SUB,
    short='20 paquetes de 7,5 kg de briquetas de haya, pino y roble (150 kg) + bolsa de 1 kg de Wood Balls: 5,33 kWh/kg, 7 % de humedad y 2 % de cenizas.',
    desc='Lote de 20 paquetes de briquetas de 7,5 kg (150 kg) con una bolsa de Wood Balls de 1 kg, unos 0,4 m³ (1,3 estéreos). ' + LEGUA_PACK + STORE)

SERRIN_SPECS = lambda fmt, kg, dims: [['Formato', fmt], ['Peso', f'{kg} kg'], ['Madera', 'Serrín de pino natural'], ['Humedad / cenizas', '5 % · 5 %'], ['Medidas', dims]]
SERRIN_BEN = [['flame', 'Alto poder calorífico', 'Serrín prensado que da mucho calor.'], ['drop', 'Muy secas', 'Solo un 5 % de humedad.'], B_STORE, B_ESP]
SERRIN_DESC = ("Briquetas de serrín de madera natural de pino: alto poder calorífico, limpias, con poca ceniza y fáciles de transportar y almacenar. "
               "Humedad del 5 %. Fabricadas en España.")
# 16 LM - serrín 7,5 kg
add(slug='briquetas-serrin-madera-7-5-kg-retractiladas', name='Briquetas de serrín de madera 7,5 kg (retractiladas)', short_name='Briquetas de serrín 7,5 kg',
    tag='Serrín · 7,5 kg', src=5.29, weight=7.5, label='Pack retractilado de 7,5 kg', srcs=['lm16-1.jpg'], img={'detail': 'lm16-2.jpg', 'benefits': 'lm16-2.jpg'},
    extra=['lm16-2.jpg'], zoom=[0.5, 0.5, 1.6], specs=SERRIN_SPECS('Pack retractilado', 7.5, '25 × 22 × 15 cm'),
    detail_title='Serrín de pino prensado', detail_sub='Limpias, secas y fáciles de manejar',
    measure_title='Pack de 7,5 kg', measure_sub='Retractilado · 25 × 22 × 15 cm',
    measures=[['box', '7,5 kg', 'por pack'], ['drop', '5 %', 'humedad'], ['leaf', 'Pino', 'natural'], ['check', 'ES', 'fabricación']],
    benefits=SERRIN_BEN, scene=SC_HOME, life_title='Calor limpio, sin complicaciones', life_sub=WOOD_SUB,
    short='Pack retractilado de 7,5 kg de briquetas de serrín de pino natural: alto poder calorífico, limpias y con solo un 5 % de humedad.',
    desc='Pack retractilado de 7,5 kg. ' + SERRIN_DESC + STORE)

# 17 LM - serrín 15 kg
add(slug='briquetas-serrin-madera-15-kg-retractiladas', name='Briquetas de serrín de madera natural 15 kg (retractiladas)', short_name='Briquetas de serrín 15 kg',
    tag='Serrín · 15 kg', src=9.99, weight=15, label='Pack retractilado de 15 kg', srcs=['lm17-1.jpg'], img={'detail': 'lm17-2.jpg', 'benefits': 'lm17-2.jpg'},
    extra=['lm17-2.jpg'], zoom=[0.5, 0.5, 1.6], specs=SERRIN_SPECS('Pack retractilado', 15, '25 × 30 × 20 cm'),
    detail_title='Serrín de pino prensado', detail_sub='Alto poder calorífico y poca ceniza',
    measure_title='Pack de 15 kg', measure_sub='Retractilado · 25 × 30 × 20 cm',
    measures=[['box', '15 kg', 'por pack'], ['drop', '5 %', 'humedad'], ['leaf', 'Pino', 'natural'], ['check', 'ES', 'fabricación']],
    benefits=SERRIN_BEN, scene=SC_MOD, life_title='El doble de briquetas, el doble de calor', life_sub=WOOD_SUB,
    short='Pack retractilado de 15 kg de briquetas de serrín de pino natural: alto poder calorífico, limpias, con poca ceniza y fáciles de guardar.',
    desc='Pack retractilado de 15 kg. ' + SERRIN_DESC + STORE)

# 18 LM - caja 10 kg
add(slug='caja-briquetas-serrin-madera-10-kg', name='Caja de briquetas de serrín de madera 10 kg', short_name='Caja de briquetas 10 kg',
    tag='Caja · 10 kg', src=12.99, weight=10, label='Caja de 10 kg', srcs=['lm18-1.jpg'], zoom=[0.5, 0.5, 1.0],
    specs=SERRIN_SPECS('Caja de cartón', 10, '50 × 16 × 30 cm'),
    detail_title='Briquetas en caja', detail_sub='Limpias de transportar y de guardar',
    measure_title='Caja de 10 kg', measure_sub='Medidas: 50 × 16 × 30 cm',
    measures=[['box', '10 kg', 'por caja'], ['drop', '5 %', 'humedad'], ['leaf', 'Pino', 'natural'], ['check', 'ES', 'fabricación']],
    benefits=[['box', 'Caja práctica', 'Se apila y se guarda sin ensuciar.'], ['flame', 'Alto poder calorífico', 'Serrín prensado que da mucho calor.'],
              ['drop', 'Muy secas', 'Solo un 5 % de humedad.'], B_ESP],
    scene=SC_CHIM, life_title='Briquetas listas junto a la chimenea', life_sub=WOOD_SUB,
    short='Caja de 10 kg de briquetas de serrín de pino natural: alto poder calorífico, limpias, poca ceniza y fáciles de transportar y almacenar.',
    desc='Caja de cartón de 10 kg (50 × 16 × 30 cm). ' + SERRIN_DESC + STORE)

# 19 LM - caja 20 kg
add(slug='caja-briquetas-madera-20-kg', name='Caja de briquetas de madera 20 kg', short_name='Caja de briquetas 20 kg',
    tag='Caja · 20 kg', src=19.99, weight=20, label='Caja de 20 kg', srcs=['lm19-1.jpg'], img={'measure': 'lm19-2.jpg', 'benefits': 'lm19-2.jpg'},
    extra=['lm19-2.jpg'], zoom=[0.55, 0.5, 1.6], specs=SERRIN_SPECS('Caja de cartón', 20, '50 × 28 × 30 cm'),
    detail_title='Briquetas en caja de 20 kg', detail_sub='Más calor por menos viajes al trastero',
    measure_title='Caja de 20 kg', measure_sub='Medidas: 50 × 28 × 30 cm',
    measures=[['box', '20 kg', 'por caja'], ['drop', '5 %', 'humedad'], ['leaf', 'Pino', 'natural'], ['check', 'ES', 'fabricación']],
    benefits=[['box', 'Caja práctica', 'Se apila y se guarda sin ensuciar.'], ['flame', 'Alto poder calorífico', 'Madera prensada que da mucho calor.'],
              ['drop', 'Muy secas', 'Solo un 5 % de humedad.'], B_ESP],
    scene=SC_HOG, life_title='Reserva de calor en una caja', life_sub=WOOD_SUB,
    short='Caja de 20 kg de briquetas de madera natural de pino: alto poder calorífico, limpias y fáciles de transportar y almacenar.',
    desc='Caja de cartón de 20 kg (50 × 28 × 30 cm). ' + SERRIN_DESC.replace('Briquetas de serrín de madera natural de pino', 'Briquetas de madera natural de pino') + STORE)

ENC_DESC = ("Las briquetas de madera ecológicas de encina son una opción sostenible y eficiente para tu chimenea o estufa. Están fabricadas solo con madera prensada, "
            "sin aditivos ni productos químicos: 100 % naturales.\n\n"
            "Con un alto poder calorífico, garantizan una combustión duradera y limpia, con menos humo y cenizas que la leña convencional. "
            "Su formato compacto y uniforme facilita el almacenamiento y el transporte, y son ideales para estufas, chimeneas, hornos de leña y barbacoas.")
ENC_BEN = [['flame', 'Más poder calorífico', 'Combustión más duradera y constante que la leña.'], ['drop', 'Menos humo', 'Combustión limpia con poca ceniza.'],
           ['leaf', '100 % naturales', 'Solo madera prensada, sin químicos.'], ['check', 'Uso versátil', 'Estufas, chimeneas, hornos y barbacoas.']]
# 20 LM - Encina 14 kg
add(slug='briquetas-madera-ecologicas-encina-14-kg', name='Briquetas de madera ecológicas de encina 14 kg', short_name='Briquetas ecológicas de encina 14 kg',
    tag='Encina · 14 kg', src=31.99, weight=14, label='Lote de 14 kg', srcs=['lm20-1.jpg'], img={'detail': 'lm20-3.jpg', 'measure': 'lm20-4.jpg', 'benefits': 'lm20-2.jpg'},
    extra=['lm20-5.jpg', 'lm20-6.jpg'], zoom=[0.5, 0.5, 1.2],
    specs=[['Madera', 'Encina prensada'], ['Peso', '14 kg'], ['Composición', 'Sin aditivos ni químicos'], ['Combustión', 'Duradera y limpia'], ['Uso', 'Estufas, chimeneas, hornos, barbacoas']],
    detail_title='Encina que arde más tiempo', detail_sub='Combustión duradera, limpia y constante',
    measure_title='Lote de 14 kg', measure_sub='Formato compacto y uniforme',
    measures=[['box', '14 kg', 'de briquetas'], ['leaf', 'Encina', 'madera'], ['check', '100 %', 'natural'], ['flame', '4 usos', 'estufa · horno']],
    benefits=ENC_BEN, scene=os.path.join(O, 'lm20-5.jpg'), life_title='La calidez de la encina en casa', life_sub='Estufas, chimeneas, hornos y barbacoas',
    short='14 kg de briquetas de madera de encina prensada, 100 % naturales y sin aditivos: más poder calorífico que la leña y combustión limpia y duradera.',
    desc='Lote de 14 kg de briquetas de encina. ' + ENC_DESC + STORE)

# 21 LM - Encina 7 kg
add(slug='briquetas-madera-ecologicas-encina-7-kg', name='Briquetas de madera ecológicas de encina 7 kg', short_name='Briquetas ecológicas de encina 7 kg',
    tag='Encina · 7 kg', src=19.99, weight=7, label='Lote de 7 kg', srcs=['lm21-1.jpg'], img={'detail': 'lm21-3.jpg', 'measure': 'lm21-4.jpg', 'benefits': 'lm21-2.jpg'},
    extra=['lm21-5.jpg', 'lm21-6.jpg'], zoom=[0.5, 0.5, 1.2],
    specs=[['Madera', 'Encina prensada'], ['Peso', '7 kg'], ['Composición', 'Sin aditivos ni químicos'], ['Combustión', 'Duradera y limpia'], ['Uso', 'Estufas, chimeneas, hornos, barbacoas']],
    detail_title='Encina que arde más tiempo', detail_sub='Mayor poder calorífico que la leña',
    measure_title='Lote de 7 kg', measure_sub='Formato compacto y uniforme',
    measures=[['box', '7 kg', 'de briquetas'], ['leaf', 'Encina', 'madera'], ['check', '100 %', 'natural'], ['flame', '4 usos', 'estufa · horno']],
    benefits=ENC_BEN, scene=os.path.join(O, 'lm21-6.jpg'), life_title='Fuego de encina, limpio y duradero', life_sub='Estufas, chimeneas, hornos y barbacoas',
    short='7 kg de briquetas de madera de encina prensada, 100 % naturales y sin aditivos: combustión limpia, poco humo y más calor que la leña.',
    desc='Lote de 7 kg de briquetas de encina. ' + ENC_DESC + STORE)

# 22 LM - Palet 72 x 15 kg
add(slug='palet-72-paquetes-briquetas-madera-15-kg-1050-kg', name='Palet de 72 paquetes de briquetas de madera de 15 kg (1.050 kg)',
    short_name='Palet de briquetas · 72 paquetes de 15 kg', tag='72 paquetes · 1.050 kg', src=519, weight=1050, stock=10,
    label='Palet de 72 paquetes de 15 kg (1.050 kg)', srcs=['lm22-1.jpg'], img={'detail': 'lm22-2.jpg', 'benefits': 'lm22-2.jpg'},
    extra=['lm22-2.jpg'], zoom=[0.5, 0.5, 1.5],
    specs=[['Contenido', '72 paquetes de 15 kg'], ['Peso total', '1.050 kg'], ['Composición', 'Serrín y virutas prensados'],
           ['Aditivos', 'Ninguno, 100 % natural'], ['Origen', 'Producción nacional']],
    detail_title='Serrín y virutas prensados', detail_sub='Sin aditivos y sin olores',
    measure_title='Palet de 1.050 kg', measure_sub='72 paquetes de 15 kg',
    measures=[['box', '72', 'paquetes'], ['box', '15 kg', 'por paquete'], ['truck', '1.050', 'kg en total'], ['leaf', '100 %', 'natural']],
    benefits=[['flame', 'Combustión uniforme', 'Calor constante en chimeneas, estufas y calderas.'], B_NAT, ['box', 'Toda la temporada', 'Más de una tonelada en un solo pedido.'], B_TRUCK],
    scene=SC_HOG, life_title='El sustituto perfecto de la leña', life_sub='Chimeneas, estufas, hornos y calderas',
    short='Palet de 72 paquetes de 15 kg de briquetas de serrín y virutas prensados (1.050 kg): 100 % naturales, sin aditivos ni olores. Producción nacional.',
    desc=("Palet de 72 paquetes de 15 kg de briquetas de madera, 1.050 kg en total: el sustituto perfecto de la leña tradicional, 100 % ecológico y renovable, de producción nacional.\n\n"
          "Son bloques de serrines y virutas de madera prensados, 100 % naturales y sin ningún aditivo, por lo que no producen olores. "
          "Su combustión uniforme y constante las hace perfectas para chimeneas, estufas, hornos de leña y calderas.\n\n"
          "Importante: la entrega se hace en camión, por lo que el lugar de entrega debe ser accesible, sin pendientes pronunciadas y con espacio suficiente para que circule el camión." + STORE))

BBQ_LIFE = 'Barbacoas largas, brasa perfecta'
# 23 LM - Weber 4 kg
add(slug='saco-briquetas-weber-4-kg', name='Saco de briquetas Weber 4 kg para barbacoa', short_name='Briquetas Weber 4 kg', tag='Barbacoa · 4 kg',
    src=12.29, weight=4, label='Saco de 4 kg', srcs=['lm23-1.jpg'], img={'detail': 'lm23-3.jpg', 'benefits': 'lm23-2.jpg'}, extra=['lm23-2.jpg', 'lm23-3.jpg'],
    zoom=[0.5, 0.5, 1.2], detail_tag='Detalle real del producto',
    specs=[['Uso', 'Barbacoa de carbón'], ['Peso', '4 kg'], ['Encendido', 'Unos 20 minutos'], ['Duración', 'Calor durante unas 3 horas'], ['Calidad', 'Certificación DIN y TÜV']],
    detail_title='Briquetas de larga duración', detail_sub='Calor intenso y prolongado durante unas 3 horas',
    measure_title='Saco de 4 kg', measure_sub='Listas para cocinar en 20 minutos',
    measures=[['flame', '20 min', 'encendido'], ['check', '3 h', 'de calor'], ['box', '4 kg', 'por saco'], ['leaf', '100 %', 'natural']],
    benefits=[B_BBQ_FAST, B_BBQ_LONG, ['leaf', 'Sabor puro', 'Madera residual natural, sin químicos añadidos.'], ['check', 'Certificadas', 'Calidad DIN y TÜV.']],
    scene=SC_BBQ, life_title=BBQ_LIFE, life_sub='Barbacoas de carbón', why='¿Por qué elegir estas briquetas?',
    short='Saco de 4 kg de briquetas Weber para barbacoa: encendido en unos 20 minutos y calor durante unas 3 horas. Madera 100 % natural, certificación DIN y TÜV.',
    desc=("Saco de briquetas Weber de 4 kg, formuladas para la barbacoa perfecta. Retienen el calor durante unas 3 horas, mucho más que las briquetas tradicionales.\n\n"
          "Se encienden de forma rápida y fácil en solo 20 minutos y arden de forma intensa y prolongada. "
          "Elaboradas con madera residual 100 % natural, con certificación DIN y TÜV y sin sustancias químicas añadidas: solo saborearás los alimentos."))

# 24 LM - Weber 8 kg
add(slug='saco-briquetas-weber-8-kg', name='Saco de briquetas Weber 8 kg para barbacoa', short_name='Briquetas Weber 8 kg', tag='Barbacoa · 8 kg',
    src=21.29, weight=8, label='Saco de 8 kg', srcs=['lm24-1.jpg'], img={'detail': 'lm24-3.jpg', 'measure': 'lm24-2.jpg', 'benefits': 'lm24-4.jpg', 'specs': 'lm24-5.jpg'},
    extra=['lm24-5.jpg'], zoom=[0.5, 0.5, 1.2], detail_tag='Detalle real del producto', scene=os.path.join(O, 'lm24-2.jpg'),
    specs=[['Uso', 'Barbacoa de carbón'], ['Peso', '8 kg'], ['Tipo', 'Briquetas de carbón'], ['Duración', 'Unas 3 horas de combustión'], ['Marca', 'Weber']],
    detail_title='Brasa uniforme en la parrilla', detail_sub='Combustión muy superior a las briquetas tradicionales',
    measure_title='Saco de 8 kg', measure_sub='Para muchas barbacoas',
    measures=[['box', '8 kg', 'por saco'], ['check', '3 h', 'de combustión'], ['flame', 'BBQ', 'carbón'], ['leaf', 'Weber', 'marca']],
    benefits=[B_BBQ_LONG, ['flame', 'Calor uniforme', 'Brasa regular en toda la parrilla.'], ['box', 'Formato grande', '8 kg para muchas barbacoas.'], ['check', 'Calidad Weber', 'Briquetas de la marca de referencia.']],
    life_title=BBQ_LIFE, life_sub='Barbacoas de carbón',
    short='Bolsa de 8 kg de briquetas de carbón Weber: unas 3 horas de combustión, mucho más que las briquetas tradicionales. Para barbacoa.',
    desc=("Bolsa de briquetas de carbón Weber de 8 kg. Estas briquetas garantizan una combustión mucho más larga que las briquetas tradicionales: alrededor de 3 horas.\n\n"
          "Un formato grande para disfrutar de muchas barbacoas con brasa uniforme en toda la parrilla."))

# 25 LM - Weber coco 4 kg
add(slug='briquetas-cascara-coco-weber-4-kg', name='Briquetas de cáscara de coco Weber 4 kg', short_name='Briquetas de coco Weber 4 kg', tag='Coco · 4 kg',
    src=12.99, weight=4, label='Saco de 4 kg', srcs=['lm25-1.jpg'], img={'detail': 'lm25-2.jpg', 'benefits': 'lm25-3.jpg'}, extra=['lm25-2.jpg'],
    zoom=[0.5, 0.5, 1.2], detail_tag='Detalle real del producto',
    specs=[['Materia prima', 'Cáscara de coco carbonizada'], ['Aglutinante', 'Almidón de tapioca'], ['Encendido', 'Unos 20 minutos'], ['Cocción', 'Hasta 3 horas'], ['Madera', 'No contiene']],
    detail_title='Coco carbonizado, cero madera', detail_sub='Combustible de alta eficiencia para la barbacoa',
    measure_title='Saco de 4 kg', measure_sub='Hasta 3 horas de cocción',
    measures=[['flame', '20 min', 'encendido'], ['check', '3 h', 'de cocción'], ['box', '4 kg', 'por saco'], ['leaf', '100 %', 'natural']],
    benefits=[B_BBQ_FAST, ['check', 'Hasta 3 horas', 'Alta eficiencia: cocina más con menos.'], ['leaf', 'Sin madera', 'Cáscara de coco y almidón de tapioca.'], ['flame', 'Calor estable', 'Brasa regular de principio a fin.']],
    scene=SC_BBQ, life_title='Barbacoa sostenible y eficiente', life_sub='Barbacoas de carbón',
    short='Saco de 4 kg de briquetas Weber de cáscara de coco carbonizada y almidón de tapioca, sin madera: encendido en 20 minutos y hasta 3 horas de cocción.',
    desc=("Las briquetas de coco Weber son un combustible de alta eficiencia que ofrece hasta 3 horas de cocción, con un tiempo de encendido de solo 20 minutos.\n\n"
          "Están hechas con materiales 100 % naturales, cáscara de coco carbonizada y almidón de tapioca, y no contienen madera."))

# 26 LM - Weber coco 2 kg
add(slug='briquetas-coco-weber-2-kg', name='Briquetas de coco Weber 2 kg', short_name='Briquetas de coco Weber 2 kg', tag='Coco · 2 kg',
    src=7.49, weight=2, label='Saco de 2 kg', srcs=['lm26-1.jpg'], img={'detail': 'lm25-2.jpg', 'benefits': 'lm26-2.jpg'}, extra=['lm26-2.jpg'],
    zoom=[0.5, 0.5, 1.2], detail_tag='Detalle real del producto',
    specs=[['Materia prima', 'Cáscara de coco carbonizada'], ['Aglutinante', 'Almidón de tapioca'], ['Encendido', 'Unos 20 minutos'], ['Combustión', 'Hasta 4 horas'], ['Madera', 'No contiene']],
    detail_title='Coco carbonizado, cero madera', detail_sub='Hasta 4 horas de combustión',
    measure_title='Saco de 2 kg', measure_sub='Ideal para barbacoas pequeñas',
    measures=[['flame', '20 min', 'encendido'], ['check', '4 h', 'de combustión'], ['box', '2 kg', 'por saco'], ['leaf', '100 %', 'natural']],
    benefits=[B_BBQ_FAST, ['check', 'Hasta 4 horas', 'Combustión de alto rendimiento.'], ['leaf', 'Sin madera', 'Cáscara de coco y almidón de tapioca.'], ['box', 'Formato práctico', '2 kg fáciles de llevar.']],
    scene=SC_BBQ, life_title='Brasa de coco para tu parrilla', life_sub='Barbacoas de carbón',
    short='Saco de 2 kg de briquetas de coco Weber: cáscara de coco carbonizada y almidón de tapioca, sin madera. 20 minutos de encendido y hasta 4 horas de combustión.',
    desc=("Briquetas de coco Weber, un combustible de alto rendimiento para barbacoas: 20 minutos de encendido y hasta 4 horas de combustión.\n\n"
          "Hechas con material 100 % natural, cáscaras de coco carbonizadas y almidón de tapioca, sin madera."))

# 27 LM - carbón 3 kg
add(slug='saco-briquetas-carbon-vegetal-3-kg-encendido-rapido', name='Saco de briquetas de carbón vegetal 3 kg (encendido rápido)',
    short_name='Saco de briquetas de carbón 3 kg', tag='Carbón vegetal · 3 kg', src=5.29, weight=3, label='Saco de 3 kg',
    srcs=['lm27-1.jpg'], img={'detail': 'lm27-2.jpg', 'benefits': 'lm27-3.jpg'}, extra=['lm27-2.jpg'], zoom=[0.5, 0.6, 1.4], detail_tag='Detalle real del producto',
    specs=[['Composición', 'Carbón 100 % vegetal'], ['Peso', '3 kg'], ['Encendido', 'Unos 20 minutos'], ['Duración', 'Hasta 2 horas'], ['Uso', 'Barbacoa y parrilla']],
    detail_title='Carbón 100 % vegetal', detail_sub='Sabor y aroma ahumado excepcional',
    measure_title='Saco de 3 kg', measure_sub='Muchas brasas de prendido rápido',
    measures=[['flame', '20 min', 'encendido'], ['check', '2 h', 'de brasa'], ['box', '3 kg', 'por saco'], ['leaf', '100 %', 'vegetal']],
    benefits=[B_BBQ_FAST, ['leaf', 'Sabor ahumado', 'Carbón de leña que perfuma los alimentos.'], ['check', 'Hasta 2 horas', 'Brasa duradera para toda la comida.'], ['drop', 'Manos limpias', 'No mancha y apenas deja residuos.']],
    scene=SC_BBQ, life_title='Sabor de brasa en 20 minutos', life_sub='Barbacoas y parrillas',
    short='Saco de 3 kg de briquetas de carbón 100 % vegetal: listas en 20 minutos, hasta 2 horas de brasa y aroma ahumado. No manchan las manos.',
    desc=("Saco de 3 kg de briquetas de carbón 100 % vegetal, elaboradas a partir de la carbonización de leña: aportan a tus alimentos un sabor y un aroma ahumado excepcionales.\n\n"
          "Producen muchas brasas de prendido rápido: en 20 minutos están listas para usar y duran hasta 2 horas. Además, no manchan las manos y apenas generan residuos."))

assert len(P) == 27 and len({p['slug'] for p in P}) == 27

if MODE == 'json':
    json.dump(P, open(os.path.join(ROOT, 'products.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    print(len(P))
else:
    pos = 61
    for p in P:
        p.update(cat='briquetas', badge=None, pos=pos, nimg=6 + len(p['extra']))
        pos += 1
        w = p['weight']
        p['ppk'] = round(p['price'] / w, 4)
        kwh = p.get('kwh') or (p['kcal'] / 860 if p.get('kcal') else None)
        p['kwh'] = round(p['ppk'] / kwh, 4) if kwh else None
        p['options'] = [(p['label'], w, None, None, p['price'], float(p['src']), p['stock'])]
        p['short_alt'] = p['short_name']
        p['short'], p['desc'] = p['short'], p['desc']
        for i in range(p['nimg']):
            assert os.path.exists(os.path.join(ROOT, 'out', f"real-{p['slug']}-{i + 1:02d}.jpg")), (p['slug'], i)
        assert not os.path.exists(os.path.join(ROOT, 'out', f"real-{p['slug']}-{p['nimg'] + 1:02d}.jpg")), p['slug']
    ALTS = ['{n}', 'Ficha técnica: {n}', 'Detalle real: {n}', 'Formato y medidas: {n}', 'Ventajas: {n}', '{n} en uso', 'Otra vista: {n}', 'Vista adicional: {n}']
    _ALTS = ALTS
    exec(open(os.path.join(ROOT, '_tail.py'), encoding='utf-8').read().replace(
        "short = p['name'].split(' (')[0]", "short = p['short_alt']").replace(
        "alt = ALTS[i].format(n=short)", "alt = _ALTS[i].format(n=short)"))
