@extends('layouts.dashboard')

@section('title', __('My Profile'))
@section('page-title', __('My Profile'))

@section('content')
    <div
        class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('My Profile') }}</h1>
            <p class="text-muted mb-0">
                {{ __('Update your personal information and change your password.') }}
            </p>
        </div>
    </div>

    <div class="row g-3">
        {{-- Profile info --}}
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="card-title mb-1">{{ __('Account Information') }}</h5>
                    <p class="text-muted small mb-0">
                        {{ __('These details are used across the dashboard.') }}
                    </p>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if ($errors->any() && !$errors->hasBag('password'))
                            <div class="alert alert-danger small mb-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Full Name') }}</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Email') }}</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save me-1"></i>{{ __('Save Changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Password --}}
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="card-title mb-1">{{ __('Change Password') }}</h5>
                    <p class="text-muted small mb-0">
                        {{ __('Use a strong password that you do not use elsewhere.') }}
                    </p>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if ($errors->hasBag('password'))
                            <div class="alert alert-danger small mb-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->password->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">{{ __('Current Password') }}</label>
                            <input type="password" name="current_password" class="form-control @error('current_password', 'password') is-invalid @enderror" required>
                            @error('current_password', 'password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('New Password') }}</label>
                            <input type="password" name="password" class="form-control @error('password', 'password') is-invalid @enderror" required
                                placeholder="{{ __('Minimum 8 characters') }}">
                            @error('password', 'password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Confirm New Password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-outline-primary px-4">
                                <i class="bi bi-shield-lock me-1"></i>{{ __('Update Password') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
