<?php

namespace Database\Seeders;

use App\Enums\Universe;
use App\Enums\UserRole;
use App\Models\DeliverySlot;
use App\Models\Faq;
use App\Models\PackRule;
use App\Models\Page;
use App\Models\PromoCode;
use App\Models\Setting;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use App\Models\User;
use Illuminate\Database\Seeder;

class LogisticsAndContentSeeder extends Seeder
{
    public function run(): void
    {
        // Staff & demo accounts
        User::query()->updateOrCreate(
            ['email' => 'admin@venapagar.com'],
            ['name' => 'Admin VenaPagar', 'password' => 'AdminVenaPagar2026!', 'role' => UserRole::Admin]
        );
        User::query()->updateOrCreate(
            ['email' => 'gestor@venapagar.com'],
            ['name' => 'Gestor Catálogo', 'password' => 'GestorVenaPagar2026!', 'role' => UserRole::Gestionnaire]
        );
        User::query()->updateOrCreate(
            ['email' => 'preparador@venapagar.com'],
            ['name' => 'Preparador Pedidos', 'password' => 'PrepVenaPagar2026!', 'role' => UserRole::Preparateur]
        );
        User::query()->updateOrCreate(
            ['email' => 'cliente@venapagar.com'],
            ['name' => 'Carlos García', 'password' => 'ClienteVenaPagar2026!', 'role' => UserRole::Customer, 'phone' => '+34 600 123 456']
        );

        // Shipping zones & rates
        $peninsula = ShippingZone::query()->updateOrCreate(
            ['slug' => 'espana-peninsular'],
            ['name' => 'España Peninsular', 'provinces' => ['Madrid', 'Barcelona', 'Valencia', 'Sevilla', 'Zaragoza', 'Bilbao', 'Málaga'], 'is_active' => true]
        );
        $baleares = ShippingZone::query()->updateOrCreate(
            ['slug' => 'baleares'],
            ['name' => 'Islas Baleares', 'provinces' => ['Illes Balears'], 'is_active' => true]
        );

        ShippingRate::query()->updateOrCreate(
            ['shipping_zone_id' => $peninsula->id, 'universe' => Universe::Lena, 'min_weight_kg' => 0],
            ['calculation_type' => 'weight', 'max_weight_kg' => 10000, 'price' => 35.00, 'free_above' => 300.00]
        );
        ShippingRate::query()->updateOrCreate(
            ['shipping_zone_id' => $peninsula->id, 'universe' => Universe::Ps5, 'min_weight_kg' => 0],
            ['calculation_type' => 'flat', 'max_weight_kg' => null, 'price' => 4.99, 'free_above' => 99.00]
        );
        ShippingRate::query()->updateOrCreate(
            ['shipping_zone_id' => $baleares->id, 'universe' => Universe::Ps5, 'min_weight_kg' => 0],
            ['calculation_type' => 'flat', 'max_weight_kg' => null, 'price' => 12.90, 'free_above' => 250.00]
        );

        // Delivery slots (next 7 days, morning & afternoon)
        for ($d = 1; $d <= 7; $d++) {
            $date = now()->addDays($d)->toDateString();
            DeliverySlot::query()->firstOrCreate(
                ['date' => $date, 'start_time' => '09:00', 'end_time' => '13:00'],
                ['capacity' => 4, 'booked_count' => 0, 'is_active' => true]
            );
            DeliverySlot::query()->firstOrCreate(
                ['date' => $date, 'start_time' => '15:00', 'end_time' => '19:00'],
                ['capacity' => 4, 'booked_count' => 0, 'is_active' => true]
            );
        }

        // Pack rule & promo code
        PackRule::query()->updateOrCreate(
            ['name' => 'Pack PS5 3+ artículos (-10 %)'],
            ['universe' => Universe::Ps5, 'min_items' => 3, 'discount_percent' => 10.00, 'requires_console' => true, 'requires_controller' => false, 'is_active' => true]
        );

        PromoCode::query()->updateOrCreate(
            ['code' => 'INVIERNO10'],
            ['universe' => Universe::Lena, 'discount_type' => 'percent', 'discount_value' => 10.00, 'min_order_amount' => 150.00, 'is_active' => true]
        );

        // FAQs
        $faqs = [
            [Universe::Lena, '¿Cómo funciona la entrega con cita previa para palets y BigBags?', 'Al tramitar el pedido eliges la franja horaria disponible. El transportista te contacta antes de llegar y descarga con transpaleta en la entrada accesible.', 1],
            [Universe::Lena, '¿La leña viene seca y lista para quemar?', 'Sí. Nuestros palets de leña secada en cámara o al horno tienen humedad inferior al 20 %, listos para estufas, chimeneas y hornos.', 2],
            [Universe::Lena, '¿Cómo funciona el Plan Invierno?', 'Eliges tu combustible y los meses de entrega entre octubre y marzo. Recibirás un aviso por correo antes de cada envío para confirmar la franja.', 3],
            [Universe::Ps5, '¿Puedo mezclar productos de Leña y PS5 en el mismo carrito?', 'Sí. VenaPagar tiene una sola cuenta y un único carrito para ambos universos, con su factura oficial con IVA 21 %.', 4],
            [Universe::Ps5, '¿Cuál es el plazo de entrega y garantía para consolas y juegos PS5?', 'Los productos PS5 se envían en 24/48 h laborables en España peninsular con 3 años de garantía oficial y 14 días para devoluciones.', 5],
        ];

        foreach ($faqs as [$universe, $q, $a, $pos]) {
            Faq::query()->updateOrCreate(
                ['question' => $q],
                ['universe' => $universe, 'answer' => $a, 'position' => $pos, 'is_active' => true]
            );
        }

        // Legal & info pages
        $pages = [
            [
                'aviso-legal',
                'Aviso legal (Impreso)',
                <<<'TEXT'
Aviso legal – VENAPAGAR S.Coop.

1. Información general - Ley 34/2002 (LSSI)
Titular: VENAPAGAR S.Coop.
Dirección postal: Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono: +34 697 77 42 95
WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com
Forma jurídica: Sociedad Cooperativa / S.Coop.
Registro: Registro Mercantil de Madrid
NIF: ESF45999809
Objeto social: Venta al por mayor, distribución y venta de aparatos electrónicos y electrodomésticos, así como servicios para clientes particulares y empresas.
Representada por: El Consejo Rector de VENAPAGAR S.Coop.

2. Responsabilidad por el contenido
Como prestador de servicios, VENAPAGAR S.Coop. es responsable de sus propios contenidos en este sitio web conforme a la legislación vigente.
No existe obligación de supervisar la información transmitida o almacenada por terceros, ni de investigar circunstancias que indiquen una actividad ilícita.
Las obligaciones de eliminar o bloquear el uso de información conforme a la legislación general no se ven afectadas.

3. Responsabilidad por los enlaces
Este sitio web puede contener enlaces a sitios web externos de terceros. No tenemos ninguna influencia sobre su contenido y, por tanto, no asumimos ninguna responsabilidad por dichos contenidos de terceros.
El proveedor u operador respectivo es siempre responsable del contenido de las páginas enlazadas. Las páginas enlazadas fueron revisadas en el momento de la creación del enlace para detectar posibles infracciones legales. No es razonable un control permanente sin indicios concretos de infracción.
Si tenemos conocimiento de infracciones legales, eliminaremos inmediatamente los enlaces correspondientes.

4. Propiedad intelectual / Derechos de autor
Los contenidos y obras creados por el operador del sitio en este sitio web están sujetos a la legislación española sobre propiedad intelectual.
La reproducción, tratamiento, distribución o cualquier forma de explotación fuera de los límites de la ley de propiedad intelectual requiere el consentimiento previo por escrito de VENAPAGAR S.Coop.
En la medida en que el contenido de este sitio no haya sido creado por el operador, se respetan los derechos de autor de terceros y se señalan como tales.

5. Resolución de litigios en línea
La Comisión Europea proporciona una plataforma para la resolución de litigios en línea (ODR).
Para más información, visite el sitio web de la Comisión Europea.
Nota conforme a la legislación sobre resolución de litigios de consumo:
No estamos obligados ni dispuestos a participar en un procedimiento de resolución de litigios ante una junta arbitral de consumidores.

Fecha: 2026
TEXT,
            ],
            [
                'politica-de-reembolso',
                'Política de reembolso',
                <<<'TEXT'
Política de reembolso – VENAPAGAR S.Coop.
Política de reembolso – 15 días

La satisfacción de nuestros clientes es una prioridad absoluta para VENAPAGAR S.Coop. Si no está satisfecho con su pedido, puede solicitar un reembolso conforme a las siguientes condiciones.
Esta política de reembolso se aplica a las solicitudes realizadas dentro de los 15 días siguientes a la recepción de la mercancía. Los derechos legales de los consumidores, en particular el derecho legal de desistimiento y los derechos de garantía legal, permanecen inalterados.

1. Plazo para las solicitudes de reembolso
Se puede presentar una solicitud de reembolso dentro de los 15 días siguientes a la recepción de la mercancía, siempre que se cumplan las condiciones de esta política.
Transcurrido este plazo, los reembolsos solo podrán efectuarse si existe una obligación legal o si se acuerda expresamente entre el cliente y VENAPAGAR S.Coop.

2. Requisitos para un reembolso
Podrá efectuarse un reembolso especialmente en los siguientes casos:
- Las mercancías entregadas presentan un defecto de fabricación o de material.
- El artículo entregado no corresponde con el pedido.
- Las mercancías sufrieron daños durante el transporte.
- El pedido no pudo entregarse y fue devuelto a VENAPAGAR S.Coop.
- El contrato de compraventa ha sido revocado válidamente en virtud del derecho legal de desistimiento.
- La devolución se ha solicitado dentro del plazo previsto de 15 días y se cumplen los requisitos de esta política de reembolso.
El reembolso se realizará tras el examen individual de cada caso.

3. Condiciones para las mercancías devueltas
Para una devolución, las mercancías deben:
- devolverse completas;
- encontrarse en un estado adecuado;
- incluir, a ser posible, todos los accesorios y el embalaje original;
- no presentar signos de uso o daños más allá de la comprobación de la calidad, características y funcionamiento.
En la medida permitida por la ley, el importe del reembolso podrá reducirse si las mercancías han sufrido daños por manipulación o una pérdida de valor superior a la necesaria para examinar su naturaleza, características y funcionamiento.

4. Exclusión de reembolsos
Un reembolso podrá quedar excluido o reducirse proporcionalmente, en la medida permitida por la ley, si:
- el artículo ha sido dañado por un uso indebido;
- los daños se deben al desgaste normal;
- el artículo ha sido modificado o reparado sin consentimiento previo;
- las mercancías se devuelven incompletas o sin los accesorios requeridos, afectando significativamente a su inspección o valor;
- el plazo de devolución de 15 días ha expirado y no existe derecho legal al reembolso.
La garantía legal y los derechos de los consumidores no se ven afectados.

5. Proceso de reembolso
Para solicitar un reembolso, póngase primero en contacto con nuestro servicio de atención al cliente por correo electrónico e indique, a ser posible:
- su número de pedido;
- su nombre;
- el artículo correspondiente;
- el motivo de la solicitud de reembolso;
- fotografías u otras pruebas, si fuera necesario.
Tras verificar su solicitud, recibirá más información sobre el procedimiento posterior y, en su caso, sobre la devolución de la mercancía. No devuelva mercancías sin contacto previo.

6. Plazo de tramitación
Tras recibir y verificar la devolución, el reembolso se tramitará generalmente en un plazo de 5 a 10 días hábiles.
El abono efectivo puede tardar algunos días hábiles adicionales según el método de pago utilizado y el proveedor de servicios de pago.
Por regla general, el reembolso se efectuará mediante el mismo medio de pago utilizado en el pedido original, salvo acuerdo expreso en contrario.

7. Gastos de envío
Los gastos de envío ya abonados solo se reembolsarán en la medida exigida por la ley o cuando la devolución se deba a un error, defecto o entrega incorrecta imputable a VENAPAGAR S.Coop.
En caso de devoluciones voluntarias, los gastos de devolución podrán correr a cargo del cliente siempre que esté permitido por la ley y así se haya acordado.

8. Artículos dañados o defectuosos
Si un artículo ha llegado dañado o se ha entregado de forma incorrecta, póngase en contacto con nosotros lo antes posible tras recibir la mercancía.
Describa el problema con la mayor precisión posible y adjunte fotografías claras del artículo y del embalaje. Revisaremos el caso y le indicaremos los pasos siguientes. Los derechos legales de garantía no se ven afectados.

9. Derechos legales de los consumidores
Esta política de reembolso no limita los derechos legales de los consumidores. En particular, el derecho legal de desistimiento y los derechos legales de garantía se mantienen íntegramente.
Cuando exista un derecho legal al reembolso, este se aplicará con independencia del plazo voluntario de 15 días establecido en esta política.

10. Contacto
Si tiene dudas sobre reembolsos o sobre una solicitud ya enviada, contacte con nuestro servicio de atención al cliente en:
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com
NIF: ESF45999809
Nos esforzamos por tramitar cada solicitud de forma rápida, transparente y orientada al cliente.
TEXT,
            ],
            [
                'devoluciones',
                'Política de devoluciones',
                <<<'TEXT'
Política de devoluciones – VENAPAGAR S.Coop.
Derecho de devolución – 30 días

VENAPAGAR S.Coop. concede una gran importancia a la satisfacción de sus clientes. Si no queda plenamente satisfecho con un artículo adquirido en nuestra tienda, puede devolverlo dentro de los 30 días siguientes a la recepción de la mercancía de acuerdo con las siguientes condiciones.
El derecho de devolución voluntario de 30 días se aplica de forma adicional a los derechos legales de los consumidores, en particular el derecho legal de desistimiento y los derechos de garantía legal.

1. Plazo de devolución
Puede registrar su pedido para devolución dentro de los 30 días posteriores a la recepción de la mercancía.
Los derechos legales del consumidor, especialmente el derecho legal de desistimiento, no se ven afectados por este derecho de devolución voluntario de 30 días.

2. Requisitos para una devolución
Es posible realizar una devolución si:
- el artículo se devuelve completo;
- la mercancía se encuentra en buen estado;
- se adjuntan todos los accesorios, instrucciones de uso y, en su caso, el embalaje original;
- el artículo no muestra signos de uso ni daños más allá de la comprobación de su naturaleza, características y funcionamiento.
Una devolución podrá rechazarse o el importe del reembolso podrá reducirse proporcionalmente, en la medida permitida por la ley, si las mercancías han perdido valor por una manipulación superior a la necesaria para su inspección.

3. Artículos excluidos de devolución
Quedan excluidos de devolución, en la medida permitida por la ley:
- productos fabricados a medida o personalizados;
- bienes precintados que no sean aptos para ser devueltos por razones de protección de la salud o de higiene si su precinto ha sido retirado tras la entrega;
- bienes que, por su naturaleza, se hayan mezclado de forma inseparable con otros bienes después de la entrega;
- contenido digital, cuando su ejecución ya haya comenzado y el cliente haya aceptado expresamente dicho inicio antes de finalizar el plazo de desistimiento sabiendo que pierde su derecho.
Los derechos imperativos de los consumidores no se ven afectados por ello.

4. Proceso de devolución
Para iniciar una devolución, póngase primero en contacto con nuestro servicio de atención al cliente por correo electrónico indicando, a ser posible, su número de pedido y los artículos correspondientes.
Tras comprobar su solicitud, recibirá información detallada sobre el procedimiento de devolución y, en su caso, la dirección de envío. No devuelva mercancías sin contacto previo.

5. Gastos de devolución
Los gastos de devolución corren generalmente por cuenta del cliente, salvo acuerdo expreso en contrario o cuando la devolución se deba a un artículo incorrecto, dañado o mal entregado.
Para un artículo defectuoso o mal entregado, póngase en contacto primero con nuestro servicio de atención al cliente antes de devolver la mercancía.

6. Comprobación de la devolución
Tras recibir la devolución, el artículo será revisado.
Si la devolución cumple los requisitos de esta política, se iniciará el reembolso una vez finalizada la inspección.
Por principio, el reembolso se efectuará por el mismo medio de pago utilizado en la transacción inicial, salvo pacto en contrario.

7. Artículos dañados o defectuosos
Si un artículo ha sufrido daños o se ha entregado de forma incorrecta, póngase en contacto con nosotros lo antes posible tras su recepción y envíenos, si es posible, una descripción del problema junto con fotografías claras del artículo y del embalaje. Revisaremos el caso y buscaremos una solución adecuada con usted. Los derechos legales de garantía permanecen intactos.

8. Derecho legal de desistimiento
El derecho legal de desistimiento de los consumidores permanece totalmente inalterado por esta opción de devolución voluntaria de 30 días. Puede consultar los detalles en nuestra Política de desistimiento.

9. Contacto
Si tiene consultas sobre devoluciones o reembolsos, contacte con nuestro servicio de atención al cliente:
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com
NIF: ESF45999809

Estado: septiembre de 2026
VENAPAGAR S.Coop.
TEXT,
            ],
            [
                'terminos-y-condiciones',
                'Términos y condiciones',
                <<<'TEXT'
Términos y condiciones generales (CGV) – VENAPAGAR S.Coop.

1. Ámbito de aplicación
Las presentes Condiciones Generales (CGV) se aplican a todos los pedidos, entregas y servicios realizados a través de la tienda en línea VENAPAGAR entre VENAPAGAR S.Coop. (en adelante, el «Vendedor») y sus clientes (en adelante, el «Cliente»).
No serán de aplicación condiciones generales del Cliente que difieran de las presentes, salvo aceptación expresa y por escrito de su validez.

2. Partes contratantes
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com
NIF: ESF45999809
Registro: Registro Mercantil de Madrid

3. Celebración del contrato
La presentación de los productos en la tienda en línea no constituye una oferta jurídicamente vinculante, sino una invitación sin compromiso para realizar un pedido.
Al enviar el pedido, el Cliente realiza una oferta vinculante para celebrar un contrato de compraventa.
El contrato de compraventa solo queda perfeccionado con la aceptación expresa del pedido o el envío de la mercancía.

4. Precios
Todos los precios mostrados en la tienda en línea están expresados en euros (€) e incluyen el Impuesto sobre el Valor Añadido (IVA) legal vigente, salvo indicación en contrario.
Los posibles gastos de envío adicionales se indicarán por separado durante el proceso de pedido.

5. Condiciones de pago
Los métodos de pago disponibles se muestran durante el proceso de pedido.
El importe de la compra es exigible inmediatamente tras la celebración del contrato.
El Vendedor se reserva el derecho de excluir determinados métodos de pago en casos concretos.

6. Entrega
La entrega se realiza en la dirección de entrega facilitada por el Cliente.
Los plazos de entrega dependen del producto y se indican en cada página de producto o durante el proceso de pedido.
Si un artículo no estuviera disponible temporalmente, se informará al Cliente de inmediato.

7. Reserva de dominio
Las mercancías entregadas seguirán siendo propiedad de VENAPAGAR S.Coop. hasta su pago íntegro.

8. Derecho de desistimiento
Los consumidores disponen del derecho legal de desistimiento. Los detalles y la información correspondiente figuran en nuestra Política de desistimiento disponible en este sitio web.

9. Garantía
Se aplican los derechos legales de garantía vigentes en España.
En caso de defectos, el Cliente tiene derecho al cumplimiento, rebaja del precio, resolución o indemnización conforme a lo dispuesto en la normativa aplicable.

10. Responsabilidad
VENAPAGAR S.Coop. responde íntegramente por los daños derivados de lesiones a la vida, la integridad física o la salud, así como por los daños causados con dolo o negligencia grave.
En caso de incumplimiento por negligencia leve de obligaciones contractuales esenciales, la responsabilidad se limitará al daño contractual típico y previsible.
Cualquier responsabilidad adicional queda excluida en la medida permitida por la ley.

11. Protección de datos
El tratamiento de los datos personales se realiza exclusivamente conforme a la Política de privacidad de VENAPAGAR S.Coop.

12. Derechos de autor
Todos los contenidos de este sitio web, en especial textos, imágenes, gráficos, logotipos, descripciones de productos y demás obras, están protegidos por derechos de autor. Cualquier uso fuera de los límites legales requiere la autorización previa por escrito de VENAPAGAR S.Coop.

13. Derecho aplicable
Se aplica la legislación del Reino de España, siempre que no entre en conflicto con normas imperativas de protección al consumidor.

14. Resolución de litigios en materia de consumo
La Comisión Europea facilita una plataforma para la resolución de litigios en línea (ODR). VENAPAGAR S.Coop. no está obligada ni dispuesta a participar en un procedimiento de resolución de litigios ante una junta arbitral de consumo.

15. Disposiciones finales
Si alguna disposición de estas CGV fuera o deviniera inválida total o parcialmente, la validez de las restantes disposiciones no se verá afectada, sustituyéndose la cláusula inválida por la norma legal aplicable.

Vigente desde: 2026
VENAPAGAR S.Coop. · Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
TEXT,
            ],
            [
                'envios-y-entregas',
                'Condiciones de envío y entrega',
                <<<'TEXT'
Condiciones de envío y entrega – VENAPAGAR S.Coop.

1. Ámbito de aplicación
Estas condiciones de envío y entrega se aplican a todos los pedidos realizados a través de la tienda en línea VENAPAGAR y complementan nuestras Condiciones Generales (CGV).

2. Zona de entrega
VENAPAGAR S.Coop. realiza entregas en España y en otros países de la Unión Europea cuando así se ofrezca durante el proceso de pedido.
La disponibilidad de entrega en la dirección deseada se muestra durante el proceso de compra.

3. Tramitación del pedido
Los pedidos se procesan lo antes posible tras la recepción satisfactoria del pago o la autorización válida del mismo.
El tiempo de preparación suele ser de 1 a 2 días hábiles. Una vez enviado su pedido, recibirá la confirmación correspondiente por correo electrónico.

4. Plazo de entrega
Finalizada la preparación, el plazo estimado de entrega es generalmente de 2 a 5 días hábiles (combinado con 1 a 2 días hábiles de preparación). El plazo exacto se muestra en cada ficha de producto o durante el proceso de pedido.
El plazo real puede variar excepcionalmente por fuerza mayor, demanda extraordinaria, medidas oficiales, retrasos del transportista u otros imprevistos. Si la entrega sufriera un retraso considerable, le informaremos a la mayor brevedad.

5. Gastos de envío
Cualquier coste de envío aplicable se mostrará de forma transparente al Cliente antes de finalizar el pedido.
Cuando en la ficha de producto o en el proceso de pedido se indique envío gratuito, no se aplicará ningún gasto de envío al pedido en cuestión.

6. Entregas parciales
Cuando resulte razonable para el Cliente, VENAPAGAR S.Coop. podrá efectuar entregas parciales, sin que ello suponga gastos de envío adicionales salvo acuerdo expreso en contrario.

7. Aceptación de la entrega
Se ruega al Cliente comprobar el envío inmediatamente tras su recepción para detectar posibles daños de transporte o faltas evidentes, comunicándolos lo antes posible al transportista y a VENAPAGAR S.Coop. Los derechos legales de garantía no se ven afectados.

8. Envíos no entregables
Si un envío no pudiera entregarse por una dirección incorrecta o incompleta, o tras reiterados intentos fallidos de entrega imputables al Cliente, y fuera devuelto a VENAPAGAR S.Coop., nos reservamos el derecho de repercutir los gastos de un nuevo envío.

9. Transmisión del riesgo
Cuando el Cliente sea consumidor, el riesgo de pérdida o deterioro accidental de la mercancía solo se transmite con la entrega física al Cliente o a una persona designada por este. Para empresarios rigen las disposiciones legales aplicables.

10. Reserva de dominio
Hasta el pago íntegro, las mercancías entregadas siguen siendo propiedad de VENAPAGAR S.Coop.

11. Contacto
Si tiene consultas sobre el envío, la entrega o el estado de su pedido:
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com
NIF: ESF45999809

Vigente desde: 2026
VENAPAGAR S.Coop.
TEXT,
            ],
            [
                'politica-de-desistimiento',
                'Política de desistimiento',
                <<<'TEXT'
Política de desistimiento – VENAPAGAR S.Coop.

Derecho de desistimiento
Los consumidores tienen derecho a desistir del presente contrato en un plazo de catorce (14) días naturales sin necesidad de justificación.
El plazo de desistimiento expirará a los catorce días a contar desde el día en que usted o un tercero por usted indicado, distinto del transportista, adquirió la posesión material de los bienes, o en el caso de varios bienes encargados en un mismo pedido y entregados por separado, desde la posesión material del último de los bienes.

Para ejercer el derecho de desistimiento, deberá informar a VENAPAGAR S.Coop. mediante una declaración inequívoca (por ejemplo, un correo electrónico) de su decisión de desistir de este contrato.

Contacto para el desistimiento:
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com
NIF: ESF45999809

Para cumplir el plazo de desistimiento, basta con que la comunicación relativa al ejercicio de este derecho sea enviada antes de que venza el plazo correspondiente.

Consecuencias del desistimiento
En caso de desistimiento por su parte, le devolveremos todos los pagos recibidos de usted, incluidos los gastos de entrega (con la excepción de los gastos adicionales resultantes de la elección por su parte de una modalidad de entrega diferente a la modalidad menos costosa de entrega ordinaria que ofrezcamos), sin ninguna demora indebida y, en todo caso, a más tardar en el plazo de catorce días a partir de la fecha en que se nos informe de su decisión de desistir del presente contrato.
Para el reembolso utilizaremos el mismo medio de pago empleado por usted para la transacción inicial, a no ser que haya dispuesto expresamente lo contrario.
Podremos retener el reembolso hasta haber recibido los bienes, o hasta que usted haya presentado una prueba de la devolución de los mismos, según qué condición se cumpla primero.

Devolución de los bienes
Deberá devolvernos o entregarnos directamente los bienes sin ninguna demora indebida y, en cualquier caso, a más tardar en el plazo de catorce días a partir de la fecha en que nos comunique su decisión de desistimiento. Se considerará cumplido el plazo si efectúa la devolución antes de que haya concluido dicho plazo de catorce días.
Solo será usted responsable de la disminución de valor de los bienes resultante de una manipulación distinta a la necesaria para establecer la naturaleza, las características y el funcionamiento de los bienes.

Exclusiones o extinción anticipada del derecho de desistimiento
El derecho de desistimiento no será aplicable, en la medida permitida por la ley, especialmente a:
- bienes confeccionados conforme a las especificaciones del consumidor o claramente personalizados;
- bienes precintados que no sean aptos para ser devueltos por razones de protección de la salud o de higiene y que hayan sido desprecintados tras la entrega;
- contenido digital cuya ejecución haya comenzado con el consentimiento previo y expreso del consumidor y con el conocimiento por su parte de que en consecuencia pierde su derecho de desistimiento;
- bienes que después de su entrega y teniendo en cuenta su naturaleza se hayan mezclado de forma indisociable con otros bienes.

Notas
Los derechos legales de garantía no quedan limitados por esta política de desistimiento.

VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Correo: admin@venapagar.com
Vigente desde: 2026
TEXT,
            ],
            [
                'condiciones-de-pago',
                'Condiciones de pago',
                <<<'TEXT'
Condiciones de pago – VENAPAGAR S.Coop.

1. Ámbito de aplicación
Estas condiciones de pago se aplican a todos los pedidos realizados a través de la tienda en línea VENAPAGAR. Al finalizar un pedido, el Cliente acepta estas condiciones de pago.

2. Partes contratantes
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com
NIF: ESF45999809
Registro: Registro Mercantil de Madrid

3. Precios
Todos los precios indicados en nuestro sitio web están expresados en euros (€) e incluyen el IVA legal vigente, salvo indicación expresa en contrario. Cualquier gasto de envío aplicable se mostrará por separado durante el proceso de pedido.

4. Métodos de pago
Los métodos de pago disponibles se muestran al Cliente antes de finalizar el pedido. Según el país de entrega, el importe del pedido o la disponibilidad técnica, determinados medios de pago podrán limitarse o excluirse.

5. Exigibilidad del pago
El importe total de la factura vence inmediatamente tras realizar el pedido. El pedido se tramitará una vez confirmada la autorización o la recepción íntegra del pago.

6. Seguridad en los pagos
El procesamiento de los pagos se realiza a través de conexiones seguras y cifradas. Para proteger a nuestros clientes, VENAPAGAR S.Coop. no almacena directamente datos completos de tarjetas de pago.

7. Verificación del pago
Con el fin de prevenir fraudes y usos indebidos, nos reservamos el derecho de someter los pedidos a una comprobación de seguridad. En caso de irregularidades, la tramitación podrá suspenderse o anularse hasta completar la verificación.

8. Reserva de dominio
Hasta el pago completo, las mercancías entregadas seguirán siendo propiedad de VENAPAGAR S.Coop.

9. Reembolsos
Los reembolsos se realizarán exclusivamente conforme a nuestra Política de reembolso y, por principio, mediante el mismo método de pago utilizado en la compra inicial. El plazo de abono depende de la entidad o proveedor de pago.

10. Contacto
Si tiene preguntas sobre pagos, facturas o reembolsos:
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com

11. Disposiciones finales
Rige la legislación del Reino de España. Si alguna disposición de estas Condiciones de pago fuera o deviniera inválida total o parcialmente, la validez de las restantes permanecerá inalterada.

Vigente desde: 2026
VENAPAGAR S.Coop. – Todos los derechos reservados
TEXT,
            ],
            [
                'privacidad',
                'Política de privacidad',
                <<<'TEXT'
Política de privacidad – VENAPAGAR S.Coop.

1. Disposiciones generales
La protección de sus datos personales es una prioridad para VENAPAGAR S.Coop. Tratamos sus datos exclusivamente conforme a la normativa aplicable de protección de datos, en particular el Reglamento General de Protección de Datos (RGPD) y la legislación española vigente.

2. Responsable del tratamiento
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com
NIF: ESF45999809
Registro: Registro Mercantil de Madrid

3. Recopilación y tratamiento de datos personales
Solo tratamos datos personales en la medida necesaria para ofrecer nuestro sitio web, tramitar pedidos, atender consultas o cumplir obligaciones legales. Esto puede incluir:
- Nombre y apellidos
- Dirección de facturación y entrega
- Dirección de correo electrónico y teléfono
- Datos del pedido y de pago
- Datos de comunicación
- Dirección IP y datos técnicos de uso

4. Finalidades del tratamiento
Sus datos se tratarán para:
- gestión y tramitación de pedidos;
- entrega de mercancías;
- gestión de pagos y facturación;
- atención al cliente y comunicaciones sobre pedidos;
- gestión de devoluciones y reclamaciones;
- prevención del fraude y seguridad informática;
- cumplimiento de obligaciones legales de conservación;
- mejora de nuestro sitio web y servicios.

5. Bases jurídicas
El tratamiento se fundamenta especialmente en:
- Art. 6.1.b) RGPD (ejecución del contrato);
- Art. 6.1.c) RGPD (obligación legal);
- Art. 6.1.f) RGPD (interés legítimo);
- Art. 6.1.a) RGPD (consentimiento, cuando corresponda).

6. Destinatarios de los datos
Solo comunicamos datos personales a terceros cuando sea necesario para ejecutar el contrato o exista obligación legal (empresas de transporte, proveedores de pago, servicios de alojamiento e informática o autoridades competentes).

7. Plazo de conservación
Los datos personales se conservan únicamente durante el tiempo necesario para cada finalidad o conforme a los plazos legales de conservación, procediendo después a su supresión o anonimización.

8. Cookies
Nuestro sitio web utiliza cookies y tecnologías similares. Para más información, consulte nuestra Política de cookies.

9. Seguridad de los datos
Aplicamos medidas técnicas y organizativas adecuadas para proteger sus datos frente a pérdida, manipulación o acceso no autorizado.

10. Sus derechos
De conformidad con el RGPD, dispone de los derechos de información, acceso, rectificación, supresión, limitación del tratamiento, portabilidad de los datos, oposición, retirada del consentimiento en cualquier momento y reclamación ante la autoridad de control competente. En España puede dirigirse a la Agencia Española de Protección de Datos (AEPD).

11. Enlaces externos
Nuestro sitio web puede contener enlaces a sitios externos de cuyos contenidos y prácticas de privacidad no somos responsables.

12. Modificaciones de esta política
Nos reservamos el derecho a adaptar esta política cuando sea necesario por cambios legales, técnicos u organizativos.

