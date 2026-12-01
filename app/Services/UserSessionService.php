<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UserSessionService
{
    public function sessionsFor(User $user): LengthAwarePaginator
    {
        return $user->tokens()->latest('id')->paginate(20);
    }

    public function revokeSession(User $user, string $sessionId): void
    {
        $user->tokens()->whereKey($sessionId)->firstOrFail()->delete();
    }

    public function revokeAll(User $user): void
    {
        $user->tokens()->delete();
    }
}
