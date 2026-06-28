<?php

namespace App\Repositories;

use App\Models\CashRegister;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CashRegisterRepository
{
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
        $query = CashRegister::query()->with($with)->withCount($withCount);

        if ($deliveryId !== null) {
            $query->where('delivery_id', $deliveryId);
        }

        if ($status !== null && $status !== '') {
            if ($status === 'open') {
                $query->whereNotNull('open_at')->whereNull('close_at');
            }
            if ($status === 'closed') {
                $query->whereNotNull('close_at');
            }
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): CashRegister
    {
        return CashRegister::create($data);
    }

    public function update(CashRegister $cashRegister, array $data): bool
    {
        return $cashRegister->update($data);
    }

    public function delete(CashRegister $cashRegister): ?bool
    {
        return $cashRegister->delete();
    }

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     */
    public function findById(int $id, array $with = [], array $withCount = []): CashRegister
    {
        return CashRegister::query()->with($with)->withCount($withCount)->findOrFail($id);
    }

    /**
     * Currently open register for a delivery user, if any.
     *
     * @param  array<int, string>  $with
     */
    public function findOpenForDelivery(int $deliveryId, array $with = []): ?CashRegister
    {
        return CashRegister::query()
            ->with($with)
            ->where('delivery_id', $deliveryId)
            ->whereNotNull('open_at')
            ->whereNull('close_at')
            ->latest('open_at')
            ->first();
    }
}
