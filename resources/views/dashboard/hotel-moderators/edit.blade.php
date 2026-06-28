@extends('layouts.dashboard')

@section('title', __('Edit hotel moderator'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Edit hotel moderator') }}</h1>
            <p class="text-muted mb-0">{{ __('Update account and hotel assignment.') }}</p>
        </div>
        <a href="{{ route('dashboard.hotel-moderators.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
        </a>
    </div>

    @if (empty($hotels))
        <div class="alert alert-warning">
            {{ __('Create a hotel first before assigning a moderator.') }}
        </div>
    @else
        <form action="{{ route('dashboard.hotel-moderators.update', $moderator) }}" method="POST">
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
                                value="{{ old('name', $moderator->name) }}" required maxlength="255" autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label">{{ __('Email') }}</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $moderator->email) }}" required maxlength="255" autocomplete="email">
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
                            <label for="hotel_moderator_id" class="form-label">{{ __('Hotel') }}</label>
                            <select name="hotel_moderator_id" id="hotel_moderator_id"
                                class="form-select @error('hotel_moderator_id') is-invalid @enderror" required>
                                @foreach ($hotels as $hotel)
                                    <option value="{{ $hotel['id'] }}"
                                        @selected(old('hotel_moderator_id', $moderator->hotel_moderator_id) == $hotel['id'])>
                                        {{ $hotel['name'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('hotel_moderator_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label">{{ __('Status') }}</label>
                            <select name="status" id="status" class="form-select">
                                <option value="active" @selected(old('status', $moderator->status) === 'active')>{{ __('Active') }}</option>
                                <option value="inactive" @selected(old('status', $moderator->status) === 'inactive')>{{ __('Inactive') }}</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('dashboard.hotel-moderators.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> {{ __('Update') }}
                </button>
            </div>
        </form>
    @endif
@endsection
