<?php

namespace Database\Seeders;

use App\Enums\LeasePermission;
use App\Enums\PropertyPermission;
use App\Enums\TenantPermission;
use App\Enums\UnitPermission;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect([
            ...PropertyPermission::cases(),
            ...UnitPermission::cases(),
            ...TenantPermission::cases(),
            ...LeasePermission::cases(),
        ])->mapWithKeys(fn (PropertyPermission|UnitPermission|TenantPermission|LeasePermission $permission): array => [
            $permission->value => Permission::findOrCreate($permission->value, 'web'),
        ]);

        $admin = Role::findOrCreate(UserRole::Admin->permissionName(), 'web');
        $landlord = Role::findOrCreate(UserRole::Landlord->permissionName(), 'web');
        Role::findOrCreate(UserRole::Tenant->permissionName(), 'web');

        $admin->syncPermissions($permissions->values());
        $landlord->syncPermissions(
            $permissions->except([
                PropertyPermission::ForceDelete->value,
                UnitPermission::ForceDelete->value,
                TenantPermission::ForceDelete->value,
                LeasePermission::ForceDelete->value,
            ])->values()
        );

        User::query()
            ->select(['id', 'role'])
            ->whereNotNull('role')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    if (! $user->role instanceof UserRole) {
                        continue;
                    }

                    $user->syncRoles([$user->role->permissionName()]);
                }
            });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
