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
            $table->string('kode_transaksi', 40)->unique();
            $table->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $table->foreignId('rekam_medis_id')->nullable()->constrained('rekam_medis')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('diskon_id')->nullable()->constrained('diskon')->nullOnDelete();
            $table->dateTime('tanggal_transaksi');
            $table->decimal('subtotal_biaya', 12, 2)->default(0);
            $table->decimal('nominal_diskon', 12, 2)->default(0);
            $table->decimal('total_biaya', 12, 2)->default(0);
            $table->decimal('total_dibayar', 12, 2)->default(0);
            $table->decimal('sisa_tunggakan', 12, 2)->default(0);
            $table->string('status_pembayaran', 25)->default('belum_dibayar'); // belum_dibayar, dibayar_sebagian, lunas
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
