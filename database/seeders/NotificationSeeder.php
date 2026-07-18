<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $target = 8;
        $current = Notification::query()->count();

        if ($current < $target) {
            Notification::factory($target - $current)->create();
        }
    }
}
