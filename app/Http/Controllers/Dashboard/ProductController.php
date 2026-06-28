<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('dashboard.products.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::query()->orderBy('searchable_name')->get();

        return view('dashboard.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        // dd($request->all());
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
            $image_path = $image->store('products', 'public');
        }

        try {
            DB::beginTransaction();
            $product = $this->productService->create([
                'name' => $name,
                'description' => $description,
                'category_id' => $request->validated('category_id'),
                'purchase_price' => $request->validated('purchase_price', 0),
                'default_price' => $request->validated('default_price', 0),
                'status' => $request->validated('status', Product::STATUS_ACTIVE),
                'alert_quantity' => $request->validated('alert_quantity'),
                'image' => $image_path,
            ]);
            if ($request->validated('images')) {
                $images = [];
                foreach ($request->validated('images') as $image) {
                    $images[] = [$image->store('products', 'public')];
                }
                $this->productService->attachImages($product, $images);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('dashboard.products.index')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('dashboard.products.index')
            ->with('success', __('Product created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        $product->load('category');

        return view('dashboard.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $product->load(['category', 'images']);
        $categories = Category::query()->orderBy('searchable_name')->get();

        return view('dashboard.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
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
            $image_path = $request->file('image')->store('products', 'public');
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
        }

        if ($request->validated('images')) {
            $images = [];
            foreach ($request->validated('images') as $image) {
                $images[] = [$image->store('products', 'public')];
            }
            $this->productService->attachImages($product, $images);
        }

        $this->productService->update($product, [
            'name' => $name,
            'description' => $description,
            'category_id' => $request->validated('category_id'),
            'purchase_price' => $request->validated('purchase_price', 0),
            'default_price' => $request->validated('default_price', 0),
            'status' => $request->validated('status', Product::STATUS_ACTIVE),
            'alert_quantity' => $request->validated('alert_quantity'),
            'image'     => $image_path
        ]);

        return redirect()
            ->route('dashboard.products.index')
            ->with('success', __('Product updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->productService->delete($product);

        return redirect()
            ->route('dashboard.products.index')
            ->with('success', __('Product deleted successfully.'));
    }

    /**
     * Remove a gallery image via AJAX (used on product edit).
     */
    public function detachImage(Product $product, ProductImage $image): JsonResponse
    {
        if ((int) $image->product_id !== (int) $product->id) {
            return response()->json(['message' => __('Unauthorized.')], 403);
        }
        $this->productService->detachImage($image);
        return response()->json(['message' => __('Image removed successfully.')]);
    }
}
