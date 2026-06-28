<?php

namespace App\Repositories;

use App\Models\Purchase;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PurchaseRepository
{
    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     * @return LengthAwarePaginator<int, Purchase>
     */
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?int $hotelId = null,
        ?int $userId = null,
        ?int $paymentAccountId = null,
    ): LengthAwarePaginator {
        $query = Purchase::query()->with($with)->withCount($withCount);

        if ($hotelId !== null) {
            $query->where('hotel_id', $hotelId);
        }

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        if ($paymentAccountId !== null) {
            $query->where('payment_account_id', $paymentAccountId);
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): Purchase
    {
        return Purchase::create($data);
    }

    public function update(Purchase $purchase, array $data): bool
    {
        return $purchase->update($data);
    }

    public function delete(Purchase $purchase): ?bool
    {
        return $purchase->delete();
    }

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     */
    public function findById(int $id, array $with = [], array $withCount = []): Purchase
    {
        return Purchase::query()->with($with)->withCount($withCount)->findOrFail($id);
    }
}
