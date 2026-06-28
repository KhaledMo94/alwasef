@extends('layouts.dashboard')

@section('title', __('Add Hotel'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Add Hotel') }}</h1>
            <p class="text-muted mb-0">
                {{ __('Create a new hotel with name and description in each language.') }}
            </p>
        </div>
        <a href="{{ route('dashboard.hotels.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
        </a>
    </div>

    <form action="{{ route('dashboard.hotels.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger small mb-3">
                <div class="fw-semibold mb-1">{{ __('Please fix the following fields:') }}</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-1">{{ __('Hotel content') }}</h5>
                <p class="text-muted small mb-0">
                    {{ __('Name and description for each language.') }}
                </p>
            </div>
            <div class="card-body">
                @include('components.translatable-panes')
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0">
                <h5 class="card-title mb-0">{{ __('Details') }}</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label">{{ __('Status') }}</label>
                        <select name="status" id="status" class="form-select">
                            <option value="active">{{ __('Active') }}</option>
                            <option value="inactive">{{ __('Inactive') }}</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="address" class="form-label">{{ __('Address') }}</label>
                        <input type="text" name="address" id="address" class="form-control" value="{{ old('address') }}" maxlength="500" placeholder="{{ __('Address') }}">
                        @error('address')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="phone" class="form-label">{{ __('Phone') }}</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" maxlength="50" placeholder="{{ __('Phone') }}">
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label">{{ __('Email') }}</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" maxlength="255" placeholder="{{ __('Email') }}">
                        @error('email')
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
                @error('image')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('dashboard.hotels.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> {{ __('Save') }}
            </button>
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
            }

            function clearImage() {
                revokeUrl();
                preview.src = '';
                wrap.classList.add('d-none');
                if (input) input.value = '';
            }

            if (input) {
                input.addEventListener('change', function () {
                    if (this.files && this.files[0]) showPreview(this.files[0]);
                    else clearImage();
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
