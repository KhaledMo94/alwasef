@extends('layouts.dashboard')

@section('title', $product->getTranslation('name', app()->getLocale()) ?: __('Product'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ $product->getTranslation('name', app()->getLocale()) ?: __('Product') }}</h1>
            <p class="text-muted mb-0">{{ __('View product details.') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.products.edit', $product) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> {{ __('Edit') }}</a>
            <a href="{{ route('dashboard.products.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">{{ __('Content by language') }}</h5></div>
                <div class="card-body">
                    @foreach (config('app.application_locales') as $localeConfig)
                        <div class="border-bottom pb-3 mb-3 @if ($loop->last) border-0 mb-0 pb-0 @endif">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fi fi-{{ $localeConfig['flag'] }}" style="width: 1.25rem; height: 1rem;"></span>
                                <strong>{{ $localeConfig['name'] }}</strong>
                            </div>
                            <p class="mb-1"><strong>{{ __('Name') }}:</strong> {{ $product->getTranslation('name', $localeConfig['code']) ?: '—' }}</p>
                            <p class="mb-0 text-muted small">{{ __('Description') }}: {{ $product->getTranslation('description', $localeConfig['code']) ?: '—' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">{{ __('Details') }}</h5></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">{{ __('Category') }}</dt>
                        <dd class="col-sm-8">
                            @if ($product->category)
                                <a href="{{ route('dashboard.categories.show', $product->category) }}">{{ $product->category->getTranslation('name', app()->getLocale()) }}</a>
                            @else
                                —
                            @endif
                        </dd>
                        <dt class="col-sm-4 text-muted">{{ __('Purchase price') }}</dt>
                        <dd class="col-sm-8">{{ number_format($product->purchase_price ?? 0, 2) }}</dd>
                        <dt class="col-sm-4 text-muted">{{ __('Default price') }}</dt>
                        <dd class="col-sm-8">{{ number_format($product->default_price ?? 0, 2) }}</dd>
                        <dt class="col-sm-4 text-muted">{{ __('Status') }}</dt>
                        <dd class="col-sm-8">
                            <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $product->status === 'active' ? __('Active') : __('Inactive') }}
                            </span>
                        </dd>
                        @if ($product->alert_quantity !== null)
                            <dt class="col-sm-4 text-muted">{{ __('Alert quantity') }}</dt>
                            <dd class="col-sm-8">{{ $product->alert_quantity }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">{{ __('Image') }}</h5></div>
                <div class="card-body text-center">
                    @if ($product->image)
                        <img src="{{ $product->image }}" alt="" class="img-fluid rounded" style="max-height: 240px; object-fit: contain;">
                    @else
                        <div class="py-5 bg-light rounded">
                            <i class="bi bi-image text-muted fs-1"></i>
                            <p class="text-muted small mt-2 mb-0">{{ __('No image') }}</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">{{ __('Gallery') }}</h5></div>
                <div class="card-body">
                    @if ($product->images->isNotEmpty())
                        <div class="gallery-grid d-flex flex-wrap gap-2">
                            @foreach ($product->images as $img)
                                <button type="button" class="gallery-thumb border-0 rounded bg-light p-0 overflow-hidden" style="width: 72px; height: 72px; cursor: pointer;" data-src="{{ $img->image }}" title="{{ __('View full size') }}" aria-label="{{ __('View full size') }}">
                                    <img src="{{ $img->image }}" alt="" class="w-100 h-100 object-fit-cover" style="object-fit: cover;">
                                </button>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small mb-0">{{ __('No gallery images.') }}</p>
                    @endif
                </div>
            </div>
            <div class="card border-0 shadow-sm border-danger">
                <div class="card-body">
                    <form action="{{ route('dashboard.products.destroy', $product) }}" method="POST" class="mb-0" id="delete-product-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteProductModal">
                            <i class="bi bi-trash me-1"></i> {{ __('Delete Product') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if ($product->images->isNotEmpty())
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body p-0 text-center">
                    <img id="galleryModalImg" src="" alt="" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="modal fade" id="deleteProductModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Delete Product') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body">{{ __('Are you sure you want to delete this product? This action cannot be undone.') }}</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" form="delete-product-form" class="btn btn-danger">{{ __('Delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
@endpush

@push('scripts')
    @if ($product->images->isNotEmpty())
    <script>
        (function () {
            var thumbs = document.querySelectorAll('.gallery-thumb');
            var modal = document.getElementById('galleryModal');
            var modalImg = document.getElementById('galleryModalImg');
            if (modal && modalImg && thumbs.length) {
                thumbs.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var src = this.getAttribute('data-src');
                        if (src) {
                            modalImg.src = src;
                            new bootstrap.Modal(modal).show();
                        }
                    });
                });
            }
        })();
    </script>
    @endif
@endpush
