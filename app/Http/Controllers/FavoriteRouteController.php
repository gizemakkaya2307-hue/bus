<?php

namespace App\Http\Controllers;

use App\Http\Requests\FavoriteRouteRequest;
use App\Models\FavoriteRoute;
use App\Services\TripSearchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteRouteController extends Controller
{
    public function index(Request $request): View
    {
        $favoriteRoutes = $request->user()
            ->favoriteRoutes()
            ->with(['originCity', 'destinationCity'])
            ->orderByDesc('last_used_at')
            ->get();

        return view('favorites.index', [
            'favoriteRoutes' => $favoriteRoutes,
        ]);
    }

    public function store(FavoriteRouteRequest $request, TripSearchService $tripSearchService): RedirectResponse
    {
        $favoriteRoute = FavoriteRoute::query()->firstOrNew(
            [
                'user_id' => $request->user()->id,
                'origin_city_id' => $request->validated('origin_city_id'),
                'destination_city_id' => $request->validated('destination_city_id'),
            ],
        );

        $favoriteRoute->fill([
            'label' => $request->input('label'),
            'search_count' => ($favoriteRoute->search_count ?? 0) + 1,
            'last_used_at' => now(),
        ])->save();

        $tripSearchService->flushHomeCaches();

        return back()->with('status', '"'.$favoriteRoute->originCity?->name.' - '.$favoriteRoute->destinationCity?->name.'" favorilere eklendi.');
    }

    public function destroy(FavoriteRoute $favoriteRoute, TripSearchService $tripSearchService): RedirectResponse
    {
        abort_unless($favoriteRoute->user_id === request()->user()?->id, 403);
        $favoriteRoute->delete();
        $tripSearchService->flushHomeCaches();

        return back()->with('status', 'Favori rota kaldırıldı.');
    }
}
