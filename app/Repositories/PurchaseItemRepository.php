<?php

namespace App\Repositories;

use App\Models\PurchaseItem;

class PurchaseItemRepository
{
    public function store(array $data): PurchaseItem
    {
        return PurchaseItem::create($data);
    }

    public function update(PurchaseItem $purchaseItem, array $data): bool
    {
        return $purchaseItem->update($data);
    }

    public function delete(PurchaseItem $purchaseItem): ?bool
    {
        return $purchaseItem->delete();
    }

    /**
     * @param  array<int, array<string, mixed>>  $data
     */
    public function createMany(array $data): bool
    {
        return PurchaseItem::insert($data);
    }

    /**
     * @param  array{id: array<int, int|string>}  $data
     */
    public function deleteMany(array $data): int
    {
        return PurchaseItem::query()->whereIn('id', $data['id'])->delete();
    }
}
