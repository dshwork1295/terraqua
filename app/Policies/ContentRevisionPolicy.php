<?php

namespace App\Policies;

use App\Models\ContentRevision;
use App\Models\User;

class ContentRevisionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function view(User $user, ContentRevision $revision): bool
    {
        return $user->isAdmin() || $revision->submitted_by === $user->id;
    }

    public function approve(User $user, ContentRevision $revision): bool
    {
        return $user->isAdmin();
    }

    public function reject(User $user, ContentRevision $revision): bool
    {
        return $user->isAdmin();
    }

    public function publish(User $user, ContentRevision $revision): bool
    {
        return $user->active;
    }
}
