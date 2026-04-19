@extends('layouts.admin')

@section('title', $city->exists ? 'Şehir Düzenle' : 'Yeni Şehir')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">{{ $city->exists ? 'Şehir Düzenle' : 'Yeni Şehir Ekle' }}</h1>
        </div>

        <div class="surface-card p-6 sm:p-8">
            <form method="POST" action="{{ $city->exists ? route('admin.cities.update', $city) : route('admin.cities.store') }}" class="space-y-5">
                @csrf
                @if ($city->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="field-label">Şehir Adı</label>
                        <input type="text" name="name" class="field-input" value="{{ old('name', $city->name) }}" required>
                    </div>
                    <div>
                        <label class="field-label">Plaka Kodu</label>
                        <input type="number" name="plate_code" class="field-input" value="{{ old('plate_code', $city->plate_code) }}">
                    </div>
                </div>

                <label class="flex items-center gap-3 text-sm text-slate-600">
                    <input type="checkbox" name="is_popular" value="1" class="field-checkbox" @checked(old('is_popular', $city->is_popular))>
                    Popüler şehir olarak işaretle
                </label>

                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">Kaydet</button>
                    <a href="{{ route('admin.cities.index') }}" class="btn-secondary">Geri Dön</a>
                </div>
            </form>
        </div>
    </div>
@endsection
