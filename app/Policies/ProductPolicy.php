<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'produk.lihat');
    }

    public function view(User $user, Product $product): bool
    {
        return $this->allowed($user, 'produk.lihat');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'produk.kelola');
    }

    public function update(User $user, Product $product): bool
    {
        return $this->allowed($user, 'produk.kelola');
    }

    public function delete(User $user, Product $product): bool
    {
        // Soft-delete (arsip) diperbolehkan untuk produk dengan riwayat agar tetap terjaga di transaksi.
        return $this->allowed($user, 'produk.kelola');
    }

    public function restore(User $user, Product $product): bool
    {
        return $this->allowed($user, 'produk.kelola');
    }

    public function forceDelete(User $user, Product $product): bool
    {
        return $this->allowed($user, 'produk.kelola')
            && ! $product->orderItems()->exists()
            && ! $product->purchaseItems()->exists();
    }
}
