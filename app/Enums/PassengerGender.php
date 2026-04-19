<?php

namespace App\Enums;

enum PassengerGender: string
{
    case FEMALE = 'female';
    case MALE = 'male';

    public function label(): string
    {
        return match ($this) {
            self::FEMALE => 'Kadın',
            self::MALE => 'Erkek',
        };
    }
}
