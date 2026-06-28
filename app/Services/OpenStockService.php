<?php

namespace App\Services;

use App\Helpers\OpeningStockHelper;
use App\Models\OpenStock;
use App\Models\OpenStockItem;
use App\Models\Stock;
use App\Repositories\OpenStockItemRepository;
use App\Repositories\OpenStockRepository;
use App\Repositories\StockRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class OpenStockService
{
    public function __construct(
        protected OpenStockRepository $openStockRepository,
        protected OpenStockItemRepository $openStockItemRepository,
        protected StockRepository $stockRepository,
    ) {}

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     * @return LengthAwarePaginator<int, OpenStock>
     */
    public function paginateOpenStocks(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?int $hotelId = null,
        ?int $userId = null,
    ): LengthAwarePaginator {
        return $this->openStockRepository->paginate($perPage, $with, $withCount, $hotelId, $userId);
    }

    public function createOpenStock(array $data): OpenStock
    {
        return $this->openStockRepository->create($data);
    }

    public function storeOpenStockItem(array $data): OpenStockItem
    {
        return $this->openStockItemRepository->store($data);
    }

    public function updateOpenStockItem(OpenStockItem $openStockItem, array $data): bool
    {
        return $this->openStockItemRepository->update($openStockItem, $data);
    }

    public function deleteOpenStockItem(OpenStockItem $openStockItem): bool
    {
        return $this->openStockItemRepository->delete($openStockItem);
    }

    /**
     * @param  array<int, array<string, mixed>>  $data
     */
    public function createManyOpenStockItems(array $data): bool
    {
        return $this->openStockItemRepository->createMany($data);
    }

    /**
     * Creates a new opening-stock session for the hotel, then bulk-upserts line items.
     *
     * @param  list<array{row: int, product_id: int, quantity: int}>  $importRows
     */
    public function importOpeningStockFromSpreadsheet(int $hotelId, ?int $userId, array $importRows): OpenStock
    {
        return DB::transaction(function () use ($hotelId, $userId, $importRows): OpenStock {
            $now = now();
            $rows = [];
            foreach ($importRows as $row) {
                $rows[] = [
                    'product_id' => $row['product_id'],
                    'quantity' => $row['quantity'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            $calculations = OpeningStockHelper::calculatePurchaseAndSellingPricesForOpeningStocksFromItems(
                collect($rows),
            );

            $openStock = $this->openStockRepository->create([
                'hotel_id' => $hotelId,
                'user_id' => $userId,
                'by_sale_price' => $calculations['default_price'],
                'by_purchase_price' => $calculations['purchase_price'],
            ]);

            $rows = array_map(function (array $row) use ($openStock) {
                $row['open_stock_id'] = $openStock->id;

                return $row;
            }, $rows);

            $this->openStockItemRepository->upsertOpenStockItems($rows);

            $productIds = array_values(array_unique(array_column($importRows, 'product_id')));
            $existingByProduct = Stock::query()
                ->where('hotel_id', $hotelId)
                ->whereIn('product_id', $productIds)
                ->lockForUpdate()
                ->pluck('quantity', 'product_id');

            $stockRows = [];
            foreach ($importRows as $row) {
                $productId = (int) $row['product_id'];
                $current = (int) ($existingByProduct[$productId] ?? 0);
                $stockRows[] = [
                    'product_id' => $productId,
                    'hotel_id' => $hotelId,
                    'quantity' => $current + (int) $row['quantity'],
                ];
            }
            $this->stockRepository->bulkUpsertStock($stockRows);

            return $openStock->load('items');
        });
    }

    /**
     * @param  array{id: array<int, int|string>}  $data
     */
    public function deleteManyOpenStockItems(array $data): int
    {
        return $this->openStockItemRepository->deleteMany($data);
    }
}
