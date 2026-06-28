<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function paginate(int $perPage = 10,
        array $with = [],
        array $withCount = [],
        string $search = '',
        ?int $hotelModeratorId = null,
        ?int $hotelRoomId = null,
        ?string $status = null,
        $scope = null,
        $filterParams = [],
        ?int $deliveryHotelId = null,
        $roles = [])
    {
        $query = User::query()->with($with)->withCount($withCount);

        if ($hotelModeratorId) {
            $query->where('hotel_moderator_id', $hotelModeratorId);
        }

        if ($hotelRoomId) {
            $query->where('hotel_room_id', $hotelRoomId);
        }

        if ($scope) {
            if ($scope == 'hotelModerator') {
                $query->hotelModerator();
            }
            if ($scope == 'hotelRoom') {
                $query->hotelRoom();
            }
            if ($scope == 'delivery') {
                $query->deliveryStaff();
            }
        }

        if ($deliveryHotelId !== null) {
            $query->whereHas('deliveryHotels', function ($q) use ($deliveryHotelId) {
                $q->where('hotels.id', $deliveryHotelId);
            });
        }

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $term = '%'.trim($search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('room_number', 'like', $term);
            });
        }

        if ($filterParams) {
            $query->where($filterParams);
        }

        if ($roles) {
            $query->whereHas('roles', function ($q) use ($roles) {
                $q->whereIn('name', $roles);
            });
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data)
    {
        return User::create($data);
    }

    public function update(User $user, array $data)
    {
        return $user->update($data);
    }

    public function updateById(int $id, array $data)
    {
        return User::findOrFail($id)->update($data);
    }

    public function delete(User $user)
    {
        return $user->delete();
    }

    public function deleteById(int $id)
    {
        return User::findOrFail($id)->delete();
    }

    public function findById(int $id, array $with = [], array $withCount = [])
    {
        return User::with($with)->withCount($withCount)->findOrFail($id);
    }

    public function toggleStatus(User $user)
    {
        return $user->update(['status' => $user->status === User::STATUS_ACTIVE ? User::STATUS_INACTIVE : User::STATUS_ACTIVE]);
    }

    public function toggleOnline(User $user): bool
    {
        return $user->update(['is_online' => ! $user->is_online]);
    }

    public function isActive(User $user)
    {
        return $user->status === User::STATUS_ACTIVE;
    }

    public function isInactive(User $user)
    {
        return $user->status === User::STATUS_INACTIVE;
    }

    public function getByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }

    public function deleteAccessToken(User $user, string $token)
    {
        return $user->tokens()->where('token', $token)->delete();
    }

    public function deleteAllAccessTokens(User $user)
    {
        return $user->tokens()->delete();
    }

    public function assignRole(User $user, array $roles)
    {
        return $user->assignRole($roles);
    }

    public function removeRole(User $user, array $roles)
    {
        return $user->removeRole($roles);
    }

    /**
     * @param  array<int, int|string>  $hotelIds
     * @return array{attached: array, detached: array, updated: array}
     */
    public function syncDeliveryHotels(User $user, array $hotelIds): array
    {
        $ids = array_values(array_unique(array_map(static fn ($id) => (int) $id, $hotelIds)));

        return $user->deliveryHotels()->sync($ids);
    }

    public function assignDeliveryRole(User $user): void
    {
        $user->assignRole(User::ROLE_DELIVERY);
    }
}
