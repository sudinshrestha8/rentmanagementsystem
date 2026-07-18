<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'first_name' => 'System',
                'last_name' => 'Admin',
                'name' => 'System Admin',
                'phone' => '+9779800000000',
                'password' => bcrypt('password'),
                'role' => 'ADMIN',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $landlordCount = User::query()->where('role', 'LANDLORD')->count();
        if ($landlordCount < 5) {
            User::factory(5 - $landlordCount)->create(['role' => 'LANDLORD']);
        }

        $tenantCount = User::query()->where('role', 'TENANT')->count();
        if ($tenantCount < 8) {
            User::factory(8 - $tenantCount)->create(['role' => 'TENANT']);
        }
    }
}
