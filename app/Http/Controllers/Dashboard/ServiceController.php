<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceImage;
use App\Services\ServiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceService $serviceService,
    ) {}

    public function index(): View
    {
        return view('dashboard.services.index');
    }

    public function create(): View
    {
        $serviceCategories = ServiceCategory::query()->orderBy('searchable_name')->get();
        $selectedCategoryId = request()->integer('service_category_id') ?: null;
        if ($selectedCategoryId && ! $serviceCategories->contains('id', $selectedCategoryId)) {
            $selectedCategoryId = null;
        }
        if ($selectedCategoryId === null && $serviceCategories->isNotEmpty()) {
            $selectedCategoryId = $serviceCategories->first()->id;
        }

        return view('dashboard.services.create', compact('serviceCategories', 'selectedCategoryId'));
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $name = [];
        $description = [];
        foreach (config('app.application_locales') as $localeConfig) {
            $code = $localeConfig['code'];
            $name[$code] = $request->input('name.' . $code);
            $description[$code] = $request->input('description.' . $code);
        }

        try {
            DB::beginTransaction();
            $service = $this->serviceService->create([
                'name' => $name,
                'description' => $description,
                'service_category_id' => $request->validated('service_category_id'),
                'status' => $request->validated('status', Service::STATUS_ACTIVE),
                'image' => null,
            ]);

            if ($request->hasFile('image')) {
                $service->storeImage($request->file('image'));
            }

            if ($request->hasFile('images')) {
                $galleryPaths = [];
                foreach ($request->file('images') as $file) {
                    if ($file->isValid()) {
                        $path = $file->store('services/' . $service->id . '/gallery', 'public');
                        if ($path) {
                            $galleryPaths[] = [$path];
                        }
                    }
                }
                if ($galleryPaths !== []) {
                    $this->serviceService->attachImages($service, $galleryPaths);
                }
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->route('dashboard.services.index')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('dashboard.services.index')
            ->with('success', __('Service created successfully.'));
    }

    public function show(Service $service): View
    {
        $service->load(['serviceCategory', 'images']);

        return view('dashboard.services.show', compact('service'));
    }

    public function edit(Service $service): View
    {
        $service->load(['serviceCategory', 'images']);
        $serviceCategories = ServiceCategory::query()->orderBy('searchable_name')->get();

        return view('dashboard.services.edit', compact('service', 'serviceCategories'));
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $name = [];
        $description = [];
        foreach (config('app.application_locales') as $localeConfig) {
            $code = $localeConfig['code'];
            $name[$code] = $request->input('name.' . $code);
            $description[$code] = $request->input('description.' . $code);
        }

        try {
            DB::beginTransaction();

            $this->serviceService->update($service, [
                'name' => $name,
                'description' => $description,
                'service_category_id' => $request->validated('service_category_id'),
                'status' => $request->validated('status', Service::STATUS_ACTIVE),
            ]);

            if ($request->boolean('remove_image')) {
                $service->deleteImage();
            }

            if ($request->hasFile('image')) {
                $service->storeImage($request->file('image'));
            }

            $removeIds = $request->input('remove_image_ids', []);
            if (is_array($removeIds)) {
                foreach ($removeIds as $id) {
                    $image = $this->serviceService->findImageById((int) $id);
                    if ($image && (int) $image->service_id === (int) $service->id) {
                        $this->serviceService->detachImage($image);
                    }
                }
            }

            if ($request->hasFile('images')) {
                $galleryPaths = [];
                foreach ($request->file('images') as $file) {
                    if ($file->isValid()) {
                        $path = $file->store('services/' . $service->id . '/gallery', 'public');
                        if ($path) {
                            $galleryPaths[] = [$path];
                        }
                    }
                }
                if ($galleryPaths !== []) {
                    $this->serviceService->attachImages($service, $galleryPaths);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('dashboard.services.index')
            ->with('success', __('Service updated successfully.'));
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->serviceService->delete($service);

        return redirect()
            ->route('dashboard.services.index')
            ->with('success', __('Service deleted successfully.'));
    }

    public function detachImage(Service $service, ServiceImage $image): JsonResponse
    {
        if ((int) $image->service_id !== (int) $service->id) {
            return response()->json(['message' => __('Unauthorized.')], 403);
        }
        $this->serviceService->detachImage($image);

        return response()->json(['message' => __('Image removed successfully.')]);
    }
}
