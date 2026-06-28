<?php

namespace App\Services;

use App\Models\Order;
use App\Repositories\OrderRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderService
{
    public function __construct(
        protected OrderRepository $orderRepository,
    ) {}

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
        return $this->orderRepository->paginate(
            $perPage,
            $with,
            $withCount,
            $hotelId,
            $userId,
            $status,
            $type,
            $deliveryId,
            $serviceId,
            $search,
            $dateFrom,
            $dateTo,
        );
    }
}
