<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            RolePermissionSeeder::class,
            PropertySeeder::class,
            UnitSeeder::class,
            TenantSeeder::class,
            LeaseSeeder::class,
            RentPaymentSeeder::class,
            MaintenanceRequestSeeder::class,
            ExpenseSeeder::class,
            DocumentSeeder::class,
            NotificationSeeder::class,
            PropertyImageSeeder::class,
            PaymentTransactionSeeder::class,
            LeaseExtensionSeeder::class,
            MaintenanceCommentSeeder::class,
            AuditLogSeeder::class,
        ]);
    }
}
