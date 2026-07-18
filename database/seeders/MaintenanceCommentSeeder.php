<?php

namespace Database\Seeders;

use App\Models\MaintenanceComment;
use Illuminate\Database\Seeder;

class MaintenanceCommentSeeder extends Seeder
{
    public function run(): void
    {
        $target = 8;
        $current = MaintenanceComment::query()->count();

        if ($current < $target) {
            MaintenanceComment::factory($target - $current)->create();
        }
    }
}
