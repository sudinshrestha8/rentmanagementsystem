<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $target = 6;
        $current = Tenant::query()->count();

        if ($current < $target) {
            Tenant::factory($target - $current)->create();
        }
    }
}
