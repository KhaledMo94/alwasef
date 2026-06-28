<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\KioskLoginRequest;
use App\Http\Requests\Api\KioskLogoutRequest;
use App\Services\KioskAuthService;
use Illuminate\Http\JsonResponse;

class KioskAuthController extends Controller
{
    public function __construct(
        protected KioskAuthService $kioskAuthService,
    ) {}

    public function login(KioskLoginRequest $request): JsonResponse
    {
        $data = $this->kioskAuthService->login($request->toDTO());

        return response()->json([
            'message' => __('Login successful.'),
            'user' => $data['user'],
            'token' => $data['token'],
        ]);
    }

    public function logout(KioskLogoutRequest $request): JsonResponse
    {
        $this->kioskAuthService->logout($request->user(), $request->toDTO());

        return response()->json([
            'message' => __('Logout successful.'),
        ]);
    }
}
