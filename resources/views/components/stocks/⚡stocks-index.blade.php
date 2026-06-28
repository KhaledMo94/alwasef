<?php

use App\Models\Hotel;
use App\Models\Product;
use App\Services\StockService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public string $search = '';

    /** @var string '' = all hotels */
    public string $hotelId = '';

    /** @var string '' = all products */
    public string $productId = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingHotelId(): void
    {
        $this->resetPage();
    }

    public function updatingProductId(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $stockService = app(StockService::class);

        $hotelFilter = $this->hotelId !== '' ? (int) $this->hotelId : null;
        $productFilter = $this->productId !== '' ? (int) $this->productId : null;

        $grandTotalQuantity = $stockService->sumStockOverviewQuantity(
            $this->search,
            $productFilter,
            $hotelFilter
        );

        $rows = $stockService->stockOverview(
            10,
            [],
            [],
            $this->search,
            $productFilter,
            $hotelFilter
        );

        $hotels = Hotel::query()->active()->orderBy('id')->get();
        $products = Product::query()->active()->orderBy('id')->get();

        return view('components.stocks.⚡stocks-index', compact(
            'rows',
            'grandTotalQuantity',
            'hotels',
            'products'
        ));
    }
};
?>

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Stock overview') }}</h1>
            <p class="text-muted mb-0">{{ __('Total quantity per product across hotels. Use filters to narrow by hotel or product.') }}</p>
        </div>
        <a href="{{ route('dashboard.stocks.export') }}" class="btn btn-outline-primary">
            <i class="bi bi-download me-1"></i> {{ __('Export details') }}
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold mb-1">{{ __('Total quantity (filtered)') }}</div>
                    <div class="h4 mb-0 font-monospace">{{ number_format($grandTotalQuantity) }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold mb-1">{{ __('Products in view') }}</div>
                    <div class="h4 mb-0">{{ $rows->total() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0"
                            placeholder="{{ __('Search by product name') }}"
                            aria-label="{{ __('Search') }}"
                            wire:key="stocks-search-input"
                            wire:model.live.debounce.500ms="search"
                            autocomplete="off">
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <select class="form-select" wire:model.live="hotelId" aria-label="{{ __('Hotel') }}">
                        <option value="">{{ __('All hotels') }}</option>
                        @foreach ($hotels as $hotel)
                            <option value="{{ $hotel->id }}">
                                {{ $hotel->getTranslation('name', app()->getLocale()) ?: $hotel->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <select class="form-select" wire:model.live="productId" aria-label="{{ __('Product') }}">
                        <option value="">{{ __('All products') }}</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->getTranslation('name', app()->getLocale()) ?: $product->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                                (#{{ $product->id }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    @if ($rows->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 72px;">{{ __('Image') }}</th>
                                <th>{{ __('Product') }}</th>
                                <th class="text-end" style="width: 140px;">{{ __('Total quantity') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $product)
                                @php
                                    $locale = app()->getLocale();
                                    $fallback = config('app.fallback_locale', 'en');
                                    $qty = (int) ($product->total_quantity ?? 0);
                                @endphp
                                <tr>
                                    <td>
                                        @if ($product->image)
                                            <img src="{{ $product->image }}" alt="" class="rounded"
                                                style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted"
                                                style="width: 50px; height: 50px;">
                                                <i class="bi bi-box-seam"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-semibold">
                                            {{ $product->getTranslation('name', $locale) ?: $product->getTranslation('name', $fallback) ?: '—' }}
                                        </span>
                                        <span class="text-muted small">#{{ $product->id }}</span>
                                    </td>
                                    <td class="text-end font-monospace fw-semibold">
                                        {{ number_format($qty) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-3">
                <div class="d-flex justify-content-between align-items-center flex-column flex-md-row gap-2">
                    <div class="text-muted extra-small">
                        {{ __('Showing :from-:to of :total', ['from' => $rows->firstItem() ?? 0, 'to' => $rows->lastItem() ?? 0, 'total' => $rows->total()]) }}
                    </div>
                    <div>
                        {{ $rows->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-boxes fs-1 text-muted"></i>
                </div>
                <h5 class="mb-2">{{ __('No products match') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('Try changing filters or add products and stock at hotels.') }}
                </p>
            </div>
        </div>
    @endif
</div>
