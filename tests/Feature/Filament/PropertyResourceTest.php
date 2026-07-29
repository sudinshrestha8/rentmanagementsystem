<?php

namespace Tests\Feature\Filament;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Filament\Resources\Properties\Pages\CreateProperty;
use App\Filament\Resources\Properties\PropertyResource;
use App\Models\Property;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class PropertyResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_guest_is_redirected_from_filament_panel(): void
    {
        $this->get(PropertyResource::getUrl())
            ->assertRedirect();
    }

    public function test_tenant_cannot_access_filament_panel_or_property_resource(): void
    {
        $tenant = User::factory()->tenant()->create();

        $this->assertFalse($tenant->canAccessPanel(Filament::getCurrentPanel()));
        $this->assertFalse($tenant->can('viewAny', Property::class));

        $this->actingAs($tenant)
            ->get(PropertyResource::getUrl())
            ->assertForbidden();
    }

    public function test_landlord_query_is_scoped_to_owned_properties(): void
    {
        $landlord = User::factory()->landlord()->create();
        $otherLandlord = User::factory()->landlord()->create();

        $owned = Property::factory()->forLandlord($landlord)->create();
        Property::factory()->forLandlord($otherLandlord)->create();

        $this->actingAs($landlord);

        $records = PropertyResource::getEloquentQuery()->get();

        $this->assertCount(1, $records);
        $this->assertTrue($records->contains($owned));
    }

    public function test_landlord_can_render_all_property_resource_pages(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();

        $this->actingAs($landlord);

        $this->get(PropertyResource::getUrl())->assertOk();
        $this->get(PropertyResource::getUrl('create'))->assertOk();
        $this->get(PropertyResource::getUrl('view', ['record' => $property]))->assertOk();
        $this->get(PropertyResource::getUrl('edit', ['record' => $property]))->assertOk();
    }

    public function test_admin_query_can_access_every_property(): void
    {
        $admin = User::factory()->admin()->create();
        $landlords = User::factory()->landlord()->count(2)->create();

        Property::factory()->forLandlord($landlords[0])->create();
        Property::factory()->forLandlord($landlords[1])->create();

        $this->actingAs($admin);

        $this->assertCount(2, PropertyResource::getEloquentQuery()->get());
    }

    public function test_landlord_can_create_property_and_owner_is_automatically_assigned(): void
    {
        $landlord = User::factory()->landlord()->create();

        $this->actingAs($landlord);

        Livewire::test(CreateProperty::class)
            ->fillForm($this->validFormData())
            ->call('create')
            ->assertHasNoFormErrors();

        $property = Property::query()->sole();

        $this->assertSame($landlord->getKey(), $property->landlord_id);
        $this->assertSame('Nepal', $property->country);
        $this->assertSame('Himalaya Apartments', $property->property_name);

        $activity = Activity::query()
            ->where('subject_type', Property::class)
            ->where('subject_id', $property->getKey())
            ->where('event', 'created')
            ->sole();

        $this->assertSame('Created Property', $activity->description);
        $this->assertSame($landlord->getKey(), $activity->causer_id);
        $this->assertNotNull($activity->getProperty('ip_address'));
    }

    public function test_filament_form_validation_rejects_invalid_data(): void
    {
        $landlord = User::factory()->landlord()->create();

        $this->actingAs($landlord);

        Livewire::test(CreateProperty::class)
            ->fillForm([
                ...$this->validFormData(),
                'property_name' => '',
                'property_type' => 'INVALID',
                'address' => '',
                'city' => '',
                'description' => str_repeat('x', 1001),
                'latitude' => 91,
                'longitude' => 181,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'property_name' => 'required',
                'property_type',
                'address' => 'required',
                'city' => 'required',
                'description' => 'max',
                'latitude' => 'max',
                'longitude' => 'max',
            ]);

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_landlord_cannot_resolve_another_landlords_property_route(): void
    {
        $owner = User::factory()->landlord()->create();
        $intruder = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($owner)->create();

        $this->actingAs($intruder)
            ->get(PropertyResource::getUrl('edit', ['record' => $property]))
            ->assertNotFound();
    }

    public function test_property_activity_log_records_update_delete_and_restore(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();

        $this->actingAs($landlord);

        $property->update(['property_name' => 'Updated Property']);
        $property->delete();
        $property->restore();

        $events = Activity::query()
            ->where('subject_type', Property::class)
            ->where('subject_id', $property->getKey())
            ->pluck('event');

        $this->assertTrue($events->contains('updated'));
        $this->assertTrue($events->contains('deleted'));
        $this->assertTrue($events->contains('restored'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validFormData(): array
    {
        return [
            'property_name' => 'Himalaya Apartments',
            'property_type' => PropertyType::Apartment->value,
            'description' => 'A modern apartment property.',
            'address' => 'Baneshwor Chowk',
            'city' => 'Kathmandu',
            'state' => 'Bagmati Pradesh',
            'country' => 'Nepal',
            'postal_code' => '44600',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
            'total_units' => 12,
            'status' => PropertyStatus::Active->value,
        ];
    }
}
