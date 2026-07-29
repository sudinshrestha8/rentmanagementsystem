<?php

namespace App\Policies;

use App\Enums\UnitPermission;
use App\Enums\UserRole;
use App\Models\Unit;
use App\Models\User;

class UnitPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole(UserRole::Admin->permissionName()) ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isLandlord()
            && $user->can(UnitPermission::ViewAny->value);
    }

    public function view(User $user, Unit $unit): bool
    {
        return $user->isLandlord()
            && $user->can(UnitPermission::View->value)
            && $unit->isOwnedBy($user);
    }

    public function create(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(UnitPermission::Create->value);
    }

    public function update(User $user, Unit $unit): bool
    {
        return $this->view($user, $unit)
            && $user->is_active
            && $user->can(UnitPermission::Update->value);
    }

    public function delete(User $user, Unit $unit): bool
    {
        return $this->view($user, $unit)
            && $user->is_active
            && $user->can(UnitPermission::Delete->value);
    }

    public function deleteAny(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(UnitPermission::Delete->value);
    }

    public function restore(User $user, Unit $unit): bool
    {
        return $this->view($user, $unit)
            && $user->is_active
            && $user->can(UnitPermission::Restore->value);
    }

    public function restoreAny(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(UnitPermission::Restore->value);
    }

    public function forceDelete(User $user, Unit $unit): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }
}
