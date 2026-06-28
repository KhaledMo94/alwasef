<?php

use App\Models\Hotel;
use App\Models\PaymentAccount;
use App\Models\Purchase;
use App\Models\User;
use App\Services\PurchaseService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    /** @var string '' = all */
    public string $userId = '';

    /** @var string '' = all */
    public string $paymentAccountId = '';

    /** @var string '' = all */
    public string $hotelId = '';

    public function updatingUserId(): void
    {
        $this->resetPage();
    }

    public function updatingPaymentAccountId(): void
    {
        $this->resetPage();
    }

    public function updatingHotelId(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $purchaseService = app(PurchaseService::class);

        $userFilter = $this->userId !== '' ? (int) $this->userId : null;
        $paymentFilter = $this->paymentAccountId !== '' ? (int) $this->paymentAccountId : null;
        $hotelFilter = $this->hotelId !== '' ? (int) $this->hotelId : null;

        $rows = $purchaseService->paginatePurchases(
            10,
            ['user', 'hotel', 'paymentAccount'],
            ['items'],
            $hotelFilter,
            $userFilter,
            $paymentFilter,
        );

        $purchaseUserIds = Purchase::query()
            ->whereNotNull('user_id')
            ->distinct()
            ->pluck('user_id');

        $filterUsers = $purchaseUserIds->isEmpty()
            ? collect()
            : User::query()->whereIn('id', $purchaseUserIds)->orderBy('name')->get();

        $purchaseAccountIds = Purchase::query()
            ->whereNotNull('payment_account_id')
            ->distinct()
            ->pluck('payment_account_id');

        $filterPaymentAccounts = $purchaseAccountIds->isEmpty()
            ? collect()
            : PaymentAccount::query()->whereIn('id', $purchaseAccountIds)->orderBy('id')->get();

        $purchaseHotelIds = Purchase::query()
            ->whereNotNull('hotel_id')
            ->distinct()
            ->pluck('hotel_id');

        $filterHotels = $purchaseHotelIds->isEmpty()
            ? collect()
            : Hotel::query()->whereIn('id', $purchaseHotelIds)->orderBy('id')->get();

        return view('components.purchases.⚡purchases-index', compact(
            'rows',
            'filterUsers',
            'filterPaymentAccounts',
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
            <h1 class="h3 mb-1">{{ __('Purchases') }}</h1>
            <p class="text-muted mb-0">{{ __('Purchase records with line item counts, newest first.') }}</p>
        </div>
        <a href="{{ route('dashboard.purchases.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add purchase') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label small text-muted text-uppercase fw-semibold mb-1">{{ __('User') }}</label>
                    <select class="form-select" wire:model.live="userId" aria-label="{{ __('User') }}">
                        <option value="">{{ __('All users') }}</option>
                        @foreach ($filterUsers as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label small text-muted text-uppercase fw-semibold mb-1">{{ __('Payment account') }}</label>
                    <select class="form-select" wire:model.live="paymentAccountId" aria-label="{{ __('Payment account') }}">
                        <option value="">{{ __('All accounts') }}</option>
                        @foreach ($filterPaymentAccounts as $account)
                            @php
                                $accountName = $account->getTranslation('name', $locale)
                                    ?: $account->getTranslation('name', $fallback)
                                    ?: ('#'.$account->id);
                            @endphp
                            <option value="{{ $account->id }}">{{ $accountName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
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
                                <th>{{ __('Payment account') }}</th>
                                <th class="text-end">{{ __('Amount') }}</th>
                                <th class="text-end">{{ __('By sale price') }}</th>
                                <th class="text-end">{{ __('Line items') }}</th>
                                <th class="pe-3">{{ __('Created') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr class="cursor-pointer" onclick="window.location='{{ route('dashboard.purchases.show', $row) }}'">
                                    <td class="ps-3 text-muted">{{ $row->id }}</td>
                                    <td>
                                        <a href="{{ route('dashboard.purchases.show', $row) }}" class="text-decoration-none text-reset">
                                            @if ($row->hotel)
                                                {{ $row->hotel->getTranslation('name', $locale) ?: $row->hotel->getTranslation('name', $fallback) ?: ('#'.$row->hotel_id) }}
                                            @else
                                                —
                                            @endif
                                        </a>
                                    </td>
                                    <td>{{ $row->user?->name ?? '—' }}</td>
                                    <td>
                                        @if ($row->paymentAccount)
                                            {{ $row->paymentAccount->getTranslation('name', $locale) ?: $row->paymentAccount->getTranslation('name', $fallback) ?: ('#'.$row->payment_account_id) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">{{ number_format((float) $row->amount, 2) }}</td>
                                    <td class="text-end">{{ number_format((float) $row->by_sale_price, 2) }}</td>
                                    <td class="text-end">{{ $row->items_count }}</td>
                                    <td class="text-muted small pe-3">{{ $row->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}</td>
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
                <i class="bi bi-bag-check fs-1 d-block mb-3 opacity-50"></i>
                <p class="mb-0">{{ __('No purchases match the selected filters.') }}</p>
            </div>
        </div>
    @endif
</div>
