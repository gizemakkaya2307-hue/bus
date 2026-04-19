<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\City;
use App\Models\Company;
use App\Models\Trip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TripController extends Controller
{
    public function index(): View
    {
        return view('admin.trips.index', [
            'trips' => Trip::query()
                ->with(['company', 'bus', 'originCity', 'destinationCity'])
                ->latest('departure_at')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.trips.form', $this->formData(new Trip()));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTrip($request);
        Trip::query()->create($data);

        return redirect()->route('admin.trips.index')->with('status', 'Sefer eklendi.');
    }

    public function edit(Trip $trip): View
    {
        return view('admin.trips.form', $this->formData($trip));
    }

    public function update(Request $request, Trip $trip): RedirectResponse
    {
        $data = $this->validateTrip($request);
        $trip->update($data);

        return redirect()->route('admin.trips.index')->with('status', 'Sefer güncellendi.');
    }

    public function destroy(Trip $trip): RedirectResponse
    {
        $trip->delete();

        return redirect()->route('admin.trips.index')->with('status', 'Sefer silindi.');
    }

    private function formData(Trip $trip): array
    {
        return [
            'trip' => $trip,
            'companies' => Company::query()->orderBy('name')->get(),
            'cities' => City::query()->orderBy('name')->get(),
            'buses' => Bus::query()->with('company')->orderBy('name')->get(),
        ];
    }

    private function validateTrip(Request $request): array
    {
        return $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'bus_id' => ['required', 'exists:buses,id'],
            'origin_city_id' => ['required', 'different:destination_city_id', 'exists:cities,id'],
            'destination_city_id' => ['required', 'exists:cities,id'],
            'departure_at' => ['required', 'date'],
            'arrival_at' => ['required', 'date', 'after:departure_at'],
            'duration_minutes' => ['required', 'integer', 'min:30'],
            'price' => ['required', 'numeric', 'min:50'],
            'status' => ['required', 'in:active,cancelled,draft'],
            'boarding_point' => ['nullable', 'string', 'max:255'],
            'dropping_point' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
