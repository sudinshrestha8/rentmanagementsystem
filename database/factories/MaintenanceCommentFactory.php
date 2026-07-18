<?php

namespace Database\Factories;

use App\Models\MaintenanceComment;
use App\Models\MaintenanceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaintenanceCommentFactory extends Factory
{
    protected $model = MaintenanceComment::class;

    public function definition(): array
    {
        return [
            'maintenance_request_id' => MaintenanceRequest::query()->inRandomOrder()->value('id') ?? MaintenanceRequest::factory()->create()->id,
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory()->create()->id,
            'comment' => $this->faker->sentence(),
        ];
    }
}
