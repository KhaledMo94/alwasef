@extends('layouts.dashboard')

@section('title', __('Edit Banner'))

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
            padding-left: 12px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }
        .select2-result-item {
            display: flex;
            align-items: center;
            padding: 5px;
        }
        .select2-result-item img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 10px;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Edit Banner') }}</h1>
            <p class="text-muted mb-0">
                {{ __('Update name, description and image for each language.') }}
            </p>
        </div>
        <a href="{{ route('dashboard.banners.index') }}" class="btn btn-outline-secondary px-3">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
        </a>
    </div>

    <form action="{{ route('dashboard.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-1">{{ __('Banner Content') }}</h5>
                <p class="text-muted small mb-0">{{ __('Name and description for each language.') }}</p>
            </div>
            <div class="card-body">
                @include('components.translatable-panes', [
                    'model' => $banner,
                    'nameLabel' => __('Title'),
                    'descriptionLabel' => __('Description')
                ])
            </div>
        </div>

        <div class="row g-4 mb-4">
            {{-- Image --}}
            <div class="col-md-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h5 class="card-title mb-0">{{ __('Image') }}</h5>
                    </div>
                    <div class="card-body">
                        <div id="image-preview-wrap" class="mb-3 {{ $banner->getRawOriginal('image') ? '' : 'd-none' }}">
                            <div class="position-relative d-inline-block shadow-sm rounded overflow-hidden">
                                <img id="image-preview" src="{{ $banner->image ?? '' }}" alt="" class="rounded border" style="max-width: 100%; max-height: 250px; object-fit: cover;">
                                <button type="button" id="image-detach" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle p-0 d-flex align-items-center justify-content-center border-0 shadow" style="width: 28px; height: 28px;" title="{{ __('Remove image') }}" aria-label="{{ __('Remove image') }}">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-check mb-3 {{ $banner->getRawOriginal('image') ? '' : 'd-none' }}" id="remove-image-check">
                            <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                            <label class="form-check-label text-danger" for="remove_image">{{ __('Remove current image') }}</label>
                        </div>

                        <div class="upload-area border-dashed rounded p-4 text-center mb-2 bg-light">
                            <i class="bi bi-cloud-upload fs-1 text-muted d-block mb-2"></i>
                            <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                            <small class="text-muted d-block mt-2">{{ __('PNG, JPG, GIF or WebP. Max 2MB. Leave empty to keep current.') }}</small>
                        </div>
                        @error('image')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Status --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h5 class="card-title mb-0">{{ __('Settings') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">{{ __('Status') }}</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="active" {{ old('status', $banner->status) === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                <option value="inactive" {{ old('status', $banner->status) === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">{{ __('Active banners are shown on the platform.') }}</small>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <label for="bannerable_type" class="form-label fw-bold">{{ __('Link Type') }}</label>
                            <select name="bannerable_type" id="bannerable_type" class="form-select @error('bannerable_type') is-invalid @enderror">
                                <option value="">{{ __('None (No link)') }}</option>
                                <option value="App\Models\Product" {{ old('bannerable_type', $banner->bannerable_type) === 'App\Models\Product' ? 'selected' : '' }}>{{ __('Product') }}</option>
                                <option value="App\Models\Service" {{ old('bannerable_type', $banner->bannerable_type) === 'App\Models\Service' ? 'selected' : '' }}>{{ __('Service') }}</option>
                            </select>
                            @error('bannerable_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="bannerable_id_wrap" class="mb-3 {{ old('bannerable_type', $banner->bannerable_type) ? '' : 'd-none' }}">
                            <label for="bannerable_id" class="form-label fw-bold">{{ __('Linked Item') }}</label>
                            <select name="bannerable_id" id="bannerable_id" class="form-control @error('bannerable_id') is-invalid @enderror">
                                <option value="">{{ __('Select an item') }}</option>
                                @if($banner->bannerable)
                                    <option value="{{ $banner->bannerable_id }}" selected>{{ $banner->bannerable->name }}</option>
                                @endif
                            </select>
                            @error('bannerable_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('dashboard.banners.index') }}" class="btn btn-outline-secondary px-4">{{ __('Cancel') }}</a>
            <button type="submit" class="btn btn-primary px-5">
                <i class="bi bi-save me-1"></i> {{ __('Update Banner') }}
            </button>
        </div>
    </form>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            // Image Preview logic
            var input = document.getElementById('image');
            var wrap = document.getElementById('image-preview-wrap');
            var preview = document.getElementById('image-preview');
            var detachBtn = document.getElementById('image-detach');
            var removeCheckbox = document.getElementById('remove_image');
            var removeCheckWrap = document.getElementById('remove-image-check');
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
                if (removeCheckbox) {
                    removeCheckbox.checked = true;
                    removeCheckWrap.classList.remove('d-none');
                }
            }

            if (input) {
                input.addEventListener('change', function () {
                    if (this.files && this.files[0]) showPreview(this.files[0]);
                    else if (removeCheckbox && !removeCheckbox.checked) clearImage();
                });
            }
            if (detachBtn) {
                detachBtn.addEventListener('click', function () {
                    clearImage();
                });
            }

            // Select2 AJAX Search Logic
            const $typeSelect = $('#bannerable_type');
            const $idSelect = $('#bannerable_id');
            const $idWrap = $('#bannerable_id_wrap');

            function formatResult(repo) {
                if (repo.loading) return repo.text;
                var markup = "<div class='select2-result-item'>" +
                    (repo.image ? "<img src='" + repo.image + "' />" : "") +
                    "<span>" + repo.text + "</span></div>";
                return markup;
            }

            function formatSelection(repo) {
                return repo.text;
            }

            $idSelect.select2({
                ajax: {
                    url: "{{ route('dashboard.search-items') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term,
                            type: $typeSelect.val(),
                            page: params.page
                        };
                    },
                    processResults: function (data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.results,
                            pagination: {
                                more: data.pagination.more
                            }
                        };
                    },
                    cache: true
                },
                placeholder: "{{ __('Select an item') }}",
                minimumInputLength: 0,
                templateResult: formatResult,
                templateSelection: formatSelection,
                escapeMarkup: function (m) { return m; },
                width: '100%',
                dir: "{{ \Illuminate\Support\Str::startsWith(app()->getLocale(), 'ar') ? 'rtl' : 'ltr' }}"
            });

            $typeSelect.on('change', function () {
                const type = $(this).val();
                if (type) {
                    $idWrap.removeClass('d-none');
                    $idSelect.val(null).trigger('change');
                } else {
                    $idWrap.addClass('d-none');
                    $idSelect.val(null).trigger('change');
                }
            });
        });
    </script>
    @endpush
@endsection
