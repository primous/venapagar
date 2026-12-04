<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockAlertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            '_hp_website' => ['nullable', 'max:0'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'product_option_id' => ['nullable', 'integer', 'exists:product_options,id'],
            'email' => ['required', 'email', 'max:150'],
        ];
    }
}
