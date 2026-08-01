<?php

namespace Tests\Feature\Filament;

use App\Enums\LateFeeType;
use App\Enums\LeaseStatus;
use App\Enums\RenewalType;
use App\Enums\UnitStatus;
use App\Exceptions\LeaseException;
use App\Filament\Resources\Leases\LeaseResource;
use App\Filament\Resources\Leases\Pages\CreateLease;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use App\Services\LeaseService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class LeaseResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_landlord_only_sees_owned_leases(): void
    {
        $landlord = User::factory()->landlord()->create();
        $other = User::factory()->landlord()->create();
        $owned = $this->makeDraftLease($landlord);
        $this->makeDraftLease($other);

        $this->actingAs($landlord);

        $leases = LeaseResource::getEloquentQuery()->get();

        $this->assertCount(1, $leases);
        $this->assertTrue($leases->contains($owned));
    }

    public function test_landlord_can_render_all_lease_resource_pages(): void
    {
        $landlord = User::factory()->landlord()->create();
        $lease = $this->makeDraftLease($landlord);

        $this->actingAs($landlord);

        $this->get(LeaseResource::getUrl())->assertOk();
        $this->get(LeaseResource::getUrl('create'))->assertOk();
        $this->get(LeaseResource::getUrl('view', ['record' => $lease]))->assertOk();
        $this->get(LeaseResource::getUrl('edit', ['record' => $lease]))->assertOk();
    }

    public function test_landlord_cannot_resolve_another_landlords_lease(): void
    {
        $owner = User::factory()->landlord()->create();
        $intruder = User::factory()->landlord()->create();
        $lease = $this->makeDraftLease($owner);

        $this->actingAs($intruder)
            ->get(LeaseResource::getUrl('edit', ['record' => $lease]))
            ->assertNotFound();
    }

    public function test_landlord_cannot_create_lease_on_another_landlords_property(): void
    {
        $owner = User::factory()->landlord()->create();
        $intruder = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($owner)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Vacant)->create();
        $tenant = Tenant::factory()->forLandlord($intruder)->create();

        $this->actingAs($intruder);

        Livewire::test(CreateLease::class)
            ->fillForm($this->validFormData($property, $unit, $tenant))
            ->call('create')
            ->assertHasFormErrors(['unit_id']);

        $this->assertDatabaseCount('leases', 0);
    }

    public function test_landlord_can_create_lease_with_auto_number_and_owner(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Vacant)->create([
            'monthly_rent' => 25000,
            'security_deposit' => 50000,
        ]);
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        $this->actingAs($landlord);

        Livewire::test(CreateLease::class)
            ->fillForm($this->validFormData($property, $unit, $tenant, [
                'lease_status' => LeaseStatus::Draft->value,
            ]))
            ->call('create')
            ->assertHasNoFormErrors();

        $leases = Lease::query()->get();
        $this->assertCount(1, $leases, $leases->map->only(['id', 'landlord_id', 'lease_number', 'property_id', 'unit_id'])->toJson());
        $lease = $leases->first();

        $this->assertNotNull($lease);
        $this->assertSame($landlord->getKey(), (int) $lease->landlord_id);
        $this->assertSame($property->getKey(), $lease->property_id);
        $this->assertSame($unit->getKey(), $lease->unit_id);
        $this->assertSame($tenant->getKey(), $lease->tenant_id);
        $this->assertMatchesRegularExpression('/^LEASE-'.now()->format('Y').'-\d{4}$/', $lease->lease_number);
        $this->assertSame(LeaseStatus::Draft, $lease->lease_status);
        $this->assertSame(UnitStatus::Vacant, $unit->fresh()->status);

        $activity = Activity::query()
            ->where('subject_type', Lease::class)
            ->where('subject_id', $lease->getKey())
            ->where('event', 'created')
            ->latest('id')
            ->first();

        $this->assertNotNull($activity);
        $this->assertSame('Created Lease', $activity->description);
        $this->assertSame($landlord->getKey(), $activity->causer_id);
    }

    public function test_activating_a_lease_occupies_the_unit(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Vacant)->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        $lease = app(LeaseService::class)->createLease(
            $this->validFormData($property, $unit, $tenant, [
                'lease_status' => LeaseStatus::Active->value,
            ]),
            $landlord,
        );

        $this->assertSame(LeaseStatus::Active, $lease->lease_status);
        $this->assertSame(UnitStatus::Occupied, $unit->fresh()->status);
        $this->assertNotNull($lease->signed_at);

        $this->assertTrue(
            Activity::query()
                ->where('subject_type', Lease::class)
                ->where('subject_id', $lease->getKey())
                ->where('event', 'activated')
                ->exists()
        );
    }

    public function test_cannot_create_lease_for_occupied_unit(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Occupied)->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        $this->expectException(LeaseException::class);

        app(LeaseService::class)->createLease(
            $this->validFormData($property, $unit, $tenant),
            $landlord,
        );
    }

    public function test_only_one_active_lease_per_unit(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Vacant)->create();
        $tenantA = Tenant::factory()->forLandlord($landlord)->create();
        $tenantB = Tenant::factory()->forLandlord($landlord)->create();

        app(LeaseService::class)->createLease(
            $this->validFormData($property, $unit, $tenantA, [
                'lease_status' => LeaseStatus::Active->value,
            ]),
            $landlord,
        );

        $this->expectException(LeaseException::class);

        app(LeaseService::class)->createLease(
            $this->validFormData($property, $unit, $tenantB, [
                'lease_status' => LeaseStatus::Active->value,
                'unit_id' => $unit->getKey(),
            ]),
            $landlord,
        );
    }

    public function test_lease_number_is_generated_sequentially(): void
    {
        $landlord = User::factory()->landlord()->create();
        $year = (int) now()->format('Y');

        $first = $this->makeDraftLease($landlord);
        $second = $this->makeDraftLease($landlord);

        $this->assertSame(sprintf('LEASE-%d-0001', $year), $first->lease_number);
        $this->assertSame(sprintf('LEASE-%d-0002', $year), $second->lease_number);
    }

    public function test_lease_renewal_creates_linked_draft_without_mutating_original(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Vacant)->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        $original = app(LeaseService::class)->createLease(
            $this->validFormData($property, $unit, $tenant, [
                'lease_status' => LeaseStatus::Active->value,
                'monthly_rent' => 20000,
                'security_deposit' => 40000,
                'end_date' => now()->addMonths(6)->toDateString(),
            ]),
            $landlord,
        );

        $originalSnapshot = $original->only([
            'lease_number',
            'monthly_rent',
            'security_deposit',
            'end_date',
            'lease_status',
        ]);

        $renewal = app(LeaseService::class)->renewLease($original, [
            'end_date' => now()->addYear()->toDateString(),
            'monthly_rent' => 22000,
            'security_deposit' => 44000,
        ], $landlord);

        $original->refresh();

        $this->assertSame($originalSnapshot['lease_number'], $original->lease_number);
        $this->assertEquals($originalSnapshot['monthly_rent'], $original->monthly_rent);
        $this->assertEquals($originalSnapshot['security_deposit'], $original->security_deposit);
        $this->assertSame(LeaseStatus::Active, $original->lease_status);

        $this->assertSame($original->getKey(), $renewal->previous_lease_id);
        $this->assertSame(LeaseStatus::Draft, $renewal->lease_status);
        $this->assertEquals('22000.00', $renewal->monthly_rent);
        $this->assertNotSame($original->lease_number, $renewal->lease_number);
    }

    public function test_lease_termination_vacates_unit_and_logs_activity(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Vacant)->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        $lease = app(LeaseService::class)->createLease(
            $this->validFormData($property, $unit, $tenant, [
                'lease_status' => LeaseStatus::Active->value,
            ]),
            $landlord,
        );

        $terminated = app(LeaseService::class)->terminateLease(
            $lease,
            Carbon::parse(now()->toDateString()),
            'Tenant relocated',
            $landlord,
        );

        $this->assertSame(LeaseStatus::Terminated, $terminated->lease_status);
        $this->assertSame(UnitStatus::Vacant, $unit->fresh()->status);
        $this->assertNotNull($terminated->move_out_date);
        $this->assertStringContainsString('Tenant relocated', (string) $terminated->notes);

        $this->assertTrue(
            Activity::query()
                ->where('subject_type', Lease::class)
                ->where('subject_id', $lease->getKey())
                ->where('event', 'terminated')
                ->exists()
        );
    }

    public function test_create_form_validates_required_business_rules(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Vacant)->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        $this->actingAs($landlord);

        Livewire::test(CreateLease::class)
            ->fillForm([
                ...$this->validFormData($property, $unit, $tenant),
                'start_date' => now()->addMonth()->toDateString(),
                'end_date' => now()->toDateString(),
                'monthly_rent' => 0,
                'security_deposit' => -10,
                'move_in_date' => now()->addDays(5)->toDateString(),
                'move_out_date' => now()->toDateString(),
            ])
            ->call('create')
            ->assertHasFormErrors([
                'end_date',
                'monthly_rent',
                'security_deposit',
                'move_out_date',
            ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validFormData(Property $property, Unit $unit, Tenant $tenant, array $overrides = []): array
    {
        return [
            'property_id' => $property->getKey(),
            'unit_id' => $unit->getKey(),
            'tenant_id' => $tenant->getKey(),
            'start_date' => now()->toDateString(),
            'end_date' => now()->addYear()->toDateString(),
            'move_in_date' => now()->toDateString(),
            'move_out_date' => null,
            'monthly_rent' => 25000,
            'security_deposit' => 50000,
            'payment_due_day' => 1,
            'grace_period_days' => 5,
            'late_fee_type' => LateFeeType::Fixed->value,
            'late_fee_amount' => 500,
            'lease_status' => LeaseStatus::Draft->value,
            'renewal_type' => RenewalType::Manual->value,
            'notes' => 'Standard residential lease.',
            ...$overrides,
        ];
    }

    private function makeDraftLease(User $landlord): Lease
    {
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Vacant)->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        return Lease::factory()
            ->forUnit($unit)
            ->forTenant($tenant)
            ->draft()
            ->create();
    }
}
