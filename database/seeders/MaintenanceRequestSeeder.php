<?php

namespace Database\Seeders;

use App\Models\MaintenanceRequest;
use Illuminate\Database\Seeder;

class MaintenanceRequestSeeder extends Seeder
{
    public function run(): void
    {
        $target = 5;
        $current = MaintenanceRequest::query()->count();

        if ($current < $target) {
            MaintenanceRequest::factory($target - $current)->create();
        }
    }
}
