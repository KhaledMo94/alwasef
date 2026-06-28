@extends('layouts.dashboard')

@section('title', __('Edit Product'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Edit Product') }}</h1>
            <p class="text-muted mb-0">{{ __('Update name, description and details.') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.products.show', $product) }}" class="btn btn-outline-secondary">{{ __('View') }}</a>
            <a href="{{ route('dashboard.products.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}</a>
        </div>
    </div>

    <form action="{{ route('dashboard.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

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
                @include('components.translatable-panes', ['model' => $product])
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
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->getTranslation('name', app()->getLocale()) ?: $cat->getTranslation('name', config('app.fallback_locale')) }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Status') }}</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                            <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Purchase price') }}</label>
                        <input type="number" name="purchase_price" class="form-control" step="0.01" min="0" value="{{ old('purchase_price', $product->purchase_price) }}">
                        @error('purchase_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Default price') }}</label>
                        <input type="number" name="default_price" class="form-control" step="0.01" min="0" value="{{ old('default_price', $product->default_price) }}">
                        @error('default_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('Alert quantity') }}</label>
                        <input type="number" name="alert_quantity" class="form-control" min="0" value="{{ old('alert_quantity', $product->alert_quantity) }}" placeholder="{{ __('Optional') }}">
                        @error('alert_quantity')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">{{ __('Image') }}</h5></div>
            <div class="card-body">
                <div id="image-preview-wrap" class="mb-3 {{ $product->getRawOriginal('image') ? '' : 'd-none' }}">
                    <div class="position-relative d-inline-block">
                        <img id="image-preview" src="{{ $product->image ?? '' }}" alt="" class="rounded border" style="max-width: 200px; max-height: 200px; object-fit: cover;">
                        <button type="button" id="image-detach" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" title="{{ __('Remove image') }}" aria-label="{{ __('Remove image') }}">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                    <label class="form-check-label text-danger" for="remove_image">{{ __('Remove current image') }}</label>
                </div>
                <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                <small class="text-muted">{{ __('Leave empty to keep current. Max 2MB.') }}</small>
                @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">{{ __('Gallery images') }}</h5></div>
            <div class="card-body">
                @if ($product->images->isNotEmpty())
                    <p class="small text-muted mb-2">{{ __('Current gallery. Click "Remove" to delete immediately.') }}</p>
                    <div class="d-flex flex-wrap gap-3 mb-3" id="gallery-current-list">
                        @foreach ($product->images as $img)
                            <div class="position-relative d-inline-block gallery-image-item" data-image-id="{{ $img->id }}"
                                data-delete-url="{{ route('dashboard.products.images.destroy', [$product, $img]) }}">
                                <img src="{{ $img->image }}" alt="" class="rounded border" style="width: 80px; height: 80px; object-fit: cover;">
                                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-0 rounded-circle p-0 d-flex align-items-center justify-content-center gallery-remove-btn" style="width: 22px; height: 22px; font-size: 0.75rem;" title="{{ __('Remove') }}" aria-label="{{ __('Remove') }}">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
                <p class="small text-muted mb-2">{{ __('Add new images') }}</p>
                <div id="gallery-preview-wrap" class="d-flex flex-wrap gap-2 mb-3 d-none"></div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <input type="file" name="images[]" id="gallery-images" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" multiple style="max-width: 300px;">
                    <button type="button" id="gallery-clear" class="btn btn-outline-secondary btn-sm d-none">{{ __('Clear selection') }}</button>
                </div>
                <small class="text-muted d-block mt-1">{{ __('Max 2MB each.') }}</small>
                @error('images.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('dashboard.products.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> {{ __('Update') }}</button>
        </div>
    </form>

    @push('scripts')
    <script>
        (function () {
            var input = document.getElementById('image');
            var wrap = document.getElementById('image-preview-wrap');
            var preview = document.getElementById('image-preview');
            var detachBtn = document.getElementById('image-detach');
            var removeCheckbox = document.getElementById('remove_image');
            var currentUrl = null;
            function revokeUrl() { if (currentUrl) { URL.revokeObjectURL(currentUrl); currentUrl = null; } }
            function showPreview(file) {
                if (!file || !file.type.match(/^image\/(jpeg|png|gif|webp)$/)) return;
                revokeUrl();
                currentUrl = URL.createObjectURL(file);
                preview.src = currentUrl;
                preview.alt = file.name;
                wrap.classList.remove('d-none');
                if (removeCheckbox) removeCheckbox.checked = false;
            }
            function clearImage() {
                revokeUrl();
                preview.src = '';
                wrap.classList.add('d-none');
                if (input) input.value = '';
                if (removeCheckbox) removeCheckbox.checked = true;
            }
            if (input) input.addEventListener('change', function () {
                if (this.files && this.files[0]) showPreview(this.files[0]); else if (!removeCheckbox.checked) clearImage();
            });
            if (detachBtn) detachBtn.addEventListener('click', clearImage);

            // Gallery images preview (new files)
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
                var list = Array.prototype.slice.call(files);
                for (var i = 0; i < list.length; i++) {
                    var file = list[i];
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
                            for (var j = 0; j < list.length; j++) { if (j !== idx) dt.items.add(list[j]); }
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

            // AJAX remove gallery image
            var listEl = document.getElementById('gallery-current-list');
            if (listEl) {
                listEl.addEventListener('click', function (e) {
                    var btn = e.target.closest('.gallery-remove-btn');
                    if (!btn) return;
                    var item = btn.closest('.gallery-image-item');
                    if (!item) return;
                    var url = item.getAttribute('data-delete-url');
                    if (!url) return;
                    if (!confirm('{{ __("Remove this image?") }}')) return;
                    btn.disabled = true;
                    var token = document.querySelector('meta[name="csrf-token"]');
                    var headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
                    if (token) headers['X-CSRF-TOKEN'] = token.getAttribute('content');
                    fetch(url, { method: 'DELETE', headers: headers })
                        .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
                        .then(function (result) {
                            if (result.ok) {
                                item.remove();
                                if (listEl && listEl.querySelectorAll('.gallery-image-item').length === 0) {
                                    listEl.closest('.card-body').querySelector('p.small.text-muted')?.remove();
                                    listEl.remove();
                                }
                            } else {
                                alert(result.data.message || '{{ __("Failed to remove image.") }}');
                                btn.disabled = false;
                            }
                        })
                        .catch(function () {
                            alert('{{ __("Failed to remove image.") }}');
                            btn.disabled = false;
                        });
                });
            }
        })();
    </script>
    @endpush
@endsection
