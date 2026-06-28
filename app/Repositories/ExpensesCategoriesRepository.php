<?php

namespace App\Repositories;

use App\Models\ExpenseCategory;

class ExpensesCategoriesRepository
{
    public function paginate(int $perPage = 10, array $with = [], array $withCount = [], string $search = '')
    {
        $query = ExpenseCategory::query()->with($with)->withCount($withCount);

        if ($search !== '') {
            $term = '%' . trim($search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('searchable_name', 'like', $term)
                    ->orWhere('searchable_description', 'like', $term);
            });
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data)
    {
        return ExpenseCategory::create($data);
    }

    public function update(ExpenseCategory $expenseCategory, array $data)
    {
        return $expenseCategory->update($data);
    }

    public function updateById(int $id, array $data)
    {
        return ExpenseCategory::findOrFail($id)->update($data);
    }

    public function delete(ExpenseCategory $expenseCategory)
    {
        return $expenseCategory->delete();
    }

    public function deleteById(int $id)
    {
        return ExpenseCategory::findOrFail($id)->delete();
    }

    public function findById(int $id, array $with = [], array $withCount = [])
    {
        return ExpenseCategory::with($with)->withCount($withCount)->findOrFail($id);
    }

    public function showById(int $id, array $with = [], array $withCount = [])
    {
        return ExpenseCategory::with($with)->withCount($withCount)->findOrFail($id);
    }
}
