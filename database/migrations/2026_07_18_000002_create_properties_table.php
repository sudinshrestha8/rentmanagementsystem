<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landlord_id')->constrained('users')->cascadeOnDelete();
            $table->string('property_name');
            $table->enum('property_type', ['HOUSE', 'APARTMENT', 'COMMERCIAL', 'HOSTEL', 'OFFICE', 'SHOP'])->comment('Property category');
            $table->text('description')->nullable();
            $table->string('address');
            $table->string('city');
            $table->string('state');
            $table->string('country');
            $table->string('postal_code')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->unsignedInteger('total_units')->default(0);
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE')->comment('Current property status');
            $table->timestamps();
            $table->softDeletes();

            $table->index('landlord_id');
            $table->index('property_type');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
