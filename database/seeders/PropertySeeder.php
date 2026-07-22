<?php

namespace Database\Seeders;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Enums\UserRole;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $landlord = User::query()
            ->where('role', UserRole::Landlord->value)
            ->first();

        if (! $landlord) {
            $landlord = User::factory()->landlord()->create([
                'name' => 'Demo Landlord',
                'first_name' => 'Demo',
                'last_name' => 'Landlord',
                'email' => 'landlord@rentflow.test',
            ]);
        }

        $target = 8;
        $current = Property::query()->ownedBy($landlord)->count();

        if ($current >= $target) {
            return;
        }

        Property::factory()
            ->count($target - $current)
            ->forLandlord($landlord)
            ->sequence(
                ['property_type' => PropertyType::Apartment->value, 'status' => PropertyStatus::Active->value],
                ['property_type' => PropertyType::House->value, 'status' => PropertyStatus::Active->value],
                ['property_type' => PropertyType::Commercial->value, 'status' => PropertyStatus::Active->value],
                ['property_type' => PropertyType::Hostel->value, 'status' => PropertyStatus::Inactive->value],
                ['property_type' => PropertyType::Office->value, 'status' => PropertyStatus::Active->value],
                ['property_type' => PropertyType::Shop->value, 'status' => PropertyStatus::Active->value],
                ['property_type' => PropertyType::Apartment->value, 'status' => PropertyStatus::Inactive->value],
                ['property_type' => PropertyType::House->value, 'status' => PropertyStatus::Active->value],
            )
            ->create();
    }
}
