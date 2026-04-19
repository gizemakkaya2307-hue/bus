@extends('layouts.admin')

@section('title', 'Ödemeler')

@section('content')
<div class="space-y-6">
    <div class="surface-card p-6 sm:p-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Ödeme Kayıtları</h1>
                <p class="mt-2 text-sm text-slate-500">Tüm ödeme işlemleri ve durumları.</p>
            </div>
        </div>

        <form method="GET" class="mt-8 flex flex-wrap gap-4">
            <div class="field-group">
                <label class="field-label">Arama</label>
                <input type="text" name="search" value="{{ request('search') }}" class="field-input" placeholder="PNR, referans, kullanıcı...">
            </div>
            <div class="field-group">
                <label class="field-label">Durum</label>
                <select name="status" class="field-select">
                    <option value="">Tümü</option>
                    @foreach (['paid', 'failed', 'refunded', 'pending'] as $status)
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
                        <th class="pb-3 font-medium text-left">Rezervasyon</th>
                        <th class="pb-3 font-medium text-left">Durum</th>
                        <th class="pb-3 font-medium text-left">Tutar</th>
                        <th class="pb-3 font-medium text-left">Kart</th>
                        <th class="pb-3 font-medium text-left">Tarih</th>
                        <th class="pb-3 font-medium text-right">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr class="border-b border-slate-100 hover:bg-slate-50">
                            <td class="py-4">
                                <div class="font-semibold text-slate-900">{{ $payment->booking->pnr }}</div>
                                <div class="text-sm text-slate-500">{{ $payment->booking->user?->name }}</div>
                            </td>
                            <td class="py-4">
                                <span class="badge-chip">{{ $payment->status->label() }}</span>
                            </td>
                            <td class="py-4 font-semibold text-slate-900">{{ number_format($payment->amount, 0, ',', '.') }} TL</td>
                            <td class="py-4">
                                <div class="font-mono text-sm text-slate-600">{{ $payment->masked_card_number }}</div>
                                <div class="text-xs text-slate-500">{{ $payment->transaction_reference }}</div>
                            </td>
                            <td class="py-4 text-sm text-slate-600">{{ $payment->paid_at?->format('d.m.Y H:i') }}</td>
                            <td class="py-4 text-right">
                                <a href="{{ route('admin.payments.show', $payment) }}" class="btn-secondary text-xs px-3 py-1.5">Detay</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">
                                Filtreye uyan ödeme kaydı bulunamadı.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $payments->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection

