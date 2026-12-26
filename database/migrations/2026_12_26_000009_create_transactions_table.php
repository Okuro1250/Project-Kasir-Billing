<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamp('transaction_date')->useCurrent();
            $table->decimal('total_amount', 12, 2)->default(0.00);
            $table->string('payment_status')->default('unpaid');
            $table->timestamps();
            $table->unsignedBigInteger('discount_id')->nullable();

            $table->foreign('discount_id')
                ->references('id')->on('discounts')
                ->nullOnDelete();
            $table->foreign('patient_id')
                ->references('id')->on('patients');
            $table->foreign('user_id')
                ->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
