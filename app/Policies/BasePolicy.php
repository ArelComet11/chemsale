<?php

namespace App\Policies;

use App\Models\User;

abstract class BasePolicy
{
    protected function allowed(User $user, string $permission): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isStaff() && $user->checkPermissionTo($permission, 'web');
    }
}
