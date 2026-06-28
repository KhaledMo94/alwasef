@extends('layouts.dashboard')

@section('title', __('Hotel service availability'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Hotel service availability') }}</h1>
            <p class="text-muted mb-0">{{ __('Choose a hotel, then select services available there and set estimated price.') }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.hotel-services.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="hotel_id" class="form-label">{{ __('Hotel') }}</label>
                    <select id="hotel_id" name="hotel_id" class="form-select" required>
                        <option value="">{{ __('Select hotel') }}</option>
                        @foreach ($hotels as $hotel)
                            <option value="{{ $hotel->id }}" @selected((string) request('hotel_id') === (string) $hotel->id)>
                                {{ $hotel->getTranslation('name', app()->getLocale()) ?: $hotel->getTranslation('name', config('app.fallback_locale', 'en')) ?: ('#'.$hotel->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="service_category_id" class="form-label">{{ __('Service category') }}</label>
                    <select id="service_category_id" name="service_category_id" class="form-select">
                        <option value="">{{ __('All service categories') }}</option>
                        @foreach ($serviceCategories as $serviceCategory)
                            <option value="{{ $serviceCategory->id }}" @selected((string) $serviceCategoryId === (string) $serviceCategory->id)>
                                {{ $serviceCategory->getTranslation('name', app()->getLocale()) ?: $serviceCategory->getTranslation('name', config('app.fallback_locale', 'en')) ?: ('#'.$serviceCategory->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-8 col-lg-4">
                    <label for="service_search" class="form-label">{{ __('Search') }}</label>
                    <input
                        id="service_search"
                        name="service_search"
                        type="text"
                        class="form-control"
                        value="{{ $serviceSearch }}"
                        placeholder="{{ __('Search by service name or description') }}"
                    >
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-funnel me-1"></i> {{ __('Load services') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($selectedHotel)
        <form method="POST" action="{{ route('dashboard.hotel-services.update', $selectedHotel) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="service_category_id" value="{{ $serviceCategoryId }}">
            <input type="hidden" name="service_search" value="{{ $serviceSearch }}">
            <input type="hidden" name="services_page" value="{{ request('services_page', 1) }}">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">
                        {{ __('Services for') }}:
                        {{ $selectedHotel->getTranslation('name', app()->getLocale()) ?: $selectedHotel->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">{{ __('Use') }}</th>
                                    <th>{{ __('Service') }}</th>
                                    <th class="d-none d-md-table-cell">{{ __('Category') }}</th>
                                    <th class="text-end" style="width: 220px;">{{ __('Estimated price') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($services as $service)
                                    @php
                                        $row = $assignedServices[$service->id] ?? ['enabled' => false, 'price' => null];
                                    @endphp
                                    <tr>
                                        <td>
                                            <input type="hidden" name="services[{{ $service->id }}][enabled]" value="0">
                                            <div class="form-check form-switch m-0">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    role="switch"
                                                    id="service-enabled-{{ $service->id }}"
                                                    name="services[{{ $service->id }}][enabled]"
                                                    value="1"
                                                    @checked((bool) $row['enabled'])
                                                >
                                            </div>
                                        </td>
                                        <td>
                                            <label for="service-enabled-{{ $service->id }}" class="mb-0 fw-semibold">
                                                {{ $service->getTranslation('name', app()->getLocale()) ?: $service->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                                            </label>
                                        </td>
                                        <td class="d-none d-md-table-cell text-muted">
                                            {{ $service->serviceCategory?->getTranslation('name', app()->getLocale()) ?: $service->serviceCategory?->getTranslation('name', config('app.fallback_locale', 'en')) ?: '—' }}
                                        </td>
                                        <td>
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                class="form-control text-end @error('services.'.$service->id.'.price') is-invalid @enderror"
                                                name="services[{{ $service->id }}][price]"
                                                value="{{ old('services.'.$service->id.'.price', $row['price']) }}"
                                                placeholder="0.00"
                                            >
                                            @error('services.'.$service->id.'.price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            {{ __('No active services found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> {{ __('Save service availability') }}
                    </button>
                </div>
            </div>
        </form>
        <div class="mt-3">
            {{ $services->links() }}
        </div>
    @endif
@endsection
