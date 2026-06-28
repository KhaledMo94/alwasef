@extends('layouts.dashboard')

@section('title', __('Edit delivery user'))

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
    @php
        $selectedHotels = old('hotel_ids', $deliveryUser->deliveryHotels->pluck('id')->all());
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Edit delivery user') }}</h1>
            <p class="text-muted mb-0">{{ __('Update account, status, and hotel assignments.') }}</p>
        </div>
        <a href="{{ route('dashboard.deliveries.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
        </a>
    </div>

    @if (empty($hotels))
        <div class="alert alert-warning">
            {{ __('Create a hotel first before assigning delivery users.') }}
        </div>
    @else
        <form action="{{ route('dashboard.deliveries.update', $deliveryUser) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Account') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label">{{ __('Name') }}</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $deliveryUser->name) }}" required maxlength="255" autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label">{{ __('Email') }}</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $deliveryUser->email) }}" required maxlength="255" autocomplete="email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <p class="text-muted small mb-2">{{ __('Leave password fields empty to keep the current password.') }}</p>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="password" class="form-label">{{ __('New password') }}</label>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="password_confirmation" class="form-label">{{ __('Confirm new password') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                                autocomplete="new-password">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label">{{ __('Status') }}</label>
                            <select name="status" id="status" class="form-select">
                                <option value="active" @selected(old('status', $deliveryUser->status) === 'active')>{{ __('Active') }}</option>
                                <option value="inactive" @selected(old('status', $deliveryUser->status) === 'inactive')>{{ __('Inactive') }}</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Hotels') }}</h5>
                </div>
                <div class="card-body">
                    <label for="hotel_ids" class="form-label">{{ __('Assigned hotels') }}</label>
                    <select name="hotel_ids[]" id="hotel_ids" class="form-select select2 @error('hotel_ids') is-invalid @enderror @error('hotel_ids.*') is-invalid @enderror" multiple required>
                        @foreach ($hotels as $hotel)
                            <option value="{{ $hotel['id'] }}" @selected(collect($selectedHotels)->contains($hotel['id']))>
                                {{ $hotel['name'] }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-muted small mt-2 mb-0">{{ __('Hold Ctrl or Cmd to select multiple hotels.') }}</p>
                    @error('hotel_ids')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @error('hotel_ids.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('dashboard.deliveries.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> {{ __('Save') }}
                </button>
            </div>
        </form>
    @endif
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const $hotels = $('#hotel_ids');

            if ($hotels.length) {
                $hotels.select2({
                    width: '100%',
                    placeholder: @json(__('Select one or more hotels')),
                });
            }
        });
    </script>
@endpush
