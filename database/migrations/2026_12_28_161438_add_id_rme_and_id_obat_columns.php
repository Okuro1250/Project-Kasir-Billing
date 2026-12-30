<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah id_rme ke tabel transaksi
        Schema::table('transaksi', function (Blueprint $table) {
            $table->unsignedBigInteger('id_rme')
                ->nullable()
                ->after('diskon_id');

            $table->index('id_rme');
        });

        // Tambah id_obat ke tabel detail_transaksi
        Schema::table('detail_transaksi', function (Blueprint $table) {
            $table->unsignedBigInteger('id_obat')
                ->nullable()
                ->after('dokter_id');

            $table->index('id_obat');
        });
    }

    public function down(): void
    {
        Schema::table('detail_transaksi', function (Blueprint $table) {
            $table->dropIndex(['id_obat']);
            $table->dropColumn('id_obat');
        });

        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropIndex(['id_rme']);
            $table->dropColumn('id_rme');
        });
    }
};
