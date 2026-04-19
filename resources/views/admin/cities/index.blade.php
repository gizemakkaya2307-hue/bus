@extends('layouts.admin')

@section('title', 'Şehirler')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Şehir Yönetimi</h1>
                <p class="mt-2 text-sm text-slate-500">Sistemde arama ve sefer oluşturma için kullanılan şehirleri yönetin.</p>
            </div>
            <a href="{{ route('admin.cities.create') }}" class="btn-primary">Yeni Şehir</a>
        </div>

        <div class="surface-card p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-3 font-medium">Şehir</th>
                            <th class="pb-3 font-medium">Plaka</th>
                            <th class="pb-3 font-medium">Popüler</th>
                            <th class="pb-3 font-medium text-right">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cities as $city)
                            <tr class="border-b border-slate-100">
                                <td class="py-4 font-semibold text-slate-900">{{ $city->name }}</td>
                                <td class="py-4">{{ $city->plate_code }}</td>
                                <td class="py-4">{{ $city->is_popular ? 'Evet' : 'Hayır' }}</td>
                                <td class="py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.cities.edit', $city) }}" class="btn-secondary">Düzenle</a>
                                        <form method="POST" action="{{ route('admin.cities.destroy', $city) }}">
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
                {{ $cities->links() }}
            </div>
        </div>
    </div>
@endsection
