"""Generate the PHP entries for RealWoodCatalogSeeder from the product data below."""
import os

ROOT = os.path.dirname(os.path.abspath(__file__))

ALTS = [
    '{n}',
    'Ficha técnica de {n}',
    'Detalle real de la madera: {n}',
    'Medidas y formato de {n}',
    'Ventajas de {n}',
    '{n} para estufa y chimenea en casa',
    'Vista del formato de {n}',
    'Embalaje de {n} listo para la entrega',
]

MIX_DESC = (
    "Mezcla de las mejores maderas duras —roble, carpe, haya y fresno— en troncos partidos y en gran parte descortezados, "
    "de origen 100 % francés y calidad Grupo H1 G1, para sacar el máximo rendimiento de tu estufa o chimenea.\n\n"
    "Longitud de {length} (±5 %), poder calorífico de al menos 3,9 kWh/kg, humedad inferior al 20 % y cenizas por debajo del 1,5 %: "
    "uso inmediato, encendido rápido y calor desde el primer momento.\n\n"
    "Se sirve en palet de {st} estéreos. {use}. Envío gratuito a domicilio en la península con camión y transpaleta."
)


def mix(slug, length, length_cm, st, st_num, use, src, price, pos, extra_desc=''):
    name = f'Mezcla de madera dura {length} · Palet de {st} estéreos'
    return dict(
        slug=slug, name=name, badge='top' if pos == 6 else None,
        short=f'Roble, carpe, haya y fresno en troncos de {length}, humedad <20 % y cenizas <1,5 %. Palet de {st} estéreos, calidad H1 G1, listo para quemar.',
        desc=MIX_DESC.format(length=length, st=st, use=use) + extra_desc,
        src=src, price=price, weight=None, ppk=None, kwh=None, stock=20, pos=pos,
        options=[(f'Palet {st} estéreos · corte {length}', None, None, length_cm, price, src, 20)],
        nimg=6,
    )


