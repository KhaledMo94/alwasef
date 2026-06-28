@extends('layouts.dashboard')

@section('title', __('Add Hotel Room'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Add Hotel Room') }}</h1>
            <p class="text-muted mb-0">{{ __('Create a guest or room account linked to a hotel and room number.') }}</p>
        </div>
        <a href="{{ route('dashboard.hotel-room-users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
        </a>
    </div>

    @if (empty($hotels))
        <div class="alert alert-warning">
            {{ __('Create a hotel first before adding a Hotel Room.') }}
        </div>
    @else
        <form action="{{ route('dashboard.hotel-room-users.store') }}" method="POST">
            @csrf

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Account') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label">{{ __('Name') }}</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" required maxlength="255" autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label">{{ __('Email') }}</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" required maxlength="255" autocomplete="email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="password_confirmation" class="form-label">{{ __('Confirm password') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                                required autocomplete="new-password">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="hotel_room_id" class="form-label">{{ __('Hotel') }}</label>
                            <select name="hotel_room_id" id="hotel_room_id"
                                class="form-select @error('hotel_room_id') is-invalid @enderror" required>
                                <option value="">{{ __('Select hotel') }}</option>
                                @foreach ($hotels as $hotel)
                                    <option value="{{ $hotel['id'] }}" @selected(old('hotel_room_id') == $hotel['id'])>
                                        {{ $hotel['name'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('hotel_room_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="room_number" class="form-label">{{ __('Room number') }}</label>
                            <input type="text" name="room_number" id="room_number"
                                class="form-control @error('room_number') is-invalid @enderror"
                                value="{{ old('room_number') }}" required maxlength="50" placeholder="{{ __('e.g. 101') }}">
                            @error('room_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label">{{ __('Status') }}</label>
                            <select name="status" id="status" class="form-select">
                                <option value="active" @selected(old('status', 'active') === 'active')>{{ __('Active') }}</option>
                                <option value="inactive" @selected(old('status') === 'inactive')>{{ __('Inactive') }}</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('dashboard.hotel-room-users.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> {{ __('Save') }}
                </button>
            </div>
        </form>
    @endif
@endsection
