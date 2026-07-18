<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $target = 12;
        $current = Unit::query()->count();

        if ($current < $target) {
            Unit::factory($target - $current)->create();
        }
    }
}
