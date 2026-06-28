<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Hotel;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StockController extends Controller
{
    public function __construct(
        protected StockService $stockService,
    ) {}

    /**
     * Stock overview: totals per product (Livewire filters on the index view).
     */
    public function index(): View
    {
        return view('dashboard.stocks.index');
    }

    /**
     * Show export filters and filtered stock rows.
     */
    public function exportView(Request $request): View
    {
        $categoryId = $request->integer('category_id') ?: null;
        $hotelId = $request->integer('hotel_id') ?: null;

        $categories = Category::query()->orderBy('id')->get();
        $hotels = Hotel::query()->active()->orderBy('id')->get();
        $selectedHotel = $hotelId ? $hotels->firstWhere('id', $hotelId) : null;

        $stockRows = $this->stockService->stockOverview(
            20,
            ['category'],
            [],
            '',
            null,
            $hotelId,
            $categoryId
        )->withQueryString();

        return view('dashboard.stocks.export', compact(
            'categories',
            'hotels',
            'selectedHotel',
            'stockRows',
            'categoryId',
            'hotelId'
        ));
    }

    /**
     * Download stock details as CSV with category/hotel filters.
     */
    public function exportDownload(Request $request): StreamedResponse
    {
        $categoryId = $request->integer('category_id') ?: null;
        $hotelId = $request->integer('hotel_id') ?: null;
        $selectedHotel = $hotelId ? Hotel::query()->find($hotelId) : null;

        $filename = 'stock-details-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($categoryId, $hotelId, $selectedHotel) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Product Name', 'Category', 'Hotel Scope', 'Total Quantity']);

            $rows = $this->stockService->stockOverview(
                100000,
                ['category'],
                [],
                '',
                null,
                $hotelId,
                $categoryId
            );

            foreach ($rows as $product) {
                $category = $product->category;
                $locale = app()->getLocale();
                $fallback = config('app.fallback_locale', 'en');

                $productName = $product
                    ? ($product->getTranslation('name', $locale) ?: $product->getTranslation('name', $fallback) ?: '')
                    : '';
                $categoryName = $category
                    ? ($category->getTranslation('name', $locale) ?: $category->getTranslation('name', $fallback) ?: '')
                    : '';
                $hotelName = $selectedHotel
                    ? ($selectedHotel->getTranslation('name', $locale) ?: $selectedHotel->getTranslation('name', $fallback) ?: '')
                    : __('All hotels');

                fputcsv($out, [
                    $productName,
                    $categoryName,
                    $hotelName,
                    (int) ($product->total_quantity ?? 0),
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
