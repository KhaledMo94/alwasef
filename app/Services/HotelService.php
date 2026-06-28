<?php


namespace App\Services;

use App\Models\Hotel;
use App\Repositories\HotelRepository;

class HotelService
{
    public function __construct(
        protected HotelRepository $hotelRepository,
    ) {}

    public function paginate(int $perPage = 10, array $with = [], array $withCount = [], string $search = '', ?string $status = null)
    {
        return $this->hotelRepository->paginate($perPage, $with, $withCount, $search, $status);
    }

    public function create(array $data)
    {
        return $this->hotelRepository->create($data);
    }

    public function update(Hotel $hotel, array $data)
    {
        return $this->hotelRepository->update($hotel, $data);
    }

    public function updateById(int $id, array $data)
    {
        return $this->hotelRepository->updateById($id, $data);
    }

    public function delete(Hotel $hotel)
    {
        return $this->hotelRepository->delete($hotel);
    }

    public function deleteById(int $id)
    {
        return $this->hotelRepository->deleteById($id);
    }

    public function findById(int $id, array $with = [], array $withCount = [])
    {
        return $this->hotelRepository->findById($id, $with, $withCount);
    }

    public function toggleStatus(Hotel $hotel)
    {
        return $this->hotelRepository->toggleStatus($hotel);
    }

    public function isActive(Hotel $hotel)
    {
        return $this->hotelRepository->isActive($hotel);
    }

    public function isInactive(Hotel $hotel)
    {
        return $this->hotelRepository->isInactive($hotel);
    }
}
