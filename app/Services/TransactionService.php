<?php

namespace App\Services;

use App\Models\PaymentAccount;
use App\Models\Transactions;
use App\Repositories\TransactionRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionService
{
    public function __construct(
        protected TransactionRepository $transactionRepository,
    ) {}

    /**
     * @param  array<int, string>|null  $searchLocales  Locales for searching related payment account names.
     */
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        ?string $type = null,
        ?int $paymentAccountId = null,
    ) {
        return $this->transactionRepository->paginate(
            $perPage,
            $with,
            $withCount,
            $type,
            $paymentAccountId,
        );
    }

    public function create(array $data): Transactions
    {
        return DB::transaction(function () use ($data) {
            $account = PaymentAccount::query()->lockForUpdate()->findOrFail($data['payment_account_id']);

            return $this->persistTransactionAndBalance(
                $account,
                $data['type'],
                round((float) $data['amount'], 2)
            );
        });
    }

    /**
     * Record a withdrawal using an account row that is already locked for update (same DB transaction).
     */
    public function recordWithdrawForAccount(PaymentAccount $account, float $amount): Transactions
    {
        return $this->persistTransactionAndBalance(
            $account,
            Transactions::TYPE_WITHDRAW,
            round($amount, 2)
        );
    }

    protected function persistTransactionAndBalance(PaymentAccount $account, string $type, float $amount): Transactions
    {
        $this->assertWithdrawAllowed($account, $type, $amount);

        $transaction = $this->transactionRepository->create([
            'payment_account_id' => $account->id,
            'type' => $type,
            'amount' => $amount,
        ]);

        $this->adjustAccountBalance($account, $type, $amount);

        return $transaction;
    }

    public function update(Transactions $transaction, array $data): bool
    {
        return DB::transaction(function () use ($transaction, $data) {
            $transaction->refresh();

            $oldAccountId = $transaction->payment_account_id;
            $oldType = $transaction->type;
            $oldAmount = round((float) $transaction->amount, 2);

            $newAccountId = array_key_exists('payment_account_id', $data)
                ? (int) $data['payment_account_id']
                : $oldAccountId;
            $newType = $data['type'] ?? $oldType;
            $newAmount = array_key_exists('amount', $data)
                ? round((float) $data['amount'], 2)
                : $oldAmount;

            $oldAccount = PaymentAccount::query()->lockForUpdate()->findOrFail($oldAccountId);
            $this->reverseBalanceEffect($oldAccount, $oldType, $oldAmount);

            $newAccount = $newAccountId === $oldAccountId
                ? $oldAccount
                : PaymentAccount::query()->lockForUpdate()->findOrFail($newAccountId);

            $this->assertWithdrawAllowed($newAccount, $newType, $newAmount);

            $this->adjustAccountBalance($newAccount, $newType, $newAmount);

            $payload = array_filter([
                'payment_account_id' => $data['payment_account_id'] ?? null,
                'type' => $data['type'] ?? null,
                'amount' => $data['amount'] ?? null,
            ], fn ($v) => $v !== null);

            return $this->transactionRepository->update($transaction, $payload);
        });
    }

    public function updateById(int $id, array $data): bool
    {
        $transaction = $this->transactionRepository->findById($id);

        return $this->update($transaction, $data);
    }

    public function delete(Transactions $transaction): ?bool
    {
        return DB::transaction(function () use ($transaction) {
            $account = PaymentAccount::query()->lockForUpdate()->findOrFail($transaction->payment_account_id);
            $this->reverseBalanceEffect($account, $transaction->type, round((float) $transaction->amount, 2));

            return $this->transactionRepository->delete($transaction);
        });
    }

    public function deleteById(int $id): ?bool
    {
        $transaction = $this->transactionRepository->findById($id);

        return $this->delete($transaction);
    }

    public function findById(int $id, array $with = [], array $withCount = []): Transactions
    {
        return $this->transactionRepository->findById($id, $with, $withCount);
    }

    public function showById(int $id, array $with = [], array $withCount = []): Transactions
    {
        return $this->transactionRepository->showById($id, $with, $withCount);
    }

    protected function assertWithdrawAllowed(PaymentAccount $account, string $type, float $amount): void
    {
        if ($type !== 'withdraw') {
            return;
        }

        if ((float) $account->balance < $amount) {
            throw ValidationException::withMessages([
                'amount' => __('Insufficient balance in this payment account.'),
            ]);
        }
    }

    protected function adjustAccountBalance(PaymentAccount $account, string $type, float $amount): void
    {
        $delta = $type === 'deposit' ? $amount : -$amount;
        $account->balance = round((float) $account->balance + $delta, 2);
        $account->save();
    }

    protected function reverseBalanceEffect(PaymentAccount $account, string $type, float $amount): void
    {
        $delta = $type === 'deposit' ? -$amount : $amount;
        $account->balance = round((float) $account->balance + $delta, 2);
        $account->save();
    }
}
