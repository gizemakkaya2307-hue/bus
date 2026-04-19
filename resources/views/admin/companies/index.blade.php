@extends('layouts.admin')

@section('title', 'Firmalar')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Firma Yönetimi</h1>
                <p class="mt-2 text-sm text-slate-500">Kurumsal görünüm ve servis özellikleriyle firmaları yönetin.</p>
            </div>
            <a href="{{ route('admin.companies.create') }}" class="btn-primary">Yeni Firma</a>
        </div>

        <div class="surface-card p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-3 font-medium">Firma</th>
                            <th class="pb-3 font-medium">Puan</th>
                            <th class="pb-3 font-medium">Durum</th>
                            <th class="pb-3 font-medium text-right">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($companies as $company)
                            <tr class="border-b border-slate-100">
                                <td class="py-4">
                                    <p class="font-semibold text-slate-900">{{ $company->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($company->description, 60) }}</p>
                                </td>
                                <td class="py-4">{{ number_format($company->rating, 1, ',', '.') }}</td>
                                <td class="py-4">{{ $company->is_active ? 'Aktif' : 'Pasif' }}</td>
                                <td class="py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.companies.edit', $company) }}" class="btn-secondary">Düzenle</a>
                                        <form method="POST" action="{{ route('admin.companies.destroy', $company) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger">Sil</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $companies->links() }}
            </div>
        </div>
    </div>
@endsection
