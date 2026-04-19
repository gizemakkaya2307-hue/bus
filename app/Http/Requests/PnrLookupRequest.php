<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PnrLookupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pnr' => ['required', 'string', 'size:6'],
            'contact' => ['required', 'string', 'min:5', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'pnr.required' => 'PNR kodu zorunludur.',
            'pnr.size' => 'PNR kodu 6 karakter olmalıdır.',
            'contact.required' => 'Telefon veya e-posta alanı zorunludur.',
        ];
    }
}
