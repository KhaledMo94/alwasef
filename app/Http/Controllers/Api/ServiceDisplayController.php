<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceCategoryResource;
use App\Http\Resources\ServiceResource;
use App\Models\ServiceCategory;
use App\Repositories\ServiceCategoryRepository;
use App\Repositories\ServiceRepository;
use App\Services\ServiceCategoryService;
use App\Services\ServiceService;
use Illuminate\Http\Request;

class ServiceDisplayController extends Controller
{
    public function __construct(
        protected ServiceCategoryService $serviceCategoryService,
        protected ServiceService $serviceService,
    ) {}

    public function categories(Request $request)
    {
        $categories = $this->serviceCategoryService->getAll();

        return ServiceCategoryResource::collection($categories);
    }

    public function services(Request $request, ServiceCategory $serviceCategory)
    {
        $hotelId = $request->user()->hotel_room_id;
        
        if (! $hotelId) {
            return response()->json(['message' => 'Unauthorized or no hotel assigned.'], 403);
        }

        $services = $this->serviceService->getForHotelAndCategory(
            $hotelId, 
            $serviceCategory->id,
            ['images'] // Load images
        );

        return ServiceResource::collection($services);
    }
}
