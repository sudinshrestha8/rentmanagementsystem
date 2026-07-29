<?php

namespace Database\Factories;

use App\Enums\UnitStatus;
use App\Enums\UnitType;
use App\Models\Property;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

class UnitFactory extends Factory
{
    protected $model = Unit::class;

    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'unit_number' => $this->faker->unique()->bothify('U-####'),
            'floor_number' => $this->faker->numberBetween(-1, 10),
            'unit_type' => $this->faker->randomElement(UnitType::cases()),
            'bedrooms' => $this->faker->numberBetween(0, 4),
            'bathrooms' => $this->faker->numberBetween(0, 3),
            'area_sqft' => $this->faker->randomFloat(2, 400, 2500),
            'monthly_rent' => $this->faker->randomFloat(2, 5000, 50000),
            'security_deposit' => $this->faker->optional()->randomFloat(2, 10000, 30000),
            'status' => $this->faker->randomElement(UnitStatus::cases()),
            'description' => $this->faker->optional()->sentence(),
        ];
    }

    public function forProperty(Property $property): static
    {
        return $this->state(fn (): array => ['property_id' => $property->getKey()]);
    }

    public function withStatus(UnitStatus $status): static
    {
        return $this->state(fn (): array => ['status' => $status]);
    }
}
