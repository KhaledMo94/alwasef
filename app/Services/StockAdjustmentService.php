<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Stock;
use App\Models\StockAdjustment;
use App\Repositories\StockAdjustmentItemRepository;
use App\Repositories\StockAdjustmentRepository;
use App\Repositories\StockRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockAdjustmentService
{
    public function __construct(
        protected StockAdjustmentRepository $stockAdjustmentRepository,
        protected StockAdjustmentItemRepository $stockAdjustmentItemRepository,
        protected StockRepository $stockRepository,
    ) {}

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     * @return LengthAwarePaginator<int, StockAdjustment>
     */
    public function paginateAdjustments(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?int $hotelId = null,
        ?int $userId = null,
    ): LengthAwarePaginator {
        return $this->stockAdjustmentRepository->paginate($perPage, $with, $withCount, $hotelId, $userId);
    }

    /**
     * Deletes the adjustment and restores each line quantity back to the hotel stock.
     *
     * @throws ModelNotFoundException
     */
    public function deleteAdjustmentRestoreStock(int $adjustmentId): void
    {
        DB::transaction(function () use ($adjustmentId): void {
            $adjustment = StockAdjustment::query()
                ->whereKey($adjustmentId)
                ->lockForUpdate()
                ->with('items')
                ->firstOrFail();

            $hotelId = (int) $adjustment->hotel_id;
            $items = $adjustment->items;
            if ($items->isEmpty()) {
                $adjustment->deleteImage();
                $this->stockAdjustmentRepository->delete($adjustment);

                return;
            }

            $productIds = $items->pluck('product_id')->unique()->values()->all();

            $lockedStocks = Stock::query()
                ->where('hotel_id', $hotelId)
                ->whereIn('product_id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('product_id');

            $stockRows = [];
            foreach ($items as $line) {
                $pid = (int) $line->product_id;
                $qty = (int) $line->quantity;
                $current = (int) ($lockedStocks->get($pid)?->quantity ?? 0);
                $stockRows[] = [
                    'product_id' => $pid,
                    'hotel_id' => $hotelId,
                    'quantity' => $current + $qty,
                ];
            }
            $this->stockRepository->bulkUpsertStock($stockRows);

            $adjustment->deleteImage();
            $this->stockAdjustmentRepository->delete($adjustment);
        });
    }

    /**
     * @param  array{hotel_id: int, items: list<array{product_id: int, quantity: int}>, reason?: string|null, image?: string|null}  $payload
     */
    public function createAdjustmentWithStockDeduction(array $payload, ?int $userId): StockAdjustment
    {
        try {
            return DB::transaction(function () use ($payload, $userId): StockAdjustment {
                $hotelId = (int) $payload['hotel_id'];
                $items = $payload['items'];
                $productIds = array_values(array_unique(array_column($items, 'product_id')));

                $lockedStocks = Stock::query()
                    ->where('hotel_id', $hotelId)
                    ->whereIn('product_id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('product_id');

                foreach ($items as $line) {
                    $pid = (int) $line['product_id'];
                    $need = (int) $line['quantity'];
                    $have = (int) ($lockedStocks->get($pid)?->quantity ?? 0);
                    if ($have < $need) {
                        throw ValidationException::withMessages([
                            'items' => __('Insufficient stock for one or more products at this hotel.'),
                        ]);
                    }
                }

                $products = Product::query()
                    ->whereIn('id', $productIds)
                    ->where('status', Product::STATUS_ACTIVE)
                    ->get(['id', 'purchase_price', 'default_price'])
                    ->keyBy('id');

                if ($products->count() !== count($productIds)) {
                    throw ValidationException::withMessages([
                        'items' => __('One or more products are invalid or inactive.'),
                    ]);
                }

                $headerPurchase = 0;
                $headerSale = 0;
                $lines = [];

                foreach ($items as $line) {
                    $product = $products->get($line['product_id']);
                    $qty = (int) $line['quantity'];
                    $linePurchase = round((float) $product->purchase_price * $qty, 2);
                    $lineSale = round((float) $product->default_price * $qty, 2);
                    $headerPurchase += $linePurchase;
                    $headerSale += $lineSale;
                    $lines[] = [
                        'product_id' => (int) $line['product_id'],
                        'quantity' => $qty,
                        'by_purchase_price' => $linePurchase,
                        'by_sale_price' => $lineSale,
                    ];
                }

                $headerPurchase = round($headerPurchase, 2);
                $headerSale = round($headerSale, 2);

                $adjustment = $this->stockAdjustmentRepository->create([
                    'hotel_id' => $hotelId,
                    'user_id' => $userId,
                    'by_purchase_price' => $headerPurchase,
                    'by_sale_price' => $headerSale,
                    'reason' => $payload['reason'] ?? null,
                    'image' => $payload['image'] ?? null,
                ]);

                $now = now();
                $itemRows = [];
                foreach ($lines as $row) {
                    $itemRows[] = [
                        'stock_adjustment_id' => $adjustment->id,
                        'product_id' => $row['product_id'],
                        'quantity' => $row['quantity'],
                        'by_purchase_price' => $row['by_purchase_price'],
                        'by_sale_price' => $row['by_sale_price'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                $this->stockAdjustmentItemRepository->insertMany($itemRows);

                $stockRows = [];
                foreach ($items as $line) {
                    $pid = (int) $line['product_id'];
                    $qty = (int) $line['quantity'];
                    $current = (int) ($lockedStocks->get($pid)?->quantity ?? 0);
                    $stockRows[] = [
                        'product_id' => $pid,
                        'hotel_id' => $hotelId,
                        'quantity' => $current - $qty,
                    ];
                }
                $this->stockRepository->bulkUpsertStock($stockRows);

                return $adjustment->load(['items.product', 'hotel', 'user']);
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }
}
