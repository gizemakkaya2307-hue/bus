<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CityController extends Controller
{
    public function index(): View
    {
        return view('admin.cities.index', [
            'cities' => City::query()->orderBy('name')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.cities.form', [
            'city' => new City(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'plate_code' => ['nullable', 'integer', 'between:1,81', 'unique:cities,plate_code'],
            'is_popular' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'şehir adı',
            'plate_code' => 'plaka kodu',
        ]);

        City::query()->create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'plate_code' => $data['plate_code'] ?? null,
            'is_popular' => $request->boolean('is_popular'),
        ]);

        return redirect()->route('admin.cities.index')->with('status', 'Şehir eklendi.');
    }

    public function edit(City $city): View
    {
        return view('admin.cities.form', compact('city'));
    }

    public function update(Request $request, City $city): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'plate_code' => ['nullable', 'integer', 'between:1,81', 'unique:cities,plate_code,'.$city->id],
            'is_popular' => ['nullable', 'boolean'],
        ]);

        $city->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'plate_code' => $data['plate_code'] ?? null,
            'is_popular' => $request->boolean('is_popular'),
        ]);

        return redirect()->route('admin.cities.index')->with('status', 'Şehir güncellendi.');
    }

    public function destroy(City $city): RedirectResponse
    {
        $city->delete();

        return redirect()->route('admin.cities.index')->with('status', 'Şehir silindi.');
    }
}
