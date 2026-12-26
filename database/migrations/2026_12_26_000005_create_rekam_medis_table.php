<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id();
            $table->string('no_kunjungan', 40)->unique();
            $table->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_periksa');
            $table->string('poli_tujuan', 60)->default('Poli Umum');
            $table->text('keluhan')->nullable();
            $table->text('catatan_pelayanan')->nullable();
            $table->string('hasil_pemeriksaan', 120)->default('Sehat Jasmani dan Rohani');
            $table->string('berat_badan', 20)->nullable();
            $table->string('tinggi_badan', 20)->nullable();
            $table->string('tekanan_darah', 30)->nullable();
            $table->string('golongan_darah', 5)->nullable();
            $table->boolean('status_verifikasi_diskon')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};
