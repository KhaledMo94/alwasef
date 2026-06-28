<?php

namespace App\Services;

use App\DTOs\KioskLoginDTO;
use App\DTOs\KioskLogoutDTO;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class KioskAuthService
{
    public function __construct(
        protected UserRepository $userRepository,
    ) {}

    /**
     * @throws ValidationException
     */
    public function login(KioskLoginDTO $dto): array
    {
        $user = $this->userRepository->getByEmail($dto->email);

        if (! $user || ! $user->hotel_room_id || ! Hash::check($dto->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        if ($user->status !== User::STATUS_ACTIVE) {
            throw ValidationException::withMessages([
                'email' => [__('Your room is inactive.')],
            ]);
        }

        $token = $user->createToken('kiosk-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * @throws ValidationException
     */
    public function logout(User $user, KioskLogoutDTO $dto): void
    {
        if (! Hash::check($dto->password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => [__('The provided password is incorrect.')],
            ]);
        }

        $user->currentAccessToken()->delete();
    }
}
