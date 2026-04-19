<?php

namespace App\Enums;

enum NotificationStatus: string
{
    case QUEUED = 'queued';
    case SENT = 'sent';
    case FAILED = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::QUEUED => 'Kuyrukta',
            self::SENT => 'Gönderildi',
            self::FAILED => 'Başarısız',
        };
    }
}
