<?php

namespace App\Services;

use Illuminate\Support\Str;

class PaymentSimulationService
{
    /**
     * @param  array{card_holder_name:string,card_number:string,expiry_month:string,expiry_year:string,cvv:string}  $paymentData
     * @return array{masked_card_number:string,transaction_reference:string,meta:array<string, mixed>}
     */
    public function simulate(array $paymentData): array
    {
        $digits = preg_replace('/\D+/', '', $paymentData['card_number']);
        $lastFour = substr($digits, -4);

        return [
            'masked_card_number' => '**** **** **** '.$lastFour,
            'transaction_reference' => 'PAY'.Str::upper(Str::random(10)),
            'meta' => [
                'expiry_month' => $paymentData['expiry_month'],
                'expiry_year' => $paymentData['expiry_year'],
            ],
        ];
    }
}
