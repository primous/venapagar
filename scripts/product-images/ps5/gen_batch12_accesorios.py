import json, os
from decimal import Decimal, ROUND_HALF_UP
ROOT = os.path.dirname(os.path.abspath(__file__))
GLOW = 'C:/xampp/htdocs/venapagar/scripts/product-images/ps5/ps5-glow-scene.jpg'
def p75(v): return float((Decimal(str(v)) * Decimal('0.75')).quantize(Decimal('0.01'), ROUND_HALF_UP))
def eur(v): return f'{v:,.2f}'.replace(',', 'X').replace('.', ',').replace('X', '.') + ' €'
P = []
SHIP = ['truck', 'Envío gratis', 'Entrega a domicilio en la Península.']
def add(hero, specs_img, detail, measure, benefits_img, extra, specs, measures, ben, **k):
    k.update(cat='accesorios-ps5', detail_tag='Detalle real del producto', scene=GLOW, srcs=[hero],
             img={'specs': specs_img, 'detail': detail, 'measure': measure, 'benefits': benefits_img}, extra=extra,
             specs=specs, measures=measures, benefits=ben + [SHIP], life_sub=k.get('life_sub', 'Envío gratis a domicilio · Península'))
    k.setdefault('zoom', [0.5, 0.5, 1.5]); k.setdefault('measure_focus', [0.5, 0.5]); k.setdefault('why', '¿Por qué elegir este accesorio?')
    k['price'] = p75(k['src']); k['price_tag'] = eur(k['price']); P.append(k)
EDGE_SPECS = [['Tipo', 'Mando inalámbrico pro'], ['Personalización', 'Botones traseros y perfiles'], ['Joysticks', 'Módulos sustituibles'], ['Incluye', 'Estuche, cable y accesorios'], ['Compatible', 'PS5 y PC']]
EDGE_MEAS = [['check', 'Botones', 'traseros'], ['check', 'Perfiles', 'personalizados'], ['box', 'Estuche', 'incluido'], ['check', 'USB-C', 'cable trenzado']]
EDGE_BEN = [['check', 'Juega a tu manera', 'Asigna funciones y ajusta los gatillos.'], ['check', 'Sticks sustituibles', 'Cambia el módulo si se desgasta.'], ['box', 'Todo incluido', 'Estuche de transporte y accesorios.']]
add('ew-2.jpg', 'ew-3.jpg', 'ew-3.jpg', 'ew-4.jpg', 'ew-1.jpg', ['ew-5.jpg', 'ew-6.jpg', 'ew-1.jpg'], EDGE_SPECS, EDGE_MEAS, EDGE_BEN,
    slug='mando-dualsense-edge-blanco-ps5', name='Mando inalámbrico DualSense Edge para PS5 (blanco)', short_name='DualSense Edge blanco', tag='Mando pro oficial', src=209.99,
    detail_title='Control de nivel profesional', detail_sub='Botones traseros, gatillos ajustables y perfiles', measure_title='DualSense Edge', measure_sub='El mando personalizable de PlayStation', life_title='DualSense Edge para PS5', zoom=[0.5, 0.45, 1.6])
add('eb-2.jpg', 'eb-3.jpg', 'eb-3.jpg', 'eb-4.jpg', 'eb-1.jpg', ['eb-5.jpg', 'eb-7.jpg', 'eb-8.jpg'], EDGE_SPECS, EDGE_MEAS, EDGE_BEN,
    slug='mando-dualsense-edge-midnight-black-ps5', name='Mando inalámbrico DualSense Edge para PS5 (Midnight Black)', short_name='DualSense Edge Midnight Black', tag='Midnight Black', src=209.99,
    detail_title='Control de nivel profesional', detail_sub='Botones traseros, gatillos ajustables y perfiles', measure_title='DualSense Edge Midnight Black', measure_sub='El mando personalizable de PlayStation en negro', life_title='DualSense Edge Midnight Black', zoom=[0.5, 0.45, 1.6])
