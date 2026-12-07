<?php

namespace App\Policies;

use App\MediaVisibility;
use App\Models\MediaAsset;
use App\Models\User;

class MediaAssetPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function view(User $user, MediaAsset $asset): bool
    {
        return $user->active
            && ($user->isAdmin() || $asset->visibility === MediaVisibility::Public);
    }

    public function create(User $user): bool
    {
        return $user->active;
    }

    public function update(User $user, MediaAsset $asset): bool
    {
        return $user->active
            && ($user->isAdmin() || $asset->visibility === MediaVisibility::Public);
    }

    public function delete(User $user, MediaAsset $asset): bool
    {
        return $user->isAdmin();
    }
}
