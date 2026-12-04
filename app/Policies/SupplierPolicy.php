<?php

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;

class SupplierPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'supplier.lihat');
    }

    public function view(User $user, Supplier $supplier): bool
    {
        return $this->allowed($user, 'supplier.lihat');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'supplier.kelola');
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return $this->allowed($user, 'supplier.kelola');
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return $this->allowed($user, 'supplier.kelola') && ! $supplier->purchaseOrders()->exists();
    }
}
