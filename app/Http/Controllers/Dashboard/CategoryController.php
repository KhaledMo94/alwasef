<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('dashboard.categories.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('dashboard.categories.create');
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
        $image_path = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image_path = $image->store('categories', 'public');
        }

        $data = [
            'name' => $name,
            'description' => $description,
            'image' => $image_path,
        ];

        $category = $this->categoryService->create($data);

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', __('Category created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): View
    {
        $category->loadCount('products');

        return view('dashboard.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): View
    {
        return view('dashboard.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $name = [];
        $description = [];
        foreach (config('app.application_locales') as $localeConfig) {
            $code = $localeConfig['code'];
            $name[$code] = $request->input('name.' . $code);
            $description[$code] = $request->input('description.' . $code);
        }

        $category->update([
            'name' => $name,
            'description' => $description,
        ]);

        if ($request->boolean('remove_image')) {
            $category->deleteImage();
        }

        if ($request->hasFile('image')) {
            $category->storeImage($request->file('image'));
        }

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', __('Category updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', __('Category deleted successfully.'));
    }
}
