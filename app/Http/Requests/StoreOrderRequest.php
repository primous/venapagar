<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'customer_email.required' => 'Indica tu correo electrónico: te enviaremos la confirmación del pedido.',
            'payment_confirmed.accepted' => 'Confirma que has realizado la transferencia para validar tu pedido.',
            'payment_proof.mimes' => 'El comprobante debe ser una foto (JPG, PNG, WEBP, HEIC) o un PDF.',
            'payment_proof.max' => 'El comprobante no puede superar 6 MB.',
        ];
    }

    public function rules(): array
    {
        return [
            '_hp_website' => ['nullable', 'max:0'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'address_line' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:16'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'shipping_zone_id' => ['nullable', 'integer', 'exists:shipping_zones,id'],
            'delivery_slot_id' => ['nullable', 'integer', 'exists:delivery_slots,id'],
            'promo_code' => ['nullable', 'string', 'max:64'],
            'bonus_code' => ['nullable', 'string', 'max:32'],
            'instant_code' => ['nullable', 'string', 'max:32'],
            // Manual bank transfer only, until card payments are connected.
            'payment_method' => ['required', Rule::in([PaymentMethod::Transfer->value])],
            'payment_confirmed' => ['accepted'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,heic,pdf', 'max:6144'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
