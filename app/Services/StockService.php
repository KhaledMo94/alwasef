<?php

namespace App\Services;

use App\Models\Stock;
use App\Repositories\StockRepository;

class StockService
{
    public function __construct(
        protected StockRepository $stockRepository,
    ) {}

    public function paginate(int $perPage = 10, array $with = [], array $withCount = [], string $search = '', ?int $productId = null, ?int $hotelId = null)
    {
        return $this->stockRepository->paginate($perPage, $with, $withCount, $search, $productId, $hotelId);
    }

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator<int, \App\Models\Product>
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
        return $this->stockRepository->stockOverview($perPage, $with, $withCount, $search, $productId, $hotelId, $categoryId);
    }

    public function sumStockOverviewQuantity(
        string $search = '',
        ?int $productId = null,
        ?int $hotelId = null,
    ): int {
        return $this->stockRepository->sumStockOverviewQuantity($search, $productId, $hotelId);
    }

    public function create(array $data): Stock
    {
        return $this->stockRepository->create($data);
    }

    public function checkStock(int $productId, int $hotelId , int $quantity): bool
    {
        return $this->stockRepository->checkStock($productId, $hotelId, $quantity);
    }

    public function deductStock(int $productId, int $hotelId , int $quantity): bool
    {
        return $this->stockRepository->deductStock($productId, $hotelId, $quantity);
    }

    public function addStock(int $productId, int $hotelId , int $quantity): bool
    {
        return $this->stockRepository->addStock($productId, $hotelId, $quantity);
    }

    public function findById(int $productId, int $hotelId): ?Stock
    {
        return $this->stockRepository->findById($productId, $hotelId);
    }

    public function bulkUpsertStock(array $data): bool
    {
        return $this->stockRepository->bulkUpsertStock($data);
    }

    public function bulkDeleteStock(array $data): bool
    {
        return $this->stockRepository->bulkDeleteStock($data);
    }
}
