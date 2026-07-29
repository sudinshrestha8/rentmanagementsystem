<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->upgradeUnits();
        $this->upgradeTenants();
    }

    public function down(): void
    {
        // This migration preserves and normalizes production data. Reversing it
        // would discard tenant ownership and identity fields, so rollback is
        // intentionally handled by restoring a database backup.
    }

    private function upgradeUnits(): void
    {
        if (! Schema::hasColumn('units', 'floor_number')) {
            Schema::table('units', function (Blueprint $table): void {
                $table->integer('floor_number')->nullable()->after('unit_number');
            });
        }

        if (! Schema::hasColumn('units', 'description')) {
            Schema::table('units', function (Blueprint $table): void {
                $table->text('description')->nullable()->after('status');
            });
        }

        if (Schema::hasColumn('units', 'floor_no')) {
            DB::table('units')
                ->whereNull('floor_number')
                ->update(['floor_number' => DB::raw('floor_no')]);
        }

        DB::table('units')->whereNull('monthly_rent')->update(['monthly_rent' => 0]);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE units
                    MODIFY unit_type ENUM('ROOM','FLAT','APARTMENT','OFFICE','SHOP','WAREHOUSE','OTHER') NOT NULL,
                    MODIFY monthly_rent DECIMAL(12,2) NOT NULL,
                    MODIFY status ENUM('VACANT','OCCUPIED','MAINTENANCE','RESERVED') NOT NULL DEFAULT 'VACANT'"
            );
        }

        if (Schema::hasColumn('units', 'floor_no')) {
            Schema::table('units', function (Blueprint $table): void {
                $table->dropColumn('floor_no');
            });
        }
    }

    private function upgradeTenants(): void
    {
        $columns = [
            'landlord_id' => fn (Blueprint $table) => $table->foreignId('landlord_id')->nullable()->after('user_id'),
            'first_name' => fn (Blueprint $table) => $table->string('first_name', 100)->nullable()->after('landlord_id'),
            'last_name' => fn (Blueprint $table) => $table->string('last_name', 100)->nullable()->after('first_name'),
            'email' => fn (Blueprint $table) => $table->string('email')->nullable()->after('last_name'),
            'phone' => fn (Blueprint $table) => $table->string('phone', 30)->nullable()->after('email'),
            'profile_photo' => fn (Blueprint $table) => $table->string('profile_photo')->nullable()->after('emergency_contact_phone'),
            'notes' => fn (Blueprint $table) => $table->text('notes')->nullable()->after('profile_photo'),
            'status' => fn (Blueprint $table) => $table->string('status', 20)->default('ACTIVE')->after('notes'),
        ];

        foreach ($columns as $column => $definition) {
            if (Schema::hasColumn('tenants', $column)) {
                continue;
            }

            Schema::table('tenants', function (Blueprint $table) use ($definition): void {
                $definition($table);
            });
        }

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement(
                'UPDATE tenants t
                 INNER JOIN users u ON u.id = t.user_id
                 SET t.first_name = COALESCE(t.first_name, u.first_name),
                     t.last_name = COALESCE(t.last_name, u.last_name),
                     t.email = COALESCE(t.email, u.email),
                     t.phone = COALESCE(t.phone, u.phone)'
            );

            if (Schema::hasTable('leases')) {
                DB::statement(
                    'UPDATE tenants t
                     INNER JOIN leases l ON l.tenant_id = t.id
                     INNER JOIN units un ON un.id = l.unit_id
                     INNER JOIN properties p ON p.id = un.property_id
                     SET t.landlord_id = COALESCE(t.landlord_id, p.landlord_id)
                     WHERE t.landlord_id IS NULL'
                );
            }

            DB::statement(
                "UPDATE tenants
                 SET landlord_id = COALESCE(
                    landlord_id,
                    (SELECT id FROM users WHERE role = 'LANDLORD' AND deleted_at IS NULL ORDER BY id LIMIT 1),
                    (SELECT landlord_id FROM properties ORDER BY id LIMIT 1)
                 )"
            );

            DB::statement(
                "UPDATE tenants
                 SET first_name = COALESCE(NULLIF(first_name, ''), 'Tenant'),
                     last_name = COALESCE(last_name, ''),
                     phone = COALESCE(NULLIF(phone, ''), CONCAT('tenant-', id))"
            );

            if (DB::table('tenants')->whereNull('landlord_id')->exists()) {
                throw new RuntimeException(
                    'Cannot assign existing tenants to a landlord. Create a landlord or property, then rerun the migration.'
                );
            }

            if (Schema::hasColumn('tenants', 'user_id')) {
                Schema::table('tenants', function (Blueprint $table): void {
                    $table->dropForeign('tenants_user_id_foreign');
                });
            }

            DB::statement('ALTER TABLE tenants MODIFY user_id BIGINT UNSIGNED NULL');
            DB::statement('ALTER TABLE tenants MODIFY landlord_id BIGINT UNSIGNED NOT NULL');
            DB::statement('ALTER TABLE tenants MODIFY first_name VARCHAR(100) NOT NULL');
            DB::statement('ALTER TABLE tenants MODIFY last_name VARCHAR(100) NOT NULL');
            DB::statement('ALTER TABLE tenants MODIFY phone VARCHAR(30) NOT NULL');
            DB::statement(
                "ALTER TABLE tenants MODIFY status ENUM('ACTIVE','INACTIVE','BLACKLISTED') NOT NULL DEFAULT 'ACTIVE'"
            );

            Schema::table('tenants', function (Blueprint $table): void {
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
                $table->foreign('landlord_id')->references('id')->on('users')->restrictOnDelete();
            });
        }

        if (! Schema::hasIndex('tenants', ['landlord_id', 'status'])) {
            Schema::table('tenants', function (Blueprint $table): void {
                $table->index(['landlord_id', 'status']);
            });
        }

        if (! Schema::hasIndex('tenants', ['landlord_id', 'last_name', 'first_name'])) {
            Schema::table('tenants', function (Blueprint $table): void {
                $table->index(['landlord_id', 'last_name', 'first_name']);
            });
        }

        if (! Schema::hasIndex('tenants', ['landlord_id', 'email'])) {
            Schema::table('tenants', function (Blueprint $table): void {
                $table->unique(['landlord_id', 'email']);
            });
        }

        if (! Schema::hasIndex('tenants', ['landlord_id', 'phone'])) {
            Schema::table('tenants', function (Blueprint $table): void {
                $table->unique(['landlord_id', 'phone']);
            });
        }
    }
};
