<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Services\TripSearchService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, TripSearchService $tripSearchService): View
    {
        $user = $request->user();

        return view('home.index', [
            'cities' => City::query()->orderBy('name')->get(),
            'featuredCompanies' => $tripSearchService->featuredCompanies(),
            'popularRoutes' => $tripSearchService->popularRoutes(),
            'recentSearches' => $tripSearchService->latestSearches($user),
            'favoriteRoutes' => $user?->favoriteRoutes()->with(['originCity', 'destinationCity'])->latest()->take(6)->get() ?? collect(),
        ]);
    }
}
