<?php

namespace Database\Seeders;

use App\Models\LeaseExtension;
use Illuminate\Database\Seeder;

class LeaseExtensionSeeder extends Seeder
{
    public function run(): void
    {
        $target = 3;
        $current = LeaseExtension::query()->count();

        if ($current < $target) {
            LeaseExtension::factory($target - $current)->create();
        }
    }
}
