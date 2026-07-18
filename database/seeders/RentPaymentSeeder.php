<?php

namespace Database\Seeders;

use App\Models\RentPayment;
use Illuminate\Database\Seeder;

class RentPaymentSeeder extends Seeder
{
    public function run(): void
    {
        $target = 8;
        $current = RentPayment::query()->count();

        if ($current < $target) {
            RentPayment::factory($target - $current)->create();
        }
    }
}
