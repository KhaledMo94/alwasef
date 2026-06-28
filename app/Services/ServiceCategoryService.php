<?php

namespace App\Services;

use App\Models\Category;
use App\Models\ServiceCategory;
use App\Repositories\ServiceCategoryRepository;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ServiceCategoryService
{
    public function __construct(
        protected ServiceCategoryRepository $serviceCategoryRepository,
    ) {}

    public function paginate($perPage = 10, $with = [], $withCount = [], $search = '')
    {
        return $this->serviceCategoryRepository->paginate($perPage, $with, $withCount, $search);
    }

    public function create(array $data)
    {
        return $this->serviceCategoryRepository->create($data);
    }

    public function update(ServiceCategory $serviceCategory, array $data)
    {
        return $this->serviceCategoryRepository->update($serviceCategory, $data);
    }

    public function updateById($id, array $data)
    {
        return $this->serviceCategoryRepository->updateById($id, $data);
    }

    public function findById($id, $with = [], $withCount = [])
    {
        return $this->serviceCategoryRepository->findById($id, $with, $withCount);
    }

    public function delete(ServiceCategory $serviceCategory)
    {
        return $this->serviceCategoryRepository->delete($serviceCategory);
    }

    public function deleteById($id)
    {
        return $this->serviceCategoryRepository->deleteById($id);
    }

    public function getAll(array $with = [], array $withCount = [])
    {
        return $this->serviceCategoryRepository->getAll($with, $withCount);
    }
}
