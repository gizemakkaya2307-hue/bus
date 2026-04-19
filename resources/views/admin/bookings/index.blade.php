@extends('layouts.admin')

@section('title', 'Rezervasyonlar')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Rezervasyon Yönetimi</h1>
            <p class="mt-2 text-sm text-slate-500">Aktif, bekleyen ve iptal edilen rezervasyonları görüntüleyin.</p>
        </div>

        <div class="surface-card p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-3 font-medium">PNR</th>
                            <th class="pb-3 font-medium">Kullanıcı</th>
                            <th class="pb-3 font-medium">Rota</th>
                            <th class="pb-3 font-medium">Durum</th>
                            <th class="pb-3 font-medium">Toplam</th>
                            <th class="pb-3 font-medium text-right">Detay</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr class="border-b border-slate-100">
                                <td class="py-4 font-semibold text-slate-900">{{ $booking->pnr }}</td>
                                <td class="py-4">{{ $booking->user?->name ?? 'Misafir' }}</td>
                                <td class="py-4">{{ $booking->trip?->originCity?->name }} - {{ $booking->trip?->destinationCity?->name }}</td>
                                <td class="py-4">{{ $booking->status->label() }}</td>
                                <td class="py-4">{{ number_format($booking->total_amount, 0, ',', '.') }} TL</td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn-secondary">İncele</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $bookings->links() }}</div>
        </div>
    </div>
@endsection