Contacto de privacidad:
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com

Vigente desde: 2026
VENAPAGAR S.Coop. – Proteger sus datos personales es nuestra prioridad absoluta.
TEXT,
            ],
            [
                'seguimiento-de-pedidos',
                'Seguimiento de pedidos',
                <<<'TEXT'
Seguimiento de pedidos – VENAPAGAR S.Coop.

¿Quiere comprobar el estado actual de su pedido? VENAPAGAR S.Coop. le ofrece un seguimiento sencillo y transparente tanto desde el enlace directo enviado a su correo electrónico como desde su área de cliente.

Seguimiento en directo (sin necesidad de cuenta)
Justo después de confirmar su pedido, recibe un correo electrónico con un enlace único de seguimiento en directo y su factura en PDF. Cada actualización realizada por nuestro equipo aparece al instante al abrir ese enlace.
Si dispone de una cuenta de cliente, también puede consultar todos sus pedidos en el apartado «Mi cuenta».

Estados habituales del pedido
1. Pedido recibido – Su pedido ha sido registrado correctamente.
2. Pago confirmado – Su transferencia o pago ha sido verificado con éxito.
3. En preparación – Su pedido se está preparando y embalando para la salida.
4. Enviado – Su pedido ha sido entregado al servicio de transporte / reparto.
5. Entregado – La entrega se ha completado satisfactoriamente.

¿No ha recibido el correo de confirmación o seguimiento?
Compruebe primero su carpeta de correo no deseado (spam). Si no lo localiza, póngase en contacto con nuestro equipo indicando su número de pedido.

Soporte
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com
NIF: ESF45999809

VENAPAGAR S.Coop. – Envío transparente y atención al cliente fiable.
TEXT,
            ],
            [
                'sobre-nosotros',
                'Sobre nosotros',
                <<<'TEXT'
Sobre nosotros – VENAPAGAR S.Coop.

Bienvenido a VENAPAGAR S.Coop., su socio de confianza en equipamiento para el hogar, energía térmica, electrónica y entretenimiento. Nuestra actividad abarca la venta al por mayor, distribución y venta directa al cliente particular y profesional.
Con sede en Alcobendas (Madrid), España, VENAPAGAR S.Coop. es sinónimo de calidad, fiabilidad y atención orientada al cliente. Nuestro objetivo es ofrecer productos seleccionados y garantizados a precios muy competitivos, cumpliendo los más altos estándares de seguridad, rendimiento y durabilidad.

Nuestra misión
Facilitar a nuestros clientes el acceso a productos de alta calidad de manera sencilla, segura y cómoda, poniendo especial énfasis en la transparencia, la rapidez de respuesta y la entrega gratuita a domicilio.

Nuestra actividad y nuestra gama
- Leña seca certificada PEFC, pellets, briquetas y estufas de alto rendimiento para hogares y hostelería.
- Consolas PlayStation 5, videojuegos, packs y accesorios oficiales con envío rápido 24/48 h.
- Venta al por mayor, distribución y equipamiento electrónico y electrodomésticos para clientes particulares y empresas.
- Asesoramiento personalizado, entrega programada y servicio posventa directo.

¿Por qué elegir VENAPAGAR?
- Productos seleccionados y verificados
- Precios atractivos y competitivos
- Procesamiento seguro y cifrado de pedidos
- Envío gratuito y seguimiento en directo
- Servicio de atención al cliente cercano y transparente

Nuestra empresa
VENAPAGAR S.Coop.
Sede: Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Forma jurídica: Sociedad Cooperativa / S.Coop.
Registro: Registro Mercantil de Madrid
NIF / IVA: ESF45999809
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com

Gracias por su confianza.
VENAPAGAR S.Coop. – Calidad, solvencia y servicio fiable.
TEXT,
            ],
            [
                'politica-de-cookies',
                'Política de cookies',
                <<<'TEXT'
Política de cookies – VENAPAGAR S.Coop.

1. ¿Qué es una cookie?
Una cookie es un pequeño archivo de texto que se almacena en su dispositivo (ordenador, tableta o smartphone) al visitar nuestro sitio web. Permite recordar sus preferencias y mejorar su experiencia de navegación.

2. ¿Quién utiliza las cookies en este sitio?
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Teléfono / WhatsApp: +34 697 77 42 95
Correo: admin@venapagar.com
NIF: ESF45999809

3. Tipos de cookies que utilizamos
a) Cookies estrictamente necesarias: imprescindibles para el funcionamiento del sitio (mantener su sesión, asegurar el pedido y conservar el carrito de compra).
b) Cookies de preferencias / funcionales: recuerdan sus selecciones como idioma, región o visualización de productos.
c) Cookies de rendimiento / analíticas: nos ayudan a entender cómo se utiliza el sitio con datos agregados o anonimizados para mejorar nuestros servicios.
d) Cookies de marketing / publicitarias: pueden emplearse para mostrar ofertas relevantes y medir la eficacia de campañas.

