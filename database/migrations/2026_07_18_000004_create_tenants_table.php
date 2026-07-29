<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->foreignId('landlord_id')->constrained('users')->restrictOnDelete();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email')->nullable();
            $table->string('phone', 30);
            $table->string('citizenship_number')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['MALE', 'FEMALE', 'OTHER'])->nullable();
            $table->string('occupation')->nullable();
            $table->string('company')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('profile_photo')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['ACTIVE', 'INACTIVE', 'BLACKLISTED'])->default('ACTIVE');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['landlord_id', 'status']);
            $table->index(['landlord_id', 'last_name', 'first_name']);
            $table->unique(['landlord_id', 'email']);
            $table->unique(['landlord_id', 'phone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
