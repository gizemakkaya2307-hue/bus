<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'card_holder_name' => ['required', 'string', 'min:3', 'max:255'],
            'card_number' => ['required', 'regex:/^\d{4}\s?\d{4}\s?\d{4}\s?\d{4}$/'],
            'expiry_month' => ['required', 'regex:/^(0[1-9]|1[0-2])$/'],
            'expiry_year' => ['required', 'regex:/^\d{2}$/'],
            'cvv' => ['required', 'regex:/^\d{3,4}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'card_holder_name.required' => 'Kart sahibi adı zorunludur.',
            'card_number.required' => 'Kart numarası zorunludur.',
            'card_number.regex' => 'Kart numarası 16 haneli olmalıdır.',
            'expiry_month.required' => 'SKT ay alanı zorunludur.',
            'expiry_month.regex' => 'SKT ay alanı 01-12 arasında olmalıdır.',
            'expiry_year.required' => 'SKT yıl alanı zorunludur.',
            'expiry_year.regex' => 'SKT yıl alanı iki haneli olmalıdır.',
            'cvv.required' => 'CVV alanı zorunludur.',
            'cvv.regex' => 'CVV alanı 3 veya 4 haneli olmalıdır.',
        ];
    }
}
