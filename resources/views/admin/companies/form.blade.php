@extends('layouts.admin')

@section('title', $company->exists ? 'Firma Düzenle' : 'Yeni Firma')

@section('content')
    <div class="surface-card p-6 sm:p-8">
        <form method="POST" action="{{ $company->exists ? route('admin.companies.update', $company) : route('admin.companies.store') }}" class="space-y-5">
            @csrf
            @if ($company->exists)
                @method('PUT')
            @endif

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="field-label">Firma Adı</label>
                    <input type="text" name="name" class="field-input" value="{{ old('name', $company->name) }}" required>
                </div>
                <div>
                    <label class="field-label">Puan</label>
                    <input type="number" name="rating" step="0.1" min="1" max="5" class="field-input" value="{{ old('rating', $company->rating ?: 4.5) }}" required>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="field-label">Tema Rengi</label>
                    <input type="text" name="theme_color" class="field-input" value="{{ old('theme_color', $company->theme_color ?: '#0f4c81') }}" required>
                </div>
                <div>
                    <label class="field-label">Servis Rozetleri</label>
                    <input type="text" name="service_badges" class="field-input" value="{{ old('service_badges', collect($company->service_badges)->implode(', ')) }}" placeholder="Wi-Fi, USB, İkram">
                </div>
            </div>

            <div>
                <label class="field-label">Açıklama</label>
                <textarea name="description" rows="4" class="field-input">{{ old('description', $company->description) }}</textarea>
            </div>

            <label class="flex items-center gap-3 text-sm text-slate-600">
                <input type="checkbox" name="is_active" value="1" class="field-checkbox" @checked(old('is_active', $company->is_active ?? true))>
                Aktif firma
            </label>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Kaydet</button>
                <a href="{{ route('admin.companies.index') }}" class="btn-secondary">Geri Dön</a>
            </div>
        </form>
    </div>
@endsection
