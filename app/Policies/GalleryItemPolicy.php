<?php

namespace App\Policies;

use App\Models\GalleryItem;
use App\Models\User;

class GalleryItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function view(User $user, GalleryItem $item): bool
    {
        return $user->active;
    }

    public function create(User $user): bool
    {
        return $user->active;
    }

    public function update(User $user, GalleryItem $item): bool
    {
        return $user->active;
    }

    public function delete(User $user, GalleryItem $item): bool
    {
        return $user->isAdmin();
    }

    public function publish(User $user, GalleryItem $item): bool
    {
        return $user->active;
    }
}
