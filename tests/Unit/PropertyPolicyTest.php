<?php

namespace Tests\Unit;

use App\Models\Property;
use App\Models\User;
use App\Policies\PropertyPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyPolicyTest extends TestCase
{
    use RefreshDatabase;

    private PropertyPolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();

        $this->policy = new PropertyPolicy;
    }

    public function test_landlord_can_view_any_and_create(): void
    {
        $landlord = User::factory()->landlord()->create();

        $this->assertTrue($this->policy->viewAny($landlord));
        $this->assertTrue($this->policy->create($landlord));
    }

    public function test_tenant_cannot_view_any_or_create(): void
    {
        $tenant = User::factory()->tenant()->create();

        $this->assertFalse($this->policy->viewAny($tenant));
        $this->assertFalse($this->policy->create($tenant));
    }

    public function test_landlord_can_manage_own_property_only(): void
    {
        $owner = User::factory()->landlord()->create();
        $other = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($owner)->create();

        $this->assertTrue($this->policy->view($owner, $property));
        $this->assertTrue($this->policy->update($owner, $property));
        $this->assertTrue($this->policy->delete($owner, $property));
        $this->assertTrue($this->policy->restore($owner, $property));

        $this->assertFalse($this->policy->view($other, $property));
        $this->assertFalse($this->policy->update($other, $property));
        $this->assertFalse($this->policy->delete($other, $property));
        $this->assertFalse($this->policy->restore($other, $property));
    }

    public function test_inactive_landlord_cannot_create_or_update(): void
    {
        $landlord = User::factory()->landlord()->inactive()->create();
        $property = Property::factory()->forLandlord($landlord)->create();

        $this->assertFalse($this->policy->create($landlord));
        $this->assertFalse($this->policy->update($landlord, $property));
        $this->assertFalse($this->policy->delete($landlord, $property));
    }

    public function test_admin_bypasses_ownership_checks(): void
    {
        $admin = User::factory()->admin()->create();
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();

        $this->assertTrue($this->policy->before($admin, 'view') === true);
        $this->assertTrue($this->policy->before($admin, 'update') === true);
        $this->assertTrue($this->policy->before($admin, 'delete') === true);
    }

    public function test_force_delete_is_always_denied(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();

        $this->assertFalse($this->policy->forceDelete($landlord, $property));
    }
}
