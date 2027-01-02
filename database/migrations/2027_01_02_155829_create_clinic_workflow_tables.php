<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pasien', function (Blueprint $table): void {
            $table->id();
            $table->string('no_rm', 30)->unique();
            $table->string('nim_ktm', 40)->nullable()->unique();
            $table->string('nama_pasien', 120);
            $table->string('jenis_kelamin', 20);
            $table->date('tanggal_lahir')->nullable();
            $table->string('no_telepon', 30)->nullable();
            $table->string('alamat', 500)->nullable();
            $table->string('status_warga', 40)->default('umum');
            $table->string('poli_tujuan', 60);
            $table->timestamps();
        });

        Schema::create('layanan', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_layanan', 30)->unique();
            $table->string('nama_layanan', 120);
            $table->string('jenis_item', 30);
            $table->string('deskripsi_layanan', 500)->nullable();
            $table->decimal('tarif_layanan', 12, 2);
            $table->string('satuan', 30)->nullable();
            $table->unsignedInteger('stok')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'jenis_item']);
        });

        Schema::create('rekam_medis', function (Blueprint $table): void {
            $table->id();
            $table->string('no_kunjungan', 40)->unique();
            $table->foreignId('pasien_id')->constrained('pasien')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_periksa');
            $table->string('poli_tujuan', 60);
            $table->text('keluhan')->nullable();
            $table->text('catatan_pelayanan')->nullable();
            $table->string('hasil_pemeriksaan', 120);
            $table->string('berat_badan', 20)->nullable();
            $table->string('tinggi_badan', 20)->nullable();
            $table->string('tekanan_darah', 30)->nullable();
            $table->string('golongan_darah', 5)->nullable();
            $table->boolean('status_verifikasi_diskon')->default(false);
            $table->timestamps();

            $table->index('tanggal_periksa');
        });

        Schema::table('transaksi', function (Blueprint $table): void {
            $table->foreign('pasien_id')->references('id')->on('pasien')->nullOnDelete();
            $table->foreign('rekam_medis_id')->references('id')->on('rekam_medis')->nullOnDelete();
        });

        Schema::table('detail_transaksi', function (Blueprint $table): void {
            $table->foreign('layanan_id')->references('id')->on('layanan')->nullOnDelete();
        });

        Schema::create('obat_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('layanan_id')->nullable()->constrained('layanan')->nullOnDelete();
            $table->string('tipe', 20);
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('stok_sebelum');
            $table->unsignedInteger('stok_sesudah');
            $table->string('keterangan', 255)->nullable();
            $table->string('transaksi_id', 30)->nullable();
            $table->foreign('transaksi_id')->references('id')->on('transaksi')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal');
            $table->timestamps();
        });

        Schema::create('surat_keterangan_sehat', function (Blueprint $table): void {
            $table->id();
            $table->string('nomor_surat', 60)->unique();
            $table->foreignId('pasien_id')->constrained('pasien')->restrictOnDelete();
            $table->foreignId('rekam_medis_id')->nullable()->constrained('rekam_medis')->nullOnDelete();
            $table->string('transaksi_id', 30)->nullable();
            $table->foreign('transaksi_id')->references('id')->on('transaksi')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_terbit');
            $table->string('keperluan', 160);
            $table->string('hasil_pemeriksaan', 160);
            $table->string('berat_badan', 20)->nullable();
            $table->string('tinggi_badan', 20)->nullable();
            $table->string('tekanan_darah', 30)->nullable();
            $table->string('golongan_darah', 5)->nullable();
            $table->string('keterangan', 500)->nullable();
            $table->string('status_validasi', 30)->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('detail_transaksi', function (Blueprint $table): void {
            $table->dropForeign(['layanan_id']);
        });
        Schema::table('transaksi', function (Blueprint $table): void {
            $table->dropForeign(['pasien_id']);
            $table->dropForeign(['rekam_medis_id']);
        });
        Schema::dropIfExists('surat_keterangan_sehat');
        Schema::dropIfExists('obat_logs');
        Schema::dropIfExists('rekam_medis');
        Schema::dropIfExists('layanan');
        Schema::dropIfExists('pasien');
    }
};
