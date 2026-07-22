<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    /**
     * Admins bypass ownership checks for operational support.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->canManageProperties();
    }

    public function view(User $user, Property $property): bool
    {
        return $user->isLandlord() && $property->isOwnedBy($user);
    }

    public function create(User $user): bool
    {
        // Only landlords (and admins via before) may create properties.
        return $user->isLandlord() && $user->is_active;
    }

    public function update(User $user, Property $property): bool
    {
        return $user->isLandlord()
            && $user->is_active
            && $property->isOwnedBy($user);
    }

    public function delete(User $user, Property $property): bool
    {
        return $user->isLandlord()
            && $user->is_active
            && $property->isOwnedBy($user);
    }

    public function restore(User $user, Property $property): bool
    {
        return $user->isLandlord()
            && $user->is_active
            && $property->isOwnedBy($user);
    }

    public function forceDelete(User $user, Property $property): bool
    {
        // Hard deletes are intentionally disabled for this module.
        return false;
    }
}
