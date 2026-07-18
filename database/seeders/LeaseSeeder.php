<?php

namespace Database\Seeders;

use App\Models\Lease;
use Illuminate\Database\Seeder;

class LeaseSeeder extends Seeder
{
    public function run(): void
    {
        $target = 6;
        $current = Lease::query()->count();

        if ($current < $target) {
            Lease::factory($target - $current)->create();
        }
    }
}
