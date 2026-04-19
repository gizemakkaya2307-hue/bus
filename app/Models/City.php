<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'plate_code',
        'is_popular',
    ];

    protected function casts(): array
    {
        return [
            'is_popular' => 'bool',
        ];
    }

    public function originTrips(): HasMany
    {
        return $this->hasMany(Trip::class, 'origin_city_id');
    }

    public function destinationTrips(): HasMany
    {
        return $this->hasMany(Trip::class, 'destination_city_id');
    }

    public function originFavoriteRoutes(): HasMany
    {
        return $this->hasMany(FavoriteRoute::class, 'origin_city_id');
    }

    public function destinationFavoriteRoutes(): HasMany
    {
        return $this->hasMany(FavoriteRoute::class, 'destination_city_id');
    }

    public function originRecentSearches(): HasMany
    {
        return $this->hasMany(RecentSearch::class, 'origin_city_id');
    }

    public function destinationRecentSearches(): HasMany
    {
        return $this->hasMany(RecentSearch::class, 'destination_city_id');
    }
}
