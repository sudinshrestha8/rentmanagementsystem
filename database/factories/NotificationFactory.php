<?php

namespace Database\Factories;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition(): array
    {
        return [
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory()->create()->id,
            'title' => $this->faker->sentence(3),
            'message' => $this->faker->paragraph(),
            'type' => $this->faker->randomElement(['PAYMENT', 'LEASE', 'MAINTENANCE', 'SYSTEM']),
            'is_read' => $this->faker->boolean(60),
            'read_at' => $this->faker->optional()->dateTimeBetween('-2 weeks', 'now'),
        ];
    }
}
