<?php

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public int $categoryId;

    public function mount(int $categoryId): void
    {
        $this->categoryId = $categoryId;
    }

    public function render()
    {
        $category = Category::query()->withCount('products')->findOrFail($this->categoryId);
        $products = $category->products()->latest()->paginate(10);

        return view('components.categories.⚡category-products', [
            'category' => $category,
            'products' => $products,
        ]);
    }
};
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h5 class="card-title mb-0">{{ __('Products in this category') }}</h5>
        <span class="text-muted small">{{ __(':from–:to of :total', ['from' => $products->firstItem() ?? 0, 'to' => $products->lastItem() ?? 0, 'total' => $products->total()]) }}</span>
    </div>
    <div class="card-body p-0">
        @if ($products->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-box-seam fs-1"></i>
                <p class="mb-0 mt-2">{{ __('No products in this category yet.') }}</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">{{ __('Image') }}</th>
                            <th>{{ __('Name') }}</th>
                            <th class="d-none d-md-table-cell">{{ __('Price') }}</th>
                            <th class="d-none d-md-table-cell">{{ __('Purchase') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    @if ($product->image ?? null)
                                        <img src="{{ $product->image }}" alt="" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $product->getTranslation('name', app()->getLocale()) ?: $product->getTranslation('name', config('app.fallback_locale')) }}</td>
                                <td class="d-none d-md-table-cell">{{ number_format($product->default_price ?? 0, 2) }}</td>
                                <td class="d-none d-md-table-cell text-muted">{{ number_format($product->purchase_price ?? 0, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($products->hasPages())
                <div class="card-footer bg-transparent border-0 pt-2">
                    {{ $products->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
