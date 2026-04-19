<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TripSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'origin_city_id' => ['required', 'integer', 'exists:cities,id'],
            'destination_city_id' => ['required', 'integer', 'different:origin_city_id', 'exists:cities,id'],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'passenger_count' => ['required', 'integer', 'min:1', 'max:4'],
            'company_ids' => ['nullable', 'array'],
            'company_ids.*' => ['integer', 'exists:companies,id'],
            'layout_types' => ['nullable', 'array'],
            'layout_types.*' => ['in:2+1,2+2'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'time_range' => ['nullable', 'regex:/^\d{2}:\d{2}-\d{2}:\d{2}$/'],
            'sort' => ['nullable', 'in:cheapest,earliest,shortest'],
        ];
    }

    public function messages(): array
    {
        return [
            'origin_city_id.required' => 'Lütfen kalkış şehrini seçin.',
            'destination_city_id.required' => 'Lütfen varış şehrini seçin.',
            'destination_city_id.different' => 'Nereden ve nereye alanları farklı olmalıdır.',
            'travel_date.required' => 'Lütfen gidiş tarihini seçin.',
            'travel_date.after_or_equal' => 'Geçmiş bir tarih seçemezsiniz.',
            'passenger_count.required' => 'Yolcu sayısı zorunludur.',
            'passenger_count.max' => 'Bir aramada en fazla 4 yolcu seçebilirsiniz.',
        ];
    }
}
