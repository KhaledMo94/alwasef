@extends('layouts.dashboard')

@section('title', $banner->getTranslation('name', app()->getLocale()) ?: __('Banner'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ $banner->getTranslation('name', app()->getLocale()) ?: __('Banner') }}</h1>
            <p class="text-muted mb-0">
                {{ __('View detailed banner information and translations.') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.banners.edit', $banner) }}" class="btn btn-primary px-3">
                <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
            </a>
            <a href="{{ route('dashboard.banners.index') }}" class="btn btn-outline-secondary px-3">
                <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Banner Content --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between py-3">
                    <h5 class="card-title mb-0">{{ __('Content by language') }}</h5>
                    @if($banner->status === 'active')
                        <span class="badge bg-success-subtle text-success border border-success-subtle">{{ __('Active') }}</span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">{{ __('Inactive') }}</span>
                    @endif
                </div>
                <div class="card-body">
                    @foreach (config('app.application_locales') as $localeConfig)
                        <div class="border-bottom pb-3 mb-3 @if ($loop->last) border-0 mb-0 pb-0 @endif">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="fi fi-{{ $localeConfig['flag'] }} rounded-1" style="width: 1.5rem; height: 1.1rem;" aria-hidden="true"></span>
                                <span class="fw-bold text-dark">{{ $localeConfig['name'] }}</span>
                            </div>
                            
                            <p class="mb-1"><strong>{{ __('Name') }}:</strong> {{ $banner->getTranslation('name', $localeConfig['code']) ?: '—' }}</p>

                            <p class="mb-0 text-muted small">{{ __('Description') }}: {{ $banner->getTranslation('description', $localeConfig['code']) ?: '—' }}</p>

                        </div>
                    @endforeach
                </div>
            </div>

            @if($banner->bannerable)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h5 class="card-title mb-0">{{ __('Linked Item') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 rounded p-3 text-primary">
                                @if($banner->bannerable_type === 'App\Models\Product')
                                    <i class="bi bi-box fs-2"></i>
                                @else
                                    <i class="bi bi-gear fs-2"></i>
                                @endif
                            </div>
                            <div>
                                <div class="text-muted small text-uppercase fw-semibold">{{ class_basename($banner->bannerable_type) }}</div>
                                <div class="fw-bold fs-5">{{ $banner->bannerable->name }}</div>
                                <a href="{{ $banner->bannerable_type === 'App\Models\Product' ? route('dashboard.products.show', $banner->bannerable_id) : route('dashboard.services.show', $banner->bannerable_id) }}" class="btn btn-sm btn-link ps-0 text-decoration-none mt-1">
                                    {{ __('View Linked Item') }} <i class="bi bi-arrow-right small"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Banner Image & Stats --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0 py-3">
                    <h5 class="card-title mb-0">{{ __('Banner Preview') }}</h5>
                </div>
                <div class="card-body text-center bg-light-subtle">
                    @if ($banner->image)
                        <img src="{{ $banner->image }}" alt="" class="img-fluid rounded shadow-sm border" style="max-height: 280px; width: 100%; object-fit: cover;">
                        <div class="mt-3 text-start">
                            <div class="d-flex justify-content-between small text-muted">
                                <span>{{ __('Created') }}:</span>
                                <span>{{ $banner->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="d-flex justify-content-between small text-muted mt-1">
                                <span>{{ __('Last update') }}:</span>
                                <span>{{ $banner->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @else
                        <div class="py-5 bg-white border border-dashed rounded text-center">
                            <i class="bi bi-image text-muted fs-1 d-block mb-2"></i>
                            <p class="text-muted small mb-0">{{ __('No preview image available') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm border-danger-subtle">
                <div class="card-body">
                    <p class="small text-muted mb-3">{{ __('Danger Zone: This action will permanently remove the banner and its associated image from the server.') }}</p>
                    <form action="{{ route('dashboard.banners.destroy', $banner) }}" method="POST" class="mb-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100" onsubmit="return confirm('{{ __('Are you sure you want to delete this banner? This action cannot be undone.') }}')">
                            <i class="bi bi-trash me-1"></i> {{ __('Delete Banner') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
@endpush
