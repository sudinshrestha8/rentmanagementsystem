<?php

namespace Tests\Unit;

use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use App\Policies\TenantPolicy;
use App\Policies\UnitPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitTenantPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_landlord_can_manage_only_owned_units(): void
    {
        $owner = User::factory()->landlord()->create();
        $other = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($owner)->create();
        $unit = Unit::factory()->forProperty($property)->create();
        $policy = new UnitPolicy;

        $this->assertTrue($policy->view($owner, $unit));
        $this->assertTrue($policy->update($owner, $unit));
        $this->assertTrue($policy->delete($owner, $unit));
        $this->assertFalse($policy->view($other, $unit));
        $this->assertFalse($policy->update($other, $unit));
        $this->assertFalse($policy->delete($other, $unit));
    }

    public function test_landlord_can_manage_only_owned_tenants(): void
    {
        $owner = User::factory()->landlord()->create();
        $other = User::factory()->landlord()->create();
        $tenant = Tenant::factory()->forLandlord($owner)->create();
        $policy = new TenantPolicy;

        $this->assertTrue($policy->view($owner, $tenant));
        $this->assertTrue($policy->update($owner, $tenant));
        $this->assertTrue($policy->delete($owner, $tenant));
        $this->assertFalse($policy->view($other, $tenant));
        $this->assertFalse($policy->update($other, $tenant));
        $this->assertFalse($policy->delete($other, $tenant));
    }

    public function test_admin_bypasses_unit_and_tenant_ownership(): void
    {
        $admin = User::factory()->admin()->create();
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        $this->assertTrue((new UnitPolicy)->before($admin, 'update'));
        $this->assertTrue((new TenantPolicy)->before($admin, 'update'));
        $this->assertTrue($admin->can('update', $unit));
        $this->assertTrue($admin->can('update', $tenant));
    }
}
