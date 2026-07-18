<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use Illuminate\Database\Seeder;

class AuditLogSeeder extends Seeder
{
    public function run(): void
    {
        $target = 8;
        $current = AuditLog::query()->count();

        if ($current < $target) {
            AuditLog::factory($target - $current)->create();
        }
    }
}