add('ei-1.jpg', 'ei-3.jpg', 'ei-4.jpg', 'ei-5.jpg', 'ei-2.jpg', ['ei-10.jpg', 'ei-8.jpg', 'ei-6.jpg'],
    [['Mando', 'DualSense Edge Midnight Black'], ['Base', 'Indeca con reloj despertador'], ['Iluminación', 'RGB'], ['Personalización', 'Botones traseros y perfiles'], ['Compatible', 'PS5 y PC']],
    [['check', 'Pack', '2 productos'], ['check', 'Base', 'de carga'], ['check', 'Reloj', 'despertador'], ['check', 'RGB', 'iluminación']],
    [['check', 'Mando pro', 'DualSense Edge en Midnight Black.'], ['check', 'Base de carga', 'Con reloj despertador e iluminación RGB.'], ['box', 'Pack completo', 'Mando y base en un solo pedido.']],
    slug='pack-dualsense-edge-midnight-black-base-carga-indeca', name='Pack DualSense Edge Midnight Black + base de carga Indeca con reloj despertador RGB', short_name='DualSense Edge + base Indeca', tag='Pack · mando + base', src=209.99,
    detail_title='El mando pro de PlayStation', detail_sub='Con base de carga, reloj y luz RGB', measure_title='Mando + base de carga', measure_sub='DualSense Edge Midnight Black e Indeca RGB', life_title='Pack DualSense Edge + base Indeca', zoom=[0.5, 0.45, 1.5])
add('bd-1.jpg', 'bd-4.jpg', 'bd-2.jpg', 'bd-5.jpg', 'bd-6.jpg', ['bd-3.jpg', 'bd-4.jpg', 'bd-6.jpg'],
    [['Tipo', 'Mando inalámbrico DualSense'], ['Edición', 'Limitada 007 First Light'], ['Funciones', 'Háptica y gatillos adaptativos'], ['Batería', 'Recargable por USB-C'], ['Compatible', 'PS5, PC y Apple']],
    [['check', 'Edición', 'limitada'], ['check', 'Háptica', 'gatillos adaptativos'], ['check', 'Micrófono', 'integrado'], ['check', 'USB-C', 'recargable']],
    [['check', 'Edición limitada', 'Diseño dorado de 007 First Light.'], ['check', 'Sensación DualSense', 'Háptica y gatillos adaptativos.'], ['box', 'Micrófono integrado', 'Chatea sin auriculares.']],
    slug='mando-dualsense-edicion-limitada-007-first-light-ps5', name='Mando inalámbrico DualSense edición limitada 007 First Light para PS5', short_name='DualSense 007 First Light', tag='Edición limitada', src=77.99,
    detail_title='Un acabado digno de 007', detail_sub='Edición limitada inspirada en 007 First Light', measure_title='DualSense 007 First Light', measure_sub='Edición limitada · PS5', life_title='DualSense edición limitada 007', zoom=[0.5, 0.4, 1.6])
add('pe-1.jpg', 'pe-2.jpg', 'pe-3.jpg', 'pe-6.jpg', 'pe-7.jpg', ['pe-5.jpg', 'pe-7.jpg', 'pe-9.jpg'],
    [['Tipo', 'Auriculares inalámbricos'], ['Conexión', 'PlayStation Link y Bluetooth'], ['Micrófono', 'Retráctil con IA'], ['Incluye', 'Tarjeta PSN de 50 €'], ['Color', 'Midnight Black']],
    [['check', 'PS Link', 'inalámbrico'], ['check', 'BT', 'Bluetooth'], ['check', 'Mic', 'retráctil'], ['box', '50 €', 'tarjeta PSN']],
    [['check', 'Sonido envolvente', 'Audio 3D en PS5.'], ['check', 'Micrófono retráctil', 'Con cancelación de ruido por IA.'], ['box', 'Tarjeta PSN 50 €', 'Saldo para PlayStation Store.']],
    slug='pack-auriculares-pulse-elite-midnight-black-tarjeta-psn-50', name='Pack auriculares inalámbricos PULSE Elite Midnight Black + tarjeta PSN de 50 €', short_name='PULSE Elite + PSN 50 €', tag='Pack · auriculares + PSN', src=189.99,
    detail_title='Sonido inmersivo para PS5', detail_sub='Auriculares oficiales PULSE Elite en Midnight Black', measure_title='PULSE Elite Midnight Black', measure_sub='Incluye tarjeta PSN de 50 €', life_title='PULSE Elite + tarjeta PSN 50 €', zoom=[0.5, 0.45, 1.4])
