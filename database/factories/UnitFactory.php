<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

class UnitFactory extends Factory
{
    protected $model = Unit::class;

    public function definition(): array
    {
        $property = Property::query()->inRandomOrder()->first();

        return [
            'property_id' => $property?->id ?? Property::factory()->create()->id,
            'unit_number' => $this->faker->bothify('U-###'),
            'floor_no' => $this->faker->numberBetween(1, 10),
            'unit_type' => $this->faker->randomElement(['ROOM', 'FLAT', 'SHOP', 'OFFICE']),
            'bedrooms' => $this->faker->numberBetween(1, 3),
            'bathrooms' => $this->faker->numberBetween(1, 3),
            'area_sqft' => $this->faker->randomFloat(2, 400, 2500),
            'monthly_rent' => $this->faker->randomFloat(2, 5000, 50000),
            'security_deposit' => $this->faker->randomFloat(2, 10000, 30000),
            'status' => $this->faker->randomElement(['VACANT', 'OCCUPIED', 'MAINTENANCE']),
        ];
    }
}
