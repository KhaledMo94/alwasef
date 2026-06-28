<?php

namespace App\Services;

use App\Models\Variation;
use App\Repositories\VariationRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VariationService
{
    public function __construct(
        protected VariationRepository $variationRepository,
    ) {}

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
        return $this->variationRepository->paginate($perPage, $with, $withCount, $search);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<array{name: array{en: string, ar: string}}>  $options
     */
    public function createWithOptions(array $data, array $options): Variation
    {
        return $this->variationRepository->createWithOptions($data, $options);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<array{id?: int|null, name: array{en: string, ar: string}}>  $options
     */
    public function updateWithOptions(Variation $variation, array $data, array $options): Variation
    {
        return $this->variationRepository->updateWithOptions($variation, $data, $options);
    }

    public function delete(Variation $variation): bool
    {
        return $this->variationRepository->delete($variation);
    }

    /**
     * @param  array<int, string>  $with
     * @param  array<int, string>  $withCount
     */
    public function findById(int $id, array $with = ['options'], array $withCount = ['options']): Variation
    {
        return $this->variationRepository->findById($id, $with, $withCount);
    }
}
