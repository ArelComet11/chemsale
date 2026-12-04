<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'transaksi.lihat');
    }

    public function view(User $user, Order $order): bool
    {
        return $this->allowed($user, 'transaksi.lihat');
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Order $order): bool
    {
        return $this->allowed($user, 'transaksi.kelola');
    }

    public function delete(User $user, Order $order): bool
    {
        return false;
    }
}
