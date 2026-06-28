<?php

namespace App\Repositories;

use App\Models\Banner;

class BannerRepository
{
    /**
     * Paginate the banners.
     */
    public function paginate($perPage = 10, $with = [], $withCount = [], $search = '', $status = null)
    {
        $query = Banner::query()->with($with)->withCount($withCount);

        if ($status !== null) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $term = '%' . trim($search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Create a new banner.
     */
    public function create(array $data)
    {
        return Banner::create($data);
    }

    /**
     * Update an existing banner.
     */
    public function update(Banner $banner, array $data)
    {
        return $banner->update($data);
    }

    /**
     * Find a banner by ID.
     */
    public function findById($id, $with = [], $withCount = [])
    {
        return Banner::with($with)->withCount($withCount)->findOrFail($id);
    }

    /**
     * Delete a banner.
     */
    public function delete(Banner $banner)
    {
        return $banner->delete();
    }

    /**
     * Get all banners.
     */
    public function getAll(array $with = [], array $withCount = [], $status = null)
    {
        $query = Banner::query()
            ->with($with)
            ->withCount($withCount);

        if ($status !== null) {
            $query->where('status', $status);
        }

        return $query->get();
    }
}
