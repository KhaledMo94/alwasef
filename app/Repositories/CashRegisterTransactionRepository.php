<?php

namespace App\Repositories;

use App\Models\CashRegisterTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CashRegisterTransactionRepository
{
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
        $query = CashRegisterTransaction::query()->with($with)->withCount($withCount);

        if ($cashRegisterId !== null) {
            $query->where('cash_register_id', $cashRegisterId);
        }

        if ($type !== null && $type !== '') {
            $query->where('type', $type);
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): CashRegisterTransaction
    {
        return CashRegisterTransaction::create($data);
    }

    public function update(CashRegisterTransaction $transaction, array $data): bool
    {
        return $transaction->update($data);
    }

    public function delete(CashRegisterTransaction $transaction): ?bool
    {
        return $transaction->delete();
    }

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     */
    public function findById(int $id, array $with = [], array $withCount = []): CashRegisterTransaction
    {
        return CashRegisterTransaction::query()->with($with)->withCount($withCount)->findOrFail($id);
    }
}
