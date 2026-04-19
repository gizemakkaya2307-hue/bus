@extends('layouts.admin')

@section('title', 'İptal Talepleri')

@section('content')
<div class="space-y-6">
    <div class="surface-card p-6 sm:p-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">İptal Talepleri</h1>
                <p class="mt-2 text-sm text-slate-500">Kullanıcı iptal talepleri ve işlem durumu.</p>
            </div>
        </div>

        <form method="GET" class="mt-8 flex flex-wrap gap-4">
            <div class="field-group">
                <label class="field-label">Arama</label>
                <input type="text" name="search" value="{{ request('search') }}" class="field-input" placeholder="PNR, kullanıcı...">
            </div>
            <div class="field-group">
                <label class="field-label">Durum</label>
                <select name="status" class="field-select">
                    <option value="">Tümü</option>
                    @foreach (['pending', 'approved', 'rejected'] as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="self-end">
                <button type="submit" class="btn-primary">Filtrele</button>
            </div>
        </form>

        <div class="mt-8 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="pb-3 font-medium text-left">PNR</th>
                        <th class="pb-3 font-medium text-left">Kullanıcı</th>
                        <th class="pb-3 font-medium text-left">Sefer</th>
                        <th class="pb-3 font-medium text-left">Durum</th>
                        <th class="pb-3 font-medium text-left">Talep Tarihi</th>
                        <th class="pb-3 font-medium text-right">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $request)
                        <tr class="border-b border-slate-100 hover:bg-slate-50">
                            <td class="py-4 font-semibold text-slate-900">{{ $request->booking->pnr }}</td>
                            <td class="py-4">{{ $request->booking->user?->name }} ({{ $request->booking->user?->phone }})</td>
                            <td class="py-4">
                                {{ $request->booking->trip->departure_city }} → {{ $request->booking->trip->arrival_city }}
                                <div class="text-xs text-slate-500">{{ $request->booking->trip->departure_at?->format('d.m.Y') }}</div>
                            </td>
                            <td class="py-4">
                                <span class="badge-chip {{ $request->status == 'pending' ? 'bg-amber-100 text-amber-800' : ($request->status == 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </td>
                            <td class="py-4 text-sm text-slate-600">{{ $request->created_at?->format('d.m.Y H:i') }}</td>
                            <td class="py-4 text-right space-x-2">
                                @if($request->status == 'pending')
                                    <form method="POST" action="{{ route('admin.cancellations.approve', $request) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="btn-emerald text-xs px-3 py-1.5" onclick="return confirm('Onaylayın mı?')">Onayla</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.cancellations.reject', $request) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="btn-rose text-xs px-3 py-1.5" onclick="return confirm('Reddet?')">Reddet</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">
                                İptal talebi bulunamadı.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $requests->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection

