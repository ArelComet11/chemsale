<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'user.lihat');
    }

    public function view(User $user, User $model): bool
    {
        return $this->allowed($user, 'user.lihat');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'user.kelola');
    }

    public function update(User $user, User $model): bool
    {
        return $this->allowed($user, 'user.kelola');
    }

    public function delete(User $user, User $model): bool
    {
        return $this->allowed($user, 'user.kelola') && $model->id !== $user->id;
    }
}
