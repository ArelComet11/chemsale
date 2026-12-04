<?php

namespace App\Policies;

use App\Models\Store;
use App\Models\User;

class StorePolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'toko.lihat');
    }

    public function view(User $user, Store $store): bool
    {
        return $this->allowed($user, 'toko.lihat');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'toko.kelola');
    }

    public function update(User $user, Store $store): bool
    {
        return $this->allowed($user, 'toko.kelola');
    }

    public function delete(User $user, Store $store): bool
    {
        return $this->allowed($user, 'toko.kelola');
    }
}
