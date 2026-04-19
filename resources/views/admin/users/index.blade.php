@extends('layouts.admin')

@section('title', 'Kullanıcılar')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Kullanıcılar</h1>
            <p class="mt-2 text-sm text-slate-500">Normal kullanıcı, admin ve doğrulama bekleyen hesapları görüntüleyin.</p>
        </div>

        <div class="surface-card p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-3 font-medium">Ad Soyad</th>
                            <th class="pb-3 font-medium">E-posta</th>
                            <th class="pb-3 font-medium">Rol</th>
                            <th class="pb-3 font-medium">Durum</th>
                            <th class="pb-3 font-medium">Telefon</th>
                            <th class="pb-3 font-medium text-right">Detay</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr class="border-b border-slate-100">
                                <td class="py-4 font-semibold text-slate-900">{{ $user->name }}</td>
                                <td class="py-4">{{ $user->email }}</td>
                                <td class="py-4">{{ $user->role_name }}</td>
                                <td class="py-4">{{ $user->status->label() }}</td>
                                <td class="py-4">{{ $user->phone }}</td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn-secondary">İncele</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $users->links() }}</div>
        </div>
    </div>
@endsection
