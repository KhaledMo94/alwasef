@extends('layouts.dashboard')

@section('title', __('Add Product'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Add Product') }}</h1>
            <p class="text-muted mb-0">{{ __('Create a new product with name and description in each language.') }}</p>
        </div>
        <a href="{{ route('dashboard.products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
        </a>
    </div>

    <form action="{{ route('dashboard.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger small mb-3">
                <div class="fw-semibold mb-1">{{ __('Please fix the following fields:') }}</div>
                <ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-1">{{ __('Product content') }}</h5>
                <p class="text-muted small mb-0">{{ __('Name and description for each language.') }}</p>
            </div>
            <div class="card-body">
                @include('components.translatable-panes')
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">{{ __('Details') }}</h5></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Category') }}</label>
                        <select name="category_id" class="form-select">
                            <option value="">{{ __('None') }}</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->getTranslation('name', app()->getLocale()) ?: $cat->getTranslation('name', config('app.fallback_locale')) }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Status') }}</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Purchase price') }}</label>
                        <input type="number" name="purchase_price" class="form-control" step="0.01" min="0" value="{{ old('purchase_price', '0') }}">
                        @error('purchase_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Default price') }}</label>
                        <input type="number" name="default_price" class="form-control" step="0.01" min="0" value="{{ old('default_price', '0') }}">
                        @error('default_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Alert quantity') }}</label>
                        <input type="number" name="alert_quantity" class="form-control" min="0" value="{{ old('alert_quantity') }}" placeholder="{{ __('Optional') }}">
                        @error('alert_quantity')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">{{ __('Image') }}</h5></div>
            <div class="card-body">
                <div id="image-preview-wrap" class="mb-3 d-none">
                    <div class="position-relative d-inline-block">
                        <img id="image-preview" src="" alt="" class="rounded border" style="max-width: 200px; max-height: 200px; object-fit: cover;">
                        <button type="button" id="image-detach" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" title="{{ __('Remove image') }}" aria-label="{{ __('Remove image') }}">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>
                <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                <small class="text-muted">{{ __('PNG, JPG, GIF or WebP. Max 2MB.') }}</small>
                @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">{{ __('Gallery images') }}</h5></div>
            <div class="card-body">
                <div id="gallery-preview-wrap" class="d-flex flex-wrap gap-2 mb-3 d-none"></div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <input type="file" name="images[]" id="gallery-images" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" multiple style="max-width: 300px;">
                    <button type="button" id="gallery-clear" class="btn btn-outline-secondary btn-sm d-none">{{ __('Clear selection') }}</button>
                </div>
                <small class="text-muted d-block mt-1">{{ __('Optional. Multiple images. PNG, JPG, GIF or WebP. Max 2MB each.') }}</small>
                @error('images.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('dashboard.products.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> {{ __('Save') }}</button>
        </div>
    </form>

    @push('scripts')
    <script>
        (function () {
            var input = document.getElementById('image');
            var wrap = document.getElementById('image-preview-wrap');
            var preview = document.getElementById('image-preview');
            var detachBtn = document.getElementById('image-detach');
            var currentUrl = null;
            function revokeUrl() { if (currentUrl) { URL.revokeObjectURL(currentUrl); currentUrl = null; } }
            function showPreview(file) {
                if (!file || !file.type.match(/^image\/(jpeg|png|gif|webp)$/)) return;
                revokeUrl();
                currentUrl = URL.createObjectURL(file);
                preview.src = currentUrl;
                preview.alt = file.name;
                wrap.classList.remove('d-none');
            }
            function clearImage() {
                revokeUrl();
                preview.src = '';
                wrap.classList.add('d-none');
                if (input) input.value = '';
            }
            if (input) input.addEventListener('change', function () {
                if (this.files && this.files[0]) showPreview(this.files[0]); else clearImage();
            });
            if (detachBtn) detachBtn.addEventListener('click', clearImage);

            // Gallery images preview
            var galleryInput = document.getElementById('gallery-images');
            var galleryPreview = document.getElementById('gallery-preview-wrap');
            var galleryClear = document.getElementById('gallery-clear');
            var galleryUrls = [];

            function revokeGalleryUrls() {
                galleryUrls.forEach(function (url) { URL.revokeObjectURL(url); });
                galleryUrls = [];
            }

            function renderGalleryPreview(files) {
                revokeGalleryUrls();
                galleryPreview.innerHTML = '';
                galleryPreview.classList.add('d-none');
                if (!files || !files.length) {
                    if (galleryClear) galleryClear.classList.add('d-none');
                    return;
                }
                for (var i = 0; i < files.length; i++) {
                    var file = files[i];
                    if (!file.type || !file.type.match(/^image\/(jpeg|png|gif|webp)$/)) continue;
                    var url = URL.createObjectURL(file);
                    galleryUrls.push(url);
                    var wrap = document.createElement('div');
                    wrap.className = 'position-relative d-inline-block';
                    wrap.setAttribute('data-index', i);
                    var img = document.createElement('img');
                    img.src = url;
                    img.alt = '';
                    img.className = 'rounded border';
                    img.style.cssText = 'width: 64px; height: 64px; object-fit: cover;';
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 m-0 rounded-circle p-0 d-flex align-items-center justify-content-center';
                    btn.style.cssText = 'width: 20px; height: 20px; font-size: 0.7rem;';
                    btn.innerHTML = '&times;';
                    btn.setAttribute('aria-label', 'Remove');
                    (function (idx) {
                        btn.addEventListener('click', function () {
                            var dt = new DataTransfer();
                            for (var j = 0; j < files.length; j++) { if (j !== idx) dt.items.add(files[j]); }
                            galleryInput.files = dt.files;
                            updateGalleryFromInput();
                        });
                    })(i);
                    wrap.appendChild(img);
                    wrap.appendChild(btn);
                    galleryPreview.appendChild(wrap);
                }
                galleryPreview.classList.remove('d-none');
                if (galleryClear) galleryClear.classList.remove('d-none');
            }

            function updateGalleryFromInput() {
                var files = galleryInput.files;
                renderGalleryPreview(files ? Array.prototype.slice.call(files) : []);
            }

            if (galleryInput) {
                galleryInput.addEventListener('change', updateGalleryFromInput);
            }
            if (galleryClear) {
                galleryClear.addEventListener('click', function () {
                    galleryInput.value = '';
                    updateGalleryFromInput();
                });
            }
        })();
    </script>
    @endpush
@endsection
