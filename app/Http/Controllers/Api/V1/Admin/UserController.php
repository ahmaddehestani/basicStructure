<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminUserIndexRequest;
use App\Http\Requests\AdminUserRequest;
use App\Http\Resources\AdminUserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends ApiBaseController
{
    public function index(AdminUserIndexRequest $request): JsonResponse
    {
        $query = User::query()->orderBy('name')->orderBy('id');

        if ($search = $request->validated('q')) {
            $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $this->paginatedResponse(
            AdminUserResource::collection($query->paginate($request->validated('per_page', 20))),
            'Users retrieved successfully.'
        );
    }

    public function store(AdminUserRequest $request): JsonResponse
    {
        $user = User::query()->create($request->safe()->only(['name', 'email', 'password']));

        return $this->successResponse(AdminUserResource::make($user), 'User created successfully.', 201);
    }

    public function show(User $user): JsonResponse
    {
        return $this->successResponse(AdminUserResource::make($user), 'User retrieved successfully.');
    }

    public function update(AdminUserRequest $request, User $user): JsonResponse
    {
        $user->update($request->safe()->only(['name', 'email']));

        return $this->successResponse(AdminUserResource::make($user->refresh()), 'User updated successfully.');
    }
}
