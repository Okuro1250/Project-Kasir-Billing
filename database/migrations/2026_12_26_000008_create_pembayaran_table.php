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
            $table->string('kode_pembayaran', 40)->unique();
            $table->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
            $table->foreignId('metode_pembayaran_id')->constrained('metode_pembayaran');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_pembayaran');
            $table->decimal('nominal_bayar', 12, 2)->default(0);       // Uang yang diserahkan pasien
            $table->decimal('nominal_diterapkan', 12, 2)->default(0);  // Nominal masuk ke pelunasan tagihan
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->string('referensi_non_tunai', 100)->nullable();
            $table->string('status_pembayaran', 20)->default('berhasil'); // berhasil, dibatalkan
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
