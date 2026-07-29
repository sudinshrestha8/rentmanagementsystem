<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        User::role('landlord')
            ->each(function (User $landlord): void {
                $missing = max(0, 3 - $landlord->tenants()->count());

                Tenant::factory()
                    ->count($missing)
                    ->forLandlord($landlord)
                    ->create();
            });
    }
}
