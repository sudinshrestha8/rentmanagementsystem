<?php

namespace Database\Factories;

use App\Models\PaymentTransaction;
use App\Models\RentPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentTransactionFactory extends Factory
{
    protected $model = PaymentTransaction::class;

    public function definition(): array
    {
        return [
            'rent_payment_id' => RentPayment::query()->inRandomOrder()->value('id') ?? RentPayment::factory()->create()->id,
            'gateway' => $this->faker->randomElement(['ESEWA', 'KHALTI', 'BANK']),
            'transaction_id' => $this->faker->uuid(),
            'reference' => $this->faker->optional()->uuid(),
            'amount' => $this->faker->randomFloat(2, 1000, 30000),
            'response' => $this->faker->optional()->sentence(),
            'status' => $this->faker->randomElement(['PENDING', 'SUCCESS', 'FAILED']),
        ];
    }
}
