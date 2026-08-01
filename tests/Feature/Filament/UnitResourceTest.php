<?php

namespace Tests\Feature\Filament;

use App\Enums\UnitStatus;
use App\Enums\UnitType;
use App\Filament\Resources\Properties\Pages\EditProperty;
use App\Filament\Resources\Properties\RelationManagers\UnitsRelationManager;
use App\Filament\Resources\Units\Pages\CreateUnit;
use App\Filament\Resources\Units\UnitResource;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use App\Policies\PropertyPolicy;
use Filament\Actions\CreateAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class UnitResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_landlord_only_sees_units_from_owned_properties(): void
    {
        $landlord = User::factory()->landlord()->create();
        $otherLandlord = User::factory()->landlord()->create();
        $ownedProperty = Property::factory()->forLandlord($landlord)->create();
        $otherProperty = Property::factory()->forLandlord($otherLandlord)->create();
        $ownedUnit = Unit::factory()->forProperty($ownedProperty)->create();
        Unit::factory()->forProperty($otherProperty)->create();

        $this->actingAs($landlord);

        $units = UnitResource::getEloquentQuery()->get();

        $this->assertCount(1, $units);
        $this->assertTrue($units->contains($ownedUnit));
    }

    public function test_landlord_can_render_all_unit_resource_pages(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->create();

        $this->actingAs($landlord);

        $this->get(UnitResource::getUrl())->assertOk();
        $this->get(UnitResource::getUrl('create'))->assertOk();
        $this->get(UnitResource::getUrl('view', ['record' => $unit]))->assertOk();
        $this->get(UnitResource::getUrl('edit', ['record' => $unit]))->assertOk();
    }

    public function test_landlord_cannot_resolve_another_landlords_unit(): void
    {
        $owner = User::factory()->landlord()->create();
        $intruder = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($owner)->create();
        $unit = Unit::factory()->forProperty($property)->create();

        $this->actingAs($intruder)
            ->get(UnitResource::getUrl('edit', ['record' => $unit]))
            ->assertNotFound();
    }

    public function test_landlord_can_create_unit_under_owned_property(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();

        $this->actingAs($landlord);

        Livewire::test(CreateUnit::class)
            ->fillForm($this->validFormData($property))
            ->call('create')
            ->assertHasNoFormErrors();

        $unit = Unit::query()->sole();

        $this->assertSame($property->getKey(), $unit->property_id);
        $this->assertSame(UnitStatus::Vacant, $unit->status);

        $activity = Activity::query()
            ->where('subject_type', Unit::class)
            ->where('subject_id', $unit->getKey())
            ->where('event', 'created')
            ->sole();

        $this->assertSame('Created Unit', $activity->description);
        $this->assertSame($landlord->getKey(), $activity->causer_id);
    }

    public function test_unit_validation_and_unique_number_per_property(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        Unit::factory()->forProperty($property)->create(['unit_number' => 'A-101']);

        $this->actingAs($landlord);

        Livewire::test(CreateUnit::class)
            ->fillForm([
                ...$this->validFormData($property),
                'unit_number' => 'A-101',
                'monthly_rent' => null,
                'unit_type' => 'INVALID',
            ])
            ->call('create')
            ->assertHasFormErrors([
                'unit_number' => 'unique',
                'monthly_rent' => 'required',
                'unit_type',
            ]);
    }

    public function test_same_unit_number_is_allowed_for_different_properties(): void
    {
        $landlord = User::factory()->landlord()->create();
        $firstProperty = Property::factory()->forLandlord($landlord)->create();
        $secondProperty = Property::factory()->forLandlord($landlord)->create();
        Unit::factory()->forProperty($firstProperty)->create(['unit_number' => 'A-101']);

        $this->actingAs($landlord);

        Livewire::test(CreateUnit::class)
            ->fillForm([
                ...$this->validFormData($secondProperty),
                'unit_number' => 'A-101',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseCount('units', 2);
    }

    public function test_property_relation_manager_lists_and_creates_units(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->create();

        $this->actingAs($landlord);

        Livewire::test(UnitsRelationManager::class, [
            'ownerRecord' => $property,
            'pageClass' => EditProperty::class,
        ])
            ->assertCanSeeTableRecords([$unit])
            ->callAction(
                TestAction::make(CreateAction::class)->table(),
                [
                    ...$this->validFormData($property),
                    'property_id' => null,
                    'unit_number' => 'A-102',
                ],
            )
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('units', [
            'property_id' => $property->getKey(),
            'unit_number' => 'A-102',
        ]);
    }

    public function test_unit_soft_delete_and_restore_are_logged(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->create();

        $this->actingAs($landlord);

        $unit->delete();
        $this->assertSoftDeleted($unit);

        $unit->restore();
        $this->assertNotSoftDeleted($unit);

        $events = Activity::query()
            ->where('subject_type', Unit::class)
            ->where('subject_id', $unit->getKey())
            ->pluck('event');

        $this->assertTrue($events->contains('deleted'));
        $this->assertTrue($events->contains('restored'));
    }

    public function test_property_total_units_auto_syncs_with_unit_records(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();

        $this->assertSame(0, $property->fresh()->total_units);

        $units = Unit::factory()->count(3)->forProperty($property)->create();
        $this->assertSame(3, $property->fresh()->total_units);

        $units->first()->delete();
        $this->assertSame(2, $property->fresh()->total_units);

        $units->first()->restore();
        $this->assertSame(3, $property->fresh()->total_units);
    }

    public function test_moving_a_unit_updates_both_properties_totals(): void
    {
        $landlord = User::factory()->landlord()->create();
        $source = Property::factory()->forLandlord($landlord)->create();
        $destination = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($source)->create();

        $this->assertSame(1, $source->fresh()->total_units);
        $this->assertSame(0, $destination->fresh()->total_units);

        $unit->update(['property_id' => $destination->getKey()]);

        $this->assertSame(0, $source->fresh()->total_units);
        $this->assertSame(1, $destination->fresh()->total_units);
    }

    public function test_property_cannot_be_force_deleted_while_active_units_exist(): void
    {
        $admin = User::factory()->admin()->create();
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->create();
        $policy = new PropertyPolicy;

        $this->assertFalse($policy->forceDelete($admin, $property));

        $unit->delete();

        $this->assertTrue($policy->forceDelete($admin, $property));
    }

    /**
     * @return array<string, mixed>
     */
    private function validFormData(Property $property): array
    {
        return [
            'property_id' => $property->getKey(),
            'unit_number' => 'A-101',
            'floor_number' => 1,
            'unit_type' => UnitType::Apartment->value,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area_sqft' => 850,
            'monthly_rent' => 25000,
            'security_deposit' => 50000,
            'status' => UnitStatus::Vacant->value,
            'description' => 'Bright corner apartment.',
        ];
    }
}
