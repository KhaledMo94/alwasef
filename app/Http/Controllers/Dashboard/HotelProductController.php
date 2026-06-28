<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHotelProductsRequest;
use App\Models\Category;
use App\Models\Hotel;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HotelProductController extends Controller
{
    public function index(): View
    {
        $hotels = Hotel::query()->active()->orderBy('id')->get();
        $selectedHotelId = request()->integer('hotel_id') ?: null;
        $categoryId = request()->integer('category_id') ?: null;
        $search = trim((string) request('search', ''));
        $selectedHotel = $selectedHotelId
            ? $hotels->firstWhere('id', $selectedHotelId)
            : null;

        $categories = Category::query()->orderBy('id')->get();

        $products = Product::query()
            ->active()
            ->with('category')
            ->when($categoryId !== null, fn ($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', function ($q) use ($search) {
                $term = '%'.$search.'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('searchable_name', 'like', $term)
                        ->orWhere('searchable_description', 'like', $term);
                });
            })
            ->orderBy('id')
            ->paginate(30, ['*'], 'products_page')
            ->withQueryString();

        $assigned = [];
        if ($selectedHotel) {
            $pageProductIds = $products->getCollection()->pluck('id');
            $assigned = $selectedHotel->products()
                ->whereIn('products.id', $pageProductIds)
                ->get()
                ->mapWithKeys(fn (Product $product) => [
                    $product->id => [
                        'enabled' => true,
                        'price' => (float) $product->pivot->price,
                    ],
                ])
                ->toArray();
        }

        return view('dashboard.hotel-products.index', compact(
            'hotels',
            'selectedHotel',
            'products',
            'assigned',
            'categories',
            'categoryId',
            'search'
        ));
    }

    public function update(UpdateHotelProductsRequest $request, Hotel $hotel): RedirectResponse
    {
        $rawProducts = $request->input('products', []);

        foreach ($rawProducts as $productId => $row) {
            $enabled = (bool) data_get($row, 'enabled', false);
            $id = (int) $productId;

            $price = data_get($row, 'price');
            if (! $enabled) {
                $hotel->products()->detach($id);
                continue;
            }

            if ($price === null || $price === '') {
                continue;
            }

            $hotel->products()->syncWithoutDetaching([
                $id => ['price' => round((float) $price, 2)],
            ]);
        }

        return redirect()
            ->route('dashboard.hotel-products.index', [
                'hotel_id' => $hotel->id,
                'category_id' => $request->input('category_id'),
                'search' => $request->input('search'),
                'products_page' => $request->input('products_page'),
            ])
            ->with('success', __('Hotel products updated successfully.'));
    }
}
