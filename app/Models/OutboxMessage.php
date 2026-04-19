<?php

namespace App\Models;

use App\Enums\OutboxStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutboxMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'aggregate_type',
        'aggregate_id',
        'topic',
        'event_name',
        'payload',
        'headers',
        'status',
        'retry_count',
        'available_at',
        'published_at',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'headers' => 'array',
            'status' => OutboxStatus::class,
            'available_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }
}
