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
            ['aviso-legal', 'Aviso legal', 'Información general de VenaPagar en España conforme a la LSSI-CE. Datos fiscales definitivos pendientes de publicación final.'],
            ['privacidad', 'Política de privacidad', 'Tratamos tus datos únicamente para gestionar pedidos, envíos, facturas PDF y suscripciones solicitadas por ti conforme al RGPD.'],
            ['envios-y-entregas', 'Envíos y entregas', 'Leña, pellets y estufas con cita previa programada en toda España. Consolas, juegos y accesorios PS5 con envío 24/48 h.'],
            ['devoluciones', 'Devoluciones y garantía', 'Dispones de 14 días naturales para desistir de tu compra y 3 años de garantía legal en España.'],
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
