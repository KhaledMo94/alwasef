<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function __construct(
        protected UserRepository $userRepository,
    ) {}

    public function paginate(int $perPage = 10, array $with = [], array $withCount = [], string $search = '', ?int $hotelModeratorId = null, ?int $hotelRoomId = null, ?string $status = null, $scope = null, $filterParams = [], ?int $deliveryHotelId = null, $roles = [])
    {
        return $this->userRepository->paginate($perPage, $with, $withCount, $search, $hotelModeratorId, $hotelRoomId, $status, $scope, $filterParams, $deliveryHotelId, $roles);
    }

    public function create(array $data)
    {
        return $this->userRepository->create($data);
    }

    public function update(User $user, array $data)
    {
        return $this->userRepository->update($user, $data);
    }

    public function updateById(int $id, array $data)
    {
        return $this->userRepository->updateById($id, $data);
    }

    public function delete(User $user)
    {
        return $this->userRepository->delete($user);
    }

    public function deleteById(int $id)
    {
        return $this->userRepository->deleteById($id);
    }

    public function findById(int $id, array $with = [], array $withCount = [])
    {
        return $this->userRepository->findById($id, $with, $withCount);
    }

    public function toggleStatus(User $user)
    {
        if ($this->userRepository->isActive($user)) {
            $this->userRepository->deleteAllAccessTokens($user);
        }

        return $this->userRepository->toggleStatus($user);
    }

    public function toggleOnline(User $user): bool
    {
        return $this->userRepository->toggleOnline($user);
    }

    public function isActive(User $user)
    {
        return $this->userRepository->isActive($user);
    }

    public function isInactive(User $user)
    {
        return $this->userRepository->isInactive($user);
    }

    public function getByEmail(string $email)
    {
        return $this->userRepository->getByEmail($email);
    }

    public function deleteAccessToken(User $user, string $token)
    {
        return $this->userRepository->deleteAccessToken($user, $token);
    }

    public function deleteAllAccessTokens(User $user)
    {
        return $this->userRepository->deleteAllAccessTokens($user);
    }

    public function assignRole(User $user, array $roles)
    {
        return $this->userRepository->assignRole($user, $roles);
    }

    public function removeRole(User $user, array $roles)
    {
        return $this->userRepository->removeRole($user, $roles);
    }

    /**
     * @param  array<int, int|string>  $hotelIds
     */
    public function syncDeliveryHotels(User $user, array $hotelIds): array
    {
        return $this->userRepository->syncDeliveryHotels($user, $hotelIds);
    }

    public function assignDeliveryRole(User $user): void
    {
        $this->userRepository->assignDeliveryRole($user);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, int|string>  $hotelIds
     */
    public function createDeliveryUser(array $data, array $hotelIds): User
    {
        return DB::transaction(function () use ($data, $hotelIds): User {
            $payload = array_merge([
                'hotel_moderator_id' => null,
                'hotel_room_id' => null,
                'room_number' => null,
            ], $data);

            $user = $this->userRepository->create($payload);
            $this->userRepository->assignDeliveryRole($user);
            $this->userRepository->syncDeliveryHotels($user, $hotelIds);

            return $user->load('deliveryHotels');
        });
    }

    /**
     * @param  array<string, mixed>  $data  User attributes (password optional)
     * @param  array<int, int|string>  $hotelIds
     */
    public function updateDeliveryUser(User $user, array $data, array $hotelIds): User
    {
        return DB::transaction(function () use ($user, $data, $hotelIds): User {
            $payload = array_merge([
                'hotel_moderator_id' => null,
                'hotel_room_id' => null,
                'room_number' => null,
            ], $data);

            $this->userRepository->update($user, $payload);
            $this->userRepository->assignDeliveryRole($user);
            $this->userRepository->syncDeliveryHotels($user, $hotelIds);

            return $user->fresh(['deliveryHotels']);
        });
    }
}
