<?php

namespace App\Models;

use App\Enums\BusLayoutType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bus extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'code',
        'layout_type',
        'seat_capacity',
        'row_count',
        'features',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'layout_type' => BusLayoutType::class,
            'features' => 'array',
            'is_active' => 'bool',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(BusSeat::class)->orderBy('seat_index');
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
