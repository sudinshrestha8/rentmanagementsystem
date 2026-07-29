<?php

namespace App\Policies;

use App\Enums\TenantPermission;
use App\Enums\UserRole;
use App\Models\Tenant;
use App\Models\User;

class TenantPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole(UserRole::Admin->permissionName()) ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isLandlord()
            && $user->can(TenantPermission::ViewAny->value);
    }

    public function view(User $user, Tenant $tenant): bool
    {
        return $user->isLandlord()
            && $user->can(TenantPermission::View->value)
            && $tenant->isOwnedBy($user);
    }

    public function create(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(TenantPermission::Create->value);
    }

    public function update(User $user, Tenant $tenant): bool
    {
        return $this->view($user, $tenant)
            && $user->is_active
            && $user->can(TenantPermission::Update->value);
    }

    public function delete(User $user, Tenant $tenant): bool
    {
        return $this->view($user, $tenant)
            && $user->is_active
            && $user->can(TenantPermission::Delete->value);
    }

    public function deleteAny(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(TenantPermission::Delete->value);
    }

    public function restore(User $user, Tenant $tenant): bool
    {
        return $this->view($user, $tenant)
            && $user->is_active
            && $user->can(TenantPermission::Restore->value);
    }

    public function restoreAny(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(TenantPermission::Restore->value);
    }

    public function forceDelete(User $user, Tenant $tenant): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }
}
