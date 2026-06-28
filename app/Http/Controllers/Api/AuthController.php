<?php

namespace App\Http\Controllers\Api;

use App\Helpers\UserHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        protected UserService $userService,
    ) {}

    public function login(LoginRequest $request)
    {
        $user = $this->userService->getByEmail($request->email);
        if (! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => __('Invalid credentials.'),
            ], 401);
        }

        if ($user->status !== User::STATUS_ACTIVE) {
            return response()->json([
                'message' => __('Your account is inactive.'),
            ], 401);
        }

        if (! $user->hotel_room_id && ! $user->hasRole(User::ROLE_DELIVERY)) {
            return response()->json([
                'message' => __('You are not authorized to access this resource.'),
            ], 401);
        }

        $user->loadMissing(['deliveryHotels', 'ModeratedHotel', 'RoomOfHotel']);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => __('Login successful.'),
            'token' => $token,
            'user' => new UserResource($user),
            'type' => UserHelper::getUserType($user),
        ]);
    }

    // public function logout()
    // {
    // $user = Auth
    // $request->user()->currentAccessToken()->delete();

    // return response()->json([
    //     'message' => __('Logout successful.'),
    // ]);
    // }
}
