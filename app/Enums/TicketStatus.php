<?php

namespace App\Enums;

enum TicketStatus: string
{
    case ACTIVE = 'active';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Aktif',
            self::CANCELLED => 'İptal Edildi',
        };
    }
}
