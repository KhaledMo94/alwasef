<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ImportOpenStockRequest;
use App\Models\Hotel;
use App\Models\OpenStock;
use App\Services\OpenStockImportTemplateService;
use App\Services\OpenStockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OpenStockController extends Controller
{
    public function __construct(
        protected OpenStockImportTemplateService $openStockImportTemplateService,
        protected OpenStockService $openStockService,
    ) {}

    public function index(): View
    {
        return view('dashboard.open-stocks.index');
    }

    public function import(): View
    {
        $hotels = Hotel::query()->active()->orderBy('id')->get();

        return view('dashboard.open-stocks.import', compact('hotels'));
    }

    public function importStore(ImportOpenStockRequest $request): RedirectResponse
    {
        $hotelId = (int) $request->validated('hotel_id');
        $importRows = $request->parsedImportRows();

        $this->openStockService->importOpeningStockFromSpreadsheet(
            $hotelId,
            $request->user()?->id,
            $importRows,
        );

        return redirect()
            ->route('dashboard.open-stocks.index')
            ->with('success', __('Opening stock imported successfully.'));
    }

    public function show(OpenStock $openStock): View
    {
        $openStock->load(['hotel', 'user', 'items.product']);

        return view('dashboard.open-stocks.show', compact('openStock'));
    }

    public function downloadTemplate(): StreamedResponse
    {
        return $this->openStockImportTemplateService->downloadResponse();
    }
}
