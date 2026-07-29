<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('unit_number');
            $table->integer('floor_number')->nullable();
            $table->enum('unit_type', ['ROOM', 'FLAT', 'APARTMENT', 'OFFICE', 'SHOP', 'WAREHOUSE', 'OTHER'])
                ->comment('Unit category');
            $table->unsignedInteger('bedrooms')->nullable();
            $table->unsignedInteger('bathrooms')->nullable();
            $table->decimal('area_sqft', 10, 2)->nullable();
            $table->decimal('monthly_rent', 12, 2);
            $table->decimal('security_deposit', 12, 2)->nullable();
            $table->enum('status', ['VACANT', 'OCCUPIED', 'MAINTENANCE', 'RESERVED'])->default('VACANT');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('property_id');
            $table->unique(['property_id', 'unit_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
