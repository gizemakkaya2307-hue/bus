@extends('layouts.admin')

@section('title', 'Kullanıcılar')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Kullanıcılar</h1>
            <p class="mt-2 text-sm text-slate-500">Normal kullanıcı, admin ve doğrulama bekleyen hesapları görüntüleyin.</p>
        </div>

        <div class="surface-card p-6">
            <form method="GET" class="mb-6 flex flex-wrap gap-4">
                <div class="field-group">
                    <label class="field-label">Arama</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="field-input" placeholder="Ad, e-posta, telefon">
                </div>
                <div class="field-group">
                    <label class="field-label">Durum</label>
                    <select name="status" class="field-select">
                        <option value="">Tümü</option>
                        @foreach (['pending_verification', 'active', 'suspended'] as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="self-end">
                    <button type="submit" class="btn-primary">Filtrele</button>
                </div>
            </form>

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
                        @forelse ($users as $user)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <td class="py-4 font-semibold text-slate-900">{{ $user->name }}</td>
                                <td class="py-4">{{ $user->email }}</td>
                                <td class="py-4">{{ $user->role?->name ?? 'N/A' }}</td>
                                <td class="py-4">
                                    <span class="badge-chip {{ $user->status == 'pending_verification' ? 'bg-amber-100 text-amber-800' : ($user->status == 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800') }}">
                                        {{ $user->status->label() }}
                                    </span>
                                </td>
                                <td class="py-4">{{ $user->phone }}</td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn-secondary text-xs px-3">İncele</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-500">Kullanıcı bulunamadı.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $users->appends(request()->query())->links() }}</div>
        </div>
    </div>
@endsection

    </div>
@endsection
