@extends('layouts.dashboard')

@section('title', __('Hotel product availability'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Hotel product availability') }}</h1>
            <p class="text-muted mb-0">{{ __('Choose a hotel, then select products available there and set estimated price.') }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.hotel-products.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="hotel_id" class="form-label">{{ __('Hotel') }}</label>
                    <select id="hotel_id" name="hotel_id" class="form-select" required>
                        <option value="">{{ __('Select hotel') }}</option>
                        @foreach ($hotels as $hotel)
                            <option value="{{ $hotel->id }}" @selected((string) request('hotel_id') === (string) $hotel->id)>
                                {{ $hotel->getTranslation('name', app()->getLocale()) ?: $hotel->getTranslation('name', config('app.fallback_locale', 'en')) ?: ('#'.$hotel->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="category_id" class="form-label">{{ __('Category') }}</label>
                    <select id="category_id" name="category_id" class="form-select">
                        <option value="">{{ __('All categories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                                {{ $category->getTranslation('name', app()->getLocale()) ?: $category->getTranslation('name', config('app.fallback_locale', 'en')) ?: ('#'.$category->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-8 col-lg-4">
                    <label for="search" class="form-label">{{ __('Search') }}</label>
                    <input
                        id="search"
                        name="search"
                        type="text"
                        class="form-control"
                        value="{{ $search }}"
                        placeholder="{{ __('Search by product name or description') }}"
                    >
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-funnel me-1"></i> {{ __('Load products') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($selectedHotel)
        <form method="POST" action="{{ route('dashboard.hotel-products.update', $selectedHotel) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="category_id" value="{{ $categoryId }}">
            <input type="hidden" name="search" value="{{ $search }}">
            <input type="hidden" name="products_page" value="{{ request('products_page', 1) }}">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">
                        {{ __('Products for') }}:
                        {{ $selectedHotel->getTranslation('name', app()->getLocale()) ?: $selectedHotel->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">{{ __('Use') }}</th>
                                    <th>{{ __('Product') }}</th>
                                    <th class="d-none d-md-table-cell">{{ __('Category') }}</th>
                                    <th class="text-end" style="width: 220px;">{{ __('Estimated price') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    @php
                                        $row = $assigned[$product->id] ?? ['enabled' => false, 'price' => null];
                                    @endphp
                                    <tr>
                                        <td>
                                            <input type="hidden" name="products[{{ $product->id }}][enabled]" value="0">
                                            <div class="form-check form-switch m-0 d-flex align-items-center gap-2">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    role="switch"
                                                    id="product-enabled-{{ $product->id }}"
                                                    name="products[{{ $product->id }}][enabled]"
                                                    value="1"
                                                    @checked((bool) $row['enabled'])
                                                >
                                                <label class="form-check-label small text-muted mb-0" for="product-enabled-{{ $product->id }}">
                                                    {{ (bool) $row['enabled'] ? __('Available') : __('Not available') }}
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <label for="product-enabled-{{ $product->id }}" class="mb-0 fw-semibold">
                                                {{ $product->getTranslation('name', app()->getLocale()) ?: $product->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                                            </label>
                                        </td>
                                        <td class="d-none d-md-table-cell text-muted">
                                            {{ $product->category?->getTranslation('name', app()->getLocale()) ?: $product->category?->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                                        </td>
                                        <td>
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                class="form-control text-end @error('products.'.$product->id.'.price') is-invalid @enderror"
                                                name="products[{{ $product->id }}][price]"
                                                value="{{ old('products.'.$product->id.'.price', $row['price']) }}"
                                                placeholder="0.00"
                                            >
                                            @error('products.'.$product->id.'.price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            {{ __('No active products found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> {{ __('Save availability') }}
                    </button>
                </div>
            </div>
        </form>
        <div class="mt-3">
            {{ $products->links() }}
        </div>
    @endif
@endsection
