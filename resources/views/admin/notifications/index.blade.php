@extends('layouts.admin')

@section('title', 'Bildirim Logları')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Bildirim Logları</h1>
            <p class="mt-2 text-sm text-slate-500">OTP ve işlem e-postalarının gönderim durumunu buradan izleyin.</p>
        </div>

        <div class="surface-card p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-3 font-medium">Kullanıcı</th>
                            <th class="pb-3 font-medium">Şablon</th>
                            <th class="pb-3 font-medium">Kanal</th>
                            <th class="pb-3 font-medium">Alıcı</th>
                            <th class="pb-3 font-medium">Durum</th>
                            <th class="pb-3 font-medium">Zaman</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($notifications as $notification)
                            <tr class="border-b border-slate-100 align-top">
                                <td class="py-4">{{ $notification->user?->name ?? 'Sistem' }}</td>
                                <td class="py-4 font-semibold text-slate-900">{{ $notification->template }}</td>
                                <td class="py-4">{{ $notification->channel }}</td>
                                <td class="py-4">{{ $notification->recipient }}</td>
                                <td class="py-4">{{ $notification->status->label() }}</td>
                                <td class="py-4">{{ $notification->created_at?->format('d.m.Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $notifications->links() }}</div>
        </div>
    </div>
@endsection
