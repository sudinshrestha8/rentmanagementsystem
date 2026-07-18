<?php

namespace Database\Factories;

use App\Models\Lease;
use App\Models\RentPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

class RentPaymentFactory extends Factory
{
    protected $model = RentPayment::class;

    public function definition(): array
    {
        $lease = Lease::query()->inRandomOrder()->first();

        return [
            'lease_id' => $lease?->id ?? Lease::factory()->create()->id,
            'invoice_number' => $this->faker->unique()->bothify('INV-####'),
            'amount' => $this->faker->randomFloat(2, 5000, 30000),
            'discount' => $this->faker->randomFloat(2, 0, 1000),
            'late_fee' => $this->faker->randomFloat(2, 0, 1000),
            'tax' => $this->faker->randomFloat(2, 0, 2000),
            'total_amount' => $this->faker->randomFloat(2, 5000, 32000),
            'payment_method' => $this->faker->randomElement(['CASH', 'BANK_TRANSFER', 'ESEWA', 'KHALTI']),
            'transaction_reference' => $this->faker->optional()->uuid(),
            'payment_status' => $this->faker->randomElement(['PENDING', 'PAID', 'FAILED', 'PARTIAL', 'OVERDUE']),
            'payment_date' => $this->faker->optional()->dateTimeBetween('-1 month', 'now')?->format('Y-m-d'),
            'due_date' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'remarks' => $this->faker->optional()->sentence(),
        ];
    }
}
