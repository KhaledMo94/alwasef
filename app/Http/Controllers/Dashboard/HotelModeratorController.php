<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHotelModeratorRequest;
use App\Http\Requests\UpdateHotelModeratorRequest;
use App\Models\Hotel;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HotelModeratorController extends Controller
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

        return view('dashboard.hotel-moderators.index', compact('hotels'));
    }

    public function create(): View
    {
        $hotels = $this->hotelSelectOptions();

        return view('dashboard.hotel-moderators.create', compact('hotels'));
    }

    public function store(StoreHotelModeratorRequest $request): RedirectResponse
    {
        $this->userService->create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
            'hotel_moderator_id' => $request->validated('hotel_moderator_id'),
            'status' => $request->validated('status', User::STATUS_ACTIVE),
        ]);

        return redirect()
            ->route('dashboard.hotel-moderators.index')
            ->with('success', __('Hotel moderator created successfully.'));
    }

    public function edit(User $hotel_moderator): View
    {
        $this->ensureHotelModerator($hotel_moderator);

        $hotels = $this->hotelSelectOptions();

        return view('dashboard.hotel-moderators.edit', [
            'moderator' => $hotel_moderator,
            'hotels' => $hotels,
        ]);
    }

    public function update(UpdateHotelModeratorRequest $request, User $hotel_moderator): RedirectResponse
    {
        $this->ensureHotelModerator($hotel_moderator);

        $data = [
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'hotel_moderator_id' => $request->validated('hotel_moderator_id'),
            'status' => $request->validated('status', User::STATUS_ACTIVE),
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        $this->userService->update($hotel_moderator, $data);

        if ($hotel_moderator->wasChanged('email')) {
            $hotel_moderator->forceFill(['email_verified_at' => null])->save();
        }

        return redirect()
            ->route('dashboard.hotel-moderators.index')
            ->with('success', __('Hotel moderator updated successfully.'));
    }

    public function destroy(User $hotel_moderator): RedirectResponse
    {
        $this->ensureHotelModerator($hotel_moderator);

        if ($hotel_moderator->id === auth()->id()) {
            return redirect()
                ->route('dashboard.hotel-moderators.index')
                ->with('error', __('You cannot delete your own account.'));
        }

        $this->userService->delete($hotel_moderator);

        return redirect()
            ->route('dashboard.hotel-moderators.index')
            ->with('success', __('Hotel moderator removed successfully.'));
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

    protected function ensureHotelModerator(User $user): void
    {
        abort_unless($user->hotel_moderator_id !== null, 404);
    }
}
