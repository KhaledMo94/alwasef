<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHotelRequest;
use App\Http\Requests\UpdateHotelRequest;
use App\Models\Hotel;
use App\Services\HotelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function __construct(
        protected HotelService $hotelService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('dashboard.hotels.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('dashboard.hotels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHotelRequest $request): RedirectResponse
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
            $image_path = $request->file('image')->store('hotels', 'public');
        }

        $data = [
            'name' => $name,
            'description' => $description,
            'image' => $image_path,
            'status' => $request->validated('status', Hotel::STATUS_ACTIVE),
            'address' => $request->validated('address'),
            'phone' => $request->validated('phone'),
            'email' => $request->validated('email'),
        ];

        $hotel = $this->hotelService->create($data);

        return redirect()
            ->route('dashboard.hotels.index')
            ->with('success', __('Hotel created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Hotel $hotel): View
    {
        return view('dashboard.hotels.show', compact('hotel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hotel $hotel): View
    {
        return view('dashboard.hotels.edit', compact('hotel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHotelRequest $request, Hotel $hotel): RedirectResponse
    {
        $name = [];
        $description = [];
        foreach (config('app.application_locales') as $localeConfig) {
            $code = $localeConfig['code'];
            $name[$code] = $request->input('name.' . $code);
            $description[$code] = $request->input('description.' . $code);
        }

        if ($request->boolean('remove_image')) {
            if($hotel->image && Storage::disk('public')->exists($hotel->image)) {
                Storage::disk('public')->delete($hotel->image);
            }
        }

        $image_path = null;
        if ($request->hasFile('image')) {
            $image_path = $request->file('image')->store('hotels', 'public');
            if($hotel->image && Storage::disk('public')->exists($hotel->image)) {
                Storage::disk('public')->delete($hotel->image);
            }
        }
        $data = [
            'name' => $name,
            'description' => $description,
            'status' => $request->validated('status', Hotel::STATUS_ACTIVE),
            'address' => $request->validated('address'),
            'phone' => $request->validated('phone'),
            'email' => $request->validated('email'),
        ];
        if($image_path) {
            $data['image'] = $image_path;
        }
        $this->hotelService->update($hotel, $data);

        return redirect()
            ->route('dashboard.hotels.index')
            ->with('success', __('Hotel updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hotel $hotel): RedirectResponse
    {
        $this->hotelService->delete($hotel);

        return redirect()
            ->route('dashboard.hotels.index')
            ->with('success', __('Hotel deleted successfully.'));
    }
}
