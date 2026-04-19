<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PassengerInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'passengers' => ['required', 'array', 'min:1', 'max:4'],
            'passengers.*.bus_seat_id' => ['required', 'integer', 'distinct', 'exists:bus_seats,id'],
            'passengers.*.first_name' => ['required', 'string', 'min:2', 'max:50'],
            'passengers.*.last_name' => ['required', 'string', 'min:2', 'max:50'],
            'passengers.*.identity_number' => ['required', 'digits:11'],
            'passengers.*.phone' => ['required', 'string', 'min:10', 'max:20'],
            'passengers.*.email' => ['nullable', 'email'],
            'passengers.*.gender' => ['required', 'in:female,male'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ($this->input('passengers', []) as $index => $passenger) {
                if (! $this->isValidTcIdentity($passenger['identity_number'] ?? '')) {
                    $validator->errors()->add(
                        "passengers.$index.identity_number",
                        'Geçerli bir T.C. Kimlik No girin.',
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'passengers.required' => 'Yolcu bilgileri zorunludur.',
            'passengers.max' => 'Bir rezervasyonda en fazla 4 yolcu olabilir.',
            'passengers.*.first_name.required' => 'Yolcu adı zorunludur.',
            'passengers.*.last_name.required' => 'Yolcu soyadı zorunludur.',
            'passengers.*.identity_number.required' => 'T.C. Kimlik No zorunludur.',
            'passengers.*.identity_number.digits' => 'T.C. Kimlik No 11 haneli olmalıdır.',
            'passengers.*.phone.required' => 'Telefon alanı zorunludur.',
            'passengers.*.email.email' => 'Geçerli bir e-posta adresi girin.',
            'passengers.*.gender.required' => 'Cinsiyet alanı zorunludur.',
        ];
    }

    private function isValidTcIdentity(string $identityNumber): bool
    {
        if (! preg_match('/^[1-9][0-9]{10}$/', $identityNumber)) {
            return false;
        }

        $digits = array_map('intval', str_split($identityNumber));
        $oddSum = $digits[0] + $digits[2] + $digits[4] + $digits[6] + $digits[8];
        $evenSum = $digits[1] + $digits[3] + $digits[5] + $digits[7];
        $tenthDigit = (($oddSum * 7) - $evenSum) % 10;
        $eleventhDigit = array_sum(array_slice($digits, 0, 10)) % 10;

        return $digits[9] === $tenthDigit && $digits[10] === $eleventhDigit;
    }
}
