<?php

namespace App\Policies;

use App\Models\PageTranslation;
use App\Models\User;

class PageTranslationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function view(User $user, PageTranslation $translation): bool
    {
        return $user->active;
    }

    public function create(User $user): bool
    {
        return $user->active;
    }

    public function update(User $user, PageTranslation $translation): bool
    {
        return $user->active;
    }

    public function delete(User $user, PageTranslation $translation): bool
    {
        return false;
    }

    public function publish(User $user, PageTranslation $translation): bool
    {
        return $user->active;
    }
}
