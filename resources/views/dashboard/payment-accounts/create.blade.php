@extends('layouts.dashboard')

@section('title', __('Add payment account'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Add payment account') }}</h1>
            <p class="text-muted mb-0">{{ __('Name and description per language. Balance starts at zero; use transactions to change it.') }}</p>
        </div>
        <a href="{{ route('dashboard.payment-accounts.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
        </a>
    </div>

    <form action="{{ route('dashboard.payment-accounts.store') }}" method="POST">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-1">{{ __('Content') }}</h5>
                <p class="text-muted small mb-0">{{ __('Name and description for each dashboard language.') }}</p>
            </div>
            <div class="card-body">
                @include('components.translatable-panes', [
                    'locales' => config('app.dashboard_locales', []),
                    'model' => null,
                ])
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0">
                <h5 class="card-title mb-0">{{ __('Status') }}</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label">{{ __('Activity') }}</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="active" @selected(old('status', 'active') === 'active')>{{ __('Active') }}</option>
                            <option value="inactive" @selected(old('status') === 'inactive')>{{ __('Inactive') }}</option>
                        </select>
                        @error('status')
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
            <a href="{{ route('dashboard.payment-accounts.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
@endsection
