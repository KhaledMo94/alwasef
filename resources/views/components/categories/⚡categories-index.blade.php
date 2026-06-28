<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Services\CategoryService;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public string $search = '';

    public function updatingSearch($value): void
    {
        $this->resetPage();
    }

    /**
     * No-op to prevent form submit (Enter key) from causing full page reload.
     */
    public function submitSearch(): void
    {
        // Search is already handled by wire:model.live.debounce
    }

    public function render()
    {
        $categoryService = app(CategoryService::class);
        $categories = $categoryService->paginate(10, [], ['products'], $this->search);

        return view('components.categories.⚡categories-index', compact('categories'));
    }
};
?>

<div>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
            <h1 class="h5 mb-0">{{ __('Categories') }}</h1>
            <span class="text-muted small d-none d-sm-inline">—
                {{ __('View all categories, their names and descriptions.') }}</span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <form class="d-flex" role="search" method="get" action="#" style="min-width: 180px;"
                wire:submit.prevent="submitSearch">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 py-2"><i class="bi bi-search text-muted"></i></span>
                    <input type="text"
                        class="form-control border-start-0 py-2"
                        placeholder="{{ __('Search by name or description') }}"
                        aria-label="{{ __('Search') }}"
                        wire:key="categories-search-input"
                        wire:model.live.debounce.500ms="search"
                        autocomplete="off">
                </div>
            </form>
            <a href="{{ route('dashboard.categories.create') }}" class="btn btn-primary btn-sm flex-shrink-0">
                <i class="bi bi-plus-lg me-1"></i>{{ __('Add Category') }}
            </a>
        </div>
    </div>

    @if ($categories->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">{{ __('Image') }}</th>
                                <th>{{ __('Name') }}</th>
                                <th class="d-none d-md-table-cell">{{ __('Description') }}</th>
                                <th class="text-center" style="width: 100px;">{{ __('Products') }}</th>
                                <th class="text-end" style="width: 140px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>
                                        @if ($category->image)
                                            <img src="{{ $category->image }}" alt="" class="rounded"
                                                style="width: 200px; height: 200px; object-fit: cover;">
                                        @else
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted"
                                                style="width: 200px; height: 200px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @foreach (config('app.application_locales') as $locale)
                                            <span class="badge bg-primary">
                                                {{ __($locale['name']) }}
                                            </span>
                                            <a href="{{ route('dashboard.categories.show', $category) }}"
                                                class="fw-semibold text-decoration-none text-dark">
                                                {{ $category->getTranslation('name', $locale['code']) }}
                                            </a>
                                            @if (!$loop->last)
                                                <br>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="d-none d-md-table-cell text-muted small">
                                        @foreach (config('app.application_locales') as $locale)
                                            <span class="badge bg-primary">
                                                {{ __($locale['name']) }}
                                            </span>
                                            <a href="{{ route('dashboard.categories.show', $category) }}"
                                                class="fw-semibold text-decoration-none text-dark">
                                                {{ $category->getTranslation('description', $locale['code']) }}
                                            </a>
                                            @if (!$loop->last)
                                                <br>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('dashboard.categories.show', $category) }}" class="badge bg-secondary text-decoration-none">
                                            {{ (int) $category->products_count }}
                                        </a>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.categories.show', $category) }}"
                                                class="btn btn-outline-secondary" title="{{ __('View') }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.categories.edit', $category) }}"
                                                class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger"
                                                title="{{ __('Delete') }}" data-bs-toggle="modal"
                                                data-bs-target="#deleteCategoryModal-{{ $category->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        {{-- Delete form + modal per row --}}
                                        <form action="{{ route('dashboard.categories.destroy', $category) }}"
                                            method="POST" class="d-none" id="delete-form-{{ $category->id }}">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <div class="modal fade" id="deleteCategoryModal-{{ $category->id }}"
                                            tabindex="-1"
                                            aria-labelledby="deleteCategoryModalLabel-{{ $category->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="deleteCategoryModalLabel-{{ $category->id }}">
                                                            {{ __('Delete Category') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="{{ __('Close') }}"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {{ __('Are you sure you want to delete this category? This action cannot be undone.') }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                        <button type="submit" form="delete-form-{{ $category->id }}"
                                                            class="btn btn-danger">{{ __('Delete') }}</button>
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
                        {{ __('Showing :from-:to of :total', ['from' => $categories->firstItem() ?? 0, 'to' => $categories->lastItem() ?? 0, 'total' => $categories->total()]) }}
                    </div>
                    <div>
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-folder2-open fs-1 text-muted"></i>
                </div>
                <h5 class="mb-2">{{ __('No categories yet') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('Categories will appear here when you add them.') }}
                </p>
            </div>
        </div>
    @endif
</div>
