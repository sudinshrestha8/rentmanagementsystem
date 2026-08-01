<?php

use App\Enums\LateFeeType;
use App\Enums\LeaseStatus;
use App\Enums\RenewalType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leases', function (Blueprint $table) {
            $table->id();
            $table->string('lease_number')->unique();
            $table->foreignId('landlord_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('previous_lease_id')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->date('move_in_date')->nullable();
            $table->date('move_out_date')->nullable();
            $table->decimal('monthly_rent', 12, 2);
            $table->decimal('security_deposit', 12, 2)->default(0);
            $table->unsignedTinyInteger('payment_due_day')->default(1);
            $table->unsignedSmallInteger('grace_period_days')->default(0);
            $table->string('late_fee_type', 20)->default(LateFeeType::Fixed->value);
            $table->decimal('late_fee_amount', 10, 2)->default(0);
            $table->string('lease_status', 20)->default(LeaseStatus::Draft->value);
            $table->string('renewal_type', 20)->default(RenewalType::Manual->value);
            $table->string('contract_file')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('previous_lease_id')
                ->references('id')
                ->on('leases')
                ->nullOnDelete();

            $table->index(['landlord_id', 'lease_status']);
            $table->index('property_id');
            $table->index('unit_id');
            $table->index('tenant_id');
            $table->index('lease_status');
            $table->index('end_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leases');
    }
};
