<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminLoginRequest;
use App\Http\Resources\AdminUserResource;
use App\Http\Resources\SessionResource;
use App\Models\User;
use App\Services\UserSessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends ApiBaseController
{
    public function login(AdminLoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();
        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password) || ! $user->hasRole('admin')) {
            return $this->errorResponse('Invalid email or password.', 401);
        }

        $token = $user->createToken($credentials['device_name'] ?? 'admin-dashboard')->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => AdminUserResource::make($user),
        ], 'Login successful.');
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return $this->successResponse([], 'Logout successful.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->successResponse(AdminUserResource::make($request->user()), 'Current user retrieved successfully.');
    }

    public function sessions(Request $request, UserSessionService $userSessionService): JsonResponse
    {
        $sessions = $userSessionService->sessionsFor($request->user());

        return $this->paginatedResponse(SessionResource::collection($sessions), 'Sessions retrieved successfully.');
    }

    public function revokeSession(Request $request, string $session, UserSessionService $userSessionService): JsonResponse
    {
        $userSessionService->revokeSession($request->user(), $session);

        return $this->successResponse([], 'Session revoked successfully.');
    }

    public function logoutAll(Request $request, UserSessionService $userSessionService): JsonResponse
    {
        $userSessionService->revokeAll($request->user());

        return $this->successResponse([], 'All sessions revoked successfully.');
    }
}
