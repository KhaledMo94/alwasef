<?php

namespace App\Repositories;

use App\Models\Category;
use App\Models\Product;

class CategoryRepositories
{
    public function paginate($perPage = 10, $with = [], $withCount = [], $search = '')
    {
        $query = Category::query()->with($with)->withCount($withCount);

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
        return Category::create($data);
    }

    public function update(Category $category, array $data)
    {
        return $category->update($data);
    }

    public function updateById($id, array $data)
    {
        return Category::findOrFail($id)->update($data);
    }

    public function delete(Category $category)
    {
        return $category->delete();
    }

    public function findById($id, $with = [], $withCount = [])
    {
        return Category::with($with)->withCount($withCount)->findOrFail($id);
    }

    public function deleteById($id)
    {
        return Category::findOrFail($id)->delete();
    }

    public function getForHotel(int $hotelId, array $with = [], array $withCount = [])
    {
        return Category::query()
            ->whereHas('products', function ($q) use ($hotelId) {
                $q->whereHas('hotels', function ($hq) use ($hotelId) {
                    $hq->where('hotels.id', $hotelId);
                })->where('status', Product::STATUS_ACTIVE);
            })
            ->with($with)
            ->withCount($withCount)
            ->get();
    }

    public function getAll(array $with = [], array $withCount = [])
    {
        return Category::query()
            ->with($with)
            ->withCount($withCount)
            ->get();
    }
}
