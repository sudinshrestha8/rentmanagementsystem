<?php

namespace App\Policies;

use App\Enums\PropertyPermission;
use App\Enums\UserRole;
use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    /**
     * Admins bypass ownership checks for operational support.
     */
    public function before(User $user, string $ability): ?bool
    {
        if (
            $user->hasRole(UserRole::Admin->permissionName())
            && ! in_array($ability, ['forceDelete', 'forceDeleteAny'], true)
        ) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isLandlord()
            && $user->can(PropertyPermission::ViewAny->value);
    }

    public function view(User $user, Property $property): bool
    {
        return $user->isLandlord()
            && $user->can(PropertyPermission::View->value)
            && $property->isOwnedBy($user);
    }

    public function create(User $user): bool
    {
        // Only landlords (and admins via before) may create properties.
        return $user->isLandlord()
            && $user->is_active
            && $user->can(PropertyPermission::Create->value);
    }

    public function update(User $user, Property $property): bool
    {
        return $user->isLandlord()
            && $user->is_active
            && $user->can(PropertyPermission::Update->value)
            && $property->isOwnedBy($user);
    }

    public function delete(User $user, Property $property): bool
    {
        return $user->isLandlord()
            && $user->is_active
            && $user->can(PropertyPermission::Delete->value)
            && $property->isOwnedBy($user);
    }

    public function deleteAny(User $user): bool
    {
        return $user->isLandlord()
            && $user->is_active
            && $user->can(PropertyPermission::Delete->value);
    }

    public function restore(User $user, Property $property): bool
    {
        return $user->isLandlord()
            && $user->is_active
            && $user->can(PropertyPermission::Restore->value)
            && $property->isOwnedBy($user);
    }

    public function restoreAny(User $user): bool
    {
        return $user->isLandlord()
            && $user->is_active
            && $user->can(PropertyPermission::Restore->value);
    }

    public function forceDelete(User $user, Property $property): bool
    {
        return $user->hasRole(UserRole::Admin->permissionName())
            && ! $property->units()->exists();
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }
}
