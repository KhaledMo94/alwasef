<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Repositories\ProductRepository;
use App\Repositories\ServiceRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SearchController extends Controller
{
    protected $productRepository;
    protected $serviceRepository;

    public function __construct(ProductRepository $productRepository, ServiceRepository $serviceRepository)
    {
        $this->productRepository = $productRepository;
        $this->serviceRepository = $serviceRepository;
    }

    public function searchItems(Request $request)
    {
        $type = $request->query('type');
        $search = $request->query('q', '');
        $page = $request->query('page', 1);
        $perPage = 15;

        if ($type === 'App\Models\Product') {
            $results = $this->productRepository->paginate($perPage, [], [], $search, null, 'active');
        } elseif ($type === 'App\Models\Service') {
            $results = $this->serviceRepository->paginate($perPage, [], [], $search, null, 'active');
        } else {
            return response()->json(['results' => []]);
        }

        $formatted = $results->getCollection()->map(function ($item) {
            return [
                'id' => $item->id,
                'text' => $item->name, // Translatable trait handles locale
                'image' => $item->image ? url(Storage::url($item->image)) : null,
            ];
        });

        return response()->json([
            'results' => $formatted,
            'pagination' => [
                'more' => $results->hasMorePages()
            ]
        ]);
    }
}
