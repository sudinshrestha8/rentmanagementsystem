<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('first_name');
                $table->string('last_name');
                $table->string('name')->nullable();
                $table->string('email')->unique()->comment('Primary email address');
                $table->string('phone')->nullable()->unique()->comment('Primary phone number');
                $table->string('password');
                $table->string('profile_image')->nullable()->comment('Avatar or profile image path');
                $table->enum('role', ['ADMIN', 'LANDLORD', 'TENANT'])->default('TENANT')->comment('System role');
                $table->timestamp('email_verified_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->rememberToken();
                $table->timestamps();
                $table->softDeletes();
            });

            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'first_name')) {
                $table->string('first_name')->after('id');
            }
            if (! Schema::hasColumn('users', 'last_name')) {
                $table->string('last_name')->after('first_name');
            }
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->unique()->after('email')->comment('Primary phone number');
            }
            if (! Schema::hasColumn('users', 'profile_image')) {
                $table->string('profile_image')->nullable()->after('password')->comment('Avatar or profile image path');
            }
            if (! Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['ADMIN', 'LANDLORD', 'TENANT'])->default('TENANT')->after('profile_image')->comment('System role');
            }
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('email_verified_at');
            }
            if (! Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'first_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn(['first_name', 'last_name', 'phone', 'profile_image', 'role', 'is_active']);
            });
        }
    }
};
