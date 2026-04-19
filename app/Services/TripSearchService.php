<?php

namespace App\Services;

use App\Events\Search\TripSearchPerformed;
use App\Models\Company;
use App\Models\FavoriteRoute;
use App\Models\RecentSearch;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class TripSearchService
{
    public function search(array $filters, ?User $user = null): LengthAwarePaginator
    {
        $normalizedFilters = $this->normalizeFilters($filters);
        $cacheKey = 'trip-search:'.md5(json_encode($normalizedFilters));

        $tripIds = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($normalizedFilters): array {
            return $this->buildQuery($normalizedFilters)->pluck('id')->all();
        });

        $perPage = 12;
        $page = Paginator::resolveCurrentPage();
        $pageIds = array_slice($tripIds, ($page - 1) * $perPage, $perPage);
        $positions = array_flip($pageIds);

        $trips = empty($pageIds)
            ? collect()
            : Trip::query()
                ->with(['company', 'bus', 'originCity', 'destinationCity'])
                ->whereIn('id', $pageIds)
                ->get()
                ->sortBy(fn (Trip $trip): int => $positions[$trip->id] ?? PHP_INT_MAX)
                ->values();

        event(new TripSearchPerformed($normalizedFilters, count($tripIds), $user));

        return new Paginator(
            $trips,
            count($tripIds),
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ],
        );
    }

    public function recordRecentSearch(User $user, array $filters): void
    {
        if (empty($filters['origin_city_id']) || empty($filters['destination_city_id']) || empty($filters['travel_date'])) {
            return;
        }

        RecentSearch::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'origin_city_id' => $filters['origin_city_id'],
                'destination_city_id' => $filters['destination_city_id'],
                'travel_date' => Carbon::parse($filters['travel_date'])->toDateString(),
            ],
            [
                'passenger_count' => (int) ($filters['passenger_count'] ?? 1),
                'last_searched_at' => now(),
            ],
        );

        Cache::forget("search:recent:{$user->id}");
    }

    public function featuredCompanies(): Collection
    {
        return Cache::remember('home:featured-companies', now()->addMinutes(10), function (): Collection {
            return Company::query()
                ->where('is_active', true)
                ->orderByDesc('rating')
                ->take(6)
                ->get();
        });
    }

    public function popularRoutes(): Collection
    {
        return Cache::remember('home:popular-routes', now()->addMinutes(10), function (): Collection {
            return FavoriteRoute::query()
                ->with(['originCity', 'destinationCity'])
                ->orderByDesc('search_count')
                ->take(6)
                ->get();
        });
    }

    public function latestSearches(?User $user): Collection
    {
        if (! $user) {
            return collect();
        }

        return Cache::remember("search:recent:{$user->id}", now()->addMinutes(5), function () use ($user): Collection {
            return $user->recentSearches()
                ->with(['originCity', 'destinationCity'])
                ->latest('last_searched_at')
                ->take(5)
                ->get();
        });
    }

    public function flushHomeCaches(): void
    {
        Cache::forget('home:popular-routes');
        Cache::forget('home:featured-companies');
    }

    private function buildQuery(array $filters)
    {
        $query = Trip::query()
            ->with(['company', 'bus', 'originCity', 'destinationCity'])
            ->where('status', 'active')
            ->where('departure_at', '>=', now()->startOfDay());

        if (! empty($filters['origin_city_id'])) {
            $query->where('origin_city_id', $filters['origin_city_id']);
        }

        if (! empty($filters['destination_city_id'])) {
            $query->where('destination_city_id', $filters['destination_city_id']);
        }

        if (! empty($filters['travel_date'])) {
            $query->whereDate('departure_at', Carbon::parse($filters['travel_date'])->toDateString());
        }

        if (! empty($filters['company_ids'])) {
            $query->whereIn('company_id', (array) $filters['company_ids']);
        }

        if (! empty($filters['layout_types'])) {
            $query->whereHas('bus', function ($busQuery) use ($filters): void {
                $busQuery->whereIn('layout_type', (array) $filters['layout_types']);
            });
        }

        if (! empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (! empty($filters['time_range']) && str_contains((string) $filters['time_range'], '-')) {
            [$from, $to] = explode('-', (string) $filters['time_range']);
            $query->whereTime('departure_at', '>=', $from)
                ->whereTime('departure_at', '<=', $to);
        }

        match ($filters['sort'] ?? 'earliest') {
            'cheapest' => $query->orderBy('price'),
            'shortest' => $query->orderBy('duration_minutes'),
            default => $query->orderBy('departure_at'),
        };

        return $query;
    }

    private function normalizeFilters(array $filters): array
    {
        return [
            'origin_city_id' => $filters['origin_city_id'] ?? null,
            'destination_city_id' => $filters['destination_city_id'] ?? null,
            'travel_date' => $filters['travel_date'] ?? null,
            'passenger_count' => (int) ($filters['passenger_count'] ?? 1),
            'company_ids' => array_values((array) ($filters['company_ids'] ?? [])),
            'layout_types' => array_values((array) ($filters['layout_types'] ?? [])),
            'max_price' => $filters['max_price'] ?? null,
            'time_range' => $filters['time_range'] ?? null,
            'sort' => $filters['sort'] ?? 'earliest',
        ];
    }
}
