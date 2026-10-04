<?php

namespace App\Services\Admin\Profile;

use App\Models\Admin;

class AdminProfileService
{
    /**
     * Get the authenticated admin profile.
     */
    public function getProfile(): Admin
    {
        /** @var Admin $admin */
        $admin = auth('admin')->user();

        return $admin;
    }

    /**
     * Update the authenticated admin profile.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateProfile(Admin $admin, array $data): Admin
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $admin->update($data);

        return $admin->fresh();
    }
}
