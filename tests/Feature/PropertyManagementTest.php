<?php

namespace Tests\Feature;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'property_name' => 'Himalaya Apartments',
            'property_type' => PropertyType::Apartment->value,
            'description' => 'A modern apartment complex in Kathmandu.',
            'address' => 'Baneshwor Chowk',
            'city' => 'Kathmandu',
            'state' => 'Bagmati Pradesh',
            'country' => 'Nepal',
            'postal_code' => '44600',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
            'total_units' => 12,
            'status' => PropertyStatus::Active->value,
        ], $overrides);
    }

    public function test_guest_cannot_access_property_routes(): void
    {
        $property = Property::factory()->create();

        $this->get(route('properties.index'))->assertRedirect(route('login'));
        $this->get(route('properties.create'))->assertRedirect(route('login'));
        $this->post(route('properties.store'), $this->validPayload())->assertRedirect(route('login'));
        $this->get(route('properties.show', $property))->assertRedirect(route('login'));
        $this->get(route('properties.edit', $property))->assertRedirect(route('login'));
        $this->put(route('properties.update', $property), $this->validPayload())->assertRedirect(route('login'));
        $this->delete(route('properties.destroy', $property))->assertRedirect(route('login'));
    }

    public function test_tenant_cannot_create_or_list_properties(): void
    {
        $tenant = User::factory()->tenant()->create();

        $this->actingAs($tenant)
            ->get(route('properties.index'))
            ->assertForbidden();

        $this->actingAs($tenant)
            ->get(route('properties.create'))
            ->assertForbidden();

        $this->actingAs($tenant)
            ->post(route('properties.store'), $this->validPayload())
            ->assertForbidden();

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_landlord_can_create_property(): void
    {
        $landlord = User::factory()->landlord()->create();

        $response = $this->actingAs($landlord)
            ->post(route('properties.store'), $this->validPayload());

        $property = Property::query()->first();

        $this->assertNotNull($property);
        $response->assertRedirect(route('properties.show', $property));
        $this->assertEquals($landlord->id, $property->landlord_id);
        $this->assertEquals('Himalaya Apartments', $property->property_name);
        $this->assertEquals(PropertyType::Apartment, $property->property_type);
        $this->assertEquals('Nepal', $property->country);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $landlord->id,
            'action' => 'property.created',
            'table_name' => 'properties',
            'record_id' => $property->id,
        ]);
    }

    public function test_country_defaults_to_nepal_when_omitted(): void
    {
        $landlord = User::factory()->landlord()->create();

        $payload = $this->validPayload();
        unset($payload['country']);

        $this->actingAs($landlord)
            ->post(route('properties.store'), $payload)
            ->assertRedirect();

        $this->assertEquals('Nepal', Property::query()->first()->country);
    }

    public function test_landlord_cannot_view_or_edit_another_landlords_property(): void
    {
        $owner = User::factory()->landlord()->create();
        $intruder = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($owner)->create();

        $this->actingAs($intruder)
            ->get(route('properties.show', $property))
            ->assertNotFound();

        $this->actingAs($intruder)
            ->get(route('properties.edit', $property))
            ->assertNotFound();

        $this->actingAs($intruder)
            ->put(route('properties.update', $property), $this->validPayload([
                'property_name' => 'Hacked Name',
            ]))
            ->assertNotFound();

        $this->assertDatabaseMissing('properties', [
            'id' => $property->id,
            'property_name' => 'Hacked Name',
        ]);
    }

    public function test_landlord_can_update_own_property(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create([
            'property_name' => 'Old Name',
        ]);

        $this->actingAs($landlord)
            ->put(route('properties.update', $property), $this->validPayload([
                'property_name' => 'Updated Name',
                'status' => PropertyStatus::Inactive->value,
            ]))
            ->assertRedirect(route('properties.show', $property));

        $property->refresh();

        $this->assertEquals('Updated Name', $property->property_name);
        $this->assertEquals(PropertyStatus::Inactive, $property->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'property.updated',
            'record_id' => $property->id,
            'user_id' => $landlord->id,
        ]);
    }

    public function test_validation_rejects_invalid_property_payload(): void
    {
        $landlord = User::factory()->landlord()->create();

        $response = $this->actingAs($landlord)
            ->from(route('properties.create'))
            ->post(route('properties.store'), [
                'property_name' => '',
                'property_type' => 'INVALID',
                'address' => '',
                'city' => '',
                'description' => str_repeat('a', 1001),
                'latitude' => 200,
                'status' => 'NOPE',
            ]);

        $response->assertRedirect(route('properties.create'));
        $response->assertSessionHasErrors([
            'property_name',
            'property_type',
            'address',
            'city',
            'description',
            'latitude',
            'status',
        ]);

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_unknown_fields_are_rejected_and_not_persisted(): void
    {
        $landlord = User::factory()->landlord()->create();

        $this->actingAs($landlord)
            ->post(route('properties.store'), $this->validPayload([
                'landlord_id' => 999999,
                'id' => 123,
                'evil_field' => 'hack',
            ]))
            ->assertRedirect();

        $property = Property::query()->first();

        $this->assertEquals($landlord->id, $property->landlord_id);
        $this->assertNotEquals(123, $property->id);
    }

    public function test_soft_delete_and_restore_work_for_owner(): void
    {
        $landlord = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($landlord)->create();

        $this->actingAs($landlord)
            ->delete(route('properties.destroy', $property))
            ->assertRedirect(route('properties.index'));

        $this->assertSoftDeleted('properties', ['id' => $property->id]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'property.deleted',
            'record_id' => $property->id,
        ]);

        $this->actingAs($landlord)
            ->post(route('properties.restore', $property->id))
            ->assertRedirect(route('properties.show', $property));

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'deleted_at' => null,
        ]);
    }

    public function test_landlord_cannot_delete_another_landlords_property(): void
    {
        $owner = User::factory()->landlord()->create();
        $intruder = User::factory()->landlord()->create();
        $property = Property::factory()->forLandlord($owner)->create();

        $this->actingAs($intruder)
            ->delete(route('properties.destroy', $property))
            ->assertNotFound();

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'deleted_at' => null,
        ]);
    }

    public function test_landlord_index_only_lists_own_properties(): void
    {
        $landlord = User::factory()->landlord()->create();
        $other = User::factory()->landlord()->create();

        $mine = Property::factory()->forLandlord($landlord)->create([
            'property_name' => 'My Property',
        ]);
        Property::factory()->forLandlord($other)->create([
            'property_name' => 'Other Property',
        ]);

        $response = $this->actingAs($landlord)->get(route('properties.index'));

        $response->assertOk();
        $response->assertSee('My Property');
        $response->assertDontSee('Other Property');
        $this->assertTrue($response->viewData('properties')->contains('id', $mine->id));
        $this->assertCount(1, $response->viewData('properties'));
    }

    public function test_search_and_filters_work(): void
    {
        $landlord = User::factory()->landlord()->create();

        Property::factory()->forLandlord($landlord)->create([
            'property_name' => 'Everest Tower',
            'property_type' => PropertyType::Apartment->value,
            'status' => PropertyStatus::Active->value,
            'city' => 'Pokhara',
        ]);

        Property::factory()->forLandlord($landlord)->create([
            'property_name' => 'Lumbini Shop',
            'property_type' => PropertyType::Shop->value,
            'status' => PropertyStatus::Inactive->value,
            'city' => 'Kathmandu',
        ]);

        $response = $this->actingAs($landlord)->get(route('properties.index', [
            'search' => 'Everest',
            'status' => PropertyStatus::Active->value,
            'type' => PropertyType::Apartment->value,
            'sort' => 'alphabetical',
        ]));

        $response->assertOk();
        $response->assertSee('Everest Tower');
        $response->assertDontSee('Lumbini Shop');
    }
}
