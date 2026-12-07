<?php

namespace App\Policies;

use App\Models\ServiceAttachment;
use App\Models\User;

class ServiceAttachmentPolicy
{
    public function view(User $user, ServiceAttachment $attachment): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, ServiceAttachment $attachment): bool
    {
        return $user->isAdmin();
    }
}
