<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\UserProfileService;

class UserProfileController extends Controller
{
    protected $service;

    public function __construct(UserProfileService $service)
    {
        $this->service = $service;
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = auth()->user();
        $updatedUser = $this->service->update($user, [
            'name'   => $request->name ?? null,
            'email'   => $request->email ?? null,
            'avatar' => $request->file('avatar') ?? null,
        ]);
        return new UserResource($updatedUser);
    }
}
