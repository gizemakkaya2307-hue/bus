<?php

namespace App\Enums;

enum UserStatus: string
{
    case PENDING_VERIFICATION = 'pending_verification';
    case ACTIVE = 'active';
    case SUSPENDED = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::PENDING_VERIFICATION => 'Doğrulama Bekliyor',
            self::ACTIVE => 'Aktif',
            self::SUSPENDED => 'Askıya Alındı',
        };
    }
}
