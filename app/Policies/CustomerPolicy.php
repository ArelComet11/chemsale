<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'customer.lihat');
    }

    public function view(User $user, Customer $customer): bool
    {
        return $this->allowed($user, 'customer.lihat');
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Customer $customer): bool
    {
        return $this->allowed($user, 'customer.kelola');
    }

    public function delete(User $user, Customer $customer): bool
    {
        return false;
    }
}
