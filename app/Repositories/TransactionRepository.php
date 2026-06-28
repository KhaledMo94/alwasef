<?php

namespace App\Repositories;

use App\Models\Transactions;

class TransactionRepository
{
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?string $type = null,
        ?int $paymentAccountId = null,
        ) {
        $query = Transactions::query()->with($with)->withCount($withCount);

        if ($paymentAccountId !== null) {
            $query->where('payment_account_id', $paymentAccountId);
        }

        if ($type !== null && $type !== '') {
            $query->where('type', $type);
        }
        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): Transactions
    {
        return Transactions::create($data);
    }

    public function update(Transactions $transaction, array $data): bool
    {
        return $transaction->update($data);
    }

    public function updateById(int $id, array $data): bool
    {
        return Transactions::findOrFail($id)->update($data);
    }

    public function delete(Transactions $transaction): ?bool
    {
        return $transaction->delete();
    }

    public function deleteById(int $id): ?bool
    {
        return Transactions::findOrFail($id)->delete();
    }

    public function findById(int $id, array $with = [], array $withCount = []): Transactions
    {
        return Transactions::with($with)->withCount($withCount)->findOrFail($id);
    }

    public function showById(int $id, array $with = [], array $withCount = []): Transactions
    {
        return Transactions::with($with)->withCount($withCount)->findOrFail($id);
    }
}
