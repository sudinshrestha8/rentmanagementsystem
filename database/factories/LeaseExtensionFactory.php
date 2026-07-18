<?php

namespace Database\Factories;

use App\Models\Lease;
use App\Models\LeaseExtension;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeaseExtensionFactory extends Factory
{
    protected $model = LeaseExtension::class;

    public function definition(): array
    {
        return [
            'lease_id' => Lease::query()->inRandomOrder()->value('id') ?? Lease::factory()->create()->id,
            'old_end_date' => $this->faker->dateTimeBetween('-1 year', '-2 months')->format('Y-m-d'),
            'new_end_date' => $this->faker->dateTimeBetween('+1 month', '+1 year')->format('Y-m-d'),
            'reason' => $this->faker->optional()->sentence(),
            'created_by' => User::query()->where('role', 'ADMIN')->inRandomOrder()->value('id') ?? User::factory()->create(['role' => 'ADMIN'])->id,
        ];
    }
}