P = [
    mix('mezcla-madera-dura-25-cm-palet-3-3-estereos', '25 cm', 25, '3,3', 3.3, 'Corte ideal para estufas compactas e insertables pequeñas', 185.25, 138.94, 6),
    mix('mezcla-madera-dura-33-cm-palet-2-9-estereos', '33 cm', 33, '2,9', 2.9, 'El corte más versátil para la mayoría de estufas e insertables', 180.00, 135.00, 7),
    mix('mezcla-madera-dura-40-cm-palet-2-7-estereos', '40 cm', 40, '2,7', 2.7, 'Pensado para estufas grandes, cassettes y chimeneas', 175.00, 131.25, 8),
    mix('mezcla-madera-dura-50-cm-palet-2-5-estereos', '50 cm', 50, '2,5', 2.5, 'Perfecto para chimeneas abiertas y hogares de gran tamaño', 150.00, 112.50, 9),
    mix('mezcla-madera-dura-1-m-palet-2-estereos', '1 m', 100, '2', 2, 'Troncos de 1 m para cortar a tu medida y ahorrar al máximo', 109.00, 81.75, 10,
        "\n\nLeña procedente exclusivamente de bosques franceses con certificación PEFC (gestión forestal sostenible), secada de forma natural al aire con baja huella de carbono."),
    dict(
        slug='lena-de-haya-palet-caja-carton-300-600-litros', name='Leña de haya en palet con caja de cartón (300 L / 600 L)', badge='dry',
        short='Leña 100 % de haya seca (<20 % humedad) en palet con caja de cartón de 300 o 600 litros. Llama limpia, encendido fácil y envío gratis a la península.',
        desc=("Leña 100 % de haya, seca, limpia y lista para usar: encendido rápido incluso con poca base de brasa, llama clara y uniforme y muy buen rendimiento térmico para calefacción, hornos de leña y pizzas.\n\n"
              "Troncos troceados y astillados sin raíces, con un tamaño máximo aproximado de 20 × 40 cm, secados de forma natural al menos 6 meses al sol mediterráneo hasta una humedad inferior al 20 %. Procede de podas controladas y aprovechamiento forestal responsable.\n\n"
              "Se entrega en caja de cartón sobre palet de 60 × 80 cm: 300 litros (unos 80 cm de alto, aprox. 150 kg) o 600 litros (unos 140 cm de alto, aprox. 300 kg). Envío gratuito a la península con camión con plataforma elevadora y transpaleta, a pie de calle."),
        price=123.68, src=164.90, weight=150, ppk=0.8245, kwh=0.2061, stock=30, pos=11,
        options=[('Palet caja 300 L (aprox. 150 kg)', 150, 0.30, 40, 123.68, 164.90, 15),
                 ('Palet caja 600 L (aprox. 300 kg)', 300, 0.60, 40, 164.93, 219.91, 15)],
        nimg=8,
    ),
    dict(
        slug='lena-de-abedul-secada-en-horno', name='Leña de abedul secada en horno', badge=None,
        short='Leña de abedul europeo secada en horno (<20 % humedad), de encendido muy rápido gracias a su corteza rica en betulina. Por toneladas, desde 1 t hasta un camión completo.',
        desc=("El abedul (Betula pendula y Betula pubescens) es una de las leñas más apreciadas de Europa: se enciende rápido, arde con una llama brillante y estable y desprende un aroma suave y agradable.\n\n"
              "Su corteza contiene aceites naturales como la betulina, que actúan como encendedor natural incluso con algo de humedad ambiente. Secada en horno hasta una humedad inferior al 20 % (a menudo por debajo del 15 %), arde con poco humo y mínima acumulación de creosota.\n\n"
              "Troncos de tamaño uniforme procedentes de bosques europeos gestionados de forma responsable, listos para quemar al recibirlos en estufas, chimeneas abiertas o braseros. Para mayor duración, combínala con haya o roble. Disponible por toneladas: 1, 3, 5 o 10 t, o camión completo de 22 t."),
        price=120.00, src=160.00, weight=1000, ppk=0.12, kwh=0.03, stock=20, pos=12,
        options=[('1 tonelada (1.000 kg)', 1000, None, None, 120.00, 160.00, 20),
                 ('3 toneladas (3.000 kg)', 3000, None, None, 315.00, 420.00, 10),
                 ('5 toneladas (5.000 kg)', 5000, None, None, 540.00, 720.00, 8),
                 ('10 toneladas (10.000 kg)', 10000, None, None, 1125.00, 1500.00, 5),
                 ('Camión completo 22 t (22.000 kg)', 22000, None, None, 2250.00, 3000.00, 3)],
        nimg=6,
    ),
    dict(
        slug='lena-de-haya-seleccionada-secada-en-horno', name='Leña de haya seleccionada secada en horno (humedad <18 %)', badge='dry',
        short='Haya de primera selección secada en horno con humedad inferior al 18 %: encendido fácil, llama viva y brasas duraderas, sin exceso de cenizas ni creosota.',
        desc=("La leña de haya seleccionada secada en horno es el combustible idóneo para disfrutar de la belleza, el aroma y el poder calorífico de un fuego de leña tradicional. Procede de bosques gestionados de forma sostenible.\n\n"
              "Gracias a su humedad controlada, inferior al 18 %, arde sin humaredas, alcanza rápido su temperatura óptima y forma una cama de brasas compacta que mantiene el calor durante horas. Madera dura de gran inercia térmica, sin acumulación excesiva de hollín ni creosota en el tiro.\n\n"
              "Troncos de corte limpio y homogéneo, fáciles de manipular y recargar. Consérvala en un lugar techado y ventilado, elevada del suelo. Entrega a pie de calle con camión con plataforma elevadora y transpaleta en 3–5 días laborables en la península."),
        price=82.50, src=110.00, weight=None, ppk=None, kwh=None, stock=25, pos=13,
        options=[('Palet de haya secada en horno', None, None, None, 82.50, 110.00, 25)],
        nimg=6,
    ),
    dict(
        slug='lena-mixta-bosque-autoctono-33-cm', name='Leña mixta de bosque autóctono 33 cm (roble, carpe, haya y fresno)', badge=None,
        short='Mezcla de roble, carpe, haya y fresno en troncos de 33 cm, secada con rigor para un encendido fácil y brasas duraderas en estufas y chimeneas.',
        desc=("Leña mixta de bosque autóctono de primera selección: roble y carpe para una combustión larga, haya y fresno para un encendido ágil. Procede de bosques gestionados de forma sostenible.\n\n"
              "Su secado riguroso con humedad controlada permite que arda sin humaredas, alcance rápido su temperatura óptima y deje una cama de brasas compacta y duradera. Madera dura de gran inercia térmica, sin exceso de cenizas ni creosota.\n\n"
              "Troncos de 33 cm, el tamaño estándar para la mayoría de estufas, chimeneas e insertables. Entrega a pie de calle con camión con plataforma elevadora y transpaleta en 3–5 días laborables en la península."),
        price=48.75, src=65.00, weight=None, ppk=None, kwh=None, stock=30, pos=14,
        options=[('Lote leña mixta · troncos de 33 cm', None, None, 33, 48.75, 65.00, 30)],
        nimg=6,
    ),
    dict(
        slug='lena-de-abeto-seca-33-cm-encendido-rapido', name='Leña de abeto seca 33 cm · encendido rápido', badge=None,
        short='Leña de abeto y coníferas de 33 cm, secado natural de 12 meses (humedad <18 %). 2 m³ apilados (aprox. 500 kg), perfecta para encender el fuego en segundos.',
        desc=("La leña de abeto y coníferas es perfecta para encender el fuego gracias a sus resinas naturales: llama viva y alegre, crepitar agradable y un aroma resinoso que llena la estancia.\n\n"
              "Troncos de 33 cm con secado natural de al menos 12 meses y humedad inferior al 18 %. Ideal como leña de encendido antes de añadir haya o roble, para chimeneas, uso ocasional y fines de semana, barbacoas y parrillas, o como complemento de pellets y briquetas.\n\n"
              "Se sirve en 2 metros cúbicos apilados (aprox. 500 kg). Importante: las coníferas pueden producir más chispas que las maderas duras, por lo que se recomienda su uso en chimeneas cerradas o con protección."),
        price=111.75, src=149.00, weight=500, ppk=0.2235, kwh=0.0532, stock=25, pos=15,
        options=[('2 m³ apilados (aprox. 500 kg) · corte 33 cm', 500, 2.00, 33, 111.75, 149.00, 25)],
        nimg=6,
    ),
]


