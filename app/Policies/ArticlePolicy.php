<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'berita.lihat');
    }

    public function view(User $user, Article $article): bool
    {
        return $this->allowed($user, 'berita.lihat');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'berita.kelola');
    }

    public function update(User $user, Article $article): bool
    {
        return $this->allowed($user, 'berita.kelola');
    }

    public function delete(User $user, Article $article): bool
    {
        return $this->allowed($user, 'berita.kelola');
    }
}
