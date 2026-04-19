@extends('layouts.admin')

@section('title', 'Biletler')

@section('content')
<div class="space-y-6">
    <div class="surface-card p-6 sm:p-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Bilet Kayıtları</h1>
                <p class="mt-2 text-sm text-slate-500">Tüm biletler ve yolcu bilgileri.</p>
            </div>
        </div>

        <form method="GET" class="mt-8 flex flex-wrap gap-4">
            <div class="field-group">
                <label class="field-label">Arama</label>
                <input type="text" name="search" value="{{ request('search') }}" class="field-input" placeholder="Bilet no, PNR, yolcu...">
            </div>
            <div class="field-group">
                <label class="field-label">Durum</label>
                <select name="status" class="field-select">
                    <option value="">Tümü</option>
                    @foreach (['active', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field-group">
                <label class="field-label">Tarih Aralığı</label>
                <div class="flex gap-2">
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="field-input flex-1">
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="field-input flex-1">
                </div>
            </div>
            <div class="self-end">
                <button type="submit" class="btn-primary">Filtrele</button>
            </div>
        </form>

        <div class="mt-8 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="pb-3 font-medium text-left">Bilet No</th>
                        <th class="pb-3 font-medium text-left">PNR</th>
                        <th class="pb-3 font-medium text-left">Yolcu</th>
                        <th class="pb-3 font-medium text-left">Sefer</th>
                        <th class="pb-3 font-medium text-left">Durum</th>
                        <th class="pb-3 font-medium text-right">Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $ticket)
                        <tr class="border-b border-slate-100 hover:bg-slate-50">
                            <td class="py-4 font-mono text-sm font-semibold">{{ $ticket->ticket_number }}</td>
                            <td class="py-4 font-semibold text-slate-900">{{ $ticket->pnr }}</td>
                            <td class="py-4">
                                <div class="text-sm font-semibold">{{ $ticket->bookingPassenger->full_name }}</div>
                                <div class="text-xs text-slate-500">{{ $ticket->bookingPassenger->phone }}</div>
                            </td>
                            <td class="py-4">
                                <div class="font-semibold">{{ $ticket->booking->trip->departure_city }} → {{ $ticket->booking->trip->arrival_city }}</div>
                                <div class="text-xs text-slate-500">{{ $ticket->booking->trip->departure_at?->format('d.m.Y H:i') }}</div>
                            </td>
                            <td class="py-4">
                                <span class="badge-chip">{{ $ticket->status->label() }}</span>
                            </td>
                            <td class="py-4 text-right text-sm text-slate-600">{{ $ticket->created_at?->format('d.m.Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">
                                Filtreye uyan bilet bulunamadı.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $tickets->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection

