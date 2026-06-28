<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHotelRoomUserRequest;
use App\Http\Requests\UpdateHotelRoomUserRequest;
use App\Models\Hotel;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HotelRoomUserController extends Controller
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

        return view('dashboard.hotel-room-users.index', compact('hotels'));
    }

    public function create(): View
    {
        $hotels = $this->hotelSelectOptions();

        return view('dashboard.hotel-room-users.create', compact('hotels'));
    }

    public function store(StoreHotelRoomUserRequest $request): RedirectResponse
    {
        $this->userService->create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
            'hotel_room_id' => $request->validated('hotel_room_id'),
            'room_number' => $request->validated('room_number'),
            'hotel_moderator_id' => null,
            'status' => $request->validated('status', User::STATUS_ACTIVE),
        ]);

        return redirect()
            ->route('dashboard.hotel-room-users.index')
            ->with('success', __('Hotel Room created successfully.'));
    }

    public function edit(User $hotel_room_user): View
    {
        $this->ensureHotelRoomUser($hotel_room_user);

        $hotels = $this->hotelSelectOptions();

        return view('dashboard.hotel-room-users.edit', [
            'roomUser' => $hotel_room_user,
            'hotels' => $hotels,
        ]);
    }

    public function update(UpdateHotelRoomUserRequest $request, User $hotel_room_user): RedirectResponse
    {
        $this->ensureHotelRoomUser($hotel_room_user);

        $data = [
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'hotel_room_id' => $request->validated('hotel_room_id'),
            'room_number' => $request->validated('room_number'),
            'status' => $request->validated('status', User::STATUS_ACTIVE),
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        $this->userService->update($hotel_room_user, $data);

        if ($hotel_room_user->wasChanged('email')) {
            $hotel_room_user->forceFill(['email_verified_at' => null])->save();
        }

        return redirect()
            ->route('dashboard.hotel-room-users.index')
            ->with('success', __('Hotel Room updated successfully.'));
    }

    public function destroy(User $hotel_room_user): RedirectResponse
    {
        $this->ensureHotelRoomUser($hotel_room_user);

        if ($hotel_room_user->id === auth()->id()) {
            return redirect()
                ->route('dashboard.hotel-room-users.index')
                ->with('error', __('You cannot delete your own account.'));
        }

        $this->userService->delete($hotel_room_user);

        return redirect()
            ->route('dashboard.hotel-room-users.index')
            ->with('success', __('Hotel Room removed successfully.'));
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

    protected function ensureHotelRoomUser(User $user): void
    {
        abort_unless($user->hotel_room_id !== null, 404);
    }
}
