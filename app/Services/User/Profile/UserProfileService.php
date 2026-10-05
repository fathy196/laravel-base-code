<?php

namespace App\Services\User\Profile;

use App\Models\User;

class UserProfileService
{
    /**
     * Get user profile.
     */
    public function getProfile(User $user): User
    {
        return $user;
    }

    /**
     * Update user profile.
     */
    public function updateProfile(User $user, array $data): User
    {
        $updateData = [];

        if (array_key_exists('name', $data)) {
            $updateData['name'] = $data['name'];
        }
        if (array_key_exists('email', $data)) {
            $updateData['email'] = $data['email'];
        }
        if (array_key_exists('phone', $data)) {
            $updateData['phone'] = $data['phone'];
        }
        if (array_key_exists('national_id', $data)) {
            $updateData['national_id'] = $data['national_id'];
        }
        if (! empty($data['password'])) {
            $updateData['password'] = $data['password'];
        }

        $user->update($updateData);

        return $user->fresh();
    }
}