add('dd-2.jpg', 'dd-3.jpg', 'dd-2.jpg', 'dd-3.jpg', 'dd-1.jpg', ['dd-3.jpg', 'dd-1.jpg'],
    [['Tipo', 'Unidad de disco Ultra HD Blu-ray'], ['Compatible', 'PS5 Slim Digital y PS5 Pro'], ['Discos', 'PS5, PS4, Blu-ray 4K y DVD'], ['Instalación', 'Se acopla a la consola'], ['Requiere', 'Internet para vincularla']],
    [['check', 'Ultra HD', 'Blu-ray'], ['check', 'PS5 Slim', 'Digital'], ['check', 'PS5 Pro', 'compatible'], ['box', 'Oficial', 'Sony']],
    [['check', 'Juegos en disco', 'Títulos de PS5 y PS4 compatibles.'], ['check', 'Cine en 4K', 'Blu-ray 4K Ultra HD, Blu-ray y DVD.'], ['box', 'Oficial de Sony', 'Diseñada para tu consola.']],
    slug='unidad-de-disco-ps5-slim-digital-pro', name='Unidad de disco para PS5 Slim edición digital y PS5 Pro', short_name='Unidad de disco PS5', tag='Oficial Sony', src=79.99,
    detail_title='Añade el lector a tu PS5', detail_sub='Para PS5 Slim edición digital y PS5 Pro', measure_title='Unidad de disco Ultra HD Blu-ray', measure_sub='Se acopla en el lateral de la consola', life_title='Unidad de disco para PS5', zoom=[0.5, 0.5, 1.3])
add('vr-8.jpg', 'vr-2.jpg', 'vr-1.jpg', 'vr-3.jpg', 'vr-4.jpg', ['vr-2.jpg', 'vr-3.jpg', 'vr-4.jpg'],
    [['Pantalla', 'OLED 4K HDR'], ['Campo de visión', 'Aprox. 110°'], ['Seguimiento', 'Ocular y por cámaras'], ['Mandos', '2 PS VR2 Sense incluidos'], ['Conexión', 'Un cable USB-C a PS5']],
    [['check', 'OLED', '4K HDR'], ['check', '110°', 'campo visual'], ['check', '2 mandos', 'Sense'], ['box', 'USB-C', 'un solo cable']],
    [['check', 'Realidad virtual', 'Imagen OLED 4K HDR.'], ['check', 'Seguimiento ocular', 'Interacción más natural.'], ['box', 'Mandos Sense', 'Háptica y gatillos adaptativos.']],
    slug='playstation-vr2', name='PlayStation VR2', short_name='PlayStation VR2', tag='Realidad virtual PS5', src=449.00,
    detail_title='Entra en el juego', detail_sub='Realidad virtual de nueva generación para PS5', measure_title='PlayStation VR2', measure_sub='Casco + 2 mandos PS VR2 Sense', life_title='PlayStation VR2', zoom=[0.5, 0.5, 1.3])
add('va-1.jpg', 'va-1.jpg', 'va-1.jpg', 'va-1.jpg', 'va-1.jpg', [],
    [['Tipo', 'Adaptador oficial'], ['Función', 'Conecta PS VR2 a un PC'], ['Software', 'SteamVR'], ['Requiere', 'GPU con DisplayPort 1.4'], ['Incluye', 'Adaptador y alimentación']],
    [['check', 'PC', 'compatible'], ['check', 'SteamVR', 'juegos'], ['check', 'DP 1.4', 'requerido'], ['box', 'Oficial', 'Sony']],
    [['check', 'PS VR2 en PC', 'Juega a títulos de SteamVR.'], ['check', 'Oficial de Sony', 'Diseñado para PS VR2.'], ['box', 'Fácil de conectar', 'Adaptador con alimentación.']],
    slug='adaptador-pc-playstation-vr2', name='Adaptador para PC de PlayStation VR2', short_name='Adaptador PC PS VR2', tag='Oficial Sony', src=54.99,
    detail_title='Tu PS VR2, también en PC', detail_sub='Accede a juegos de realidad virtual en SteamVR', measure_title='Adaptador PC para PS VR2', measure_sub='Requiere PC compatible y SteamVR', life_title='Adaptador PC para PS VR2', zoom=[0.5, 0.5, 1.15])
add('vc-2.jpg', 'vc-1.jpg', 'vc-2.jpg', 'vc-2.jpg', 'vc-1.jpg', ['vc-1.jpg'],
    [['Tipo', 'Estación de carga'], ['Para', 'Mandos PS VR2 Sense'], ['Capacidad', '2 mandos a la vez'], ['Conexión', 'Encaje por clic'], ['Marca', 'Sony']],
    [['check', '2 mandos', 'a la vez'], ['check', 'Clic', 'sin cables'], ['check', 'PS VR2', 'Sense'], ['box', 'Oficial', 'Sony']],
    [['check', 'Carga simultánea', 'Dos mandos PS VR2 Sense.'], ['check', 'Sin cables', 'Encájalos con un clic.'], ['box', 'Siempre listos', 'Mandos ordenados y cargados.']],
    slug='estacion-de-carga-playstation-vr2-sense', name='Estación de carga para mandos PlayStation VR2 Sense', short_name='Estación de carga PS VR2', tag='Oficial Sony', src=44.99,
    detail_title='Carga tus mandos Sense', detail_sub='Dos mandos PS VR2 Sense a la vez', measure_title='Estación de carga PS VR2', measure_sub='Para mandos PS VR2 Sense', life_title='Estación de carga PS VR2', zoom=[0.5, 0.5, 1.25])
