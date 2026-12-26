<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keterangan_sehat', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat', 60)->unique();
            $table->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $table->foreignId('rekam_medis_id')->nullable()->constrained('rekam_medis')->nullOnDelete();
            $table->foreignId('transaksi_id')->nullable()->constrained('transaksi')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // dokter validator
            $table->date('tanggal_terbit');
            $table->string('keperluan', 160)->default('Administrasi Kampus / Ujian');
            $table->string('hasil_pemeriksaan', 160)->default('Sehat Jasmani dan Rohani');
            $table->string('berat_badan', 20)->nullable();
            $table->string('tinggi_badan', 20)->nullable();
            $table->string('tekanan_darah', 30)->nullable();
            $table->string('golongan_darah', 5)->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status_validasi', 20)->default('menunggu'); // menunggu, tervalidasi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keterangan_sehat');
    }
};
