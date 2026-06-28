<?php

namespace App\Services;

use App\Models\CashRegisterTransaction;
use App\Repositories\CashRegisterTransactionRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CashRegisterTransactionService
{
    public function __construct(
        protected CashRegisterTransactionRepository $cashRegisterTransactionRepository,
    ) {}

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     * @return LengthAwarePaginator<int, CashRegisterTransaction>
     */
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?int $cashRegisterId = null,
        ?string $type = null,
    ): LengthAwarePaginator {
        return $this->cashRegisterTransactionRepository->paginate(
            $perPage,
            $with,
            $withCount,
            $cashRegisterId,
            $type,
        );
    }

    public function create(array $data): CashRegisterTransaction
    {
        return $this->cashRegisterTransactionRepository->create($data);
    }

    public function update(CashRegisterTransaction $transaction, array $data): bool
    {
        return $this->cashRegisterTransactionRepository->update($transaction, $data);
    }

    public function delete(CashRegisterTransaction $transaction): ?bool
    {
        return $this->cashRegisterTransactionRepository->delete($transaction);
    }

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     */
    public function findById(int $id, array $with = [], array $withCount = []): CashRegisterTransaction
    {
        return $this->cashRegisterTransactionRepository->findById($id, $with, $withCount);
    }
}
