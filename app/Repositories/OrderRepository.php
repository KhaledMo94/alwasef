<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderRepository
{
    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     * @return LengthAwarePaginator<int, Order>
     */
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?int $hotelId = null,
        ?int $userId = null,
        ?string $status = null,
        ?string $type = null,
        ?int $deliveryId = null,
        ?int $serviceId = null,
        string $search = '',
        ?string $dateFrom = null,
        ?string $dateTo = null,
    ): LengthAwarePaginator {
        $query = Order::query()->with($with)->withCount($withCount);

        if ($hotelId !== null) {
            $query->where('hotel_id', $hotelId);
        }

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        if ($type !== null && $type !== '') {
            $query->where('type', $type);
        }

        if ($deliveryId !== null) {
            $query->where('delivery_id', $deliveryId);
        }

        if ($serviceId !== null) {
            $query->where('service_id', $serviceId);
        }

        if ($search !== '') {
            $term = '%'.trim($search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('room_name', 'like', $term)
                    ->orWhere('delivery_name', 'like', $term)
                    ->orWhere('id', 'like', $term);
            });
        }

        if ($dateFrom !== null && $dateFrom !== '') {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo !== null && $dateTo !== '') {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function update(Order $order, array $data): bool
    {
        return $order->update($data);
    }

    public function delete(Order $order): ?bool
    {
        return $order->delete();
    }

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     */
    public function findById(int $id, array $with = [], array $withCount = []): Order
    {
        return Order::query()->with($with)->withCount($withCount)->findOrFail($id);
    }
}