4. Cookies de terceros
Determinadas cookies pueden ser instaladas por terceros (proveedores de pago, logística, herramientas de análisis o redes sociales si interactúa con ellas). VENAPAGAR S.Coop. no controla directamente dichas cookies; consulte las políticas de los respectivos proveedores.

5. Duración de conservación
- Cookies de sesión: se eliminan al cerrar su navegador.
- Cookies persistentes: se conservan durante un máximo de 12 meses, salvo eliminación previa desde su navegador.

6. Cómo gestionar o rechazar las cookies
Puede gestionar o eliminar sus cookies en cualquier momento mediante la configuración de su navegador (Chrome, Firefox, Safari, Edge, etc.). Si rechaza las cookies no esenciales, algunas funciones podrían limitarse, pero podrá seguir navegando y comprando con normalidad.

7. Base jurídica
El uso de cookies estrictamente necesarias se basa en el interés legítimo para ofrecer un sitio funcional y seguro (Art. 6.1.f) RGPD). El resto de cookies se basa en su consentimiento (Art. 6.1.a) RGPD), que puede retirar en cualquier momento.

8. Modificaciones
Nos reservamos el derecho de modificar esta Política de cookies ante cambios legales, técnicos u organizativos.

9. Contacto
VENAPAGAR S.Coop.
Avenida de la Vega, 2, 28108 Alcobendas (Madrid), España
Correo: admin@venapagar.com

Vigente desde: 2026
VENAPAGAR S.Coop. – Todos los derechos reservados
TEXT,
            ],
        ];

        foreach ($pages as [$slug, $title, $content]) {
            Page::query()->updateOrCreate(
                ['slug' => $slug],
                ['title' => $title, 'content' => $content, 'meta_description' => $title.' — VenaPagar España', 'is_published' => true]
            );
        }

        // Settings
        Setting::query()->updateOrCreate(['key' => 'contact_email'], ['value' => 'admin@venapagar.com', 'group' => 'contact']);
        Setting::query()->updateOrCreate(['key' => 'contact_phone'], ['value' => '+34 697 77 42 95', 'group' => 'contact']);
        Setting::query()->updateOrCreate(['key' => 'whatsapp_number'], ['value' => '34697774295', 'group' => 'contact']);
    }
}
