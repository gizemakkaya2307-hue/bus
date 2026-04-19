@extends('layouts.admin')

@section('title', 'Seferler')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Sefer Yönetimi</h1>
                <p class="mt-2 text-sm text-slate-500">Şehirler arası seferleri fiyat, saat ve otobüs planıyla birlikte yönetin.</p>
            </div>
            <a href="{{ route('admin.trips.create') }}" class="btn-primary">Yeni Sefer</a>
        </div>

        <div class="surface-card p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-3 font-medium">Firma</th>
                            <th class="pb-3 font-medium">Rota</th>
                            <th class="pb-3 font-medium">Kalkış</th>
                            <th class="pb-3 font-medium">Fiyat</th>
                            <th class="pb-3 font-medium text-right">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($trips as $trip)
                            <tr class="border-b border-slate-100">
                                <td class="py-4 font-semibold text-slate-900">{{ $trip->company->name }}</td>
                                <td class="py-4">{{ $trip->originCity->name }} - {{ $trip->destinationCity->name }}</td>
                                <td class="py-4">{{ $trip->departure_at->format('d.m.Y H:i') }}</td>
                                <td class="py-4">{{ number_format($trip->price, 0, ',', '.') }} TL</td>
                                <td class="py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.trips.edit', $trip) }}" class="btn-secondary">Düzenle</a>
                                        <form method="POST" action="{{ route('admin.trips.destroy', $trip) }}">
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

            <div class="mt-6">{{ $trips->links() }}</div>
        </div>
    </div>
@endsection
