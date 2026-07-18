<?php

namespace Database\Seeders;

use App\Models\Expense;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $target = 6;
        $current = Expense::query()->count();

        if ($current < $target) {
            Expense::factory($target - $current)->create();
        }
    }
}
