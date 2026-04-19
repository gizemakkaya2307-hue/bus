<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FavoriteRouteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'origin_city_id' => ['required', 'integer', 'exists:cities,id'],
            'destination_city_id' => ['required', 'integer', 'different:origin_city_id', 'exists:cities,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'origin_city_id.required' => 'Kalkış şehri zorunludur.',
            'destination_city_id.required' => 'Varış şehri zorunludur.',
            'destination_city_id.different' => 'Aynı şehir favori rota olarak kaydedilemez.',
        ];
    }
}
