<?php

namespace App\Policies;

use App\Enums\PropertyPermission;
use App\Enums\UserRole;
use App\Models\Expense;
use App\Models\User;

class ExpensePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole(UserRole::Admin->permissionName()) ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isLandlord()
            && $user->can(PropertyPermission::View->value);
    }

    public function view(User $user, Expense $expense): bool
    {
        return $user->isLandlord()
            && $user->can(PropertyPermission::View->value)
            && $expense->property()->where('landlord_id', $user->getKey())->exists();
    }

    public function create(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(PropertyPermission::Update->value);
    }

    public function update(User $user, Expense $expense): bool
    {
        return $this->view($user, $expense)
            && $user->is_active
            && $user->can(PropertyPermission::Update->value);
    }

    public function delete(User $user, Expense $expense): bool
    {
        return $this->view($user, $expense)
            && $user->is_active
            && $user->can(PropertyPermission::Delete->value);
    }

    public function deleteAny(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(PropertyPermission::Delete->value);
    }

    public function restore(User $user, Expense $expense): bool
    {
        return $this->view($user, $expense)
            && $user->is_active
            && $user->can(PropertyPermission::Restore->value);
    }

    public function restoreAny(User $user): bool
    {
        return $user->is_active
            && $user->isLandlord()
            && $user->can(PropertyPermission::Restore->value);
    }

    public function forceDelete(User $user, Expense $expense): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }
}
