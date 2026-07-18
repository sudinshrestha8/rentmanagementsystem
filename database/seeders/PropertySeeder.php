<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $target = 6;
        $current = Property::query()->count();

        if ($current < $target) {
            Property::factory($target - $current)->create();
        }
    }
}
