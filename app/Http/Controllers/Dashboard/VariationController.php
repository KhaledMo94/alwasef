<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVariationRequest;
use App\Http\Requests\UpdateVariationRequest;
use App\Models\Variation;
use App\Services\VariationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VariationController extends Controller
{
    public function __construct(
        protected VariationService $variationService,
    ) {}

    public function index(): View
    {
        return view('dashboard.variations.index');
    }

    public function create(): View
    {
        return view('dashboard.variations.create');
    }

    public function store(StoreVariationRequest $request): RedirectResponse
    {
        $this->variationService->createWithOptions(
            $this->variationPayload($request),
            array_values($request->input('options', [])),
        );

        return redirect()
            ->route('dashboard.variations.index')
            ->with('success', __('Variation created successfully.'));
    }

    public function show(Variation $variation): View
    {
        $variation->load('options')->loadCount('options');

        return view('dashboard.variations.show', compact('variation'));
    }

    public function edit(Variation $variation): View
    {
        $variation->load('options');

        return view('dashboard.variations.edit', compact('variation'));
    }

    public function update(UpdateVariationRequest $request, Variation $variation): RedirectResponse
    {
        $this->variationService->updateWithOptions(
            $variation,
            $this->variationPayload($request),
            array_values($request->input('options', [])),
        );

        return redirect()
            ->route('dashboard.variations.show', $variation)
            ->with('success', __('Variation updated successfully.'));
    }

    public function destroy(Variation $variation): RedirectResponse
    {
        $this->variationService->delete($variation);

        return redirect()
            ->route('dashboard.variations.index')
            ->with('success', __('Variation deleted successfully.'));
    }

    /**
     * @return array{name: array<string, string>, description: array<string, ?string>}
     */
    protected function variationPayload(StoreVariationRequest|UpdateVariationRequest $request): array
    {
        $name = [];
        $description = [];

        foreach (config('app.application_locales', []) as $localeConfig) {
            $code = $localeConfig['code'];
            $name[$code] = (string) $request->input('name.'.$code);
            $description[$code] = $request->input('description.'.$code);
        }

        return [
            'name' => $name,
            'description' => $description,
        ];
    }
}
