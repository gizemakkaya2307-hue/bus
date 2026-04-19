<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SeatSelectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'seats' => ['required', 'array', 'min:1', 'max:4'],
            'seats.*.seat_id' => ['required', 'integer', 'distinct', 'exists:bus_seats,id'],
            'seats.*.gender' => ['required', 'in:female,male'],
        ];
    }

    public function messages(): array
    {
        return [
            'seats.required' => 'Lütfen en az bir koltuk seçin.',
            'seats.max' => 'Bir rezervasyonda en fazla 4 koltuk seçebilirsiniz.',
            'seats.*.gender.required' => 'Her koltuk için cinsiyet seçimi zorunludur.',
        ];
    }
}
