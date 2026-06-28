@extends('layouts.dashboard')

@section('title', $serviceCategory->getTranslation('name', app()->getLocale()) ?: __('Service Category'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ $serviceCategory->getTranslation('name', app()->getLocale()) ?: __('Service Category') }}</h1>
            <p class="text-muted mb-0">{{ __('View service category details.') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.service-categories.edit', $serviceCategory) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
            </a>
            <a href="{{ route('dashboard.service-categories.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="card-title mb-0">{{ __('Content by language') }}</h5>
                    <span class="badge bg-primary">{{ __(':count services', ['count' => $serviceCategory->services_count]) }}</span>
                </div>
                <div class="card-body">
                    @foreach (config('app.application_locales') as $localeConfig)
                        <div class="border-bottom pb-3 mb-3 @if ($loop->last) border-0 mb-0 pb-0 @endif">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fi fi-{{ $localeConfig['flag'] }}" style="width: 1.25rem; height: 1rem;" aria-hidden="true"></span>
                                <strong>{{ $localeConfig['name'] }}</strong>
                            </div>
                            <p class="mb-1"><strong>{{ __('Name') }}:</strong> {{ $serviceCategory->getTranslation('name', $localeConfig['code']) ?: '—' }}</p>
                            <p class="mb-0 text-muted small">{{ __('Description') }}: {{ $serviceCategory->getTranslation('description', $localeConfig['code']) ?: '—' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <livewire:service-categories.service-category-services :service-category-id="$serviceCategory->id" :key="'service-category-services-'.$serviceCategory->id" />
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Image') }}</h5>
                </div>
                <div class="card-body text-center">
                    @if ($serviceCategory->image)
                        <img src="{{ $serviceCategory->image }}" alt="" class="img-fluid rounded" style="max-height: 240px; object-fit: contain;">
                    @else
                        <div class="py-5 bg-light rounded">
                            <i class="bi bi-image text-muted fs-1"></i>
                            <p class="text-muted small mt-2 mb-0">{{ __('No image') }}</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="card border-0 shadow-sm border-danger">
                <div class="card-body">
                    <form action="{{ route('dashboard.service-categories.destroy', $serviceCategory) }}" method="POST" class="mb-0" id="delete-service-category-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteServiceCategoryModal">
                            <i class="bi bi-trash me-1"></i> {{ __('Delete service category') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete confirmation modal --}}
    <div class="modal fade" id="deleteServiceCategoryModal" tabindex="-1" aria-labelledby="deleteServiceCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteServiceCategoryModalLabel">{{ __('Delete service category') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body">
                    {{ __('Are you sure you want to delete this service category? This action cannot be undone.') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" form="delete-service-category-form" class="btn btn-danger">{{ __('Delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
@endpush
