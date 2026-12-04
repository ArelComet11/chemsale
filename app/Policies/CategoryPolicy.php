<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'kategori.lihat');
    }

    public function view(User $user, Category $category): bool
    {
        return $this->allowed($user, 'kategori.lihat');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'kategori.kelola');
    }

    public function update(User $user, Category $category): bool
    {
        return $this->allowed($user, 'kategori.kelola');
    }

    public function delete(User $user, Category $category): bool
    {
        return $this->allowed($user, 'kategori.kelola') && ! $category->products()->withTrashed()->exists();
    }

    public function restore(User $user, Category $category): bool
    {
        return $this->allowed($user, 'kategori.kelola');
    }

    public function forceDelete(User $user, Category $category): bool
    {
        return $this->allowed($user, 'kategori.kelola') && ! $category->products()->withTrashed()->exists();
    }
}
