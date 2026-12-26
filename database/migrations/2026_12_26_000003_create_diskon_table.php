<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diskon', function (Blueprint $table) {
            $table->id();
            $table->string('nama_diskon', 120);
            $table->string('kategori_diskon', 20)->default('persen'); // persen, nominal
            $table->decimal('nilai_diskon', 12, 2)->default(0);
            $table->string('target_warga', 30)->nullable(); // mahasiswa_unisa, sivitas_unisa, umum, null (semua)
            $table->boolean('berlaku_untuk_sks')->default(false); // DSM: SKS tetap bayar!
            $table->string('status_diskon', 20)->default('aktif'); // aktif, nonaktif
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diskon');
    }
};
