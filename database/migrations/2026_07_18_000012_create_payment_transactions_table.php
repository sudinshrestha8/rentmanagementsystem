<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rent_payment_id')->constrained()->cascadeOnDelete();
            $table->enum('gateway', ['ESEWA', 'KHALTI', 'BANK']);
            $table->string('transaction_id')->nullable();
            $table->string('reference')->nullable();
            $table->decimal('amount', 12, 2);
            $table->text('response')->nullable();
            $table->string('status')->default('PENDING');
            $table->timestamps();

            $table->index('rent_payment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
