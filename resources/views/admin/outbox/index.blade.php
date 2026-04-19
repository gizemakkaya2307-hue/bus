@extends('layouts.admin')

@section('title', 'Outbox Mesajları')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Outbox Mesajları</h1>
            <p class="mt-2 text-sm text-slate-500">Kafka'ya gönderilecek ya da gönderilmiş domain event kayıtlarını izleyin.</p>
        </div>

        <div class="surface-card p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-3 font-medium">Event</th>
                            <th class="pb-3 font-medium">Topic</th>
                            <th class="pb-3 font-medium">Aggregate</th>
                            <th class="pb-3 font-medium">Durum</th>
                            <th class="pb-3 font-medium">Retry</th>
                            <th class="pb-3 font-medium">Oluşturulma</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $message)
                            <tr class="border-b border-slate-100 align-top">
                                <td class="py-4 font-semibold text-slate-900">
                                    {{ $message->event_name }}
                                    @if ($message->last_error)
                                        <p class="mt-2 max-w-md text-xs text-rose-600">{{ $message->last_error }}</p>
                                    @endif
                                </td>
                                <td class="py-4">{{ $message->topic }}</td>
                                <td class="py-4">{{ $message->aggregate_type }} #{{ $message->aggregate_id }}</td>
                                <td class="py-4">{{ $message->status->label() }}</td>
                                <td class="py-4">{{ $message->retry_count }}</td>
                                <td class="py-4">{{ $message->created_at?->format('d.m.Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $messages->links() }}</div>
        </div>
    </div>
@endsection
