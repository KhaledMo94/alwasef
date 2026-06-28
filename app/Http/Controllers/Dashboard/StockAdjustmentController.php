<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreStockAdjustmentRequest;
use App\Models\Hotel;
use App\Services\StockAdjustmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    public function __construct(
        protected StockAdjustmentService $stockAdjustmentService,
    ) {}

    public function index(): View
    {
        return view('dashboard.stock-adjustments.index');
    }

    public function create(): View
    {
        $hotels = Hotel::query()->active()->orderBy('id')->get();

        return view('dashboard.stock-adjustments.create', compact('hotels'));
    }

    public function store(StoreStockAdjustmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('stock-adjustments', 'public');
        }

        try {
            $this->stockAdjustmentService->createAdjustmentWithStockDeduction(
                $data,
                $request->user()?->id,
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('Could not save stock adjustment. Please try again.'));
        }

        return redirect()
            ->route('dashboard.stock-adjustments.index')
            ->with('success', __('Stock adjustment recorded successfully.'));
    }
}
