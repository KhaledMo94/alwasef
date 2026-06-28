<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepositories;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class CategoryService
{
    public function __construct(
        protected CategoryRepositories $categoryRepositories,
    ) {
    }

    public function paginate($perPage = 10, $with = [], $withCount = [], $search = '')
    {
        return $this->categoryRepositories->paginate($perPage, $with, $withCount, $search);
    }

    public function create(array $data)
    {
        return $this->categoryRepositories->create($data);
    }

    public function update(Category $category, array $data)
    {
        return $this->categoryRepositories->update($category, $data);
    }

    public function updateById($id, array $data)
    {
        return $this->categoryRepositories->updateById($id, $data);
    }

    public function findById($id, $with = [], $withCount = [])
    {
        return $this->categoryRepositories->findById($id, $with, $withCount);
    }

    public function delete(Category $category)
    {
        return $this->categoryRepositories->delete($category);
    }

    public function deleteById($id)
    {
        return $this->categoryRepositories->deleteById($id);
    }

    public function getAll(array $with = [], array $withCount = [])
    {
        return $this->categoryRepositories->getAll($with, $withCount);
    }
}
