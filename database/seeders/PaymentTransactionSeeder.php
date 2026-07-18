<?php

namespace Database\Seeders;

use App\Models\PaymentTransaction;
use Illuminate\Database\Seeder;

class PaymentTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $target = 6;
        $current = PaymentTransaction::query()->count();

        if ($current < $target) {
            PaymentTransaction::factory($target - $current)->create();
        }
    }
}
