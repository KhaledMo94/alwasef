<?php

namespace App\Services;

use App\Models\CashRegister;
use App\Repositories\CashRegisterRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CashRegisterService
{
    public function __construct(
        protected CashRegisterRepository $cashRegisterRepository,
    ) {}

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     * @return LengthAwarePaginator<int, CashRegister>
     */
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?int $deliveryId = null,
        ?string $status = null,
    ): LengthAwarePaginator {
        return $this->cashRegisterRepository->paginate(
            $perPage,
            $with,
            $withCount,
            $deliveryId,
            $status,
        );
    }

    public function create(array $data): CashRegister
    {
        return $this->cashRegisterRepository->create($data);
    }

    public function update(CashRegister $cashRegister, array $data): bool
    {
        return $this->cashRegisterRepository->update($cashRegister, $data);
    }

    public function delete(CashRegister $cashRegister): ?bool
    {
        return $this->cashRegisterRepository->delete($cashRegister);
    }

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     */
    public function findById(int $id, array $with = [], array $withCount = []): CashRegister
    {
        return $this->cashRegisterRepository->findById($id, $with, $withCount);
    }

    /**
     * @param  array<int, string>  $with
     */
    public function findOpenForDelivery(int $deliveryId, array $with = []): ?CashRegister
    {
        return $this->cashRegisterRepository->findOpenForDelivery($deliveryId, $with);
    }
}
