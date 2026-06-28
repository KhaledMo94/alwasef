@extends('layouts.dashboard')

@section('title', __('Import opening stock'))

@section('content')
    @php
        $locale = app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Import opening stock') }}</h1>
            <p class="text-muted mb-0">{{ __('Download the Excel template, fill products and quantities, then choose a hotel and upload the file.') }}</p>
        </div>
        <a href="{{ route('dashboard.open-stocks.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Opening stocks') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Excel template') }}</h2>
            <p class="mb-3">{{ __('The template includes a product dropdown (active products) and a column for opening stock quantity.') }}</p>
            <a href="{{ route('dashboard.open-stocks.import-template') }}" class="btn btn-primary">
                <i class="bi bi-download me-1"></i> {{ __('Download import template') }}
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Upload import file') }}</h2>
            <p class="text-muted small mb-4">{{ __('Excel (.xlsx or .xls), maximum size 5 MB. Rows are validated before any data is saved.') }}</p>

            @if ($hotels->isEmpty())
                <div class="alert alert-warning mb-4" role="alert">
                    {{ __('No active hotels are available. Add or activate a hotel before importing.') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <div class="fw-semibold mb-2">{{ __('Please fix the following:') }}</div>
                    <ul class="mb-0 small ps-3">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('dashboard.open-stocks.import.store') }}" method="post" enctype="multipart/form-data" class="row g-3">
                @csrf
                <div class="col-12 col-md-6">
                    <label for="hotel_id" class="form-label">{{ __('Hotel') }} <span class="text-danger">*</span></label>
                    <select name="hotel_id" id="hotel_id" class="form-select @error('hotel_id') is-invalid @enderror" required>
                        <option value="" disabled {{ old('hotel_id') ? '' : 'selected' }}>{{ __('Select hotel') }}</option>
                        @foreach ($hotels as $hotel)
                            @php
                                $hotelName = $hotel->getTranslation('name', $locale)
                                    ?: $hotel->getTranslation('name', $fallback)
                                    ?: ('#'.$hotel->id);
                            @endphp
                            <option value="{{ $hotel->id }}" @selected((string) old('hotel_id') === (string) $hotel->id)>{{ $hotelName }}</option>
                        @endforeach
                    </select>
                    @error('hotel_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="import_file" class="form-label">{{ __('Excel file') }} <span class="text-danger">*</span></label>
                    <input type="file" name="file" id="import_file" class="form-control @error('file') is-invalid @enderror" accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel" required>
                    @error('file')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success" @disabled($hotels->isEmpty())>
                        <i class="bi bi-cloud-upload me-1"></i> {{ __('Validate and import') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
