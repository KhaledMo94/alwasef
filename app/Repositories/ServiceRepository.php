<?php

namespace App\Repositories;

use App\Models\Service;
use App\Models\ServiceImage;

class ServiceRepository
{
    public function paginate(int $perPage = 10, array $with = [], array $withCount = [], string $search = '', ?int $serviceCategoryId = null, ?string $status = null)
    {
        $query = Service::query()->with($with)->withCount($withCount);

        if ($serviceCategoryId) {
            $query->where('service_category_id', $serviceCategoryId);
        }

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

    public function create(array $data): Service
    {
        return Service::create($data);
    }

    public function update(Service $service, array $data): bool
    {
        return $service->update($data);
    }

    public function delete(Service $service): bool
    {
        return $service->delete();
    }

    public function findById(int $id, array $with = [], array $withCount = []): Service
    {
        return Service::with($with)->withCount($withCount)->findOrFail($id);
    }

    /**
     * @param  array<int, array{0: string}>  $images
     */
    public function attachImages(Service $service, array $images): bool
    {
        $rows = array_map(function ($image) use ($service) {
            return [
                'service_id' => $service->id,
                'image' => $image[0],
            ];
        }, $images);

        return ServiceImage::insert($rows);
    }

    public function detachImage(ServiceImage $image): bool
    {
        return $image->delete();
    }

    public function findImageById(int $id): ?ServiceImage
    {
        return ServiceImage::query()->find($id);
    }

    public function getForHotelAndCategory(int $hotelId, int $serviceCategoryId, array $with = [], array $withCount = [])
    {
        return Service::query()
            ->where('service_category_id', $serviceCategoryId)
            ->where('status', Service::STATUS_ACTIVE)
            ->whereHas('hotels', function ($q) use ($hotelId) {
                $q->where('hotels.id', $hotelId);
            })
            ->with($with)
            ->withCount($withCount)
            ->get();
    }
}
