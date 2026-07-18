<?php

namespace Database\Factories;

use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeaseFactory extends Factory
{
    protected $model = Lease::class;

    public function definition(): array
    {
        $tenant = Tenant::query()->inRandomOrder()->first();
        $unit = Unit::query()->inRandomOrder()->first();

        return [
            'tenant_id' => $tenant?->id ?? Tenant::factory()->create()->id,
            'unit_id' => $unit?->id ?? Unit::factory()->create()->id,
            'lease_number' => $this->faker->unique()->bothify('L-####'),
            'start_date' => $this->faker->dateTimeBetween('-2 years', '-1 month')->format('Y-m-d'),
            'end_date' => $this->faker->dateTimeBetween('+1 month', '+2 years')->format('Y-m-d'),
            'monthly_rent' => $this->faker->randomFloat(2, 5000, 30000),
            'security_deposit' => $this->faker->randomFloat(2, 10000, 30000),
            'payment_due_day' => $this->faker->numberBetween(1, 30),
            'late_fee' => $this->faker->randomFloat(2, 100, 1000),
            'lease_status' => $this->faker->randomElement(['ACTIVE', 'EXPIRED', 'TERMINATED', 'PENDING']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
