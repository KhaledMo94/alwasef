<?php

namespace App\Services;

use App\Models\ExpenseCategory;
use App\Repositories\ExpensesCategoriesRepository;

class ExpensesCategoriesService
{
    public function __construct(
        protected ExpensesCategoriesRepository $expensesCategoriesRepository,
    ) {}

    public function paginate(int $perPage = 10, array $with = [], array $withCount = [], string $search = '')
    {
        return $this->expensesCategoriesRepository->paginate($perPage, $with, $withCount, $search);
    }

    public function create(array $data)
    {
        return $this->expensesCategoriesRepository->create($data);
    }

    public function update(ExpenseCategory $expenseCategory, array $data)
    {
        return $this->expensesCategoriesRepository->update($expenseCategory, $data);
    }

    public function updateById(int $id, array $data)
    {
        return $this->expensesCategoriesRepository->updateById($id, $data);
    }

    public function delete(ExpenseCategory $expenseCategory)
    {
        return $this->expensesCategoriesRepository->delete($expenseCategory);
    }

    public function deleteById(int $id)
    {
        return $this->expensesCategoriesRepository->deleteById($id);
    }

    public function findById(int $id, array $with = [], array $withCount = [])
    {
        return $this->expensesCategoriesRepository->findById($id, $with, $withCount);
    }

    public function showById(int $id, array $with = [], array $withCount = [])
    {
        return $this->expensesCategoriesRepository->showById($id, $with, $withCount);
    }
}
