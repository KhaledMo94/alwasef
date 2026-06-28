<?php

use App\Models\Hotel;
use App\Services\OpenStockService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    /** @var string '' = all hotels */
    public string $hotelId = '';

    public function updatingHotelId(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $openStockService = app(OpenStockService::class);
        $hotelFilter = $this->hotelId !== '' ? (int) $this->hotelId : null;

        $rows = $openStockService->paginateOpenStocks(
            10,
            ['hotel', 'user'],
            ['items'],
            $hotelFilter,
            null,
        );

        $hotels = Hotel::query()->active()->orderBy('id')->get();

        return view('components.open-stocks.⚡open-stocks-index', compact('rows', 'hotels'));
    }
};
?>

@php
    $locale = app()->getLocale();
    $fallback = config('app.fallback_locale', 'en');
@endphp

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Opening stocks') }}</h1>
            <p class="text-muted mb-0">{{ __('Opening stock sessions per hotel and line item counts.') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard.open-stocks.import') }}" class="btn btn-primary">
                <i class="bi bi-upload me-1"></i> {{ __('Import opening stock') }}
            </a>
            <a href="{{ route('dashboard.open-stocks.import-template') }}" class="btn btn-outline-primary">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> {{ __('Excel template') }}
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <label class="form-label small text-muted text-uppercase fw-semibold mb-1">{{ __('Hotel') }}</label>
            <select class="form-select" wire:model.live="hotelId" aria-label="{{ __('Hotel') }}">
                <option value="">{{ __('All hotels') }}</option>
                @foreach ($hotels as $hotel)
                    <option value="{{ $hotel->id }}">
                        {{ $hotel->getTranslation('name', $locale) ?: $hotel->getTranslation('name', $fallback) ?: ('#'.$hotel->id) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    @if ($rows->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>{{ __('Hotel') }}</th>
                                <th>{{ __('User') }}</th>
                                <th>{{ __('By purchase price') }}</th>
                                <th>{{ __('By sale price') }}</th>
                                <th>{{ __('Line items') }}</th>
                                <th>{{ __('Created') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr class="cursor-pointer" onclick="window.location='{{ route('dashboard.open-stocks.show', $row) }}'">
                                    <td class="ps-3 text-muted">{{ $row->id }}</td>
                                    <td>
                                        <a href="{{ route('dashboard.open-stocks.show', $row) }}" class="text-decoration-none">
                                            @if ($row->hotel)
                                                {{ $row->hotel->getTranslation('name', $locale) ?: $row->hotel->getTranslation('name', $fallback) ?: ('#'.$row->hotel_id) }}
                                            @else
                                                —
                                            @endif
                                        </a>
                                    </td>
                                    <td>{{ $row->user?->name ?? '—' }}</td>
                                    <td>{{ number_format((float) $row->by_purchase_price, 2) }}</td>
                                    <td>{{ number_format((float) $row->by_sale_price, 2) }}</td>
                                    <td>{{ $row->items_count }}</td>
                                    <td class="text-muted small">{{ $row->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-top-0 py-3">
                {{ $rows->links() }}
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-clipboard-data fs-1 d-block mb-3 opacity-50"></i>
                <p class="mb-0">{{ __('No opening stock records match the selected filters.') }}</p>
            </div>
        </div>
    @endif
</div>
