<?php

use App\Enums\LateFeeType;
use App\Enums\LeaseStatus;
use App\Enums\RenewalType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Upgrades a previously migrated (legacy) leases table to the schema required by
 * the Filament Lease module. Fresh installs already receive the final schema
 * from create_leases_table, so on those this migration is a no-op. On existing
 * databases it adds the new columns and backfills ownership data without
 * destroying historical lease records.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('leases')) {
            return;
        }

        $this->addMissingColumns();
        $this->migrateLegacyLateFee();
        $this->backfillOwnership();
        $this->tightenColumns();
        $this->addIndexes();
    }

    public function down(): void
    {
        // Preserves historical lease records; rollback is handled via backups.
    }

    private function addMissingColumns(): void
    {
        $columns = [
            'landlord_id' => fn (Blueprint $t) => $t->unsignedBigInteger('landlord_id')->nullable()->after('lease_number'),
            'property_id' => fn (Blueprint $t) => $t->unsignedBigInteger('property_id')->nullable()->after('landlord_id'),
            'previous_lease_id' => fn (Blueprint $t) => $t->unsignedBigInteger('previous_lease_id')->nullable()->after('tenant_id'),
            'move_in_date' => fn (Blueprint $t) => $t->date('move_in_date')->nullable()->after('end_date'),
            'move_out_date' => fn (Blueprint $t) => $t->date('move_out_date')->nullable()->after('move_in_date'),
            'grace_period_days' => fn (Blueprint $t) => $t->unsignedSmallInteger('grace_period_days')->default(0)->after('payment_due_day'),
            'late_fee_type' => fn (Blueprint $t) => $t->string('late_fee_type', 20)->default(LateFeeType::Fixed->value)->after('grace_period_days'),
            'late_fee_amount' => fn (Blueprint $t) => $t->decimal('late_fee_amount', 10, 2)->default(0)->after('late_fee_type'),
            'renewal_type' => fn (Blueprint $t) => $t->string('renewal_type', 20)->default(RenewalType::Manual->value)->after('lease_status'),
            'contract_file' => fn (Blueprint $t) => $t->string('contract_file')->nullable()->after('renewal_type'),
            'signed_at' => fn (Blueprint $t) => $t->timestamp('signed_at')->nullable()->after('notes'),
        ];

        foreach ($columns as $column => $definition) {
            if (Schema::hasColumn('leases', $column)) {
                continue;
            }

            Schema::table('leases', function (Blueprint $table) use ($definition): void {
                $definition($table);
            });
        }
    }

    private function migrateLegacyLateFee(): void
    {
        if (Schema::hasColumn('leases', 'late_fee') && Schema::hasColumn('leases', 'late_fee_amount')) {
            DB::table('leases')
                ->where('late_fee_amount', 0)
                ->whereNotNull('late_fee')
                ->update(['late_fee_amount' => DB::raw('late_fee')]);

            Schema::table('leases', function (Blueprint $table): void {
                $table->dropColumn('late_fee');
            });
        }
    }

    private function backfillOwnership(): void
    {
        if (! Schema::hasColumn('leases', 'property_id') || ! Schema::hasColumn('units', 'property_id')) {
            return;
        }

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement(
                'UPDATE leases l
                 INNER JOIN units u ON u.id = l.unit_id
                 SET l.property_id = COALESCE(l.property_id, u.property_id)'
            );

            DB::statement(
                'UPDATE leases l
                 INNER JOIN properties p ON p.id = l.property_id
                 SET l.landlord_id = COALESCE(l.landlord_id, p.landlord_id)'
            );
        } else {
            DB::table('leases')->orderBy('id')->each(function ($lease): void {
                $unit = DB::table('units')->where('id', $lease->unit_id)->first();
                $propertyId = $lease->property_id ?? $unit?->property_id;
                $landlordId = $lease->landlord_id
                    ?? ($propertyId ? DB::table('properties')->where('id', $propertyId)->value('landlord_id') : null);

                DB::table('leases')->where('id', $lease->id)->update([
                    'property_id' => $propertyId,
                    'landlord_id' => $landlordId,
                ]);
            });
        }

        DB::table('leases')->whereNull('security_deposit')->update(['security_deposit' => 0]);
    }

    private function tightenColumns(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        if (DB::table('leases')->whereNull('landlord_id')->orWhereNull('property_id')->exists()) {
            throw new RuntimeException(
                'Some leases could not be linked to a landlord/property. Resolve orphaned leases, then rerun the migration.'
            );
        }

        DB::statement("ALTER TABLE leases MODIFY lease_status VARCHAR(20) NOT NULL DEFAULT '".LeaseStatus::Draft->value."'");
        DB::statement('ALTER TABLE leases MODIFY landlord_id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE leases MODIFY property_id BIGINT UNSIGNED NOT NULL');

        Schema::table('leases', function (Blueprint $table): void {
            $table->foreign('landlord_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('property_id')->references('id')->on('properties')->cascadeOnDelete();
            $table->foreign('previous_lease_id')->references('id')->on('leases')->nullOnDelete();
        });
    }

    private function addIndexes(): void
    {
        $indexes = [
            ['landlord_id', 'lease_status'],
            ['property_id'],
            ['end_date'],
        ];

        foreach ($indexes as $index) {
            if (! Schema::hasIndex('leases', $index)) {
                Schema::table('leases', function (Blueprint $table) use ($index): void {
                    $table->index($index);
                });
            }
        }
    }
};
