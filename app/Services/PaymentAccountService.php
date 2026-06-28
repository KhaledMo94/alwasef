<?php

namespace App\Services;

use App\Models\PaymentAccount;
use App\Repositories\PaymentAccountRepository;

class PaymentAccountService
{
    public function __construct(
        protected PaymentAccountRepository $paymentAccountRepository,
    ) {}

    /**
     * @param  array<int, string>|null  $searchLocales  Locale codes for JSON search (default: en, ar from config).
     */
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        string $search = '',
        ?string $status = null,
        ?array $searchLocales = null,
    ) {
        return $this->paymentAccountRepository->paginate(
            $perPage,
            $with,
            $withCount,
            $search,
            $status,
            $searchLocales
        );
    }

    public function create(array $data): PaymentAccount
    {
        return $this->paymentAccountRepository->create($data);
    }

    public function update(PaymentAccount $paymentAccount, array $data): bool
    {
        return $this->paymentAccountRepository->update($paymentAccount, $data);
    }

    public function updateById(int $id, array $data): bool
    {
        return $this->paymentAccountRepository->updateById($id, $data);
    }

    public function delete(PaymentAccount $paymentAccount): ?bool
    {
        return $this->paymentAccountRepository->delete($paymentAccount);
    }

    public function deleteById(int $id): ?bool
    {
        return $this->paymentAccountRepository->deleteById($id);
    }

    public function findById(int $id, array $with = [], array $withCount = []): PaymentAccount
    {
        return $this->paymentAccountRepository->findById($id, $with, $withCount);
    }

    public function showById(int $id, array $with = [], array $withCount = []): PaymentAccount
    {
        return $this->paymentAccountRepository->showById($id, $with, $withCount);
    }
}
