<?php

namespace App\Actions;

use App\Mail\FormSubmissionNotificationMail;
use App\Models\StoveAdviceRequest;
use Illuminate\Support\Facades\Mail;

class SubmitStoveAdviceAction
{
    public function execute(array $data): StoveAdviceRequest
    {
        $advice = StoveAdviceRequest::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'surface_m2' => (int) $data['surface_m2'],
            'housing_type' => $data['housing_type'],
            'budget_eur' => (int) $data['budget_eur'],
            'notes' => $data['notes'] ?? null,
        ]);

        Mail::to(config('mail.from.address'))->queue(new FormSubmissionNotificationMail(
            'Nueva solicitud de asesoramiento de estufa — VenaPagar',
            "Cliente: {$advice->name} <{$advice->email}>\nSuperficie: {$advice->surface_m2} m²\nVivienda: {$advice->housing_type}\nPresupuesto: {$advice->budget_eur} EUR\n\n{$advice->notes}"
        ));

        return $advice;
    }
}
