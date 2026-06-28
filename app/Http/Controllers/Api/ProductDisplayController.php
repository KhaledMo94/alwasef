<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Repositories\CategoryRepositories;
use App\Repositories\ProductRepository;
use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductDisplayController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService,
        protected ProductService $productService,
    ) {}

    public function categories(Request $request)
    {
        $categories = $this->categoryService->getAll();

        return CategoryResource::collection($categories);
    }

    public function products(Request $request, Category $category)
    {
        $hotelId = $request->user()->hotel_room_id;
        
        if (! $hotelId) {
            return response()->json(['message' => 'Unauthorized or no hotel assigned.'], 403);
        }

        $products = $this->productService->getForHotelAndCategory(
            $hotelId, 
            $category->id,
            ['images'] // Load images
        );

        return ProductResource::collection($products);
    }
}
