<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            // Satu transaksi dapat memiliki beberapa pembayaran.
            $table->foreignId('transaksi_id')
                ->constrained('transaksi')
                ->restrictOnDelete();

            // Satu metode pembayaran dapat digunakan pada banyak pembayaran.
            $table->foreignId('metode_pembayaran_id')
                ->constrained('metode_pembayaran')
                ->restrictOnDelete();

            $table->decimal('nominal_pembayaran', 12, 2)->default(0);
            $table->dateTime('tanggal_pembayaran');
            $table->string('status_pembayaran', 30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
