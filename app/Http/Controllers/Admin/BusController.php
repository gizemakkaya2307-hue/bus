<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusLayoutType;
use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Company;
use App\Services\SeatLayoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusController extends Controller
{
    public function index(): View
    {
        return view('admin.buses.index', [
            'buses' => Bus::query()->with('company')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.buses.form', [
            'bus' => new Bus(),
            'companies' => Company::query()->orderBy('name')->get(),
            'layoutOptions' => BusLayoutType::cases(),
        ]);
    }

    public function store(Request $request, SeatLayoutService $seatLayoutService): RedirectResponse
    {
        $data = $this->validateBus($request);
        $bus = Bus::query()->create($this->mapBusData($data, $request));
        $seatLayoutService->syncBusSeats($bus);

        return redirect()->route('admin.buses.index')->with('status', 'Otobüs eklendi.');
    }

    public function edit(Bus $bus): View
    {
        return view('admin.buses.form', [
            'bus' => $bus,
            'companies' => Company::query()->orderBy('name')->get(),
            'layoutOptions' => BusLayoutType::cases(),
        ]);
    }

    public function update(Request $request, Bus $bus, SeatLayoutService $seatLayoutService): RedirectResponse
    {
        $data = $this->validateBus($request);
        $bus->update($this->mapBusData($data, $request));

        if (!$bus->trips()->exists()) {
            $seatLayoutService->syncBusSeats($bus);
        }

        return redirect()->route('admin.buses.index')->with('status', 'Otobüs güncellendi.');
    }

    public function destroy(Bus $bus): RedirectResponse
    {
        $bus->delete();

        return redirect()->route('admin.buses.index')->with('status', 'Otobüs silindi.');
    }

    private function validateBus(Request $request): array
    {
        return $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255'],
            'layout_type' => ['required', 'in:2+1,2+2'],
            'seat_capacity' => ['required', 'integer', 'min:25', 'max:60'],
            'row_count' => ['required', 'integer', 'min:8', 'max:20'],
            'features' => ['nullable', 'string'],
        ]);
    }

    private function mapBusData(array $data, Request $request): array
    {
        $data['features'] = empty($data['features']) ? [] : array_map('trim', explode(',', $data['features']));
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
