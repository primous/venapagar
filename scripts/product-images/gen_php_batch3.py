"""Batch 3 (pellets): PHP entries for RealWoodCatalogSeeder (positions 29-37)."""
import os, sys
sys.stdout.reconfigure(encoding='utf-8')
ROOT = os.path.dirname(os.path.abspath(__file__))

ALTS = [
    '{n}', 'Ficha técnica de {n}', 'Detalle real del pellet: {n}', 'Medidas y formato de {n}',
    'Ventajas de {n}', '{n} para estufa y caldera en casa', 'Vista del formato de {n}',
]

STORE = ("\n\nConserva los sacos cerrados en un lugar seco, cubierto y ventilado, separados del suelo y protegidos de la lluvia: "
         "la humedad deteriora el pellet y reduce su rendimiento.")

P = [
    dict(slug='saco-pellets-enplus-a1-lenas-oliver-15-kg', name='Saco de pellets ENplus A1 Leñas Oliver 15 kg', badge=None,
         short='Pellet 100 % pino sin aditivos, certificado ENplus A1 (ES 051): 4,6 kWh/kg, cenizas <0,7 % y humedad <10 %. Por saco o en palet de 40 o 77 sacos.',
         desc=("Si buscas un saco de pellets de 15 kg fiable para tu estufa o caldera, este pellet de Leñas Oliver es una apuesta segura: certificado ENplus A1 (código ES 051), con calidad constante y compatible con los requisitos de garantía de la mayoría de estufas y calderas.\n\n"
               "Pellet de madera 100 % pino, sin aditivos ni aglomerantes, procedente de residuos de serrería y limpiezas forestales de Valencia. Poder calorífico de 4,6 kWh/kg, cenizas inferiores al 0,7 %, finos <0,5 %, humedad <10 %, durabilidad mecánica ≥98 % y diámetro de 6 ± 1 mm para una alimentación fluida y sin atascos.\n\n"
               "Cómpralo por sacos sueltos o ahorra por palet de 40 o 77 sacos." + STORE),
         price=6.19, src=8.25, weight=15, ppk=0.4127, kwh=0.0897, stock=200, pos=29,
         options=[('1 saco de 15 kg', 15, None, None, 6.19, 8.25, 200),
                  ('Palet de 40 sacos (600 kg)', 600, None, None, 247.50, 330.00, 10),
                  ('Palet de 77 sacos (1.155 kg)', 1155, None, None, 409.45, 545.93, 10)], nimg=6),
    dict(slug='big-bag-pellets-enplus-a1-1000-kg', name='Big Bag de pellets ENplus A1 1000 kg', badge=None,
         short='1.000 kg de pellet ENplus A1 de madera 100 % natural en un Big Bag reforzado: aprox. 4,6 kWh/kg, cenizas <0,7 %. Para calderas, silos y grandes consumos.',
         desc=("El Big Bag de pellet ENplus A1 de 1.000 kg es la solución para viviendas grandes, comunidades, alojamientos rurales, hostelería o cualquier consumo continuo: más autonomía, menos pedidos y menos plástico que el pellet en sacos.\n\n"
               "Pellet de serrín de madera 100 % natural, sin aditivos: poder calorífico de aprox. 4,6 kWh/kg, cenizas <0,7 %, humedad <10 %, finos ≤0,5 %, diámetro de 6 ± 1 mm y longitud entre 3,15 y 40 mm.\n\n"
               "Big Bag reforzado con boca superior e inferior y cierre por cuerda: conecta la salida inferior directamente a tu tolva o silo. Para moverlo se necesita carretilla elevadora o grúa." + STORE),
         price=390.00, src=520.00, weight=1000, ppk=0.3900, kwh=0.0848, stock=20, pos=30,
         options=[('Big Bag de 1.000 kg', 1000, None, None, 390.00, 520.00, 20)], nimg=6),
    dict(slug='palet-77-sacos-pellets-enplus-a1-mansele', name='Palet de pellets ENplus A1 · 77 sacos (1.155 kg)', badge=None,
         short='Palet completo de 77 sacos de 15 kg de pellet certificado ENplus A1: 1.155 kg para buena parte de la temporada, con entrega a domicilio en la península.',
         desc=("Un único pedido y combustible para buena parte del invierno: palet de 77 sacos de pellet de 15 kg certificado ENplus A1, con un peso total de 1.155 kg.\n\n"
               "Un formato cómodo para planificar la temporada, reducir la frecuencia de compra y tener siempre a mano un pellet de calidad constante, con combustión regular y muy poca ceniza.\n\n"
               "Entrega paletizada a pie de calle en la península: se necesita acceso asfaltado, anchura suficiente y una zona para maniobrar." + STORE),
         price=340.73, src=454.30, weight=1155, ppk=0.2950, kwh=None, stock=20, pos=31,
         options=[('Palet de 77 sacos de 15 kg (1.155 kg)', 1155, None, None, 340.73, 454.30, 20)], nimg=7),
    dict(slug='palet-42-sacos-pellets-ecomind-enplus-a1', name='Palet de pellets Ecomind ENplus A1 · 42 sacos (630 kg)', badge=None,
         short='Medio palet de 42 sacos de 15 kg de pellet gallego Ecomind, todos de calidad ENplus A1. Ideal si tienes poco espacio, consumo ocasional o quieres probar la marca.',
         desc=("El formato perfecto para consumidores ocasionales, para quien tiene poco espacio de almacenaje o para quien quiere probar la marca antes de hacer un pedido más grande.\n\n"
               "Recibes un palet con 42 sacos de pellet de 15 kg (630 kg en total), todos de calidad ENplus A1, fabricados en Galicia.\n\n"
               "Guarda el pellet en un lugar seco y ventilado, sin superar los 40 ºC." + STORE),
         price=243.75, src=325.00, weight=630, ppk=0.3869, kwh=None, stock=20, pos=32,
         options=[('Palet de 42 sacos de 15 kg (630 kg)', 630, None, None, 243.75, 325.00, 20)], nimg=6),
    dict(slug='palet-70-sacos-pellets-enan-bio-enplus-a1', name='Palet ENAN Bio · 70 sacos de pellets de 15 kg (1.050 kg)', badge=None,
         short='Pellet de pino 100 % sin corteza ni aditivos, certificado ENplus A1 y DINplus: 5,0 kWh/kg, 0,4 % de cenizas y 6,1 % de humedad. Palet de 70 sacos (1.050 kg).',
         desc=("El palet de pellets ENAN Bio está formado por 70 sacos de 15 kg, 1.050 kg en total, de pellet de madera de pino 100 % sin corteza ni aditivos, para estufas, calderas y sistemas de calefacción de biomasa.\n\n"
               "Datos técnicos: poder calorífico neto de 5,0 kWh/kg, humedad del 6,1 %, cenizas del 0,4 %, finos del 0,20 % y durabilidad mecánica del 98,9 %. Certificado ENplus A1 y DINplus, con materia prima con certificación PEFC de gestión forestal sostenible.\n\n"
               "Entrega paletizada a pie de calle: el transportista no sube escaleras ni introduce la mercancía en la vivienda o el garaje." + STORE),
         price=441.00, src=588.00, weight=1050, ppk=0.4200, kwh=0.0840, stock=20, pos=33,
         options=[('Palet de 70 sacos de 15 kg (1.050 kg)', 1050, None, None, 441.00, 588.00, 20)], nimg=6),
    dict(slug='pellets-bioforestal-palet-medio-palet-big-bag', name='Pellets Bioforestal ENplus A1 y DINplus (palet, medio palet o Big Bag)', badge=None,
         short='Pellet de fabricación propia en Galicia con doble certificado ENplus A1 y DINplus. Elige medio palet de 42 sacos, palet de 70 sacos o Big Bag de 1.000 kg.',
         desc=("Pellet de fabricación propia, directo de la planta de Bioforestal en Galicia, con doble certificado ENplus A1 y DINplus para estufas y calderas exigentes.\n\n"
               "Elige el formato que mejor encaja con tu espacio y tu consumo: medio palet de 42 sacos de 15 kg (630 kg), palet completo de 70 sacos (1.050 kg) o Big Bag de 1.000 kg.\n\n"
               "Entrega a domicilio en 2 a 10 días hábiles." + STORE),
         price=251.25, src=335.00, weight=630, ppk=0.3988, kwh=None, stock=30, pos=34,
         options=[('Medio palet de 42 sacos (630 kg)', 630, None, None, 251.25, 335.00, 10),
                  ('Palet de 70 sacos (1.050 kg)', 1050, None, None, 352.50, 470.00, 10),
                  ('Big Bag de 1.000 kg', 1000, None, None, 345.00, 460.00, 10)], nimg=7),
    dict(slug='saco-pellets-enplus-a1-15-kg-carbon-verde', name='Saco de pellets ENplus A1 15 kg Carbón Verde', badge=None,
         short='Saco de 15 kg de pellet certificado ENplus A1 para estufas y calderas domésticas. Por saco o en palet de 70 sacos (1.050 kg).',
         desc=("Sacos de pellets de 15 kg certificados ENplus A1, un formato cómodo para estufas y calderas de uso doméstico.\n\n"
               "Compra de forma flexible según tu consumo, tu espacio y la frecuencia de uso: un saco para reponer o un palet completo de 70 sacos (1.050 kg) para toda la temporada.\n\n"
               "Combustión regular y calor estable, con un suministro fiable gracias al stock en nave." + STORE),
         price=3.75, src=5.00, weight=15, ppk=0.2500, kwh=None, stock=200, pos=35,
         options=[('1 saco de 15 kg', 15, None, None, 3.75, 5.00, 200),
                  ('Palet de 70 sacos (1.050 kg)', 1050, None, None, 262.50, 350.00, 10)], nimg=7),
    dict(slug='pellet-saco-15-kg-bajo-en-cenizas', name='Pellet en saco de 15 kg bajo en cenizas', badge=None,
         short='Pellet de alta densidad (645 kg/m³) con solo 0,53 % de cenizas y 7,92 % de humedad, 4.203 kcal/kg. Saco de 15 kg cómodo y manejable.',
         desc=("El pellet en saco de 15 kg es el combustible ecológico ideal para una calefacción doméstica eficiente: alto poder calorífico y bajo nivel de cenizas para un calor constante, limpio y duradero.\n\n"
               "Especificaciones: humedad del 7,92 %, densidad de 645,2 kg/m³, cenizas del 0,53 % y poder calorífico inferior de 4.202,99 kcal/kg. Cumple las normas EN 14775, EN 15104 y UNE 164001.\n\n"
               "El formato de 15 kg es cómodo de guardar y de cargar a diario en la estufa o la caldera." + STORE),
         price=4.50, src=6.00, weight=15, ppk=0.3000, kwh=0.0614, stock=200, pos=36,
         options=[('1 saco de 15 kg', 15, None, None, 4.50, 6.00, 200)], nimg=6),
    dict(slug='saco-15-kg-pellet-de-madera-de-haya', name='Saco de 15 kg de pellet de madera de haya', badge=None,
         short='Pellet 100 % de haya natural, humedad inferior al 8 % y cenizas por debajo del 1 %. Diámetro 6 mm. Para estufas de pellets y barbacoas.',
         desc=("Saco de 15 kg de pellet de madera de haya de calidad premium, con bajo contenido en agua y muy poca ceniza.\n\n"
               "Características: 100 % madera de haya natural, humedad inferior al 8 %, cenizas por debajo del 1 %, diámetro de 6 mm y longitud entre 7 y 36 mm.\n\n"
               "Perfecto para estufas de pellets y también para barbacoas y ahumadores de pellet, donde la haya aporta un aroma suave." + STORE),
         price=18.71, src=24.95, weight=15, ppk=1.2473, kwh=None, stock=100, pos=37,
         options=[('1 saco de 15 kg', 15, None, None, 18.71, 24.95, 100)], nimg=6),
]
for p in P:
    p['cat'] = 'pellets'

from decimal import Decimal, ROUND_HALF_UP
r = lambda v: float(Decimal(str(v)) * Decimal('0.75')).__round__(4)
for p in P:
    assert float((Decimal(str(p['src'])) * Decimal('0.75')).quantize(Decimal('0.01'), ROUND_HALF_UP)) == p['price'], p['slug']
    for o in p['options']:
        assert float((Decimal(str(o[5])) * Decimal('0.75')).quantize(Decimal('0.01'), ROUND_HALF_UP)) == o[4], (p['slug'], o)
    for i in range(p['nimg']):
        assert os.path.exists(os.path.join(ROOT, 'out', f"real-{p['slug']}-{i + 1:02d}.jpg")), (p['slug'], i)
    assert not os.path.exists(os.path.join(ROOT, 'out', f"real-{p['slug']}-{p['nimg'] + 1:02d}.jpg")), p['slug']

exec(open(os.path.join(ROOT, '_tail.py'), encoding='utf-8').read())
