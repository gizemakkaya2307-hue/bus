<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
    case EXPIRED = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Beklemede',
            self::CONFIRMED => 'Onaylandı',
            self::CANCELLED => 'İptal Edildi',
            self::EXPIRED => 'Süresi Doldu',
        };
    }
}
