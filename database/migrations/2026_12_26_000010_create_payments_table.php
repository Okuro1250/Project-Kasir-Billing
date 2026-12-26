<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->unsignedBigInteger('transaction_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->timestamp('payment_date')->useCurrent();
            $table->decimal('amount', 12, 2);
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->foreign('payment_method_id')
                ->references('id')->on('payment_methods');
            $table->foreign('transaction_id')
                ->references('id')->on('transactions');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
