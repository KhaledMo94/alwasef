<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceImage;
use App\Repositories\ServiceRepository;

class ServiceService
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
    ) {
    }

    public function paginate(int $perPage = 10, array $with = [], array $withCount = [], string $search = '', ?int $serviceCategoryId = null, ?string $status = null)
    {
        return $this->serviceRepository->paginate($perPage, $with, $withCount, $search, $serviceCategoryId, $status);
    }

    public function create(array $data): Service
    {
        return $this->serviceRepository->create($data);
    }

    public function update(Service $service, array $data): bool
    {
        return $this->serviceRepository->update($service, $data);
    }

    public function delete(Service $service): bool
    {
        return $this->serviceRepository->delete($service);
    }

    public function findById(int $id, array $with = [], array $withCount = []): Service
    {
        return $this->serviceRepository->findById($id, $with, $withCount);
    }

    /**
     * @param  array<int, array{0: string}>  $images
     */
    public function attachImages(Service $service, array $images): bool
    {
        return $this->serviceRepository->attachImages($service, $images);
    }

    public function detachImage(ServiceImage $image): bool
    {
        return $this->serviceRepository->detachImage($image);
    }

    public function findImageById(int $id): ?ServiceImage
    {
        return $this->serviceRepository->findImageById($id);
    }

    public function getForHotelAndCategory(int $hotelId, int $categoryId, array $with = [], array $withCount = [])
    {
        return $this->serviceRepository->getForHotelAndCategory($hotelId, $categoryId, $with, $withCount);
    }
}
