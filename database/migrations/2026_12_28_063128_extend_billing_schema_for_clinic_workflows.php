<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table): void {
            if (! Schema::hasColumn('transaksi', 'pasien_id')) {
                $table->foreignId('pasien_id')->nullable()->constrained('pasien')->nullOnDelete();
            }
            if (! Schema::hasColumn('transaksi', 'rekam_medis_id')) {
                $table->foreignId('rekam_medis_id')->nullable()->constrained('rekam_medis')->nullOnDelete();
            }
            if (! Schema::hasColumn('transaksi', 'antrian_id')) {
                $table->foreignId('antrian_id')->nullable()->constrained('antrian')->nullOnDelete();
            }
            if (! Schema::hasColumn('transaksi', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('transaksi', 'tanggal_transaksi')) {
                $table->dateTime('tanggal_transaksi')->nullable();
            }
            if (! Schema::hasColumn('transaksi', 'subtotal_biaya')) {
                $table->decimal('subtotal_biaya', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('transaksi', 'nominal_diskon')) {
                $table->decimal('nominal_diskon', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('transaksi', 'total_biaya')) {
                $table->decimal('total_biaya', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('transaksi', 'total_dibayar')) {
                $table->decimal('total_dibayar', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('transaksi', 'sisa_tunggakan')) {
                $table->decimal('sisa_tunggakan', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('transaksi', 'status_pembayaran')) {
                $table->string('status_pembayaran', 30)->default('belum_dibayar');
            }
            if (! Schema::hasColumn('transaksi', 'catatan')) {
                $table->text('catatan')->nullable();
            }
        });

        Schema::table('detail_transaksi', function (Blueprint $table): void {
            if (! Schema::hasColumn('detail_transaksi', 'layanan_id')) {
                $table->foreignId('layanan_id')->nullable()->constrained('layanan')->nullOnDelete();
            }
            if (! Schema::hasColumn('detail_transaksi', 'kena_diskon')) {
                $table->boolean('kena_diskon')->default(true);
            }
            if (Schema::hasColumn('detail_transaksi', 'dokter_id')) {
                $table->unsignedBigInteger('dokter_id')->nullable()->change();
            }
        });

        Schema::table('pembayaran', function (Blueprint $table): void {
            if (! Schema::hasColumn('pembayaran', 'kode_pembayaran')) {
                $table->string('kode_pembayaran', 50)->nullable()->unique();
            }
            if (! Schema::hasColumn('pembayaran', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('pembayaran', 'nominal_bayar')) {
                $table->decimal('nominal_bayar', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('pembayaran', 'nominal_diterapkan')) {
                $table->decimal('nominal_diterapkan', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('pembayaran', 'kembalian')) {
                $table->decimal('kembalian', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('pembayaran', 'referensi_non_tunai')) {
                $table->string('referensi_non_tunai', 100)->nullable();
            }
            if (! Schema::hasColumn('pembayaran', 'keterangan')) {
                $table->text('keterangan')->nullable();
            }
        });

        Schema::table('diskon', function (Blueprint $table): void {
            if (! Schema::hasColumn('diskon', 'target_warga')) {
                $table->string('target_warga', 30)->nullable();
            }
            if (! Schema::hasColumn('diskon', 'berlaku_untuk_sks')) {
                $table->boolean('berlaku_untuk_sks')->default(false);
            }
            if (! Schema::hasColumn('diskon', 'keterangan')) {
                $table->text('keterangan')->nullable();
            }
        });

        Schema::table('metode_pembayaran', function (Blueprint $table): void {
            if (! Schema::hasColumn('metode_pembayaran', 'kode')) {
                $table->string('kode', 30)->nullable()->unique();
            }
            if (! Schema::hasColumn('metode_pembayaran', 'icon')) {
                $table->string('icon', 40)->nullable();
            }
            if (! Schema::hasColumn('metode_pembayaran', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        foreach (['transaksi', 'detail_transaksi', 'pembayaran', 'diskon', 'metode_pembayaran'] as $table) {
            if (DB::table($table)->exists()) {
                throw new RuntimeException("Migration rollback refused because {$table} contains data.");
            }
        }

        Schema::table('metode_pembayaran', function (Blueprint $table): void {
            $table->dropUnique('metode_pembayaran_kode_unique');
            $table->dropColumn(['kode', 'icon', 'is_active']);
        });

        Schema::table('diskon', function (Blueprint $table): void {
            $table->dropColumn(['target_warga', 'berlaku_untuk_sks', 'keterangan']);
        });

        Schema::table('pembayaran', function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropUnique('pembayaran_kode_pembayaran_unique');
            $table->dropColumn([
                'kode_pembayaran',
                'user_id',
                'nominal_bayar',
                'nominal_diterapkan',
                'kembalian',
                'referensi_non_tunai',
                'keterangan',
            ]);
        });

        Schema::table('detail_transaksi', function (Blueprint $table): void {
            $table->dropForeign(['layanan_id']);
            $table->dropColumn(['layanan_id', 'kena_diskon']);
            $table->unsignedBigInteger('dokter_id')->nullable(false)->change();
        });

        Schema::table('transaksi', function (Blueprint $table): void {
            $table->dropForeign(['pasien_id']);
            $table->dropForeign(['rekam_medis_id']);
            $table->dropForeign(['antrian_id']);
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'pasien_id',
                'rekam_medis_id',
                'antrian_id',
                'user_id',
                'tanggal_transaksi',
                'subtotal_biaya',
                'nominal_diskon',
                'total_biaya',
                'total_dibayar',
                'sisa_tunggakan',
                'status_pembayaran',
                'catatan',
            ]);
        });
    }
};
