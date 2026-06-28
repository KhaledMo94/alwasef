<?php

use App\Services\PaymentAccountService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public string $search = '';

    /** @var string '' = all, 'active', 'inactive' */
    public string $status = '';

    public function updatingSearch($value): void
    {
        $this->resetPage();
    }

    public function updatingStatus($value): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $paymentAccountService = app(PaymentAccountService::class);
        $statusFilter = $this->status !== '' ? $this->status : null;

        $searchLocales = collect(config('app.dashboard_locales', []))
            ->pluck('code')
            ->filter()
            ->values()
            ->all();
        if ($searchLocales === []) {
            $searchLocales = ['en', 'ar'];
        }

        $accounts = $paymentAccountService->paginate(
            10,
            [],
            ['transactions'],
            $this->search,
            $statusFilter,
            $searchLocales,
        );

        return view('components.payment-accounts.⚡payment-accounts-index', compact('accounts'));
    }
};
?>

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Payment accounts') }}</h1>
            <p class="text-muted mb-0">{{ __('Manage payment accounts and balances.') }}</p>
        </div>
        <a href="{{ route('dashboard.payment-accounts.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add payment account') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0"
                            placeholder="{{ __('Search by name or description') }}"
                            aria-label="{{ __('Search') }}"
                            wire:key="payment-accounts-search-input"
                            wire:model.live.debounce.500ms="search"
                            autocomplete="off">
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <select class="form-select" wire:model.live="status" aria-label="{{ __('Status') }}">
                        <option value="">{{ __('All statuses') }}</option>
                        <option value="active">{{ __('Active') }}</option>
                        <option value="inactive">{{ __('Inactive') }}</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    @if ($accounts->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('Name') }}</th>
                                <th class="d-none d-md-table-cell">{{ __('Description') }}</th>
                                <th class="text-end" style="width: 120px;">{{ __('Balance') }}</th>
                                <th class="d-none d-lg-table-cell" style="width: 100px;">{{ __('Transactions') }}</th>
                                <th style="width: 90px;">{{ __('Status') }}</th>
                                <th class="text-end" style="width: 140px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($accounts as $account)
                                @php
                                    $locale = app()->getLocale();
                                    $fallback = config('app.fallback_locale', 'en');
                                    $displayName = $account->getTranslation('name', $locale) ?: $account->getTranslation('name', $fallback) ?: '—';
                                    $displayDesc = $account->getTranslation('description', $locale) ?: $account->getTranslation('description', $fallback) ?: '';
                                    $canDelete = $account->transactions_count === 0 && (float) $account->balance <= 0;
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('dashboard.payment-accounts.show', $account) }}"
                                            class="fw-semibold text-decoration-none text-dark">
                                            {{ $displayName }}
                                        </a>
                                    </td>
                                    <td class="d-none d-md-table-cell text-muted small">
                                        {{ \Illuminate\Support\Str::limit($displayDesc, 60) ?: '—' }}
                                    </td>
                                    <td class="text-end font-monospace">
                                        {{ number_format((float) $account->balance, 2) }}
                                    </td>
                                    <td class="d-none d-lg-table-cell text-muted small">
                                        {{ $account->transactions_count }}
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $account->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ $account->status === 'active' ? __('Active') : __('Inactive') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.payment-accounts.show', $account) }}"
                                                class="btn btn-outline-secondary" title="{{ __('View') }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.payment-accounts.edit', $account) }}"
                                                class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if ($canDelete)
                                                <button type="button" class="btn btn-outline-danger"
                                                    title="{{ __('Delete') }}" data-bs-toggle="modal"
                                                    data-bs-target="#deletePaymentAccountModal-{{ $account->id }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-outline-secondary" disabled
                                                    title="{{ __('Cannot delete: has transactions or non-zero balance') }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                        @if ($canDelete)
                                            <form action="{{ route('dashboard.payment-accounts.destroy', $account) }}"
                                                method="POST" class="d-none" id="delete-form-pa-{{ $account->id }}">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            <div class="modal fade" id="deletePaymentAccountModal-{{ $account->id }}"
                                                tabindex="-1"
                                                aria-labelledby="deletePaymentAccountModalLabel-{{ $account->id }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="deletePaymentAccountModalLabel-{{ $account->id }}">
                                                                {{ __('Delete payment account') }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="{{ __('Close') }}"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            {{ __('Are you sure you want to delete this payment account? This action cannot be undone.') }}
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                            <button type="submit" form="delete-form-pa-{{ $account->id }}"
                                                                class="btn btn-danger">{{ __('Delete') }}</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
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
                        {{ __('Showing :from-:to of :total', ['from' => $accounts->firstItem() ?? 0, 'to' => $accounts->lastItem() ?? 0, 'total' => $accounts->total()]) }}
                    </div>
                    <div>
                        {{ $accounts->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-wallet2 fs-1 text-muted"></i>
                </div>
                <h5 class="mb-2">{{ __('No payment accounts yet') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('Payment accounts will appear here when you add them.') }}
                </p>
            </div>
        </div>
    @endif
</div>
