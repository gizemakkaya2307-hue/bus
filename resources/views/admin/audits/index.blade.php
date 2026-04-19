@extends('layouts.admin')

@section('title', 'Audit Logları')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Audit Logları</h1>
            <p class="mt-2 text-sm text-slate-500">Kritik kullanıcı ve sistem aksiyonlarını zaman damgası ile görüntüleyin.</p>
        </div>

        <div class="surface-card p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-3 font-medium">Aksiyon</th>
                            <th class="pb-3 font-medium">Aktör</th>
                            <th class="pb-3 font-medium">Konu</th>
                            <th class="pb-3 font-medium">IP</th>
                            <th class="pb-3 font-medium">Zaman</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($audits as $audit)
                            <tr class="border-b border-slate-100 align-top">
                                <td class="py-4 font-semibold text-slate-900">
                                    {{ $audit->action }}
                                    @if (!empty($audit->metadata))
                                        <p class="mt-2 max-w-md text-xs text-slate-500">{{ json_encode($audit->metadata, JSON_UNESCAPED_UNICODE) }}</p>
                                    @endif
                                </td>
                                <td class="py-4">{{ $audit->actorUser?->name ?? 'Sistem' }}</td>
                                <td class="py-4">{{ $audit->subject_type }} #{{ $audit->subject_id }}</td>
                                <td class="py-4">{{ $audit->ip_address ?: '-' }}</td>
                                <td class="py-4">{{ $audit->created_at?->format('d.m.Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $audits->links() }}</div>
        </div>
    </div>
@endsection
