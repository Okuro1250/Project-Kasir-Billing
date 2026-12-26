<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_layanan', 30)->unique();
            $table->string('nama_layanan', 120);
            $table->string('jenis_item', 20)->default('konsultasi'); // konsultasi, tindakan, obat, sks
            $table->text('deskripsi_layanan')->nullable();
            $table->decimal('tarif_layanan', 12, 2)->default(0);
            $table->string('satuan', 30)->nullable(); // Kali, Strip, Botol, Tablet, Surat
            $table->integer('stok')->nullable(); // Diisi khusus jenis_item = obat
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
