<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StorePurchaseRequest;
use App\Models\Hotel;
use App\Models\PaymentAccount;
use App\Models\Product;
use App\Models\Purchase;
use App\Repositories\ProductRepository;
use App\Services\PurchaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function __construct(
        protected PurchaseService $purchaseService,
        protected ProductRepository $productRepository,
    ) {}

    public function index(): View
    {
        return view('dashboard.purchases.index');
    }

    public function show(Purchase $purchase): View
    {
        $purchase->load(['hotel', 'user', 'paymentAccount', 'items.product']);

        return view('dashboard.purchases.show', compact('purchase'));
    }

    public function create(): View
    {
        $hotels = Hotel::query()->active()->orderBy('id')->get();
        $paymentAccounts = PaymentAccount::query()->active()->orderBy('id')->get();

        return view('dashboard.purchases.create', compact('hotels', 'paymentAccounts'));
    }

    public function store(StorePurchaseRequest $request): RedirectResponse
    {
        try {
            $this->purchaseService->createPurchaseWithLedgerAndStock(
                $request->validated(),
                $request->user()?->id,
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('Could not complete purchase. Please try again.'));
        }

        return redirect()
            ->route('dashboard.purchases.index')
            ->with('success', __('Purchase recorded successfully.'));
    }

    public function searchProducts(Request $request): JsonResponse
    {
        $search = (string) $request->query('q', '');
        $perPage = 20;

        $results = $this->productRepository->paginate(
            $perPage,
            [],
            [],
            $search,
            null,
            Product::STATUS_ACTIVE,
        );

        $locale = app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');

        $formatted = $results->getCollection()->map(function (Product $product) use ($locale, $fallback) {
            $name = $product->getTranslation('name', $locale)
                ?: $product->getTranslation('name', $fallback)
                ?: ('#'.$product->id);

            return [
                'id' => $product->id,
                'text' => $name,
                'purchase_price' => (float) $product->purchase_price,
                'default_price' => (float) $product->default_price,
            ];
        });

        return response()->json([
            'results' => $formatted,
            'pagination' => [
                'more' => $results->hasMorePages(),
            ],
        ]);
    }
}
