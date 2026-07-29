<?php

namespace Tests\Feature\Filament;

use App\Enums\TenantGender;
use App\Enums\TenantStatus;
use App\Filament\Resources\Tenants\Pages\CreateTenant;
use App\Filament\Resources\Tenants\TenantResource;
use App\Models\Tenant;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class TenantResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_landlord_only_sees_owned_tenants(): void
    {
        $landlord = User::factory()->landlord()->create();
        $otherLandlord = User::factory()->landlord()->create();
        $ownedTenant = Tenant::factory()->forLandlord($landlord)->create();
        Tenant::factory()->forLandlord($otherLandlord)->create();

        $this->actingAs($landlord);

        $tenants = TenantResource::getEloquentQuery()->get();

        $this->assertCount(1, $tenants);
        $this->assertTrue($tenants->contains($ownedTenant));
    }

    public function test_landlord_can_render_all_tenant_resource_pages(): void
    {
        $landlord = User::factory()->landlord()->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        $this->actingAs($landlord);

        $this->get(TenantResource::getUrl())->assertOk();
        $this->get(TenantResource::getUrl('create'))->assertOk();
        $this->get(TenantResource::getUrl('view', ['record' => $tenant]))->assertOk();
        $this->get(TenantResource::getUrl('edit', ['record' => $tenant]))->assertOk();
    }

    public function test_landlord_cannot_resolve_another_landlords_tenant(): void
    {
        $owner = User::factory()->landlord()->create();
        $intruder = User::factory()->landlord()->create();
        $tenant = Tenant::factory()->forLandlord($owner)->create();

        $this->actingAs($intruder)
            ->get(TenantResource::getUrl('edit', ['record' => $tenant]))
            ->assertNotFound();
    }

    public function test_tenant_is_created_independently_with_automatic_owner(): void
    {
        $landlord = User::factory()->landlord()->create();

        $this->actingAs($landlord);

        Livewire::test(CreateTenant::class)
            ->fillForm($this->validFormData())
            ->call('create')
            ->assertHasNoFormErrors();

        $tenant = Tenant::query()->sole();

        $this->assertSame($landlord->getKey(), $tenant->landlord_id);
        $this->assertNull($tenant->user_id);
        $this->assertSame(TenantStatus::Active, $tenant->status);
        $this->assertFalse(method_exists($tenant, 'unit'));
        $this->assertFalse(method_exists($tenant, 'units'));

        $activity = Activity::query()
            ->where('subject_type', Tenant::class)
            ->where('subject_id', $tenant->getKey())
            ->where('event', 'created')
            ->sole();

        $this->assertSame('Created Tenant', $activity->description);
        $this->assertSame($landlord->getKey(), $activity->causer_id);
    }

    public function test_email_and_phone_are_unique_per_landlord(): void
    {
        $landlord = User::factory()->landlord()->create();
        $otherLandlord = User::factory()->landlord()->create();
        Tenant::factory()->forLandlord($landlord)->create([
            'email' => 'tenant@example.com',
            'phone' => '9800000000',
        ]);

        $this->actingAs($landlord);

        Livewire::test(CreateTenant::class)
            ->fillForm([
                ...$this->validFormData(),
                'email' => 'tenant@example.com',
                'phone' => '9800000000',
            ])
            ->call('create')
            ->assertHasFormErrors([
                'email' => 'unique',
                'phone' => 'unique',
            ]);

        $this->actingAs($otherLandlord);

        Livewire::test(CreateTenant::class)
            ->fillForm([
                ...$this->validFormData(),
                'email' => 'tenant@example.com',
                'phone' => '9800000000',
            ])
            ->call('create')
            ->assertHasNoFormErrors();
    }

    public function test_tenant_validation_rejects_invalid_data(): void
    {
        $landlord = User::factory()->landlord()->create();

        $this->actingAs($landlord);

        Livewire::test(CreateTenant::class)
            ->fillForm([
                ...$this->validFormData(),
                'first_name' => '',
                'last_name' => '',
                'email' => 'invalid',
                'phone' => '',
                'status' => 'INVALID',
                'date_of_birth' => now()->addDay()->toDateString(),
            ])
            ->call('create')
            ->assertHasFormErrors([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'email',
                'phone' => 'required',
                'status',
                'date_of_birth' => 'before_or_equal',
            ]);
    }

    public function test_tenant_soft_delete_and_restore_are_logged(): void
    {
        $landlord = User::factory()->landlord()->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        $this->actingAs($landlord);

        $tenant->delete();
        $this->assertSoftDeleted($tenant);

        $tenant->restore();
        $this->assertNotSoftDeleted($tenant);

        $events = Activity::query()
            ->where('subject_type', Tenant::class)
            ->where('subject_id', $tenant->getKey())
            ->pluck('event');

        $this->assertTrue($events->contains('deleted'));
        $this->assertTrue($events->contains('restored'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validFormData(): array
    {
        return [
            'first_name' => 'Aarav',
            'last_name' => 'Shrestha',
            'email' => 'aarav@example.com',
            'phone' => '9812345678',
            'citizenship_number' => '12-34-56-78901',
            'gender' => TenantGender::Male->value,
            'date_of_birth' => '1995-05-15',
            'occupation' => 'Engineer',
            'company' => 'RentFlow',
            'permanent_address' => 'Kathmandu, Nepal',
            'emergency_contact_name' => 'Maya Shrestha',
            'emergency_contact_phone' => '9800000001',
            'notes' => 'Independent tenant profile.',
            'status' => TenantStatus::Active->value,
        ];
    }
}
