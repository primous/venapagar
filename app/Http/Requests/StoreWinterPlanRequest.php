<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWinterPlanRequest extends FormRequest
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
            'phone' => ['required', 'string', 'max:40'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'delivery_months' => ['required', 'array', 'min:1'],
            'delivery_months.*' => ['in:octubre,noviembre,diciembre,enero,febrero,marzo'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
