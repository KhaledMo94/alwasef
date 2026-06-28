@extends('layouts.dashboard')

@section('title', __('Purchase').' #'.$purchase->id)

@section('content')
    @php
        $locale = app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');
        $hotelName = $purchase->hotel
            ? ($purchase->hotel->getTranslation('name', $locale) ?: $purchase->hotel->getTranslation('name', $fallback) ?: ('#'.$purchase->hotel_id))
            : ('#'.$purchase->hotel_id);
        $accountName = $purchase->paymentAccount
            ? ($purchase->paymentAccount->getTranslation('name', $locale) ?: $purchase->paymentAccount->getTranslation('name', $fallback) ?: ('#'.$purchase->payment_account_id))
            : '—';
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Purchase') }} <span class="text-muted">#{{ $purchase->id }}</span></h1>
            <p class="text-muted mb-0">
                {{ __('Hotel') }}: <span class="fw-semibold">{{ $hotelName }}</span>
                <span class="mx-2">•</span>
                {{ __('Created') }}: <span class="fw-semibold">{{ $purchase->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}</span>
            </p>
        </div>
        <a href="{{ route('dashboard.purchases.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Purchases') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Summary') }}</h2>
            <dl class="row mb-0 small">
                <dt class="col-sm-4 col-md-3 text-muted">{{ __('User') }}</dt>
                <dd class="col-sm-8 col-md-9">{{ $purchase->user?->name ?? '—' }}</dd>
                <dt class="col-sm-4 col-md-3 text-muted">{{ __('Payment account') }}</dt>
                <dd class="col-sm-8 col-md-9">{{ $accountName }}</dd>
                <dt class="col-sm-4 col-md-3 text-muted">{{ __('Amount (purchase cost)') }}</dt>
                <dd class="col-sm-8 col-md-9 fw-semibold">{{ number_format((float) $purchase->amount, 2) }}</dd>
                <dt class="col-sm-4 col-md-3 text-muted">{{ __('By default price') }}</dt>
                <dd class="col-sm-8 col-md-9">{{ number_format((float) $purchase->by_sale_price, 2) }}</dd>
            </dl>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0 pb-0">
            <h2 class="h6 text-uppercase text-muted mb-0">{{ __('Products') }}</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>{{ __('Product') }}</th>
                            <th class="text-end">{{ __('Quantity') }}</th>
                            <th class="text-end">{{ __('Purchase price') }}</th>
                            <th class="text-end">{{ __('Line (cost)') }}</th>
                            <th class="text-end">{{ __('Default price') }}</th>
                            <th class="text-end pe-3">{{ __('Line (default)') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($purchase->items as $item)
                            @php
                                $productName = $item->product
                                    ? ($item->product->getTranslation('name', $locale) ?: $item->product->getTranslation('name', $fallback) ?: ('#'.$item->product_id))
                                    : ('#'.$item->product_id);
                                $unitPurchase = $item->product ? (float) $item->product->purchase_price : null;
                                $unitDefault = $item->product ? (float) $item->product->default_price : null;
                                $qty = (int) $item->quantity;
                                $linePurchase = $unitPurchase !== null ? round($unitPurchase * $qty, 2) : null;
                                $lineDefault = $unitDefault !== null ? round($unitDefault * $qty, 2) : null;
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted">{{ $item->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $productName }}</div>
                                    <div class="text-muted small">#{{ $item->product_id }}</div>
                                </td>
                                <td class="text-end fw-semibold">{{ $qty }}</td>
                                <td class="text-end">{{ $unitPurchase !== null ? number_format($unitPurchase, 2) : '—' }}</td>
                                <td class="text-end">{{ $linePurchase !== null ? number_format($linePurchase, 2) : '—' }}</td>
                                <td class="text-end">{{ $unitDefault !== null ? number_format($unitDefault, 2) : '—' }}</td>
                                <td class="text-end pe-3">{{ $lineDefault !== null ? number_format($lineDefault, 2) : '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    {{ __('No line items for this purchase.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($purchase->items->isNotEmpty())
            <div class="card-footer bg-white border-top-0 py-3 text-muted small">
                {{ __('Line items') }}: <span class="fw-semibold text-dark">{{ $purchase->items->count() }}</span>
            </div>
        @endif
    </div>
@endsection
