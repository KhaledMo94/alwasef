@extends('layouts.dashboard')

@section('title', __('Edit expense category'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Edit expense category') }}</h1>
            <p class="text-muted mb-0">{{ __('English and Arabic only.') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.expense-categories.show', $expenseCategory) }}" class="btn btn-outline-secondary">{{ __('View') }}</a>
            <a href="{{ route('dashboard.expense-categories.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
            </a>
        </div>
    </div>

    <form action="{{ route('dashboard.expense-categories.update', $expenseCategory) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0">
                <h5 class="card-title mb-0">
                    <span class="fi fi-gb me-1" aria-hidden="true"></span>
                    {{ __('English') }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="name-en" class="form-label">{{ __('Name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name[en]" id="name-en" value="{{ old('name.en', $expenseCategory->getTranslation('name', 'en')) }}"
                            class="form-control @error('name.en') is-invalid @enderror" required maxlength="255" autocomplete="off">
                        @error('name.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="description-en" class="form-label">{{ __('Description') }}</label>
                        <textarea name="description[en]" id="description-en" rows="4"
                            class="form-control @error('description.en') is-invalid @enderror" maxlength="5000">{{ old('description.en', $expenseCategory->getTranslation('description', 'en')) }}</textarea>
                        @error('description.en')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0">
                <h5 class="card-title mb-0">
                    <span class="fi fi-sa me-1" aria-hidden="true"></span>
                    {{ __('Arabic') }}
                </h5>
            </div>
            <div class="card-body" dir="rtl">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="name-ar" class="form-label">{{ __('Name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name[ar]" id="name-ar" value="{{ old('name.ar', $expenseCategory->getTranslation('name', 'ar')) }}"
                            class="form-control @error('name.ar') is-invalid @enderror" required maxlength="255" autocomplete="off">
                        @error('name.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="description-ar" class="form-label">{{ __('Description') }}</label>
                        <textarea name="description[ar]" id="description-ar" rows="4"
                            class="form-control @error('description.ar') is-invalid @enderror" maxlength="5000">{{ old('description.ar', $expenseCategory->getTranslation('description', 'ar')) }}</textarea>
                        @error('description.ar')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0">
                <h5 class="card-title mb-0">{{ __('Image') }}</h5>
            </div>
            <div class="card-body">
                <div id="image-preview-wrap" class="mb-3 {{ $expenseCategory->getRawOriginal('image') ? '' : 'd-none' }}">
                    <div class="position-relative d-inline-block">
                        <img id="image-preview" src="{{ $expenseCategory->image ?? '' }}" alt="" class="rounded border" style="max-width: 200px; max-height: 200px; object-fit: cover;">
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
                <small class="text-muted">{{ __('PNG, JPG, GIF or WebP. Max 2MB. Leave empty to keep current.') }}</small>
                @error('image')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('dashboard.expense-categories.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> {{ __('Update') }}
            </button>
        </div>
    </form>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
    @endpush

    @push('scripts')
    <script>
        (function () {
            var input = document.getElementById('image');
            var wrap = document.getElementById('image-preview-wrap');
            var preview = document.getElementById('image-preview');
            var detachBtn = document.getElementById('image-detach');
            var removeCheckbox = document.getElementById('remove_image');
            var currentUrl = null;

            function revokeUrl() {
                if (currentUrl) {
                    URL.revokeObjectURL(currentUrl);
                    currentUrl = null;
                }
            }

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

            if (input) {
                input.addEventListener('change', function () {
                    if (this.files && this.files[0]) showPreview(this.files[0]);
                    else if (!document.getElementById('remove_image').checked) clearImage();
                });
            }
            if (detachBtn) {
                detachBtn.addEventListener('click', function () {
                    clearImage();
                });
            }
        })();
    </script>
    @endpush
@endsection
