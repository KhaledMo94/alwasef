@extends('layouts.dashboard')

@php
    $titleName = $variation->getTranslation('name', app()->getLocale())
        ?: collect(config('app.application_locales', []))
            ->pluck('code')
            ->map(fn ($code) => $variation->getTranslation('name', $code))
            ->filter()
            ->first();
@endphp

@section('title', $titleName ?: __('Variation'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ $titleName ?: __('Variation') }}</h1>
            <p class="text-muted mb-0">{{ __('Variation details and options.') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('dashboard.variations.edit', $variation) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
            </a>
            <a href="{{ route('dashboard.variations.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Content') }}</h5>
                </div>
                <div class="card-body">
                    @foreach (config('app.application_locales', []) as $localeConfig)
                        <div class="border-bottom pb-3 mb-3 @if ($loop->last) border-0 mb-0 pb-0 @endif">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fi fi-{{ $localeConfig['flag'] }}" style="width: 1.25rem; height: 1rem;" aria-hidden="true"></span>
                                <strong>{{ $localeConfig['name'] }}</strong>
                            </div>
                            <p class="mb-2">
                                <span class="text-muted">{{ __('Name') }}</span><br>
                                <span class="fw-medium">{{ $variation->getTranslation('name', $localeConfig['code']) ?: '—' }}</span>
                            </p>
                            <p class="mb-0">
                                <span class="text-muted">{{ __('Description') }}</span><br>
                                <span class="small">{{ $variation->getTranslation('description', $localeConfig['code']) ?: '—' }}</span>
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('Options') }}</h5>
                    <span class="badge bg-light text-dark border">{{ $variation->options_count ?? $variation->options->count() }}</span>
                </div>
                <div class="card-body p-0">
                    @if ($variation->options->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 60px;">#</th>
                                        @foreach (config('app.application_locales', []) as $localeConfig)
                                            <th>
                                                <span class="fi fi-{{ $localeConfig['flag'] }} me-1" aria-hidden="true"></span>
                                                {{ $localeConfig['name'] }}
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($variation->options as $option)
                                        <tr>
                                            <td class="text-muted font-monospace">{{ $option->id }}</td>
                                            @foreach (config('app.application_locales', []) as $localeConfig)
                                                <td @if (in_array($localeConfig['code'], ['ar', 'ur'], true)) dir="rtl" @endif>
                                                    {{ $option->getTranslation('name', $localeConfig['code']) ?: '—' }}
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            {{ __('No options defined yet.') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Metadata') }}</h5>
                </div>
                <div class="card-body small">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">{{ __('ID') }}</dt>
                        <dd class="col-sm-8 mb-2 font-monospace">{{ $variation->id }}</dd>

                        <dt class="col-sm-4 text-muted">{{ __('Options count') }}</dt>
                        <dd class="col-sm-8 mb-2">{{ $variation->options_count ?? $variation->options->count() }}</dd>

                        <dt class="col-sm-4 text-muted">{{ __('Created') }}</dt>
                        <dd class="col-sm-8 mb-2">
                            <time datetime="{{ $variation->created_at?->toIso8601String() }}">
                                {{ $variation->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}
                            </time>
                            <span class="text-muted">({{ $variation->created_at?->diffForHumans() }})</span>
                        </dd>

                        <dt class="col-sm-4 text-muted">{{ __('Updated') }}</dt>
                        <dd class="col-sm-8 mb-2">
                            <time datetime="{{ $variation->updated_at?->toIso8601String() }}">
                                {{ $variation->updated_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}
                            </time>
                            <span class="text-muted">({{ $variation->updated_at?->diffForHumans() }})</span>
                        </dd>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm border-danger">
                <div class="card-body">
                    <form action="{{ route('dashboard.variations.destroy', $variation) }}" method="POST" class="mb-0" id="delete-variation-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteVariationModal">
                            <i class="bi bi-trash me-1"></i> {{ __('Delete variation') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteVariationModal" tabindex="-1" aria-labelledby="deleteVariationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteVariationModalLabel">{{ __('Delete variation') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body">
                    {{ __('Are you sure you want to delete this variation and all its options? This action cannot be undone.') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" form="delete-variation-form" class="btn btn-danger">{{ __('Delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
@endpush
