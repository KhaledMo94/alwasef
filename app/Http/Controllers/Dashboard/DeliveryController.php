<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreDeliveryUserRequest;
use App\Http\Requests\Dashboard\UpdateDeliveryUserRequest;
use App\Models\Hotel;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function __construct(
        protected UserService $userService,
    ) {}

    public function index(): View
    {
        $locale = app()->getLocale();
        $fallback = config('app.fallback_locale');

        $hotels = Hotel::query()
            ->orderBy('id')
            ->get()
            ->map(function (Hotel $hotel) use ($locale, $fallback) {
                return [
                    'id' => $hotel->id,
                    'name' => $hotel->getTranslation('name', $locale)
                        ?: $hotel->getTranslation('name', $fallback)
                        ?: '—',
                ];
            })
            ->values()
            ->all();

        return view('dashboard.deliveries.index', compact('hotels'));
    }

    public function create(): View
    {
        $hotels = $this->hotelSelectOptions();

        return view('dashboard.deliveries.create', compact('hotels'));
    }

    public function store(StoreDeliveryUserRequest $request): RedirectResponse
    {
        $this->userService->createDeliveryUser([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
            'status' => $request->validated('status', User::STATUS_ACTIVE),
        ], $request->validated('hotel_ids'));

        return redirect()
            ->route('dashboard.deliveries.index')
            ->with('success', __('Delivery user created successfully.'));
    }

    public function edit(User $delivery): View
    {
        $this->ensureDeliveryUser($delivery);

        $hotels = $this->hotelSelectOptions();
        $delivery->load('deliveryHotels');

        return view('dashboard.deliveries.edit', [
            'deliveryUser' => $delivery,
            'hotels' => $hotels,
        ]);
    }

    public function update(UpdateDeliveryUserRequest $request, User $delivery): RedirectResponse
    {
        $this->ensureDeliveryUser($delivery);

        $data = [
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'status' => $request->validated('status', User::STATUS_ACTIVE),
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        $previousEmail = $delivery->email;

        $this->userService->updateDeliveryUser($delivery, $data, $request->validated('hotel_ids'));

        $delivery->refresh();

        if ($delivery->email !== $previousEmail) {
            $delivery->forceFill(['email_verified_at' => null])->save();
        }

        return redirect()
            ->route('dashboard.deliveries.index')
            ->with('success', __('Delivery user updated successfully.'));
    }

    public function destroy(User $delivery): RedirectResponse
    {
        $this->ensureDeliveryUser($delivery);

        if ($delivery->id === auth()->id()) {
            return redirect()
                ->route('dashboard.deliveries.index')
                ->with('error', __('You cannot delete your own account.'));
        }

        $this->userService->delete($delivery);

        return redirect()
            ->route('dashboard.deliveries.index')
            ->with('success', __('Delivery user removed successfully.'));
    }

    /**
     * @return array<int, array{id: int, name: string}>
     */
    protected function hotelSelectOptions(): array
    {
        $locale = app()->getLocale();
        $fallback = config('app.fallback_locale');

        return Hotel::query()
            ->orderBy('id')
            ->get()
            ->map(function (Hotel $hotel) use ($locale, $fallback) {
                return [
                    'id' => $hotel->id,
                    'name' => $hotel->getTranslation('name', $locale)
                        ?: $hotel->getTranslation('name', $fallback)
                        ?: '—',
                ];
            })
            ->values()
            ->all();
    }

    protected function ensureDeliveryUser(User $user): void
    {
        abort_unless($user->hasRole(User::ROLE_DELIVERY), 404);
    }
}
