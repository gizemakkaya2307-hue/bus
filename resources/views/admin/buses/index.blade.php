@extends('layouts.admin')

@section('title', 'Otobüsler')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Otobüs Yönetimi</h1>
                <p class="mt-2 text-sm text-slate-500">Filo yapısını, koltuk tiplerini ve otobüs kodlarını yönetin.</p>
            </div>
            <a href="{{ route('admin.buses.create') }}" class="btn-primary">Yeni Otobüs</a>
        </div>

        <div class="surface-card p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-3 font-medium">Kod</th>
                            <th class="pb-3 font-medium">Firma</th>
                            <th class="pb-3 font-medium">Düzen</th>
                            <th class="pb-3 font-medium">Kapasite</th>
                            <th class="pb-3 font-medium text-right">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($buses as $bus)
                            <tr class="border-b border-slate-100">
                                <td class="py-4 font-semibold text-slate-900">{{ $bus->code }}</td>
                                <td class="py-4">{{ $bus->company->name }}</td>
                                <td class="py-4">{{ $bus->layout_type->value }}</td>
                                <td class="py-4">{{ $bus->seat_capacity }}</td>
                                <td class="py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.buses.edit', $bus) }}" class="btn-secondary">Düzenle</a>
                                        <form method="POST" action="{{ route('admin.buses.destroy', $bus) }}">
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

            <div class="mt-6">{{ $buses->links() }}</div>
        </div>
    </div>
@endsection
