<?php

namespace App\Repositories;

use App\Models\StockAdjustment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StockAdjustmentRepository
{
    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     * @return LengthAwarePaginator<int, StockAdjustment>
     */
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?int $hotelId = null,
        ?int $userId = null,
    ): LengthAwarePaginator {
        $query = StockAdjustment::query()->with($with)->withCount($withCount);

        if ($hotelId !== null) {
            $query->where('hotel_id', $hotelId);
        }

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): StockAdjustment
    {
        return StockAdjustment::create($data);
    }

    public function delete(StockAdjustment $adjustment): ?bool
    {
        return $adjustment->delete();
    }
}
