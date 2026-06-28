@extends('layouts.dashboard')

@section('title', $hotel->getTranslation('name', app()->getLocale()) ?: __('Hotel'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ $hotel->getTranslation('name', app()->getLocale()) ?: $hotel->getTranslation('name', config('app.fallback_locale')) ?: __('Hotel') }}</h1>
            <p class="text-muted mb-0">{{ __('View hotel details.') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.hotels.edit', $hotel) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
            </a>
            <a href="{{ route('dashboard.hotels.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="card-title mb-0">{{ __('Content by language') }}</h5>
                    <span class="badge bg-{{ $hotel->status === 'active' ? 'success' : 'secondary' }}">
                        {{ $hotel->status === 'active' ? __('Active') : __('Inactive') }}
                    </span>
                </div>
                <div class="card-body">
                    @foreach (config('app.application_locales') as $localeConfig)
                        <div class="border-bottom pb-3 mb-3 @if ($loop->last) border-0 mb-0 pb-0 @endif">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fi fi-{{ $localeConfig['flag'] }}" style="width: 1.25rem; height: 1rem;" aria-hidden="true"></span>
                                <strong>{{ $localeConfig['name'] }}</strong>
                            </div>
                            <p class="mb-1"><strong>{{ __('Name') }}:</strong> {{ $hotel->getTranslation('name', $localeConfig['code']) ?: '—' }}</p>
                            <p class="mb-0 text-muted small">{{ __('Description') }}: {{ $hotel->getTranslation('description', $localeConfig['code']) ?: '—' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Contact & address') }}</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>{{ __('Address') }}:</strong> {{ $hotel->address ?: '—' }}</p>
                    <p class="mb-2"><strong>{{ __('Phone') }}:</strong> {{ $hotel->phone ?: '—' }}</p>
                    <p class="mb-0"><strong>{{ __('Email') }}:</strong> {{ $hotel->email ?: '—' }}</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Image') }}</h5>
                </div>
                <div class="card-body text-center">
                    @if ($hotel->image)
                        <img src="{{ $hotel->image }}" alt="" class="img-fluid rounded" style="max-height: 240px; object-fit: contain;">
                    @else
                        <div class="py-5 bg-light rounded">
                            <i class="bi bi-building text-muted fs-1"></i>
                            <p class="text-muted small mt-2 mb-0">{{ __('No image') }}</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="card border-0 shadow-sm border-danger">
                <div class="card-body">
                    <form action="{{ route('dashboard.hotels.destroy', $hotel) }}" method="POST" class="mb-0" id="delete-hotel-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteHotelModal">
                            <i class="bi bi-trash me-1"></i> {{ __('Delete Hotel') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete confirmation modal --}}
    <div class="modal fade" id="deleteHotelModal" tabindex="-1" aria-labelledby="deleteHotelModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteHotelModalLabel">{{ __('Delete Hotel') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body">
                    {{ __('Are you sure you want to delete this hotel? This action cannot be undone.') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" form="delete-hotel-form" class="btn btn-danger">{{ __('Delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
@endpush
