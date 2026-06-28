<?php

namespace App\Repositories;

use App\Models\Variation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class VariationRepository
{
    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     * @return LengthAwarePaginator<int, Variation>
     */
    public function paginate(
        int $perPage = 10,
        array $with = ['options'],
        array $withCount = ['options'],
        string $search = '',
    ): LengthAwarePaginator {
        $query = Variation::query()->with($with)->withCount($withCount);

        if ($search !== '') {
            $this->applySearch($query, $search);
        }

        return $query->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\App\Models\Variation>  $query
     */
    protected function applySearch($query, string $search): void
    {
        $term = '%'.mb_strtolower(trim($search)).'%';
        $locales = $this->searchLocaleCodes();

        $query->where(function ($q) use ($term, $locales) {
            $q->where(function ($inner) use ($term, $locales) {
                foreach ($locales as $locale) {
                    $this->whereJsonColumnLike($inner, 'name', $locale, $term);
                    $this->whereJsonColumnLike($inner, 'description', $locale, $term);
                }
            });

            $q->orWhereHas('options', function ($optionQuery) use ($term, $locales) {
                $optionQuery->where(function ($inner) use ($term, $locales) {
                    foreach ($locales as $locale) {
                        $this->whereJsonColumnLike($inner, 'name', $locale, $term);
                    }
                });
            });
        });
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\Illuminate\Database\Eloquent\Model>  $query
     */
    protected function whereJsonColumnLike($query, string $column, string $locale, string $term): void
    {
        $driver = $query->getConnection()->getDriverName();
        $jsonPath = '$.'.$locale;

        if ($driver === 'sqlite') {
            $query->orWhereRaw(
                'LOWER(json_extract('.$column.', ?)) LIKE ?',
                [$jsonPath, $term]
            );

            return;
        }

        $query->orWhereRaw(
            'LOWER(JSON_UNQUOTE(JSON_EXTRACT(`'.$column.'`, ?))) LIKE ?',
            [$jsonPath, $term]
        );
    }

    /**
     * @return list<string>
     */
    protected function searchLocaleCodes(): array
    {
        $codes = collect(config('app.application_locales', []))
            ->pluck('code')
            ->filter()
            ->values()
            ->all();

        return $codes !== [] ? $codes : ['en'];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<array{name: array{en: string, ar: string}}>  $options
     */
    public function createWithOptions(array $data, array $options): Variation
    {
        return DB::transaction(function () use ($data, $options): Variation {
            $variation = Variation::create($data);
            $this->syncOptions($variation, $options);

            return $variation->load('options');
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<array{id?: int|null, name: array{en: string, ar: string}}>  $options
     */
    public function updateWithOptions(Variation $variation, array $data, array $options): Variation
    {
        return DB::transaction(function () use ($variation, $data, $options): Variation {
            $variation->update($data);
            $this->syncOptions($variation, $options);

            return $variation->load('options');
        });
    }

    /**
     * @param  list<array{id?: int|null, name: array{en: string, ar: string}}>  $options
     */
    public function syncOptions(Variation $variation, array $options): void
    {
        $keepIds = [];

        foreach ($options as $optionData) {
            $name = [];
            foreach (config('app.application_locales', []) as $localeConfig) {
                $code = $localeConfig['code'];
                $name[$code] = (string) data_get($optionData, 'name.'.$code, '');
            }

            $optionId = data_get($optionData, 'id');

            if ($optionId) {
                $option = $variation->options()->whereKey($optionId)->first();
                if ($option) {
                    $option->update(['name' => $name]);
                    $keepIds[] = $option->id;
                }

                continue;
            }

            $option = $variation->options()->create(['name' => $name]);
            $keepIds[] = $option->id;
        }

        if ($keepIds !== []) {
            $variation->options()->whereNotIn('id', $keepIds)->delete();
        } else {
            $variation->options()->delete();
        }
    }

    public function delete(Variation $variation): bool
    {
        return (bool) $variation->delete();
    }

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     */
    public function findById(int $id, array $with = ['options'], array $withCount = ['options']): Variation
    {
        return Variation::with($with)->withCount($withCount)->findOrFail($id);
    }
}
