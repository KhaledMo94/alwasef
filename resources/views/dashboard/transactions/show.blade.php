@extends('layouts.dashboard')

@section('title', __('Transaction') . ' #' . $transaction->id)

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Transaction') }} #{{ $transaction->id }}</h1>
            <p class="text-muted mb-0">{{ __('Details') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('dashboard.transactions.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
            </a>
            <a href="{{ route('dashboard.transactions.edit', $transaction) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
            </a>
            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                data-bs-target="#deleteTransactionModalShow">
                <i class="bi bi-trash me-1"></i> {{ __('Delete') }}
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4 col-md-3">{{ __('Payment account') }}</dt>
                <dd class="col-sm-8 col-md-9">
                    @if ($transaction->paymentAccount)
                        {{ $transaction->paymentAccount->getTranslation('name', app()->getLocale()) ?: $transaction->paymentAccount->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                        <span class="text-muted">(#{{ $transaction->payment_account_id }})</span>
                    @else
                        —
                    @endif
                </dd>

                <dt class="col-sm-4 col-md-3">{{ __('Type') }}</dt>
                <dd class="col-sm-8 col-md-9">
                    <span class="badge bg-{{ $transaction->type === 'deposit' ? 'success' : 'warning' }}">
                        {{ $transaction->type === 'deposit' ? __('Deposit') : __('Withdraw') }}
                    </span>
                </dd>

                <dt class="col-sm-4 col-md-3">{{ __('Amount') }}</dt>
                <dd class="col-sm-8 col-md-9 font-monospace fw-semibold">{{ number_format((float) $transaction->amount, 2) }}</dd>

                <dt class="col-sm-4 col-md-3">{{ __('Created at') }}</dt>
                <dd class="col-sm-8 col-md-9 text-muted">
                    {{ $transaction->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i:s') }}
                </dd>

                <dt class="col-sm-4 col-md-3">{{ __('Updated at') }}</dt>
                <dd class="col-sm-8 col-md-9 text-muted">
                    {{ $transaction->updated_at?->timezone(config('app.timezone'))->format('Y-m-d H:i:s') }}
                </dd>
            </dl>
        </div>
    </div>

    <form action="{{ route('dashboard.transactions.destroy', $transaction) }}" method="POST" class="d-none" id="delete-transaction-form-show">
        @csrf
        @method('DELETE')
    </form>
    <div class="modal fade" id="deleteTransactionModalShow" tabindex="-1" aria-labelledby="deleteTransactionModalShowLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteTransactionModalShowLabel">{{ __('Delete transaction') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body">
                    {{ __('Are you sure you want to delete this transaction? Account balance will be adjusted.') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" form="delete-transaction-form-show" class="btn btn-danger">{{ __('Delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection
