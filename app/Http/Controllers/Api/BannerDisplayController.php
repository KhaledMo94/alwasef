<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannerResource;
use App\Services\BannerService;
use Illuminate\Http\Request;

class BannerDisplayController extends Controller
{
    public function __construct(
        protected BannerService $bannerService,
    ) {
    }

    /**
     * Display a listing of all active banners.
     */
    public function banners(Request $request)
    {
        $perPage = $request->query('limit', 10);
        
        $banners = $this->bannerService->paginate($perPage, ['bannerable'], [], '', 'active');

        return BannerResource::collection($banners);
    }
}
