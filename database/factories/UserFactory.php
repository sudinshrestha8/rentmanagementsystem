<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->unique()->phoneNumber(),
            'password' => bcrypt('password'),
            'profile_image' => $this->faker->optional()->imageUrl(200, 200, 'people'),
            'role' => $this->faker->randomElement(['ADMIN', 'LANDLORD', 'TENANT']),
            'email_verified_at' => now(),
            'is_active' => true,
        ];
    }
}
