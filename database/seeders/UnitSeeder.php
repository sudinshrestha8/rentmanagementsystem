<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        Property::query()
            ->each(function (Property $property): void {
                $missing = max(0, 3 - $property->units()->count());

                Unit::factory()
                    ->count($missing)
                    ->forProperty($property)
                    ->create();
            });
    }
}
