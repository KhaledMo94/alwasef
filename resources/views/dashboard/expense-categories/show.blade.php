@extends('layouts.dashboard')

@php
    $titleName = $expenseCategory->getTranslation('name', app()->getLocale())
        ?: $expenseCategory->getTranslation('name', 'en')
        ?: $expenseCategory->getTranslation('name', 'ar');
@endphp

@section('title', $titleName ?: __('Expense category'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ $titleName ?: __('Expense category') }}</h1>
            <p class="text-muted mb-0">{{ __('Details and metadata.') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('dashboard.expense-categories.edit', $expenseCategory) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
            </a>
            <a href="{{ route('dashboard.expense-categories.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Content') }}</h5>
                    <p class="text-muted small mb-0">{{ __('English & Arabic') }}</p>
                </div>
                <div class="card-body">
                    @foreach (config('app.expense_category_locales', []) as $localeConfig)
                        <div class="border-bottom pb-3 mb-3 @if ($loop->last) border-0 mb-0 pb-0 @endif">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fi fi-{{ $localeConfig['flag'] }}" style="width: 1.25rem; height: 1rem;" aria-hidden="true"></span>
                                <strong>{{ $localeConfig['name'] }}</strong>
                            </div>
                            <p class="mb-2"><span class="text-muted">{{ __('Name') }}</span><br>
                                <span class="fw-medium">{{ $expenseCategory->getTranslation('name', $localeConfig['code']) ?: '—' }}</span>
                            </p>
                            <p class="mb-0"><span class="text-muted">{{ __('Description') }}</span><br>
                                <span class="small">{{ $expenseCategory->getTranslation('description', $localeConfig['code']) ?: '—' }}</span>
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Image') }}</h5>
                </div>
                <div class="card-body text-center">
                    @if ($expenseCategory->image)
                        <img src="{{ $expenseCategory->image }}" alt="" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;">
                    @else
                        <div class="py-4 bg-light rounded">
                            <i class="bi bi-image text-muted fs-1"></i>
                            <p class="text-muted small mt-2 mb-0">{{ __('No image') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">{{ __('Metadata') }}</h5>
                </div>
                <div class="card-body small">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">{{ __('ID') }}</dt>
                        <dd class="col-sm-8 mb-2 font-monospace">{{ $expenseCategory->id }}</dd>

                        <dt class="col-sm-4 text-muted">{{ __('Created') }}</dt>
                        <dd class="col-sm-8 mb-2">
                            <time datetime="{{ $expenseCategory->created_at?->toIso8601String() }}">
                                {{ $expenseCategory->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}
                            </time>
                            <span class="text-muted">({{ $expenseCategory->created_at?->diffForHumans() }})</span>
                        </dd>

                        <dt class="col-sm-4 text-muted">{{ __('Updated') }}</dt>
                        <dd class="col-sm-8 mb-2">
                            <time datetime="{{ $expenseCategory->updated_at?->toIso8601String() }}">
                                {{ $expenseCategory->updated_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}
                            </time>
                            <span class="text-muted">({{ $expenseCategory->updated_at?->diffForHumans() }})</span>
                        </dd>

                        <dt class="col-sm-4 text-muted">{{ __('Image path') }}</dt>
                        <dd class="col-sm-8 mb-2 font-monospace text-break">
                            {{ $expenseCategory->getRawOriginal('image') ?: '—' }}
                        </dd>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm border-danger">
                <div class="card-body">
                    <form action="{{ route('dashboard.expense-categories.destroy', $expenseCategory) }}" method="POST" class="mb-0" id="delete-expense-category-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteExpenseCategoryModal">
                            <i class="bi bi-trash me-1"></i> {{ __('Delete expense category') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteExpenseCategoryModal" tabindex="-1" aria-labelledby="deleteExpenseCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteExpenseCategoryModalLabel">{{ __('Delete expense category') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body">
                    {{ __('Are you sure you want to delete this expense category? This action cannot be undone.') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" form="delete-expense-category-form" class="btn btn-danger">{{ __('Delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
@endpush
