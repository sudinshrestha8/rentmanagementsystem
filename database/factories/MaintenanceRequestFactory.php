<?php

namespace Database\Factories;

use App\Models\MaintenanceRequest;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaintenanceRequestFactory extends Factory
{
    protected $model = MaintenanceRequest::class;

    public function definition(): array
    {
        $tenant = Tenant::query()->inRandomOrder()->first();
        $unit = Unit::query()->inRandomOrder()->first();

        return [
            'tenant_id' => $tenant?->id ?? Tenant::factory()->create()->id,
            'unit_id' => $unit?->id ?? Unit::factory()->create()->id,
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(),
            'category' => $this->faker->randomElement(['PLUMBING', 'ELECTRICAL', 'PAINTING', 'CLEANING', 'SECURITY', 'OTHER']),
            'priority' => $this->faker->randomElement(['LOW', 'MEDIUM', 'HIGH', 'URGENT']),
            'status' => $this->faker->randomElement(['OPEN', 'IN_PROGRESS', 'COMPLETED', 'CLOSED']),
            'assigned_to' => User::query()->where('role', 'ADMIN')->inRandomOrder()->value('id') ?? User::factory()->create(['role' => 'ADMIN'])->id,
            'completed_at' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
