<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 50)->unique();

            // Satu diskon dapat digunakan pada banyak transaksi.
            $table->foreignId('diskon_id')
                ->nullable()
                ->constrained('diskon')
                ->nullOnDelete();

            $table->decimal('total_bayar', 12, 2)->default(0);
            $table->decimal('total_pendapatan', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
