<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;

class ProductRepository
{
    public function paginate(int $perPage = 10, array $with = [], array $withCount = [], string $search = '', ?int $categoryId = null, ?string $status = null , $withSums = [])
    {
        $query = Product::query()->with($with)->withCount($withCount);

        if ($withSums) {
            foreach ($withSums as $relation => $column) {
                $query->withSum($relation, $column);
            }
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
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

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update(Product $product, array $data)
    {
        return $product->update($data);
    }

    public function updateById(int $id, array $data)
    {
        return Product::findOrFail($id)->update($data);
    }

    public function delete(Product $product)
    {
        return $product->delete();
    }

    public function deleteById(int $id)
    {
        return Product::findOrFail($id)->delete();
    }

    public function findById(int $id, array $with = [], array $withCount = [])
    {
        return Product::with($with)->withCount($withCount)->findOrFail($id);
    }

    public function attachImages(Product $product, array $images)
    {
        $images = array_map(function ($image) use ($product) {
            return [
                'product_id' => $product->id,
                'image' => $image[0],
            ];
        }, $images);
        return ProductImage::insert($images);
    }

    public function toggleStatus(Product $product)
    {
        return $product->update(['status' => $product->status === Product::STATUS_ACTIVE ? Product::STATUS_INACTIVE : Product::STATUS_ACTIVE]);
    }

    public function isAlertQuantity(Product $product)
    {
        return $product->alert_quantity && $product->quantity <= $product->alert_quantity;
    }

    public function detachImage(ProductImage $image)
    {
        return $image->delete();
    }

    public function getForHotelAndCategory(int $hotelId, int $categoryId, array $with = [], array $withCount = [])
    {
        return Product::query()
            ->where('category_id', $categoryId)
            ->where('status', Product::STATUS_ACTIVE)
            ->whereHas('hotels', function ($q) use ($hotelId) {
                $q->where('hotels.id', $hotelId);
            })
            ->with($with)
            ->withCount($withCount)
            ->get();
    }
}
