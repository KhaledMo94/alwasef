<?php

use App\Services\ServiceCategoryService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public string $search = '';

    public function updatingSearch($value): void
    {
        $this->resetPage();
    }

    public function submitSearch(): void
    {
        // Search is handled by wire:model.live.debounce
    }

    public function render()
    {
        $serviceCategoryService = app(ServiceCategoryService::class);
        $serviceCategories = $serviceCategoryService->paginate(10, [], ['services'], $this->search);

        return view('components.service-categories.⚡service-categories-index', compact('serviceCategories'));
    }
};
?>

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Service categories') }}</h1>
            <p class="text-muted mb-0">{{ __('Manage service categories and their translations.') }}</p>
        </div>
        <a href="{{ route('dashboard.service-categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add service category') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="#" wire:submit.prevent="submitSearch">
                <div class="row g-2">
                    <div class="col-12">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" class="form-control border-start-0"
                                placeholder="{{ __('Search by name or description') }}"
                                aria-label="{{ __('Search') }}"
                                wire:key="service-categories-search-input"
                                wire:model.live.debounce.500ms="search"
                                autocomplete="off">
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if ($serviceCategories->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">{{ __('Image') }}</th>
                                <th>{{ __('Name') }}</th>
                                <th class="d-none d-md-table-cell">{{ __('Description') }}</th>
                                <th class="text-center" style="width: 100px;">{{ __('Services') }}</th>
                                <th class="text-end" style="width: 140px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($serviceCategories as $serviceCategory)
                                <tr>
                                    <td>
                                        @if ($serviceCategory->image)
                                            <img src="{{ $serviceCategory->image }}" alt="" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 50px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @foreach (config('app.application_locales') as $locale)
                                            <span class="badge bg-primary">{{ __($locale['name']) }}</span>
                                            <a href="{{ route('dashboard.service-categories.show', $serviceCategory) }}" class="fw-semibold text-decoration-none text-dark">
                                                {{ $serviceCategory->getTranslation('name', $locale['code']) }}
                                            </a>
                                            @if (! $loop->last)
                                                <br>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="d-none d-md-table-cell text-muted small">
                                        @foreach (config('app.application_locales') as $locale)
                                            <span class="badge bg-primary">{{ __($locale['name']) }}</span>
                                            <span>{{ \Illuminate\Support\Str::limit($serviceCategory->getTranslation('description', $locale['code']) ?? '', 80) }}</span>
                                            @if (! $loop->last)
                                                <br>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('dashboard.service-categories.show', $serviceCategory) }}" class="badge bg-secondary text-decoration-none">
                                            {{ (int) $serviceCategory->services_count }}
                                        </a>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.service-categories.show', $serviceCategory) }}" class="btn btn-outline-secondary" title="{{ __('View') }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.service-categories.edit', $serviceCategory) }}" class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" title="{{ __('Delete') }}" data-bs-toggle="modal" data-bs-target="#deleteServiceCategoryModal-{{ $serviceCategory->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        <form action="{{ route('dashboard.service-categories.destroy', $serviceCategory) }}" method="POST" class="d-none" id="delete-service-category-form-{{ $serviceCategory->id }}">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <div class="modal fade" id="deleteServiceCategoryModal-{{ $serviceCategory->id }}" tabindex="-1" aria-labelledby="deleteServiceCategoryModalLabel-{{ $serviceCategory->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteServiceCategoryModalLabel-{{ $serviceCategory->id }}">{{ __('Delete service category') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {{ __('Are you sure you want to delete this service category? This action cannot be undone.') }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                        <button type="submit" form="delete-service-category-form-{{ $serviceCategory->id }}" class="btn btn-danger">{{ __('Delete') }}</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-3">
                <div class="d-flex justify-content-between align-items-center flex-column flex-md-row gap-2">
                    <div class="text-muted extra-small">
                        {{ __('Showing :from-:to of :total', ['from' => $serviceCategories->firstItem() ?? 0, 'to' => $serviceCategories->lastItem() ?? 0, 'total' => $serviceCategories->total()]) }}
                    </div>
                    <div>
                        {{ $serviceCategories->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-bookmarks fs-1 text-muted"></i>
                </div>
                <h5 class="mb-2">{{ __('No service categories yet') }}</h5>
                <p class="text-muted mb-3">{{ __('Service categories will appear here when you add them.') }}</p>
                <a href="{{ route('dashboard.service-categories.create') }}" class="btn btn-primary">{{ __('Add service category') }}</a>
            </div>
        </div>
    @endif
</div>
