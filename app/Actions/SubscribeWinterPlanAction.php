<?php

namespace App\Actions;

use App\Enums\SubscriptionStatus;
use App\Mail\FormSubmissionNotificationMail;
use App\Models\WinterPlan;
use Illuminate\Support\Facades\Mail;

class SubscribeWinterPlanAction
{
    public function execute(array $data, ?int $userId = null): WinterPlan
    {
        $plan = WinterPlan::query()->create([
            'user_id' => $userId,
            'product_id' => $data['product_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'quantity' => (int) $data['quantity'],
            'delivery_months' => array_values($data['delivery_months']),
            'status' => SubscriptionStatus::Pending,
            'notes' => $data['notes'] ?? null,
        ]);

        Mail::to($plan->email)->queue(new FormSubmissionNotificationMail(
            'Solicitud Plan Invierno recibida — VenaPagar',
            "Hola {$plan->name},\n\nHemos recibido tu Plan Invierno para los meses: ".implode(', ', $plan->delivery_months).".\nTe enviaremos un recordatorio antes de cada entrega programada."
        ));

        return $plan;
    }
}
