<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_histories', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('transaction_id');
            $table->unsignedBigInteger('transaction_detail_id')->nullable()->unique();
            $table->timestamp('transaction_date');
            $table->decimal('total_amount', 12, 2);
            $table->string('payment_status');
            $table->string('item_name');
            $table->string('item_type');
            $table->integer('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();

            $table->foreign('transaction_detail_id')
                ->references('id')->on('transaction_details')
                ->nullOnDelete();
            $table->foreign('transaction_id')
                ->references('id')->on('transactions')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_histories');
    }
};
