@extends('layouts.dashboard')

@section('title', __('Export stock details'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Export stock details') }}</h1>
            <p class="text-muted mb-0">{{ __('Filter by category and hotel, then export CSV using stock overview aggregation.') }}</p>
        </div>
        <a href="{{ route('dashboard.stocks.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back to stock overview') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.stocks.export') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="category_id" class="form-label">{{ __('Category') }}</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">{{ __('All categories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                                {{ $category->getTranslation('name', app()->getLocale()) ?: $category->getTranslation('name', config('app.fallback_locale', 'en')) ?: ('#'.$category->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="hotel_id" class="form-label">{{ __('Hotel') }}</label>
                    <select name="hotel_id" id="hotel_id" class="form-select">
                        <option value="">{{ __('All hotels') }}</option>
                        @foreach ($hotels as $hotel)
                            <option value="{{ $hotel->id }}" @selected((string) $hotelId === (string) $hotel->id)>
                                {{ $hotel->getTranslation('name', app()->getLocale()) ?: $hotel->getTranslation('name', config('app.fallback_locale', 'en')) ?: ('#'.$hotel->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> {{ __('Apply filters') }}
                    </button>
                    <a href="{{ route('dashboard.stocks.export.download', ['category_id' => $categoryId, 'hotel_id' => $hotelId]) }}"
                        class="btn btn-primary flex-grow-1">
                        <i class="bi bi-download me-1"></i> {{ __('Export CSV') }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('Product') }}</th>
                            <th>{{ __('Category') }}</th>
                            <th>{{ __('Hotel scope') }}</th>
                            <th class="text-end" style="width: 140px;">{{ __('Total quantity') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockRows as $row)
                            @php
                                $product = $row;
                                $category = $product->category;
                                $locale = app()->getLocale();
                                $fallback = config('app.fallback_locale', 'en');
                            @endphp
                            <tr>
                                <td>{{ $product->getTranslation('name', $locale) ?: $product->getTranslation('name', $fallback) ?: '—' }}</td>
                                <td>{{ $category?->getTranslation('name', $locale) ?: $category?->getTranslation('name', $fallback) ?: '—' }}</td>
                                <td>
                                    @if ($selectedHotel)
                                        {{ $selectedHotel->getTranslation('name', $locale) ?: $selectedHotel->getTranslation('name', $fallback) ?: '—' }}
                                    @else
                                        {{ __('All hotels') }}
                                    @endif
                                </td>
                                <td class="text-end font-monospace">{{ (int) ($product->total_quantity ?? 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">{{ __('No stock details found for current filters.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent border-0">
            {{ $stockRows->links() }}
        </div>
    </div>
@endsection
