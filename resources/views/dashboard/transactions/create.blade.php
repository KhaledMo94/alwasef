@extends('layouts.dashboard')

@section('title', __('Add transaction'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Add transaction') }}</h1>
            <p class="text-muted mb-0">{{ __('Record a deposit or withdrawal for a payment account.') }}</p>
        </div>
        <a href="{{ route('dashboard.transactions.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
        </a>
    </div>

    <form action="{{ route('dashboard.transactions.store') }}" method="POST">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-1">{{ __('Transaction') }}</h5>
                <p class="text-muted small mb-0">{{ __('Choose account, type, and amount.') }}</p>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="payment_account_id" class="form-label">{{ __('Payment account') }}</label>
                        <select name="payment_account_id" id="payment_account_id" class="form-select @error('payment_account_id') is-invalid @enderror" required>
                            <option value="">{{ __('Select payment account') }}</option>
                            @foreach ($paymentAccounts as $account)
                                <option value="{{ $account->id }}" @selected(old('payment_account_id') == $account->id)>
                                    {{ $account->getTranslation('name', app()->getLocale()) ?: $account->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                                    ({{ __('Balance') }}: {{ number_format((float) $account->balance, 2) }})
                                </option>
                            @endforeach
                        </select>
                        @error('payment_account_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="type" class="form-label">{{ __('Type') }}</label>
                        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="deposit" @selected(old('type', 'deposit') === 'deposit')>{{ __('Deposit') }}</option>
                            <option value="withdraw" @selected(old('type') === 'withdraw')>{{ __('Withdraw') }}</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="amount" class="form-label">{{ __('Amount') }}</label>
                        <input type="number" name="amount" id="amount" step="0.01" min="0.01" class="form-control @error('amount') is-invalid @enderror"
                            value="{{ old('amount') }}" required placeholder="0.00">
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> {{ __('Save') }}
            </button>
            <a href="{{ route('dashboard.transactions.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
@endsection
