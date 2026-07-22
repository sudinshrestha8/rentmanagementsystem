<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The properties table already exists from the domain schema.
 * This migration aligns it with Property Management business rules:
 * - Country defaults to Nepal
 * - State is optional
 * - Composite indexes for landlord-scoped listing / filters
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('properties')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE properties MODIFY state VARCHAR(255) NULL');
            DB::statement('ALTER TABLE properties MODIFY property_name VARCHAR(100) NOT NULL');
            DB::statement("ALTER TABLE properties MODIFY country VARCHAR(255) NOT NULL DEFAULT 'Nepal'");
        } elseif ($driver === 'sqlite') {
            // SQLite does not support MODIFY; column defaults / nullability are
            // enforced at the application layer. Indexes still apply.
        }

        DB::table('properties')
            ->where(function ($query) {
                $query->whereNull('country')->orWhere('country', '');
            })
            ->update(['country' => 'Nepal']);

        Schema::table('properties', function (Blueprint $table) {
            $sm = Schema::getConnection()->getSchemaBuilder();
            $indexes = collect($sm->getIndexes('properties'))->pluck('name')->all();

            if (! in_array('properties_landlord_status_index', $indexes, true)) {
                $table->index(['landlord_id', 'status'], 'properties_landlord_status_index');
            }
            if (! in_array('properties_landlord_type_index', $indexes, true)) {
                $table->index(['landlord_id', 'property_type'], 'properties_landlord_type_index');
            }
            if (! in_array('properties_landlord_created_index', $indexes, true)) {
                $table->index(['landlord_id', 'created_at'], 'properties_landlord_created_index');
            }
            if (! in_array('properties_property_name_index', $indexes, true)) {
                $table->index('property_name', 'properties_property_name_index');
            }
            if (! in_array('properties_city_index', $indexes, true)) {
                $table->index('city', 'properties_city_index');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('properties')) {
            return;
        }

        Schema::table('properties', function (Blueprint $table) {
            $sm = Schema::getConnection()->getSchemaBuilder();
            $indexes = collect($sm->getIndexes('properties'))->pluck('name')->all();

            foreach ([
                'properties_landlord_status_index',
                'properties_landlord_type_index',
                'properties_landlord_created_index',
                'properties_property_name_index',
                'properties_city_index',
            ] as $index) {
                if (in_array($index, $indexes, true)) {
                    $table->dropIndex($index);
                }
            }
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE properties MODIFY state VARCHAR(255) NOT NULL');
            DB::statement('ALTER TABLE properties MODIFY property_name VARCHAR(255) NOT NULL');
            DB::statement('ALTER TABLE properties MODIFY country VARCHAR(255) NOT NULL');
        }
    }
};
