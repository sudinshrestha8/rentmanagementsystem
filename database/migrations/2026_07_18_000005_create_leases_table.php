<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $table->string('lease_number')->unique();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('monthly_rent', 12, 2);
            $table->decimal('security_deposit', 12, 2)->nullable();
            $table->unsignedTinyInteger('payment_due_day')->default(1);
            $table->decimal('late_fee', 10, 2)->nullable();
            $table->enum('lease_status', ['ACTIVE', 'EXPIRED', 'TERMINATED', 'PENDING'])->default('PENDING');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('tenant_id');
            $table->index('unit_id');
            $table->index('lease_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leases');
    }
};
