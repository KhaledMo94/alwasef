<?php

namespace App\Repositories;

use App\Models\OpenStock;

class OpenStockRepository
{
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?int $hotelId = null,
        ?int $userId = null,
    ) {
        $query = OpenStock::query()->with($with)->withCount($withCount);

        if ($hotelId) {
            $query->where('hotel_id', $hotelId);
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): OpenStock
    {
        return OpenStock::create($data);
    }
}
