<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory()->create()->id,
            'action' => $this->faker->randomElement(['created', 'updated', 'deleted', 'viewed']),
            'table_name' => $this->faker->randomElement(['properties', 'leases', 'rent_payments', 'maintenance_requests']),
            'record_id' => $this->faker->numberBetween(1, 100),
            'old_values' => ['field' => $this->faker->word()],
            'new_values' => ['field' => $this->faker->word()],
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'created_at' => now(),
        ];
    }
}
