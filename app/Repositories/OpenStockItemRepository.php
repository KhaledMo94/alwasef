<?php

namespace App\Repositories;

use App\Models\OpenStockItem;

class OpenStockItemRepository
{
    public function store(array $data)
    {
        return OpenStockItem::create($data);
    }

    public function update(OpenStockItem $openStockItem, array $data)
    {
        return $openStockItem->update($data);
    }

    public function delete(OpenStockItem $openStockItem)
    {
        return $openStockItem->delete();
    }

    public function createMany(array $data)
    {
        return OpenStockItem::insert($data);
    }

    /**
     * @param  list<array{open_stock_id: int, product_id: int, quantity: int, created_at: \DateTimeInterface|string, updated_at: \DateTimeInterface|string}>  $rows
     */
    public function upsertOpenStockItems(array $rows): void
    {
        if ($rows === []) {
            return;
        }

        OpenStockItem::upsert(
            $rows,
            ['open_stock_id', 'product_id'],
            ['quantity', 'updated_at']
        );
    }

    public function deleteMany(array $data)
    {
        return OpenStockItem::whereIn('id', $data['id'])->delete();
    }
}
