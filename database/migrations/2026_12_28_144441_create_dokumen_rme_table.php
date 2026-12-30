
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_rme', function (Blueprint $table) {
            $table->id();

            // Identitas dokumen dari sistem RME
            $table->string('external_id')->unique();
            $table->string('nomor_dokumen')->nullable();
            $table->string('jenis_dokumen', 50);

            // Identitas pasien
            $table->string('no_rm', 50);
            $table->string('nama_pasien')->nullable();

            // Metadata file
            $table->string('nama_file');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('ukuran_file')->nullable();

            // Lokasi file asli di sistem RME
            $table->text('file_url')->nullable();

            // Informasi dokumen
            $table->date('tanggal_terbit')->nullable();
            $table->string('status', 30)->default('tersedia');

            // Waktu sinkronisasi
            $table->timestamp('diterima_pada')->nullable();
            $table->timestamps();

            $table->index('no_rm');
            $table->index('jenis_dokumen');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_rme');
    }
};
