<?php

namespace App\Repositories;

use App\Models\Hotel;

class HotelRepository
{
    public function paginate(int $perPage = 10, array $with = [], array $withCount = [], string $search = '', ?string $status = null)
    {
        $query = Hotel::query()->with($with)->withCount($withCount);

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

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
        return Hotel::create($data);
    }

    public function update(Hotel $hotel, array $data)
    {
        return $hotel->update($data);
    }

    public function updateById(int $id, array $data)
    {
        return Hotel::findOrFail($id)->update($data);
    }

    public function delete(Hotel $hotel)
    {
        return $hotel->delete();
    }

    public function deleteById(int $id)
    {
        return Hotel::findOrFail($id)->delete();
    }

    public function findById(int $id, array $with = [], array $withCount = [])
    {
        return Hotel::with($with)->withCount($withCount)->findOrFail($id);
    }

    public function toggleStatus(Hotel $hotel)
    {
        return $hotel->update(['status' => $hotel->status === Hotel::STATUS_ACTIVE ? Hotel::STATUS_INACTIVE : Hotel::STATUS_ACTIVE]);
    }

    public function isActive(Hotel $hotel)
    {
        return $hotel->status === Hotel::STATUS_ACTIVE;
    }

    public function isInactive(Hotel $hotel)
    {
        return $hotel->status === Hotel::STATUS_INACTIVE;
    }
}
