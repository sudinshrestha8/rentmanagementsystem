<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyImageFactory extends Factory
{
    protected $model = PropertyImage::class;

    public function definition(): array
    {
        return [
            'property_id' => Property::query()->inRandomOrder()->value('id') ?? Property::factory()->create()->id,
            'image' => $this->faker->imageUrl(800, 600, 'realestate'),
            'is_primary' => $this->faker->boolean(30),
        ];
    }
}
