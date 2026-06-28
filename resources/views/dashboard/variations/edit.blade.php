@extends('layouts.dashboard')

@section('title', __('Edit variation'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Edit variation') }}</h1>
            <p class="text-muted mb-0">{{ __('Update the variation type and manage its options.') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.variations.show', $variation) }}" class="btn btn-outline-secondary">{{ __('View') }}</a>
            <a href="{{ route('dashboard.variations.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
            </a>
        </div>
    </div>

    <form action="{{ route('dashboard.variations.update', $variation) }}" method="POST">
        @csrf
        @method('PUT')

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
                <h5 class="card-title mb-1">{{ __('Variation content') }}</h5>
                <p class="text-muted small mb-0">{{ __('Name and description for each language.') }}</p>
            </div>
            <div class="card-body">
                @include('components.translatable-panes', ['model' => $variation])
            </div>
        </div>

        @php
            $localeCodes = collect(config('app.application_locales', []))->pluck('code')->filter()->values();
            $options = old('options', $variation->options->map(function ($option) use ($localeCodes) {
                $name = [];
                foreach ($localeCodes as $code) {
                    $name[$code] = $option->getTranslation('name', $code);
                }

                return [
                    'id' => $option->id,
                    'name' => $name,
                ];
            })->values()->all());
        @endphp

        @include('dashboard.variations._options-form', ['options' => $options])

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('dashboard.variations.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> {{ __('Update') }}
            </button>
        </div>
    </form>
@endsection
