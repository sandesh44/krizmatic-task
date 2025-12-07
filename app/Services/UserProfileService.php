<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

class UserProfileService
{
    public function update(User $user, array $data)
    {
        // Update name
        if (isset($data['name'])) {
            $user->name = $data['name'];
        }

        // Update avatar
        if (isset($data['avatar']) && $data['avatar']->isValid()) {

            // Delete old avatar
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Store new one
            $path = $data['avatar']->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        return $user;
    }
}
