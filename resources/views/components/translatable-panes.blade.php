@php
    $locales = (isset($locales) && is_array($locales) && count($locales) > 0)
        ? $locales
        : config('app.application_locales', []);
    $model = $model ?? null;
    $nameLabel = $nameLabel ?? __('Name');
    $descriptionLabel = $descriptionLabel ?? __('Description');
    $first = true;
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
@endpush

@if (count($locales) > 0)
    <div class="translatable-panes row g-3">
        {{-- Vertical nav: one tab per locale with flag + name --}}
        <div class="col-12 col-md-4 col-lg-3">
            <div class="nav flex-column nav-pills" id="locale-tabs" role="tablist">
                @foreach ($locales as $index => $locale)
                    <button class="nav-link {{ $first ? 'active' : '' }} d-flex align-items-center gap-2 text-start"
                        id="locale-{{ $locale['code'] }}-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#locale-{{ $locale['code'] }}-pane"
                        type="button"
                        role="tab"
                        aria-controls="locale-{{ $locale['code'] }}-pane"
                        aria-selected="{{ $first ? 'true' : 'false' }}">
                        <span class="fi fi-{{ $locale['flag'] }} rounded overflow-hidden" style="width: 1.25rem; height: 1rem;" aria-hidden="true"></span>
                        <span>{{ $locale['name'] }}</span>
                    </button>
                    @php $first = false; @endphp
                @endforeach
            </div>
        </div>

        {{-- Tab panes: name + description for each locale --}}
        <div class="col-12 col-md-8 col-lg-9">
            <div class="tab-content" id="locale-panes">
                @php $first = true; @endphp
                @foreach ($locales as $locale)
                    <div class="tab-pane fade {{ $first ? 'show active' : '' }}"
                        id="locale-{{ $locale['code'] }}-pane"
                        role="tabpanel"
                        aria-labelledby="locale-{{ $locale['code'] }}-tab">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-transparent border-0 py-2 d-flex align-items-center gap-2">
                                <span class="fi fi-{{ $locale['flag'] }}" style="width: 1.25rem; height: 1rem;" aria-hidden="true"></span>
                                <span class="fw-semibold">{{ $locale['name'] }}</span>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label" for="name-{{ $locale['code'] }}">{{ $nameLabel }}</label>
                                    <input type="text"
                                        name="name[{{ $locale['code'] }}]"
                                        id="name-{{ $locale['code'] }}"
                                        class="form-control @error('name.'.$locale['code']) is-invalid @enderror"
                                        value="{{ old('name.'.$locale['code'], $model?->getTranslation('name', $locale['code'])) }}"
                                        placeholder="{{ $nameLabel }} ({{ $locale['name'] }})">
                                    @error('name.'.$locale['code'])
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-0">
                                    <label class="form-label" for="description-{{ $locale['code'] }}">{{ $descriptionLabel }}</label>
                                    <textarea name="description[{{ $locale['code'] }}]"
                                        id="description-{{ $locale['code'] }}"
                                        class="form-control @error('description.'.$locale['code']) is-invalid @enderror"
                                        rows="4"
                                        placeholder="{{ $descriptionLabel }} ({{ $locale['name'] }})">{{ old('description.'.$locale['code'], $model?->getTranslation('description', $locale['code'])) }}</textarea>
                                    @error('description.'.$locale['code'])
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    @php $first = false; @endphp
                @endforeach
            </div>
        </div>
    </div>
@endif
