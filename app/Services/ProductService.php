<?php


namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use App\Repositories\ProductRepository;

class ProductService
{
    public function __construct(
        protected ProductRepository $productRepository,
    ) {
    }

    public function paginate(int $perPage = 10, array $with = [], array $withCount = [], string $search = '', ?int $categoryId = null, ?string $status = null, $withSums = [])
    {
        return $this->productRepository->paginate($perPage, $with, $withCount, $search, $categoryId, $status, $withSums);
    }

    public function create(array $data)
    {
        return $this->productRepository->create($data);
    }

    public function update(Product $product, array $data)
    {
        return $this->productRepository->update($product, $data);
    }

    public function updateById(int $id, array $data)
    {
        return $this->productRepository->updateById($id, $data);
    }

    public function delete(Product $product)
    {
        return $this->productRepository->delete($product);
    }

    public function deleteById(int $id)
    {
        return $this->productRepository->deleteById($id);
    }

    public function findById(int $id, array $with = [], array $withCount = [])
    {
        return $this->productRepository->findById($id, $with, $withCount);
    }

    public function attachImages(Product $product, array $images)
    {
        return $this->productRepository->attachImages($product, $images);
    }

    // public function detachImages(Product $product)
    // {
    //     return $this->productRepository->detachImages($product);
    // }

    public function detachImage(ProductImage $image)
    {
        return $this->productRepository->detachImage($image);
    }

    public function toggleStatus(Product $product)
    {
        return $this->productRepository->toggleStatus($product);
    }

    public function isAlertQuantity(Product $product)
    {
        return $this->productRepository->isAlertQuantity($product);
    }

    // public function findImageById(int $id)
    // {
    //     return $this->productRepository->findImageById($id);
    // }

    public function getForHotelAndCategory(int $hotelId, int $categoryId, array $with = [], array $withCount = [])
    {
        return $this->productRepository->getForHotelAndCategory($hotelId, $categoryId, $with, $withCount);
    }

}
