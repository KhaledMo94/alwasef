<?php

namespace App\Repositories;

use App\Models\Service;
use App\Models\ServiceCategory;

class ServiceCategoryRepository
{
    public function paginate($perPage = 10, $with = [], $withCount = [], $search = '')
    {
        $query = ServiceCategory::query()->with($with)->withCount($withCount);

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
        return ServiceCategory::create($data);
    }

    public function update(ServiceCategory $serviceCategory, array $data)
    {
        return $serviceCategory->update($data);
    }

    public function updateById($id, array $data)
    {
        return ServiceCategory::findOrFail($id)->update($data);
    }

    public function delete(ServiceCategory $serviceCategory)
    {
        return $serviceCategory->delete();
    }

    public function findById($id, $with = [], $withCount = [])
    {
        return ServiceCategory::with($with)->withCount($withCount)->findOrFail($id);
    }

    public function deleteById($id)
    {
        return ServiceCategory::findOrFail($id)->delete();
    }

    public function getForHotel(int $hotelId, array $with = [], array $withCount = [])
    {
        return ServiceCategory::query()
            ->whereHas('services', function ($q) use ($hotelId) {
                $q->whereHas('hotels', function ($hq) use ($hotelId) {
                    $hq->where('hotels.id', $hotelId);
                })->where('status', Service::STATUS_ACTIVE);
            })
            ->with($with)
            ->withCount($withCount)
            ->get();
    }

    public function getAll(array $with = [], array $withCount = [])
    {
        return ServiceCategory::query()
            ->with($with)
            ->withCount($withCount)
            ->get();
    }
}