def q(s):
    return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'" if s is not None else 'null'


def dq(s):
    return '"' + s.replace('\\', '\\\\').replace('"', '\\"').replace('$', '\\$').replace('\n', '\\n') + '"'


def num(v, d=2):
    return 'null' if v is None else f'{v:.{d}f}'


out = []
for p in P:
    badge = {'top': '$badgeTop->id', 'dry': '$badgeDry->id', None: 'null'}[p['badge']]
    out.append('            [')
    out.append(f"                'slug' => {q(p['slug'])},")
    out.append("                'category' => 'lena',")
    out.append(f"                'badge_id' => {badge},")
    out.append(f"                'name' => {q(p['name'])},")
    out.append(f"                'short_description' => {q(p['short'])},")
    out.append(f"                'description' => {dq(p['desc'])},")
    out.append(f"                // Precio origen {num(p['src'])} € (-25% => {num(p['price'])} €)")
    out.append(f"                'base_price' => {num(p['price'])},")
    out.append(f"                'compare_at_price' => {num(p['src'])},")
    out.append(f"                'price_per_kg' => {num(p['ppk'], 4)},")
    out.append(f"                'cost_per_kwh' => {num(p['kwh'], 4)},")
    out.append(f"                'weight_kg' => {num(p['weight'])},")
    out.append(f"                'stock' => {p['stock']},")
    out.append("                'is_featured' => false,")
    out.append(f"                'position' => {p['pos']},")
    out.append("                'options' => [")
    for label, w, vol, length, price, cmp_, stock in p['options']:
        out.append(f"                    ['label' => {q(label)}, 'weight_kg' => {num(w)}, 'volume_m3' => {num(vol)}, 'length_cm' => {length if length else 'null'}, 'price' => {num(price)}, 'compare_at_price' => {num(cmp_)}, 'stock' => {stock}],")
    out.append('                ],')
    out.append("                'images' => [")
    short = p['name'].split(' (')[0]
    for i in range(p['nimg']):
        alt = ALTS[i].format(n=short)
        out.append(f"                    ['images/products/real-{p['slug']}-{i + 1:02d}.jpg', {q(alt[0].upper() + alt[1:])}, {'true' if i == 0 else 'false'}],")
    out.append('                ],')
    out.append("                'reviews' => [],")
    out.append('            ],')

open(os.path.join(ROOT, 'entries.php.txt'), 'w', encoding='utf-8').write('\n'.join(out) + '\n')
print(len(P))
