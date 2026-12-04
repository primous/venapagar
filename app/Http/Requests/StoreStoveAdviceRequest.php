<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStoveAdviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            '_hp_website' => ['nullable', 'max:0'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'surface_m2' => ['required', 'integer', 'min:15', 'max:1000'],
            'housing_type' => ['required', 'in:piso,casa_unifamiliar,chalet,restaurante'],
            'budget_eur' => ['required', 'integer', 'min:300', 'max:20000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
