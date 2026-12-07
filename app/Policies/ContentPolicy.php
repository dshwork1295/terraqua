<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function view(User $user, Model $model): bool
    {
        return $user->active;
    }

    public function create(User $user): bool
    {
        return $user->active;
    }

    public function update(User $user, Model $model): bool
    {
        return $user->active;
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->isAdmin();
    }

    public function publish(User $user, Model $model): bool
    {
        return $user->active;
    }
}
