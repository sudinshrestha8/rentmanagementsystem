<?php

namespace Database\Seeders;

use App\Enums\LeaseStatus;
use App\Enums\UnitStatus;
use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class LeaseSeeder extends Seeder
{
    public function run(): void
    {
        Unit::query()
            ->where('status', UnitStatus::Vacant)
            ->with('property')
            ->take(6)
            ->get()
            ->each(function (Unit $unit): void {
                $landlordId = $unit->property?->landlord_id;

                if (! $landlordId) {
                    return;
                }

                $tenant = Tenant::query()
                    ->where('landlord_id', $landlordId)
                    ->inRandomOrder()
                    ->first();

                if (! $tenant) {
                    return;
                }

                Lease::factory()
                    ->forUnit($unit)
                    ->forTenant($tenant)
                    ->withStatus(LeaseStatus::Active)
                    ->create();

                $unit->update(['status' => UnitStatus::Occupied]);
            });
    }
}
