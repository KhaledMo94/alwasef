<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHotelServicesRequest;
use App\Models\Hotel;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HotelServiceController extends Controller
{
    public function index(): View
    {
        $hotels = Hotel::query()->active()->orderBy('id')->get();
        $selectedHotelId = request()->integer('hotel_id') ?: null;
        $serviceCategoryId = request()->integer('service_category_id') ?: null;
        $serviceSearch = trim((string) request('service_search', ''));
        $selectedHotel = $selectedHotelId
            ? $hotels->firstWhere('id', $selectedHotelId)
            : null;

        $serviceCategories = ServiceCategory::query()->orderBy('id')->get();

        $services = Service::query()
            ->active()
            ->with('serviceCategory')
            ->when($serviceCategoryId !== null, fn ($q) => $q->where('service_category_id', $serviceCategoryId))
            ->when($serviceSearch !== '', function ($q) use ($serviceSearch) {
                $term = '%'.$serviceSearch.'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('searchable_name', 'like', $term)
                        ->orWhere('searchable_description', 'like', $term);
                });
            })
            ->orderBy('id')
            ->paginate(30, ['*'], 'services_page')
            ->withQueryString();

        $assignedServices = [];
        if ($selectedHotel) {
            $pageServiceIds = $services->getCollection()->pluck('id');
            $assignedServices = $selectedHotel->services()
                ->whereIn('services.id', $pageServiceIds)
                ->get()
                ->mapWithKeys(fn (Service $service) => [
                    $service->id => [
                        'enabled' => true,
                        'price' => (float) $service->pivot->price,
                    ],
                ])
                ->toArray();
        }

        return view('dashboard.hotel-services.index', compact(
            'hotels',
            'selectedHotel',
            'serviceCategories',
            'serviceCategoryId',
            'serviceSearch',
            'services',
            'assignedServices'
        ));
    }

    public function update(UpdateHotelServicesRequest $request, Hotel $hotel): RedirectResponse
    {
        $rawServices = $request->input('services', []);

        foreach ($rawServices as $serviceId => $row) {
            $enabled = (bool) data_get($row, 'enabled', false);
            $id = (int) $serviceId;
            $price = data_get($row, 'price');

            if (! $enabled) {
                $hotel->services()->detach($id);
                continue;
            }

            if ($price === null || $price === '') {
                continue;
            }

            $hotel->services()->syncWithoutDetaching([
                $id => ['price' => round((float) $price, 2)],
            ]);
        }

        return redirect()
            ->route('dashboard.hotel-services.index', [
                'hotel_id' => $hotel->id,
                'service_category_id' => $request->input('service_category_id'),
                'service_search' => $request->input('service_search'),
                'services_page' => $request->input('services_page'),
            ])
            ->with('success', __('Hotel services updated successfully.'));
    }
}
