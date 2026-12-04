<?php

namespace App\Policies;

use App\Models\PurchaseOrder;
use App\Models\User;

class PurchaseOrderPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'purchase_order.lihat');
    }

    public function view(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $this->allowed($user, 'purchase_order.lihat');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'purchase_order.kelola');
    }

    public function update(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $this->allowed($user, 'purchase_order.kelola')
            && ! in_array($purchaseOrder->status, ['diterima', 'dibatalkan'], true);
    }

    public function delete(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $this->allowed($user, 'purchase_order.kelola')
            && $purchaseOrder->status !== 'diterima';
    }
}
