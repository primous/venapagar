<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsletterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            '_hp_website' => ['nullable', 'max:0'],
            'email' => ['required', 'email', 'max:150'],
            'universe' => ['nullable', 'in:lena,ps5'],
        ];
    }
}
