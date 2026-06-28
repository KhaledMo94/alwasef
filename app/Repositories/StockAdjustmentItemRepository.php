<?php

namespace App\Repositories;

use App\Models\StockAdjustmentItem;

class StockAdjustmentItemRepository
{
    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    public function insertMany(array $rows): bool
    {
        if ($rows === []) {
            return true;
        }

        return StockAdjustmentItem::insert($rows);
    }
}
