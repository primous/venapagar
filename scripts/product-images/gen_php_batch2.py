"""Batch 2: PHP entries for RealWoodCatalogSeeder (positions 16-28)."""
import os, sys
sys.stdout.reconfigure(encoding='utf-8')
ROOT = os.path.dirname(os.path.abspath(__file__))

ALTS = [
    '{n}', 'Ficha técnica de {n}', 'Detalle real de la madera: {n}', 'Medidas y formato de {n}',
    'Ventajas de {n}', '{n} para estufa y chimenea en casa', 'Vista del formato de {n}',
]

GREEN = ("\n\nImportante: es leña verde, recién cortada y sin secar. Almacénala en un lugar ventilado y protegido de la lluvia "
         "durante varios meses antes de quemarla; así aprovecharás todo su poder calorífico.")

P = [
    dict(slug='lena-de-haya-30-cm-palet-1-7-estereos', name='Leña de haya 30 cm · Palet 1,7 estéreos', badge=None,
         short='Haya 100 % en troncos de 30 cm secados en horno (humedad <25 %). 1 m³ apilado en palet (aprox. 1,7 estéreos y 600 kg): buen lecho de brasas y una llama preciosa.',
         desc=("Leña 100 % de haya, una madera dura muy apreciada por su llama bonita y regular y por el buen lecho de brasas que deja, ideal para mantener el calor durante horas.\n\n"
               "Troncos de 30 cm, el corte perfecto para estufas, insertables y chimeneas, secados en horno hasta una humedad inferior al 25 %.\n\n"
               "Se sirve en 1 m³ apilado sobre palet perdido (aprox. 1,7 estéreos y unos 600 kg). Envío a domicilio en la península con camión y transpaleta."),
         price=181.19, src=241.58, weight=600, ppk=0.3020, kwh=0.0839, stock=20, pos=16,
         options=[('Palet 1 m³ apilado (aprox. 1,7 estéreos) · corte 30 cm', 600, 1.00, 30, 181.19, 241.58, 20)], nimg=6),
    dict(slug='lena-de-haya-malla-ventilada-1-65-m3', name='Leña de haya en malla ventilada (1,65 m³)', badge=None,
         short='Haya troceada de 35–40 cm con corteza, secada al aire durante 6 meses. Palet de 1,65 m³ (aprox. 560 kg) en malla ventilada.',
         desc=("Leña de haya troceada con corteza, en piezas de 35 a 40 cm, secada al aire durante 6 meses para ofrecer un alto poder calorífico.\n\n"
               "Se presenta en palet de 120 × 100 × 150 cm envuelto en malla ventilada: la leña respira, se mantiene seca y no coge humedad durante el almacenamiento.\n\n"
               "Cada palet contiene 1,65 m³ de leña, aproximadamente 560 kg. Perfecta para chimeneas, estufas y calefacción de leña."),
         price=96.56, src=128.74, weight=560, ppk=0.1724, kwh=None, stock=20, pos=17,
         options=[('Palet malla 1,65 m³ (aprox. 560 kg) · corte 35–40 cm', 560, 1.65, 40, 96.56, 128.74, 20)], nimg=6),
    dict(slug='lena-de-roble-estandar-saca-90x90x90', name='Leña de roble estándar en saca 90 × 90 × 90', badge=None,
         short='Recortes de tabla de roble 100 % sin corteza en saca de 90 × 90 × 90 cm (aprox. 450 kg). Leña verde de forma regular, fácil de apilar: 4.600 kcal/kg al 15 % de humedad.',
         desc=("Leña de roble 100 % procedente de recortes de tabla del aserradero, sin corteza y de forma regular: se apila y se almacena con orden y aprovecha al máximo la madera de bosques gestionados de forma responsable.\n\n"
               "El roble es una de las maderas con más poder calorífico: unas 4.600 kcal/kg una vez seco al 15 % de humedad, con un calor intenso y duradero.\n\n"
               "Se sirve en saca de 90 × 90 × 90 cm, aproximadamente 450 kg." + GREEN),
         price=51.09, src=68.12, weight=450, ppk=0.1135, kwh=None, stock=30, pos=18,
         options=[('Saca 90 × 90 × 90 cm (aprox. 450 kg)', 450, 0.73, None, 51.09, 68.12, 30)], nimg=6),
    dict(slug='lena-de-roble-y-haya-secada-en-horno', name='Leña de roble y haya secada en horno', badge='dry',
         short='Roble y haya de primera selección secados en horno con humedad inferior al 18 %: encendido fácil, llama viva y brasas duraderas, sin exceso de ceniza ni creosota.',
         desc=("La pareja perfecta para tu estufa o chimenea: la haya prende con facilidad y da una llama viva, y el roble aporta brasas compactas que mantienen el calor durante horas.\n\n"
               "Secada en horno con humedad controlada inferior al 18 %: arde sin humaredas, alcanza rápido su temperatura óptima y no deja exceso de ceniza ni de creosota en el tiro.\n\n"
               "Consérvala en un lugar techado y ventilado, elevada del suelo. Entrega a pie de calle con camión con plataforma elevadora y transpaleta en la península."),
         price=52.50, src=70.00, weight=None, ppk=None, kwh=None, stock=25, pos=19,
         options=[('Palet de roble y haya secados en horno', None, None, None, 52.50, 70.00, 25)], nimg=6),
    dict(slug='paquete-lena-encina-y-roble-36-cm', name='Paquete de leña de encina y roble 36 cm', badge=None,
         short='Paquetes de 14 litros de leña de encina (carrasca) y roble, astillada y seca, en troncos de 36 cm. Por unidad o en palet de 60, 120 o 150 paquetes.',
         desc=("La leña de siempre en un paquete cómodo: encina (carrasca) y roble, dos de las maderas más duras y caloríficas, astilladas y secas para que prendan mejor y dejen muchas brasas consistentes.\n\n"
               "Cada paquete contiene 14 litros de leña en troncos de 36 cm, que entran en cualquier estufa, chimenea, barbacoa o paellero. Fácil de transportar y de guardar en casa.\n\n"
               "Cómpralo por unidad o ahorra por palet: 60, 120 o 150 paquetes."),
         price=4.35, src=5.80, weight=None, ppk=None, kwh=None, stock=200, pos=20,
         options=[('1 paquete de 14 L', None, None, 36, 4.35, 5.80, 200),
                  ('Palet de 60 paquetes', None, 0.84, 36, 261.00, 348.00, 10),
                  ('Palet de 120 paquetes', None, 1.68, 36, 495.90, 661.20, 10),
                  ('Palet de 150 paquetes', None, 2.10, 36, 562.50, 750.00, 10)], nimg=7),
    dict(slug='lena-de-roble-taco-troceado-saca-90x90x90', name='Leña de roble taco troceado en saca 90 × 90 × 90', badge=None,
         short='Roble 100 % en taco troceado de 30–40 cm, en saca de 90 × 90 × 90 cm (aprox. 450 kg). Leña verde de calor intenso: 4.600 kcal/kg al 15 % de humedad.',
         desc=("Leña de roble 100 % en taco troceado de 30 a 40 cm, un corte cómodo para la mayoría de estufas y chimeneas.\n\n"
               "El roble ofrece un calor prolongado y unas brasas duraderas: unas 4.600 kcal/kg una vez seco al 15 % de humedad. Madera de montes gestionados de forma sostenible.\n\n"
               "Se sirve en saca resistente de 90 × 90 × 90 cm, aproximadamente 450 kg, fácil de transportar y almacenar." + GREEN),
         price=58.81, src=78.41, weight=450, ppk=0.1307, kwh=None, stock=30, pos=21,
         options=[('Saca 90 × 90 × 90 cm (aprox. 450 kg) · taco 30–40 cm', 450, 0.73, 40, 58.81, 78.41, 30)], nimg=6),
    dict(slug='troncos-de-haya-o-carpe-50-cm-1-5-estereos', name='Troncos de haya o carpe 50 cm · 1,5 estéreos', badge=None,
         short='Troncos de haya o carpe de 50 cm con secado mínimo de 18 meses, de bosques del Franco Condado, Vosgos y Jura. 1,5 estéreos (aprox. 400 kg).',
         desc=("Haya o carpe en troncos de 50 cm, maderas duras de llama clara y regular y aroma agradable, ideales para chimeneas abiertas y hogares grandes.\n\n"
               "Proceden de bosques del Franco Condado, los Vosgos y el Jura y tienen un secado mínimo de 18 meses: arden con poco humo y cuidan tu instalación gracias a su baja humedad.\n\n"
               "Se sirven en 1,5 estéreos, aproximadamente 400 kg. Brasas duraderas que facilitan la recarga."),
         price=93.75, src=125.00, weight=400, ppk=0.2344, kwh=None, stock=20, pos=22,
         options=[('1,5 estéreos (aprox. 400 kg) · corte 50 cm', 400, None, 50, 93.75, 125.00, 20)], nimg=6),
    dict(slug='big-bag-lena-de-haya-astillada-pequena-35-cm', name='Big Bag leña de haya astillada pequeña 35 cm', badge='dry',
         short='Haya 100 % astillada en piezas pequeñas de 35 cm, humedad 18 %, hecha a mano. Big Bag de 80 × 80 × 90 cm con 500 kg al envasar: especial pizzerías, asadores y cocinas.',
         desc=("Leña de haya astillada en piezas pequeñas, preparada a mano: prende rápido y da una llama viva, perfecta para hornos de pizza, asadores, parrillas, cocinas económicas, paellas y calçots.\n\n"
               "Troncos de 35 cm con una humedad del 18 %, listos para usar.\n\n"
               "Se sirve en Big Bag de 80 × 80 × 90 cm con 500 kg al envasar. El peso puede variar ligeramente con el tiempo por la pérdida natural de humedad."),
         price=109.50, src=146.00, weight=500, ppk=0.2190, kwh=None, stock=20, pos=23,
         options=[('Big Bag 500 kg · corte 35 cm', 500, None, 35, 109.50, 146.00, 20)], nimg=6),
    dict(slug='big-bag-lena-de-haya-500-kg', name='Big Bag leña de haya 500 kg', badge='dry',
         short='Haya 100 % con 18 % de humedad en Big Bag de 80 × 80 × 90 cm (500 kg al envasar). Elige tu corte: 30, 35 o 40 cm.',
         desc=("Leña 100 % de haya seleccionada y preparada a mano, con alto poder calorífico y baja humedad (18 %): calor constante y brasas que mantienen la temperatura durante horas.\n\n"
               "Elige el corte que mejor se adapta a tu estufa, insertable o chimenea: 30, 35 o 40 cm.\n\n"
               "Se sirve en Big Bag de 80 × 80 × 90 cm con 500 kg al envasar. El peso puede variar ligeramente con el tiempo por la pérdida natural de humedad."),
         price=101.25, src=135.00, weight=500, ppk=0.2025, kwh=None, stock=30, pos=24,
         options=[('Big Bag 500 kg · corte 30 cm', 500, None, 30, 101.25, 135.00, 10),
                  ('Big Bag 500 kg · corte 35 cm', 500, None, 35, 101.25, 135.00, 10),
                  ('Big Bag 500 kg · corte 40 cm', 500, None, 40, 101.25, 135.00, 10)], nimg=6),
    dict(slug='lena-de-haya-en-palet-1-2-m3', name='Leña de haya en palet 1 m³ / 2 m³', badge=None,
         short='Haya 100 % de Navarra secada al sol durante al menos 6 meses, troncos de máx. 40 × 20 cm. Palet precintado a granel de 1 m³ (aprox. 500 kg) o 2 m³ (aprox. 1.000 kg).',
         desc=("Leña de haya de Navarra, una madera dura y pesada que da mucha llama y un gran poder calorífico, con pocas cenizas.\n\n"
               "Troncos troceados de un tamaño máximo de 40 × 20 cm, secados de forma natural al sol durante un mínimo de 6 meses.\n\n"
               "Se sirve a granel en palet precintado de base 100 × 120 cm: 1 m³ (altura aprox. 100 cm, unos 500 kg) o 2 m³ (altura aprox. 180 cm, unos 1.000 kg)."),
         price=205.50, src=274.00, weight=500, ppk=0.4110, kwh=None, stock=20, pos=25,
         options=[('Palet 1 m³ (aprox. 500 kg)', 500, 1.00, 40, 205.50, 274.00, 10),
                  ('Palet 2 m³ (aprox. 1.000 kg)', 1000, 2.00, 40, 312.00, 416.00, 10)], nimg=7),
    dict(slug='lena-de-haya-30-cm-big-bag-1-9-estereos', name='Leña de haya 30 cm · Big Bag 1,9 estéreos', badge=None,
         short='Haya 100 % presecada en troncos de 30 cm, aprox. 1,9 estéreos a granel (unos 800 kg) en Big Bag sobre palet. Sácala de la bolsa y quémala, sin apilar.',
         desc=("Leña 100 % de haya en troncos de 30 cm, el corte más cómodo para estufas e insertables.\n\n"
               "Presecada y servida a granel en Big Bag sobre palet: aproximadamente 1,9 estéreos y unos 800 kg. Comodidad total: no hace falta apilarla, sácala directamente de la bolsa y llévala a la estufa.\n\n"
               "Envío a domicilio en la península con camión y transpaleta."),
         price=202.37, src=269.82, weight=800, ppk=0.2530, kwh=None, stock=20, pos=26,
         options=[('Big Bag aprox. 1,9 estéreos (800 kg) · corte 30 cm', 800, None, 30, 202.37, 269.82, 20)], nimg=6),
    dict(slug='lena-de-haya-saco-12-kg', name='Leña de haya en saco de 12 kg', badge=None,
         short='Haya 100 % con secado natural mínimo de 6 meses, en sacos de 12 kg cómodos de llevar y guardar. Por unidad o en palet de 21, 40 o 70 sacos.',
         desc=("Leña de haya en sacos de 12 kg, siempre a mano: cómodos de llevar en el coche, de subir a casa y de guardar en cualquier rincón.\n\n"
               "Secado natural durante un mínimo de 6 meses: llama viva y luminosa, pocas cenizas y gran poder calorífico. La favorita de las pizzerías y perfecta para estufas, chimeneas y hornos de leña.\n\n"
               "Cómprala por unidad o ahorra por palet: 21, 40 o 70 sacos."),
         price=7.55, src=10.07, weight=12, ppk=0.6292, kwh=None, stock=200, pos=27,
         options=[('1 saco de 12 kg', 12, None, None, 7.55, 10.07, 200),
                  ('Palet de 21 sacos (252 kg)', 252, None, None, 158.60, 211.47, 10),
                  ('Palet de 40 sacos (480 kg)', 480, None, None, 259.20, 345.60, 10),
                  ('Palet de 70 sacos (840 kg)', 840, None, None, 395.85, 527.80, 10)], nimg=6),
    dict(slug='fajos-de-astillas-de-haya-6-kg', name='Fajos de astillas de haya 6 kg', badge='dry',
         short='Astillas de haya 100 % naturales, sin resinas, hechas a mano. Fajo de 6 kg (20 L) con 18 % de humedad: encendido en segundos, mucha llama y poco humo.',
         desc=("El arranque perfecto para tu fuego: astillas finas de haya que prenden al instante, con mucha llama, poco humo y pocas cenizas.\n\n"
               "Leña 100 % natural y sin resinas, preparada a mano, con una humedad del 18 %. Combustión limpia, uniforme y duradera.\n\n"
               "Cada fajo pesa 6 kg (unos 20 litros), fácil de manipular, transportar y almacenar. Ideal para chimeneas, estufas, barbacoas, paellas y calçots."),
         price=4.96, src=6.61, weight=6, ppk=0.8267, kwh=None, stock=200, pos=28,
         options=[('Fajo de 6 kg (20 L)', 6, 0.02, None, 4.96, 6.61, 200)], nimg=6),
]

