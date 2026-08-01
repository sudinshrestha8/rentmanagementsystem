<?php

namespace Tests\Unit;

use App\Enums\LeaseStatus;
use App\Enums\UnitStatus;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use App\Policies\LeasePolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeasePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_landlord_can_manage_only_owned_leases(): void
    {
        $owner = User::factory()->landlord()->create();
        $other = User::factory()->landlord()->create();
        $lease = $this->makeLease($owner);
        $policy = new LeasePolicy;

        $this->assertTrue($policy->view($owner, $lease));
        $this->assertTrue($policy->update($owner, $lease));
        $this->assertTrue($policy->delete($owner, $lease));
        $this->assertTrue($policy->renew($owner, $lease));
        $this->assertTrue($policy->terminate($owner, $lease));

        $this->assertFalse($policy->view($other, $lease));
        $this->assertFalse($policy->update($other, $lease));
        $this->assertFalse($policy->delete($other, $lease));
        $this->assertFalse($policy->renew($other, $lease));
        $this->assertFalse($policy->terminate($other, $lease));
    }

    public function test_admin_bypasses_lease_ownership(): void
    {
        $admin = User::factory()->admin()->create();
        $landlord = User::factory()->landlord()->create();
        $lease = $this->makeLease($landlord);

        $this->assertTrue((new LeasePolicy)->before($admin, 'update'));
        $this->assertTrue($admin->can('update', $lease));
        $this->assertTrue($admin->can('renew', $lease));
        $this->assertTrue($admin->can('terminate', $lease));
    }

    public function test_force_delete_is_denied_for_everyone(): void
    {
        $admin = User::factory()->admin()->create();
        $landlord = User::factory()->landlord()->create();
        $lease = $this->makeLease($landlord);
        $policy = new LeasePolicy;

        $this->assertFalse($policy->forceDelete($admin, $lease));
        $this->assertFalse($policy->forceDelete($landlord, $lease));
        $this->assertFalse($policy->forceDeleteAny($admin));
    }

    private function makeLease(User $landlord): Lease
    {
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Vacant)->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        return Lease::factory()
            ->forUnit($unit)
            ->forTenant($tenant)
            ->withStatus(LeaseStatus::Active)
            ->create();
    }
}
