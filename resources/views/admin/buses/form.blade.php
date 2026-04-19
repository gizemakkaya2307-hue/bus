@extends('layouts.admin')

@section('title', $bus->exists ? 'Otobüs Düzenle' : 'Yeni Otobüs')

@section('content')
    <div class="surface-card p-6 sm:p-8">
        <form method="POST" action="{{ $bus->exists ? route('admin.buses.update', $bus) : route('admin.buses.store') }}" class="space-y-5">
            @csrf
            @if ($bus->exists)
                @method('PUT')
            @endif

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="field-label">Firma</label>
                    <select name="company_id" class="field-select" required>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" @selected(old('company_id', $bus->company_id) == $company->id)>{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label">Otobüs Adı</label>
                    <input type="text" name="name" class="field-input" value="{{ old('name', $bus->name) }}" required>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="field-label">Kod</label>
                    <input type="text" name="code" class="field-input" value="{{ old('code', $bus->code) }}" required>
                </div>
                <div>
                    <label class="field-label">Koltuk Düzeni</label>
                    <select name="layout_type" class="field-select" required>
                        @foreach ($layoutOptions as $option)
                            <option value="{{ $option->value }}" @selected(old('layout_type', $bus->layout_type?->value) === $option->value)>{{ $option->value }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <div>
                    <label class="field-label">Kapasite</label>
                    <input type="number" name="seat_capacity" class="field-input" value="{{ old('seat_capacity', $bus->seat_capacity) }}" required>
                </div>
                <div>
                    <label class="field-label">Sıra Sayısı</label>
                    <input type="number" name="row_count" class="field-input" value="{{ old('row_count', $bus->row_count) }}" required>
                </div>
                <div>
                    <label class="field-label">Özellikler</label>
                    <input type="text" name="features" class="field-input" value="{{ old('features', collect($bus->features)->implode(', ')) }}" placeholder="Wi-Fi, USB">
                </div>
            </div>

            <label class="flex items-center gap-3 text-sm text-slate-600">
                <input type="checkbox" name="is_active" value="1" class="field-checkbox" @checked(old('is_active', $bus->is_active ?? true))>
                Aktif otobüs
            </label>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Kaydet</button>
                <a href="{{ route('admin.buses.index') }}" class="btn-secondary">Geri Dön</a>
            </div>
        </form>
    </div>
@endsection
