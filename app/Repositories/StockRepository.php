<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;

class StockRepository
{
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        string $search = '',
        ?int $productId = null,
        ?int $hotelId = null ,
        )
    {
        $query = Stock::query()->with($with)->withCount($withCount);

        if ($productId) {
            $query->where('product_id', $productId);
        }

        if ($hotelId) {
            $query->where('hotel_id', $hotelId);
        }

        if ($search !== '') {
            $term = '%'.trim($search).'%';
            $query->where(function ($q) use ($term) {
                $q->whereHas('product', function ($q) use ($term) {
                    $q->where('searchable_name', 'like', $term)
                        ->orWhere('searchable_description', 'like', $term);
                })
                    ->orWhereHas('hotel', function ($q) use ($term) {
                        $q->where('searchable_name', 'like', $term)
                            ->orWhere('searchable_description', 'like', $term);
                    });
            });
        }

        return $query->orderBy('product_id')->orderBy('hotel_id')->paginate($perPage);
    }

    /**
     * Active products with total_quantity: sum of stocks (all hotels, or one hotel). Products with no rows sum to 0.
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator<int, Product>
     */
    public function stockOverview(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        string $search = '',
        ?int $productId = null,
        ?int $hotelId = null,
        ?int $categoryId = null,
    ) {
        return Product::query()
        ->select('products.*')
        ->selectSub(function ($q) use ($hotelId) {
            $q->from('stocks')
                ->selectRaw('COALESCE(SUM(quantity), 0)')
                ->whereColumn('stocks.product_id', 'products.id')
                ->when($hotelId !== null, fn ($q) => $q->where('hotel_id', $hotelId));
        }, 'total_quantity')
        ->with($with)
        ->withCount($withCount)
        // ->where('products.status', Product::STATUS_ACTIVE)
        ->when($productId !== null, fn ($q) => $q->where('products.id', $productId))
        ->when($categoryId !== null, fn ($q) => $q->where('products.category_id', $categoryId))
        ->when($search !== '', function ($q) use ($search) {
            $term = '%'.trim($search).'%';
            $q->where(function ($inner) use ($term) {
                $inner->where('products.searchable_name', 'like', $term)
                    ->orWhere('products.searchable_description', 'like', $term);
            });
        })
        ->paginate($perPage)
        ;
    }

    /**
     * Grand total quantity for the same filters as stockOverview (all matching products × stock scope).
     */
    public function sumStockOverviewQuantity(
        string $search = '',
        ?int $productId = null,
        ?int $hotelId = null,
    ): int {
        $productIds = Product::query()
            ->where('products.status', Product::STATUS_ACTIVE)
            ->when($productId !== null, fn ($q) => $q->where('products.id', $productId))
            ->when($search !== '', function ($q) use ($search) {
                $term = '%'.trim($search).'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('products.searchable_name', 'like', $term)
                        ->orWhere('products.searchable_description', 'like', $term);
                });
            })
            ->pluck('id');

        if ($productIds->isEmpty()) {
            return 0;
        }

        $q = Stock::query()->whereIn('product_id', $productIds);
        if ($hotelId !== null) {
            $q->where('hotel_id', $hotelId);
        }

        return (int) $q->sum('quantity');
    }

    public function create(array $data): Stock
    {
        return Stock::upsert($data, ['product_id', 'hotel_id']);
    }

    public function checkStock(int $productId, int $hotelId, int $quantity): bool
    {
        $stock = Stock::where('product_id', $productId)->where('hotel_id', $hotelId)->first();
        if (! $stock) {
            return false;
        }

        return $stock->quantity >= $quantity;
    }

    public function deductStock(int $productId, int $hotelId, int $quantity): bool
    {
        $stock = Stock::where('product_id', $productId)->where('hotel_id', $hotelId)->lockForUpdate()->first();
        if (! $stock) {
            throw new \Exception('Stock not found');
        }
        $stock->quantity -= $quantity;
        $stock->save();

        return true;
    }

    public function addStock(int $productId, int $hotelId, int $quantity): bool
    {
        $stock = Stock::where('product_id', $productId)->where('hotel_id', $hotelId)->lockForUpdate()->first();
        if (! $stock) {
            throw new \Exception('Stock not found');
        }
        $stock->quantity += $quantity;
        $stock->save();

        return true;
    }

    public function findById(int $productId, int $hotelId): ?Stock
    {
        return Stock::where('product_id', $productId)->where('hotel_id', $hotelId)->first();
    }

    public function bulkUpsertStock(array $data): bool
    {
        Stock::upsert($data, ['product_id', 'hotel_id']);

        return true;
    }

    public function bulkDeleteStock(array $data): bool
    {
        return (bool) Stock::whereIn('product_id', $data['product_id'])->whereIn('hotel_id', $data['hotel_id'])->delete();
    }
}
