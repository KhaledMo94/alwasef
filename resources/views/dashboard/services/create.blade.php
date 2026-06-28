@extends('layouts.dashboard')

@section('title', __('Add Service'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Add Service') }}</h1>
            <p class="text-muted mb-0">{{ __('Create a new service with name and description in each language.') }}</p>
        </div>
        <a href="{{ route('dashboard.services.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
        </a>
    </div>

    <form action="{{ route('dashboard.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger small mb-3">
                <div class="fw-semibold mb-1">{{ __('Please fix the following fields:') }}</div>
                <ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-1">{{ __('Service content') }}</h5>
                <p class="text-muted small mb-0">{{ __('Name and description for each language.') }}</p>
            </div>
            <div class="card-body">
                @include('components.translatable-panes')
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">{{ __('Details') }}</h5></div>
            <div class="card-body">
                @if ($serviceCategories->isEmpty())
                    <div class="alert alert-warning mb-0">{{ __('Create a service category first before adding a service.') }}</div>
                @else
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Service category') }} <span class="text-danger">*</span></label>
                        <select name="service_category_id" class="form-select" required>
                            @foreach ($serviceCategories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) old('service_category_id', $selectedCategoryId) === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->getTranslation('name', app()->getLocale()) ?: $cat->getTranslation('name', config('app.fallback_locale')) }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_category_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Status') }}</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                        </select>
                    </div>
                </div>
                @endif
            </div>
        </div>

        @if ($serviceCategories->isNotEmpty())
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
            <a href="{{ route('dashboard.services.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            @if ($serviceCategories->isNotEmpty())
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> {{ __('Save') }}</button>
            @endif
        </div>
        @endif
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
                    var w = document.createElement('div');
                    w.className = 'position-relative d-inline-block';
                    var img = document.createElement('img');
                    img.src = url;
                    img.className = 'rounded border';
                    img.style.cssText = 'width: 64px; height: 64px; object-fit: cover;';
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 m-0 rounded-circle p-0';
                    btn.style.cssText = 'width: 20px; height: 20px; font-size: 0.7rem;';
                    btn.innerHTML = '&times;';
                    (function (idx, list) {
                        btn.addEventListener('click', function () {
                            var dt = new DataTransfer();
                            for (var j = 0; j < list.length; j++) { if (j !== idx) dt.items.add(list[j]); }
                            galleryInput.files = dt.files;
                            updateGalleryFromInput();
                        });
                    })(i, Array.prototype.slice.call(files));
                    w.appendChild(img);
                    w.appendChild(btn);
                    galleryPreview.appendChild(w);
                }
                galleryPreview.classList.remove('d-none');
                if (galleryClear) galleryClear.classList.remove('d-none');
            }
            function updateGalleryFromInput() {
                var files = galleryInput.files;
                renderGalleryPreview(files ? Array.prototype.slice.call(files) : []);
            }
            if (galleryInput) galleryInput.addEventListener('change', updateGalleryFromInput);
            if (galleryClear) galleryClear.addEventListener('click', function () { galleryInput.value = ''; updateGalleryFromInput(); });
        })();
    </script>
    @endpush
@endsection
