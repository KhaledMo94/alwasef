<?php

use App\Services\TransactionService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public string $search = '';

    /** @var string '' = all, 'deposit', 'withdraw' */
    public string $type = '';

    public string $payment_account_id = '';

    public function updatingSearch($value): void
    {
        $this->resetPage();
    }

    public function updatingType($value): void
    {
        $this->resetPage();
    }

    public function updatingPaymentAccountId($value): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $transactionService = app(TransactionService::class);
        $locales = collect(config('app.dashboard_locales', []))
            ->pluck('code')
            ->filter()
            ->values()
            ->all();
        if ($locales === []) {
            $locales = ['en', 'ar'];
        }

        $typeFilter = $this->type !== '' ? $this->type : null;
        $accountFilter = $this->payment_account_id !== '' ? (int) $this->payment_account_id : null;

        $transactions = $transactionService->paginate(
            10,
            ['paymentAccount'],
            [],
            $this->search,
            $typeFilter,
            $accountFilter,
            $locales
        );

        $paymentAccounts = \App\Models\PaymentAccount::query()->orderBy('id')->get();

        return view('components.transactions.⚡transactions-index', compact('transactions', 'paymentAccounts'));
    }
};
?>

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Transactions') }}</h1>
            <p class="text-muted mb-0">{{ __('Payment account deposits and withdrawals.') }}</p>
        </div>
        <a href="{{ route('dashboard.transactions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add transaction') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0"
                            placeholder="{{ __('Search by amount, ID, or account name') }}"
                            aria-label="{{ __('Search') }}"
                            wire:key="transactions-search-input"
                            wire:model.live.debounce.500ms="search"
                            autocomplete="off">
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <select class="form-select" wire:model.live="type" aria-label="{{ __('Type') }}">
                        <option value="">{{ __('All types') }}</option>
                        <option value="deposit">{{ __('Deposit') }}</option>
                        <option value="withdraw">{{ __('Withdraw') }}</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <select class="form-select" wire:model.live="payment_account_id" aria-label="{{ __('Payment account') }}">
                        <option value="">{{ __('All payment accounts') }}</option>
                        @foreach ($paymentAccounts as $account)
                            <option value="{{ $account->id }}">
                                {{ $account->getTranslation('name', app()->getLocale()) ?: $account->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                                (#{{ $account->id }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    @if ($transactions->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 72px;">{{ __('ID') }}</th>
                                <th>{{ __('Payment account') }}</th>
                                <th style="width: 120px;">{{ __('Type') }}</th>
                                <th class="text-end" style="width: 140px;">{{ __('Amount') }}</th>
                                <th class="d-none d-md-table-cell">{{ __('Date') }}</th>
                                <th class="text-end" style="width: 140px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $tx)
                                <tr>
                                    <td class="text-muted small">#{{ $tx->id }}</td>
                                    <td>
                                        @if ($tx->paymentAccount)
                                            <span class="fw-medium">
                                                {{ $tx->paymentAccount->getTranslation('name', app()->getLocale()) ?: $tx->paymentAccount->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                                            </span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $tx->type === 'deposit' ? 'success' : 'warning' }}">
                                            {{ $tx->type === 'deposit' ? __('Deposit') : __('Withdraw') }}
                                        </span>
                                    </td>
                                    <td class="text-end font-monospace">
                                        {{ number_format((float) $tx->amount, 2) }}
                                    </td>
                                    <td class="d-none d-md-table-cell text-muted small">
                                        {{ $tx->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.transactions.show', $tx) }}"
                                                class="btn btn-outline-secondary" title="{{ __('View') }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.transactions.edit', $tx) }}"
                                                class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger"
                                                title="{{ __('Delete') }}" data-bs-toggle="modal"
                                                data-bs-target="#deleteTransactionModal-{{ $tx->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        <form action="{{ route('dashboard.transactions.destroy', $tx) }}"
                                            method="POST" class="d-none" id="delete-form-tx-{{ $tx->id }}">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <div class="modal fade" id="deleteTransactionModal-{{ $tx->id }}"
                                            tabindex="-1"
                                            aria-labelledby="deleteTransactionModalLabel-{{ $tx->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteTransactionModalLabel-{{ $tx->id }}">
                                                            {{ __('Delete transaction') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="{{ __('Close') }}"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {{ __('Are you sure you want to delete this transaction? Account balance will be adjusted.') }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                        <button type="submit" form="delete-form-tx-{{ $tx->id }}"
                                                            class="btn btn-danger">{{ __('Delete') }}</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
                        {{ __('Showing :from-:to of :total', ['from' => $transactions->firstItem() ?? 0, 'to' => $transactions->lastItem() ?? 0, 'total' => $transactions->total()]) }}
                    </div>
                    <div>
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-arrow-left-right fs-1 text-muted"></i>
                </div>
                <h5 class="mb-2">{{ __('No transactions yet') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('Transactions will appear here when you add them.') }}
                </p>
            </div>
        </div>
    @endif
</div>