for p in P:
    assert round(p['src'] * 0.75, 2) == p['price'], p['slug']
    for o in p['options']:
        assert abs(round(o[5] * 0.75, 2) - o[4]) < 0.006, (p['slug'], o)
    for i in range(p['nimg']):
        assert os.path.exists(os.path.join(ROOT, 'out', f"real-{p['slug']}-{i + 1:02d}.jpg")), (p['slug'], i)
    assert not os.path.exists(os.path.join(ROOT, 'out', f"real-{p['slug']}-{p['nimg'] + 1:02d}.jpg")), p['slug']


def q(s):
    return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'" if s is not None else 'null'


def dq(s):
    return '"' + s.replace('\\', '\\\\').replace('"', '\\"').replace('$', '\\$').replace('\n', '\\n') + '"'


def num(v, d=2):
    return 'null' if v is None else f'{v:.{d}f}'


out = []
for p in P:
    badge = {'top': '$badgeTop->id', 'dry': '$badgeDry->id', None: 'null'}[p['badge']]
    out += ['            [', f"                'slug' => {q(p['slug'])},", "                'category' => 'lena',",
            f"                'badge_id' => {badge},", f"                'name' => {q(p['name'])},",
            f"                'short_description' => {q(p['short'])},", f"                'description' => {dq(p['desc'])},",
            f"                // Precio origen {num(p['src'])} € (-25% => {num(p['price'])} €)",
            f"                'base_price' => {num(p['price'])},", f"                'compare_at_price' => {num(p['src'])},",
            f"                'price_per_kg' => {num(p['ppk'], 4)},", f"                'cost_per_kwh' => {num(p['kwh'], 4)},",
            f"                'weight_kg' => {num(p['weight'])},", f"                'stock' => {p['stock']},",
            "                'is_featured' => false,", f"                'position' => {p['pos']},", "                'options' => ["]
    for label, w, vol, length, price, cmp_, stock in p['options']:
        out.append(f"                    ['label' => {q(label)}, 'weight_kg' => {num(w)}, 'volume_m3' => {num(vol)}, 'length_cm' => {length if length else 'null'}, 'price' => {num(price)}, 'compare_at_price' => {num(cmp_)}, 'stock' => {stock}],")
    out += ['                ],', "                'images' => ["]
    short = p['name'].split(' (')[0]
    for i in range(p['nimg']):
        alt = ALTS[i].format(n=short)
        out.append(f"                    ['images/products/real-{p['slug']}-{i + 1:02d}.jpg', {q(alt[0].upper() + alt[1:])}, {'true' if i == 0 else 'false'}],")
    out += ['                ],', "                'reviews' => [],", '            ],']

open(os.path.join(ROOT, 'entries2.php.txt'), 'w', encoding='utf-8').write('\n'.join(out) + '\n')
for p in P:
    print(f"'{p['slug']}' => [{p['price']:.2f}, {len(p['options'])}, {p['nimg']}],")
