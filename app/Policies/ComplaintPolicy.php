<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Complaint $complaint): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Complaint $complaint): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Complaint $complaint): bool
    {
        return false;
    }
}
