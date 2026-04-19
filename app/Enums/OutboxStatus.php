<?php

namespace App\Enums;

enum OutboxStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case PUBLISHED = 'published';
    case FAILED = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Beklemede',
            self::PROCESSING => 'İşleniyor',
            self::PUBLISHED => 'Yayınlandı',
            self::FAILED => 'Hata',
        };
    }
}
