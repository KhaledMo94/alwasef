<?php

namespace App\Services;

use App\Models\PaymentAccount;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Stock;
use App\Repositories\PurchaseItemRepository;
use App\Repositories\PurchaseRepository;
use App\Repositories\StockRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseService
{
    public function __construct(
        protected PurchaseRepository $purchaseRepository,
        protected PurchaseItemRepository $purchaseItemRepository,
        protected StockRepository $stockRepository,
        protected TransactionService $transactionService,
    ) {}

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     * @return LengthAwarePaginator<int, Purchase>
     */
    public function paginatePurchases(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?int $hotelId = null,
        ?int $userId = null,
        ?int $paymentAccountId = null,
    ): LengthAwarePaginator {
        return $this->purchaseRepository->paginate($perPage, $with, $withCount, $hotelId, $userId, $paymentAccountId);
    }

    public function createPurchase(array $data): Purchase
    {
        return $this->purchaseRepository->create($data);
    }

    /**
     * Creates purchase + line items, increases stock for the hotel, withdraws from payment account, records transaction.
     *
     * @param  array{hotel_id: int, payment_account_id: int, items: list<array{product_id: int, quantity: int}>}  $payload
     *
     * @throws ValidationException
     */
    public function createPurchaseWithLedgerAndStock(array $payload, ?int $userId): Purchase
    {
        try {
            return DB::transaction(function () use ($payload, $userId): Purchase {
                $hotelId = (int) $payload['hotel_id'];
                $paymentAccountId = (int) $payload['payment_account_id'];
                $items = $payload['items'];

                $productIds = array_values(array_unique(array_column($items, 'product_id')));

                $account = PaymentAccount::query()->lockForUpdate()->findOrFail($paymentAccountId);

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

                $amountPurchase = 0;
                $amountSale = 0;
                foreach ($items as $line) {
                    $product = $products->get($line['product_id']);
                    $qty = (int) $line['quantity'];
                    $amountPurchase += (float) $product->purchase_price * $qty;
                    $amountSale += (float) $product->default_price * $qty;
                }
                $amountPurchase = round($amountPurchase, 2);
                $amountSale = round($amountSale, 2);

                $purchase = $this->purchaseRepository->create([
                    'hotel_id' => $hotelId,
                    'user_id' => $userId,
                    'payment_account_id' => $paymentAccountId,
                    'amount' => $amountPurchase,
                    'by_sale_price' => $amountSale,
                ]);

                $now = now();
                $purchaseItemRows = [];
                foreach ($items as $line) {
                    $purchaseItemRows[] = [
                        'purchase_id' => $purchase->id,
                        'product_id' => (int) $line['product_id'],
                        'quantity' => (int) $line['quantity'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                $this->purchaseItemRepository->createMany($purchaseItemRows);

                $existingQty = Stock::query()
                    ->where('hotel_id', $hotelId)
                    ->whereIn('product_id', $productIds)
                    ->lockForUpdate()
                    ->pluck('quantity', 'product_id');

                $stockRows = [];
                foreach ($items as $line) {
                    $pid = (int) $line['product_id'];
                    $qty = (int) $line['quantity'];
                    $current = (int) ($existingQty[$pid] ?? 0);
                    $stockRows[] = [
                        'product_id' => $pid,
                        'hotel_id' => $hotelId,
                        'quantity' => $current + $qty,
                    ];
                }
                $this->stockRepository->bulkUpsertStock($stockRows);

                $this->transactionService->recordWithdrawForAccount($account, $amountPurchase);

                return $purchase->load(['items', 'hotel', 'paymentAccount', 'user']);
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }

    public function updatePurchase(Purchase $purchase, array $data): bool
    {
        return $this->purchaseRepository->update($purchase, $data);
    }

    public function deletePurchase(Purchase $purchase): ?bool
    {
        return $this->purchaseRepository->delete($purchase);
    }

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     */
    public function findPurchaseById(int $id, array $with = [], array $withCount = []): Purchase
    {
        return $this->purchaseRepository->findById($id, $with, $withCount);
    }

    public function storePurchaseItem(array $data): PurchaseItem
    {
        return $this->purchaseItemRepository->store($data);
    }

    public function updatePurchaseItem(PurchaseItem $purchaseItem, array $data): bool
    {
        return $this->purchaseItemRepository->update($purchaseItem, $data);
    }

    public function deletePurchaseItem(PurchaseItem $purchaseItem): ?bool
    {
        return $this->purchaseItemRepository->delete($purchaseItem);
    }

    /**
     * @param  array<int, array<string, mixed>>  $data
     */
    public function createManyPurchaseItems(array $data): bool
    {
        return $this->purchaseItemRepository->createMany($data);
    }

    /**
     * @param  array{id: array<int, int|string>}  $data
     */
    public function deleteManyPurchaseItems(array $data): int
    {
        return $this->purchaseItemRepository->deleteMany($data);
    }
}
