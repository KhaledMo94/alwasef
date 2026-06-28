@extends('layouts.dashboard')

@section('title', __('Opening stock'))

@section('content')
    @php
        $locale = app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');
        $hotelName = $openStock->hotel
            ? ($openStock->hotel->getTranslation('name', $locale) ?: $openStock->hotel->getTranslation('name', $fallback) ?: ('#'.$openStock->hotel_id))
            : ('#'.$openStock->hotel_id);
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Opening stock') }} <span class="text-muted">#{{ $openStock->id }}</span></h1>
            <p class="text-muted mb-0">
                {{ __('Hotel') }}: <span class="fw-semibold">{{ $hotelName }}</span>
                <span class="mx-2">•</span>
                {{ __('Created') }}: <span class="fw-semibold">{{ $openStock->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}</span>
            </p>
        </div>
        <a href="{{ route('dashboard.open-stocks.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Opening stocks') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>{{ __('Product') }}</th>
                            <th class="text-end pe-3">{{ __('Quantity') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($openStock->items as $item)
                            @php
                                $productName = $item->product
                                    ? ($item->product->getTranslation('name', $locale) ?: $item->product->getTranslation('name', $fallback) ?: ('#'.$item->product_id))
                                    : ('#'.$item->product_id);
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted">{{ $item->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $productName }}</div>
                                    <div class="text-muted small">#{{ $item->product_id }}</div>
                                </td>
                                <td class="text-end pe-3 fw-semibold">{{ (int) $item->quantity }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-5">
                                    <i class="bi bi-clipboard-data fs-1 d-block mb-3 opacity-50"></i>
                                    {{ __('No items found for this opening stock.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top-0 py-3 d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div class="text-muted small">
                {{ __('Line items') }}: <span class="fw-semibold text-dark">{{ $openStock->items->count() }}</span>
            </div>
            <div class="text-muted small">
                {{ __('By purchase price') }}: <span class="fw-semibold text-dark">{{ number_format((float) $openStock->by_purchase_price, 2) }}</span>
                <span class="mx-2">•</span>
                {{ __('By sale price') }}: <span class="fw-semibold text-dark">{{ number_format((float) $openStock->by_sale_price, 2) }}</span>
            </div>
        </div>
    </div>
@endsection

