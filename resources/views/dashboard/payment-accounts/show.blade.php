@extends('layouts.dashboard')

@php
    $locale = app()->getLocale();
    $fallback = config('app.fallback_locale', 'en');
    $canDelete = $paymentAccount->transactions()->doesntExist() && (float) $paymentAccount->balance <= 0;
@endphp

@section('title', $paymentAccount->getTranslation('name', $locale) ?: $paymentAccount->getTranslation('name', $fallback) ?: __('Payment account'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">
                {{ $paymentAccount->getTranslation('name', $locale) ?: $paymentAccount->getTranslation('name', $fallback) ?: '—' }}
            </h1>
            <p class="text-muted mb-0">{{ __('Payment account details') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('dashboard.payment-accounts.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
            </a>
            <a href="{{ route('dashboard.payment-accounts.edit', $paymentAccount) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
            </a>
            @if ($canDelete)
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                    data-bs-target="#deletePaymentAccountModal">
                    <i class="bi bi-trash me-1"></i> {{ __('Delete') }}
                </button>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Translations') }}</h5>
                </div>
                <div class="card-body">
                    @foreach (config('app.dashboard_locales', []) as $loc)
                        <div class="mb-4 @if (!$loop->last) pb-4 border-bottom @endif">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fi fi-{{ $loc['flag'] ?? 'gb' }}" style="width: 1.25rem; height: 1rem;" aria-hidden="true"></span>
                                <span class="fw-semibold">{{ $loc['name'] ?? $loc['code'] }}</span>
                            </div>
                            <dl class="row mb-0 small">
                                <dt class="col-sm-3 text-muted">{{ __('Name') }}</dt>
                                <dd class="col-sm-9">{{ $paymentAccount->getTranslation('name', $loc['code']) ?: '—' }}</dd>
                                <dt class="col-sm-3 text-muted">{{ __('Description') }}</dt>
                                <dd class="col-sm-9">{{ $paymentAccount->getTranslation('description', $loc['code']) ?: '—' }}</dd>
                            </dl>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Summary') }}</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-6 text-muted">{{ __('Status') }}</dt>
                        <dd class="col-6 text-end">
                            <span class="badge bg-{{ $paymentAccount->status === 'active' ? 'success' : 'secondary' }}">
                                {{ $paymentAccount->status === 'active' ? __('Active') : __('Inactive') }}
                            </span>
                        </dd>
                        <dt class="col-6 text-muted">{{ __('Balance') }}</dt>
                        <dd class="col-6 text-end font-monospace fw-semibold">{{ number_format((float) $paymentAccount->balance, 2) }}</dd>
                        <dt class="col-6 text-muted">{{ __('Transactions') }}</dt>
                        <dd class="col-6 text-end">{{ $paymentAccount->transactions()->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    @if ($canDelete)
        <form action="{{ route('dashboard.payment-accounts.destroy', $paymentAccount) }}" method="POST" class="d-none" id="delete-payment-account-form">
            @csrf
            @method('DELETE')
        </form>
        <div class="modal fade" id="deletePaymentAccountModal" tabindex="-1" aria-labelledby="deletePaymentAccountModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deletePaymentAccountModalLabel">{{ __('Delete payment account') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                    </div>
                    <div class="modal-body">
                        {{ __('Are you sure you want to delete this payment account? This action cannot be undone.') }}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" form="delete-payment-account-form" class="btn btn-danger">{{ __('Delete') }}</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
@endpush
