<?php

use App\Models\Category;
use App\Services\ProductService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public string $search = '';

    /** @var string Empty string = all categories, otherwise category id */
    public string $categoryId = '';

    /** @var string '' = all, 'active', 'inactive' */
    public string $status = '';

    public function updatingSearch($value): void
    {
        $this->resetPage();
    }

    public function updatingCategoryId($value): void
    {
        $this->resetPage();
    }

    public function updatingStatus($value): void
    {
        $this->resetPage();
    }

    public function submitSearch(): void
    {
        // No-op: search and filters are handled by wire:model.live
    }

    public function render()
    {
        $productService = app(ProductService::class);
        $categoryIdFilter = $this->categoryId !== '' ? (int) $this->categoryId : null;
        $statusFilter = $this->status !== '' ? $this->status : null;
        $products = $productService->paginate(10, ['category'], [], $this->search, $categoryIdFilter, $statusFilter);
        $categories = Category::query()->orderBy('searchable_name')->get();

        return view('components.products.⚡product-index', compact('products', 'categories'));
    }
};
?>

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Products') }}</h1>
            <p class="text-muted mb-0">{{ __('Manage your products.') }}</p>
        </div>
        <a href="{{ route('dashboard.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add Product') }}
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
                                wire:key="products-search-input"
                                wire:model.live.debounce.500ms="search"
                                autocomplete="off">
                        </div>
                    </div>
                    <div class="col-md-6 col-lg">
                        <select class="form-select" wire:model.live="categoryId" aria-label="{{ __('Category') }}">
                            <option value="">{{ __('All categories') }}</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->getTranslation('name', app()->getLocale()) ?: $cat->getTranslation('name', config('app.fallback_locale')) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-lg">
                        <select class="form-select" wire:model.live="status" aria-label="{{ __('Activity') }}">
                            <option value="">{{ __('All statuses') }}</option>
                            <option value="active">{{ __('Active') }}</option>
                            <option value="inactive">{{ __('Inactive') }}</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($products->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-box-seam fs-1"></i>
                    <p class="mb-2 mt-2">{{ __('No products yet.') }}</p>
                    <a href="{{ route('dashboard.products.create') }}" class="btn btn-primary">{{ __('Add your first product') }}</a>
                </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">{{ __('Image') }}</th>
                            <th>{{ __('Name') }}</th>
                            <th class="d-none d-md-table-cell">{{ __('Category') }}</th>
                            <th class="d-none d-md-table-cell text-end">{{ __('Default Price') }}</th>
                            <th class="d-none d-md-table-cell text-end">{{ __('Purchase Price') }}</th>
                            <th class="text-center">{{ __('Status') }}</th>
                            <th class="text-end" style="width: 140px;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    @if ($product->image ?? null)
                                        <img src="{{ $product->image }}" alt="" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 50px;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('dashboard.products.show', $product) }}"
                                        class="fw-semibold text-decoration-none text-dark">
                                        {{ $product->getTranslation('name', app()->getLocale()) ?: $product->getTranslation('name', config('app.fallback_locale')) }}
                                    </a>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    @if ($product->category)
                                        <a href="{{ route('dashboard.categories.show', $product->category) }}"
                                            class="text-muted text-decoration-none">
                                            {{ $product->category->getTranslation('name', app()->getLocale()) }}
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="d-none d-md-table-cell text-end">
                                    {{ number_format($product->default_price ?? 0, 2) }}</td>
                                <td class="d-none d-md-table-cell text-end text-muted">
                                    {{ number_format($product->purchase_price ?? 0, 2) }}</td>
                                <td class="text-center">
                                    <span
                                        class="badge {{ ($product->status ?? '') === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $product->status === 'active' ? __('Active') : __('Inactive') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('dashboard.products.show', $product) }}"
                                            class="btn btn-outline-secondary" title="{{ __('View') }}"><i
                                                class="bi bi-eye"></i></a>
                                        <a href="{{ route('dashboard.products.edit', $product) }}"
                                            class="btn btn-outline-primary" title="{{ __('Edit') }}"><i
                                                class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-outline-danger"
                                            title="{{ __('Delete') }}" data-bs-toggle="modal"
                                            data-bs-target="#deleteProductModal-{{ $product->id }}"><i
                                                class="bi bi-trash"></i></button>
                                    </div>
                                    <form action="{{ route('dashboard.products.destroy', $product) }}" method="POST"
                                        class="d-none" id="delete-form-{{ $product->id }}">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <div class="modal fade" id="deleteProductModal-{{ $product->id }}" tabindex="-1" aria-labelledby="deleteProductModalLabel-{{ $product->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteProductModalLabel-{{ $product->id }}">{{ __('Delete Product') }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                                                </div>
                                                <div class="modal-body">
                                                    {{ __('Are you sure you want to delete this product?') }}
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                    <button type="submit" form="delete-form-{{ $product->id }}"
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
            @if ($products->hasPages())
                <div class="card-footer bg-transparent border-0 pt-2">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="text-muted small">
                            {{ __('Showing :from–:to of :total', ['from' => $products->firstItem() ?? 0, 'to' => $products->lastItem() ?? 0, 'total' => $products->total()]) }}
                        </div>
                        <div>{{ $products->links() }}</div>
                    </div>
                </div>
            @endif
            @endif
        </div>
    </div>
</div>
