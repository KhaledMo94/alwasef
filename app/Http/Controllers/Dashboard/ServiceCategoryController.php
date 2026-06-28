<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Services\CategoryService;
use App\Services\ServiceCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;

class ServiceCategoryController extends Controller
{
    public function __construct(
        protected ServiceCategoryService $serviceCategoryService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('dashboard.service-categories.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('dashboard.service-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $name = [];
        $description = [];
        foreach (config('app.application_locales') as $localeConfig) {
            $code = $localeConfig['code'];
            $name[$code] = $request->input('name.' . $code);
            $description[$code] = $request->input('description.' . $code);
        }
        $data = [
            'name' => $name,
            'description' => $description,
            'image' => null,
        ];

        $serviceCategory = $this->serviceCategoryService->create($data);

        if ($request->hasFile('image')) {
            $serviceCategory->storeImage($request->file('image'));
        }

        return redirect()
            ->route('dashboard.service-categories.index')
            ->with('success', __('Service category created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceCategory $serviceCategory): View
    {
        $serviceCategory->loadCount('services');

        return view('dashboard.service-categories.show', compact('serviceCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceCategory $serviceCategory): View
    {
        return view('dashboard.service-categories.edit', compact('serviceCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, ServiceCategory $serviceCategory): RedirectResponse
    {
        $name = [];
        $description = [];
        foreach (config('app.application_locales') as $localeConfig) {
            $code = $localeConfig['code'];
            $name[$code] = $request->input('name.' . $code);
            $description[$code] = $request->input('description.' . $code);
        }

        $serviceCategory->update([
            'name' => $name,
            'description' => $description,
        ]);

        if ($request->boolean('remove_image')) {
            $serviceCategory->deleteImage();
        }

        if ($request->hasFile('image')) {
            $serviceCategory->storeImage($request->file('image'));
        }

        return redirect()
            ->route('dashboard.service-categories.index')
            ->with('success', __('Service category updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceCategory $serviceCategory): RedirectResponse
    {
        $serviceCategory->delete();

        return redirect()
            ->route('dashboard.service-categories.index')
            ->with('success', __('Service category deleted successfully.'));
    }
}
