<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $target = 6;
        $current = Document::query()->count();

        if ($current < $target) {
            Document::factory($target - $current)->create();
        }
    }
}
