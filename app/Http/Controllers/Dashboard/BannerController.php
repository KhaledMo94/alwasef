<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreBannerRequest;
use App\Http\Requests\Dashboard\UpdateBannerRequest;
use App\Models\Banner;
use App\Services\BannerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function __construct(
        protected BannerService $bannerService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $banners = $this->bannerService->paginate();
        return view('dashboard.banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('dashboard.banners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBannerRequest $request): RedirectResponse
    {
        $this->bannerService->create($request->validated());

        return redirect()
            ->route('dashboard.banners.index')
            ->with('success', __('Banner created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Banner $banner): View
    {
        $banner->load('bannerable');
        return view('dashboard.banners.show', compact('banner'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banner $banner): View
    {
        $banner->load('bannerable');
        return view('dashboard.banners.edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBannerRequest $request, Banner $banner): RedirectResponse
    {
        $data = $request->validated();

        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $banner->deleteImage();
            $data['image'] = null;
        }

        $this->bannerService->update($banner, $data);

        return redirect()
            ->route('dashboard.banners.index')
            ->with('success', __('Banner updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $banner): RedirectResponse
    {
        $this->bannerService->delete($banner);

        return redirect()
            ->route('dashboard.banners.index')
            ->with('success', __('Banner deleted successfully.'));
    }
}
