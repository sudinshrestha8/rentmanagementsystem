<?php

namespace Database\Seeders;

use App\Models\PropertyImage;
use Illuminate\Database\Seeder;

class PropertyImageSeeder extends Seeder
{
    public function run(): void
    {
        $target = 8;
        $current = PropertyImage::query()->count();

        if ($current < $target) {
            PropertyImage::factory($target - $current)->create();
        }
    }
}
