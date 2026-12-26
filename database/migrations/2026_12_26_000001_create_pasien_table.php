<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pasien', function (Blueprint $table) {
            $table->id();
            $table->string('no_rm', 30)->unique();
            $table->string('nim_ktm', 40)->nullable()->unique();
            $table->string('nama_pasien', 120);
            $table->string('jenis_kelamin', 15); // Laki-laki, Perempuan
            $table->date('tanggal_lahir')->nullable();
            $table->string('no_telepon', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->string('status_warga', 30)->default('mahasiswa_unisa'); // mahasiswa_unisa, sivitas_unisa, umum
            $table->string('poli_tujuan', 60)->default('Poli Umum');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pasien');
    }
};
