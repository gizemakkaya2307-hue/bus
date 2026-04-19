<?php

namespace App\Http\Controllers;

use App\Http\Requests\TripSearchRequest;
use App\Models\City;
use App\Models\Company;
use App\Models\Trip;
use App\Services\SeatLayoutService;
use App\Services\TripSearchService;
use Illuminate\Contracts\View\View;

class TripController extends Controller
{
    public function index(TripSearchRequest $request, TripSearchService $tripSearchService): View
    {
        $filters = $request->validated();
        $trips = $tripSearchService->search($filters, $request->user());

        if ($request->user()) {
            $tripSearchService->recordRecentSearch($request->user(), $filters);
        }

        return view('trips.index', [
            'trips' => $trips,
            'filters' => $filters,
            'cities' => City::query()->orderBy('name')->get(),
            'companies' => Company::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function show(Trip $trip, SeatLayoutService $seatLayoutService): View
    {
        $trip->load(['company', 'bus.seats', 'originCity', 'destinationCity']);

        return view('trips.show', [
            'trip' => $trip,
            'seatMap' => $seatLayoutService->buildSeatMap($trip),
        ]);
    }
}
