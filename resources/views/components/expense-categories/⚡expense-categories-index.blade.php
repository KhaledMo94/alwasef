<?php

use App\Services\ExpensesCategoriesService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function submitSearch(): void
    {
        // Search is driven by wire:model.live.debounce
    }

    public function render()
    {
        $expensesCategoriesService = app(ExpensesCategoriesService::class);
        $expenseCategories = $expensesCategoriesService->paginate(10, [], [], $this->search);

        return view('components.expense-categories.⚡expense-categories-index', compact('expenseCategories'));
    }
};
?>

@php
    $categoryLocales = config('app.expense_category_locales', config('app.dashboard_locales', []));
    if ($categoryLocales === []) {
        $categoryLocales = [
            ['code' => 'en'],
            ['code' => 'ar'],
        ];
    }
@endphp

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Expense categories') }}</h1>
            <p class="text-muted mb-0">{{ __('Search by English or Arabic name or description.') }}</p>
        </div>
        <a href="{{ route('dashboard.expense-categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add expense category') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="#" wire:submit.prevent="submitSearch">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0"
                        placeholder="{{ __('Search…') }}"
                        aria-label="{{ __('Search') }}"
                        wire:key="expense-categories-search"
                        wire:model.live.debounce.400ms="search"
                        autocomplete="off">
                </div>
            </form>
        </div>
    </div>

    @if ($expenseCategories->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 56px;">{{ __('Image') }}</th>
                                <th>{{ __('Name') }}</th>
                                <th class="d-none d-md-table-cell">{{ __('Description') }}</th>
                                <th class="text-end" style="width: 140px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($expenseCategories as $expenseCategory)
                                <tr wire:key="exp-cat-{{ $expenseCategory->id }}">
                                    <td>
                                        @if ($expenseCategory->image)
                                            <img src="{{ $expenseCategory->image }}" alt="" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 50px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @foreach ($categoryLocales as $locale)
                                            <span class="badge bg-primary text-uppercase">{{ $locale['code'] }}</span>
                                            <a href="{{ route('dashboard.expense-categories.show', $expenseCategory) }}" class="fw-semibold text-decoration-none text-dark">
                                                {{ $expenseCategory->getTranslation('name', $locale['code']) }}
                                            </a>
                                            @if (! $loop->last)
                                                <br>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="d-none d-md-table-cell text-muted small">
                                        @foreach ($categoryLocales as $locale)
                                            <span class="badge bg-secondary text-uppercase">{{ $locale['code'] }}</span>
                                            {{ \Illuminate\Support\Str::limit($expenseCategory->getTranslation('description', $locale['code']) ?? '', 80) }}
                                            @if (! $loop->last)
                                                <br>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.expense-categories.show', $expenseCategory) }}" class="btn btn-outline-secondary" title="{{ __('View') }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.expense-categories.edit', $expenseCategory) }}" class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" title="{{ __('Delete') }}" data-bs-toggle="modal" data-bs-target="#deleteExpenseCatModal-{{ $expenseCategory->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        <form action="{{ route('dashboard.expense-categories.destroy', $expenseCategory) }}" method="POST" class="d-none" id="delete-expense-cat-form-{{ $expenseCategory->id }}">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <div class="modal fade" id="deleteExpenseCatModal-{{ $expenseCategory->id }}" tabindex="-1" aria-labelledby="deleteExpenseCatModalLabel-{{ $expenseCategory->id }}" aria-hidden="true" wire:ignore>
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteExpenseCatModalLabel-{{ $expenseCategory->id }}">{{ __('Delete expense category') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {{ __('Are you sure you want to delete this expense category? This action cannot be undone.') }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                        <button type="submit" form="delete-expense-cat-form-{{ $expenseCategory->id }}" class="btn btn-danger">{{ __('Delete') }}</button>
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
                    <div class="text-muted small">
                        {{ __('Showing :from-:to of :total', ['from' => $expenseCategories->firstItem() ?? 0, 'to' => $expenseCategories->lastItem() ?? 0, 'total' => $expenseCategories->total()]) }}
                    </div>
                    <div>
                        {{ $expenseCategories->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-cash-stack fs-1 text-muted d-block mb-3"></i>
                <h5 class="mb-2">{{ __('No expense categories found') }}</h5>
                <p class="text-muted mb-3">
                    @if ($search !== '')
                        {{ __('Try a different search or clear the search box.') }}
                    @else
                        {{ __('Create your first expense category.') }}
                    @endif
                </p>
                @if ($search === '')
                    <a href="{{ route('dashboard.expense-categories.create') }}" class="btn btn-primary">{{ __('Add expense category') }}</a>
                @endif
            </div>
        </div>
    @endif
</div>
