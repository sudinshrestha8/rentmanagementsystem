<?php

namespace App\Policies;

use App\Enums\LeasePermission;
use App\Enums\UserRole;
use App\Models\Lease;
use App\Models\User;

class LeasePolicy
{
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
            && $user->can(LeasePermission::ViewAny->value);
    }

    public function view(User $user, Lease $lease): bool
    {
        return $user->isLandlord()
            && $user->can(LeasePermission::View->value)
            && $lease->isOwnedBy($user);
    }

    public function create(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(LeasePermission::Create->value);
    }

    public function update(User $user, Lease $lease): bool
    {
        return $this->view($user, $lease)
            && $user->is_active
            && $user->can(LeasePermission::Update->value);
    }

    public function delete(User $user, Lease $lease): bool
    {
        return $this->view($user, $lease)
            && $user->is_active
            && $user->can(LeasePermission::Delete->value);
    }

    public function deleteAny(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(LeasePermission::Delete->value);
    }

    public function restore(User $user, Lease $lease): bool
    {
        return $this->view($user, $lease)
            && $user->is_active
            && $user->can(LeasePermission::Restore->value);
    }

    public function restoreAny(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(LeasePermission::Restore->value);
    }

    public function renew(User $user, Lease $lease): bool
    {
        return $this->view($user, $lease)
            && $user->is_active
            && $user->can(LeasePermission::Renew->value);
    }

    public function terminate(User $user, Lease $lease): bool
    {
        return $this->view($user, $lease)
            && $user->is_active
            && $user->can(LeasePermission::Terminate->value);
    }

    public function forceDelete(User $user, Lease $lease): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }
}
