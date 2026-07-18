<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition(): array
    {
        $property = Property::query()->inRandomOrder()->first();

        return [
            'property_id' => $property?->id ?? Property::factory()->create()->id,
            'created_by' => User::query()->where('role', 'ADMIN')->inRandomOrder()->value('id') ?? User::factory()->create(['role' => 'ADMIN'])->id,
            'category' => $this->faker->randomElement(['UTILITY', 'REPAIR', 'SALARY', 'TAX', 'MAINTENANCE', 'OTHER']),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->optional()->paragraph(),
            'amount' => $this->faker->randomFloat(2, 1000, 20000),
            'expense_date' => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'receipt' => $this->faker->optional()->imageUrl(300, 200, 'business'),
        ];
    }
}