add('vs-1.jpg', 'vs-3.jpg', 'vs-1.jpg', 'vs-1.jpg', 'vs-2.jpg', ['vs-2.jpg', 'vs-3.jpg'],
    [['Tipo', 'Soporte vertical oficial'], ['Compatible', 'PS5, PS5 Digital, Slim y Pro'], ['Modelo', 'CFI-ZVS1'], ['Medidas', 'Aprox. 42 × 190 × 190 mm'], ['Peso', 'Aprox. 30 g']],
    [['ruler', '190 mm', 'diámetro'], ['ruler', '42 mm', 'alto'], ['box', '30 g', 'peso'], ['check', 'PS5 Pro', 'compatible']],
    [['check', 'Firme y seguro', 'Mantiene tu PS5 en vertical.'], ['check', 'Todas las PS5', 'Original, Slim y Pro.'], ['box', 'Oficial de Sony', 'Con tornillo de montaje.']],
    slug='soporte-vertical-oficial-ps5', name='Soporte vertical oficial para consolas PS5 y PS5 Pro', short_name='Soporte vertical PS5', tag='Oficial Sony', src=29.99,
    detail_title='Tu PS5, en vertical y segura', detail_sub='Soporte oficial para PS5, Slim y Pro', measure_title='Aprox. 42 × 190 × 190 mm', measure_sub='Alto × ancho × fondo · unos 30 g', life_title='Soporte vertical oficial PS5', zoom=[0.5, 0.5, 1.2])
add('bf-1.jpg', 'bf-1.jpg', 'bf-1.jpg', 'bf-1.jpg', 'bf-1.jpg', [],
    [['Tipo', 'Soporte vertical con luz'], ['Compatible', 'PS5 Slim estándar y digital'], ['Iluminación', 'RGB LED'], ['Color', 'Blanco'], ['Marca', 'Blackfire']],
    [['check', 'RGB', 'LED'], ['check', 'PS5 Slim', 'compatible'], ['check', 'Blanco', 'color'], ['box', 'Blackfire', 'marca']],
    [['check', 'Luz RGB', 'Ilumina tu zona de juego.'], ['check', 'Para PS5 Slim', 'Estándar y edición digital.'], ['box', 'Base estable', 'Tu consola segura en vertical.']],
    slug='soporte-vertical-rgb-led-blackfire-ps5-slim', name='Soporte vertical RGB LED Blackfire para PS5 Slim (blanco)', short_name='Soporte RGB Blackfire', tag='Luz RGB', src=12.99,
    detail_title='Ilumina tu PS5 Slim', detail_sub='Soporte vertical con luz RGB LED', measure_title='Soporte vertical RGB', measure_sub='Para PS5 Slim estándar y digital', life_title='Soporte RGB Blackfire', zoom=[0.5, 0.5, 1.15])
add('pw-1.jpg', 'pw-8.jpg', 'pw-2.jpg', 'pw-7.jpg', 'pw-9.jpg', ['pw-3.jpg', 'pw-4.jpg', 'pw-5.jpg'],
    [['Tipo', 'Kit de carga modular'], ['Para', 'PlayStation Portal'], ['Cable', 'USB-C de 1,5 m incluido'], ['Color', 'Negro y blanco'], ['Marca', 'PowerA (licencia oficial)']],
    [['check', 'Portal', 'compatible'], ['ruler', '1,5 m', 'cable USB-C'], ['check', 'Modular', 'diseño'], ['box', 'PowerA', 'marca']],
    [['check', 'Carga cómoda', 'Deja tu Portal siempre lista.'], ['check', 'Diseño modular', 'Ordena tu espacio de juego.'], ['box', 'Cable incluido', 'USB-C de 1,5 m.']],
    slug='kit-de-carga-modular-powera-playstation-portal', name='Kit de carga modular PowerA para PlayStation Portal (negro y blanco)', short_name='Kit de carga PowerA Portal', tag='Para PlayStation Portal', src=55.49,
    detail_title='Tu Portal, siempre cargada', detail_sub='Base de carga modular de PowerA', measure_title='Kit de carga modular', measure_sub='Para PlayStation Portal · cable de 1,5 m', life_title='Kit de carga PowerA para Portal', zoom=[0.5, 0.5, 1.3])
json.dump(P, open(os.path.join(ROOT, 'products.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print([(p['slug'], p['price'], 6 + len(p['extra'])) for p in P])
