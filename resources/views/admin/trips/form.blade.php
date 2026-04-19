@extends('layouts.admin')

@section('title', $trip->exists ? 'Sefer Düzenle' : 'Yeni Sefer')

@section('content')
    <div class="surface-card p-6 sm:p-8">
        <form method="POST" action="{{ $trip->exists ? route('admin.trips.update', $trip) : route('admin.trips.store') }}" class="space-y-5">
            @csrf
            @if ($trip->exists)
                @method('PUT')
            @endif

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="field-label">Firma</label>
                    <select name="company_id" class="field-select" required>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" @selected(old('company_id', $trip->company_id) == $company->id)>{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label">Otobüs</label>
                    <select name="bus_id" class="field-select" required>
                        @foreach ($buses as $bus)
                            <option value="{{ $bus->id }}" @selected(old('bus_id', $trip->bus_id) == $bus->id)>{{ $bus->name }} ({{ $bus->company->name }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="field-label">Nereden</label>
                    <select name="origin_city_id" class="field-select" required>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(old('origin_city_id', $trip->origin_city_id) == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label">Nereye</label>
                    <select name="destination_city_id" class="field-select" required>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(old('destination_city_id', $trip->destination_city_id) == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="field-label">Kalkış Tarihi</label>
                    <input type="datetime-local" name="departure_at" class="field-input" value="{{ old('departure_at', optional($trip->departure_at)->format('Y-m-d\TH:i')) }}" required>
                </div>
                <div>
                    <label class="field-label">Varış Tarihi</label>
                    <input type="datetime-local" name="arrival_at" class="field-input" value="{{ old('arrival_at', optional($trip->arrival_at)->format('Y-m-d\TH:i')) }}" required>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="field-label">Süre (Dakika)</label>
                    <input type="number" name="duration_minutes" class="field-input" value="{{ old('duration_minutes', $trip->duration_minutes) }}" required>
                </div>
                <div>
                    <label class="field-label">Fiyat</label>
                    <input type="number" step="0.01" name="price" class="field-input" value="{{ old('price', $trip->price) }}" required>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <div class="md:col-span-1">
                    <label class="field-label">Durum</label>
                    <select name="status" class="field-select" required>
                        @foreach (['active' => 'Aktif', 'draft' => 'Taslak', 'cancelled' => 'İptal'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $trip->status ?: 'active') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label">Kalkış Noktası</label>
                    <input type="text" name="boarding_point" class="field-input" value="{{ old('boarding_point', $trip->boarding_point) }}">
                </div>
                <div>
                    <label class="field-label">Varış Noktası</label>
                    <input type="text" name="dropping_point" class="field-input" value="{{ old('dropping_point', $trip->dropping_point) }}">
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Kaydet</button>
                <a href="{{ route('admin.trips.index') }}" class="btn-secondary">Geri Dön</a>
            </div>
        </form>
    </div>
@endsection
