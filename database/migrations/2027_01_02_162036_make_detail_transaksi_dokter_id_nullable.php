<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_transaksi', function (Blueprint $table): void {
            $table->unsignedBigInteger('dokter_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('detail_transaksi')->whereNull('dokter_id')->exists()) {
            throw new RuntimeException('Cannot require dokter_id while detail transactions exist without an assigned doctor.');
        }

        Schema::table('detail_transaksi', function (Blueprint $table): void {
            $table->unsignedBigInteger('dokter_id')->nullable(false)->change();
        });
    }
};
