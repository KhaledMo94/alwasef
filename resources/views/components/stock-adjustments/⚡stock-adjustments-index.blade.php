<?php

use App\Models\Hotel;
use App\Models\StockAdjustment;
use App\Models\User;
use App\Services\StockAdjustmentService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component
{
    use WithPagination, WithoutUrlPagination;

    /** @var string '' = all */
    public string $userId = '';

    /** @var string '' = all */
    public string $hotelId = '';

    public ?string $statusMessage = null;

    public string $statusType = 'success';

    public function updatingUserId(): void
    {
        $this->resetPage();
    }

    public function updatingHotelId(): void
    {
        $this->resetPage();
    }

    public function deleteAdjustment(int $adjustmentId): void
    {
        $this->statusMessage = null;

        try {
            app(StockAdjustmentService::class)->deleteAdjustmentRestoreStock($adjustmentId);
            $this->statusMessage = __('Stock adjustment deleted and quantities restored to stock.');
            $this->statusType = 'success';
        } catch (\Throwable $e) {
            report($e);
            $this->statusMessage = __('Could not delete this stock adjustment. Please try again.');
            $this->statusType = 'danger';
        }
    }

    public function render()
    {
        $userFilter = $this->userId !== '' ? (int) $this->userId : null;
        $hotelFilter = $this->hotelId !== '' ? (int) $this->hotelId : null;

        $rows = app(StockAdjustmentService::class)->paginateAdjustments(
            10,
            ['user', 'hotel'],
            ['items'],
            $hotelFilter,
            $userFilter,
        );

        $adjustmentUserIds = StockAdjustment::query()
            ->whereNotNull('user_id')
            ->distinct()
            ->pluck('user_id');

        $filterUsers = $adjustmentUserIds->isEmpty()
            ? collect()
            : User::query()->whereIn('id', $adjustmentUserIds)->orderBy('name')->get();

        $adjustmentHotelIds = StockAdjustment::query()
            ->whereNotNull('hotel_id')
            ->distinct()
            ->pluck('hotel_id');

        $filterHotels = $adjustmentHotelIds->isEmpty()
            ? collect()
            : Hotel::query()->whereIn('id', $adjustmentHotelIds)->orderBy('id')->get();

        return view("components.stock-adjustments.⚡stock-adjustments-index", compact(
            'rows',
            'filterUsers',
            'filterHotels',
        ));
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
            <h1 class="h3 mb-1">{{ __('Stock adjustments') }}</h1>
            <p class="text-muted mb-0">{{ __('Reductions recorded per hotel, with value at purchase and default prices. Deleting an adjustment restores quantities.') }}</p>
        </div>
        <a href="{{ route('dashboard.stock-adjustments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('New adjustment') }}
        </a>
    </div>

    @if ($statusMessage)
        <div class="alert alert-{{ $statusType }} alert-dismissible fade show" role="alert">
            {{ $statusMessage }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Close') }}"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label small text-muted text-uppercase fw-semibold mb-1">{{ __('User') }}</label>
                    <select class="form-select" wire:model.live="userId" aria-label="{{ __('User') }}">
                        <option value="">{{ __('All users') }}</option>
                        @foreach ($filterUsers as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label small text-muted text-uppercase fw-semibold mb-1">{{ __('Hotel') }}</label>
                    <select class="form-select" wire:model.live="hotelId" aria-label="{{ __('Hotel') }}">
                        <option value="">{{ __('All hotels') }}</option>
                        @foreach ($filterHotels as $hotel)
                            @php
                                $hotelName = $hotel->getTranslation('name', $locale)
                                    ?: $hotel->getTranslation('name', $fallback)
                                    ?: ('#'.$hotel->id);
                            @endphp
                            <option value="{{ $hotel->id }}">{{ $hotelName }}</option>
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
                                <th class="ps-3">#</th>
                                <th>{{ __('Hotel') }}</th>
                                <th>{{ __('User') }}</th>
                                <th class="text-end">{{ __('By purchase price') }}</th>
                                <th class="text-end">{{ __('By sale price') }}</th>
                                <th class="text-end">{{ __('Line items') }}</th>
                                <th>{{ __('Reason') }}</th>
                                <th class="pe-3">{{ __('Created') }}</th>
                                <th class="pe-3 text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr wire:key="stock-adjustment-{{ $row->id }}">
                                    <td class="ps-3 text-muted">{{ $row->id }}</td>
                                    <td>
                                        @if ($row->hotel)
                                            {{ $row->hotel->getTranslation('name', $locale) ?: $row->hotel->getTranslation('name', $fallback) ?: ('#'.$row->hotel_id) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $row->user?->name ?? '—' }}</td>
                                    <td class="text-end">{{ number_format((float) $row->by_purchase_price, 2) }}</td>
                                    <td class="text-end">{{ number_format((float) $row->by_sale_price, 2) }}</td>
                                    <td class="text-end">{{ $row->items_count }}</td>
                                    <td class="small text-muted">{{ \Illuminate\Support\Str::limit($row->reason ?? '—', 40) }}</td>
                                    <td class="text-muted small">{{ $row->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}</td>
                                    <td class="pe-3 text-end">
                                        <button
                                            type="button"
                                            class="btn btn-outline-danger btn-sm"
                                            title="{{ __('Delete and restore stock') }}"
                                            wire:click.stop="deleteAdjustment({{ $row->id }})"
                                            wire:confirm="{{ __('Delete this adjustment and add the quantities back to stock?') }}"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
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
                <i class="bi bi-dash-circle fs-1 d-block mb-3 opacity-50"></i>
                <p class="mb-0">{{ __('No stock adjustments match the selected filters.') }}</p>
            </div>
        </div>
    @endif
</div>
