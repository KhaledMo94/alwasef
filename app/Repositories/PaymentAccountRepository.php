<?php

namespace App\Repositories;

use App\Models\PaymentAccount;

class PaymentAccountRepository
{
    /**
     * @param  array<int, string>  $searchLocales  Locale codes to search in JSON name/description (e.g. en, ar).
     */
    public function paginate(
        int $perPage = 10,
        array $with = [],
        array $withCount = [],
        string $search = '',
        ?string $status = null,
        ?array $searchLocales = null,
    ) {
        $query = PaymentAccount::query()->with($with)->withCount($withCount);

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $this->applySearch($query, $search, $searchLocales);
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): PaymentAccount
    {
        return PaymentAccount::create($data);
    }

    public function update(PaymentAccount $paymentAccount, array $data): bool
    {
        return $paymentAccount->update($data);
    }

    public function updateById(int $id, array $data): bool
    {
        return PaymentAccount::findOrFail($id)->update($data);
    }

    public function delete(PaymentAccount $paymentAccount): ?bool
    {
        return $paymentAccount->delete();
    }

    public function deleteById(int $id): ?bool
    {
        return PaymentAccount::findOrFail($id)->delete();
    }

    public function findById(int $id, array $with = [], array $withCount = []): PaymentAccount
    {
        return PaymentAccount::with($with)->withCount($withCount)->findOrFail($id);
    }

    public function showById(int $id, array $with = [], array $withCount = []): PaymentAccount
    {
        return PaymentAccount::with($with)->withCount($withCount)->findOrFail($id);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\App\Models\PaymentAccount>  $query
     * @param  array<int, string>|null  $locales
     */
    protected function applySearch($query, string $search, ?array $locales = null): void
    {
        $term = '%'.trim($search).'%';
        $locales = $locales ?? $this->defaultSearchLocales();

        $query->where(function ($q) use ($term, $locales) {
            foreach ($locales as $locale) {
                $q->orWhere("name->{$locale}", 'like', $term)
                    ->orWhere("description->{$locale}", 'like', $term);
            }
        });
    }

    /**
     * @return list<string>
     */
    protected function defaultSearchLocales(): array
    {
        $fromConfig = config('app.expense_category_locales', []);

        if ($fromConfig !== []) {
            return array_values(array_filter(array_column($fromConfig, 'code')));
        }

        return ['en', 'ar'];
    }
}
