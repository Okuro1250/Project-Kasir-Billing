<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            throw new RuntimeException('The billing VARCHAR ID migration requires MySQL or MariaDB.');
        }

        foreach ([
            'ALTER TABLE `transaksi` DROP FOREIGN KEY `transaksi_diskon_id_foreign`',
            'ALTER TABLE `detail_transaksi` DROP FOREIGN KEY `detail_transaksi_transaksi_id_foreign`',
            'ALTER TABLE `pembayaran` DROP FOREIGN KEY `pembayaran_transaksi_id_foreign`',
            'ALTER TABLE `pembayaran` DROP FOREIGN KEY `pembayaran_metode_pembayaran_id_foreign`',
            'ALTER TABLE `riwayat_transaksi` DROP FOREIGN KEY `riwayat_transaksi_transaksi_id_foreign`',
        ] as $statement) {
            DB::statement($statement);
        }

        $this->convertPrimaryKey('diskon', 'id_diskon', 'DS-', 27);
        $this->convertPrimaryKey('metode_pembayaran', 'id_metode', 'MP-', 27);
        $this->convertPrimaryKey('transaksi', 'id_transaksi', 'TRX-', 26);
        $this->convertPrimaryKey('detail_transaksi', 'id_detail_transaksi', 'DT-', 27);
        $this->convertPrimaryKey('pembayaran', 'id_pembayaran', 'PB-', 27);

        DB::statement('ALTER TABLE `transaksi` MODIFY `diskon_id` VARCHAR(30) NULL');
        DB::statement('ALTER TABLE `detail_transaksi` MODIFY `transaksi_id` VARCHAR(30) NOT NULL');
        DB::statement('ALTER TABLE `pembayaran` MODIFY `transaksi_id` VARCHAR(30) NOT NULL, MODIFY `metode_pembayaran_id` VARCHAR(30) NOT NULL');
        DB::statement('ALTER TABLE `riwayat_transaksi` MODIFY `transaksi_id` VARCHAR(30) NOT NULL');

        DB::statement('
            UPDATE `transaksi` AS `t`
            INNER JOIN `diskon` AS `d` ON `d`.`legacy_id` = `t`.`diskon_id`
            SET `t`.`diskon_id` = `d`.`id_diskon`
        ');
        DB::statement('
            UPDATE `detail_transaksi` AS `dt`
            INNER JOIN `transaksi` AS `t` ON `t`.`legacy_id` = `dt`.`transaksi_id`
            SET `dt`.`transaksi_id` = `t`.`id_transaksi`
        ');
        DB::statement('
            UPDATE `pembayaran` AS `p`
            INNER JOIN `transaksi` AS `t` ON `t`.`legacy_id` = `p`.`transaksi_id`
            SET `p`.`transaksi_id` = `t`.`id_transaksi`
        ');
        DB::statement('
            UPDATE `pembayaran` AS `p`
            INNER JOIN `metode_pembayaran` AS `m` ON `m`.`legacy_id` = `p`.`metode_pembayaran_id`
            SET `p`.`metode_pembayaran_id` = `m`.`id_metode`
        ');
        DB::statement('
            UPDATE `riwayat_transaksi` AS `r`
            INNER JOIN `transaksi` AS `t` ON `t`.`legacy_id` = `r`.`transaksi_id`
            SET `r`.`transaksi_id` = `t`.`id_transaksi`
        ');

        Schema::table('transaksi', function (Blueprint $table): void {
            $table->string('id_rme', 60)->nullable()->change();
            $table->string('dokter_id', 20)->nullable();
            $table->decimal('tarif_konsultasi', 12, 2)->default(0);
            $table->dateTime('tanggal_transaksi')->nullable();
            $table->decimal('total_biaya', 12, 2)->default(0);
            $table->decimal('total_diskon', 12, 2)->default(0);
            $table->decimal('total_akhir', 12, 2)->default(0);
            $table->string('status_pembayaran', 30)->default('belum_dibayar');
            $table->unsignedBigInteger('pasien_id')->nullable();
            $table->unsignedBigInteger('rekam_medis_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->decimal('subtotal_biaya', 12, 2)->default(0);
            $table->decimal('nominal_diskon', 12, 2)->default(0);
            $table->decimal('total_dibayar', 12, 2)->default(0);
            $table->decimal('sisa_tunggakan', 12, 2)->default(0);
            $table->text('catatan')->nullable();
        });

        Schema::table('detail_transaksi', function (Blueprint $table): void {
            $table->unsignedBigInteger('layanan_id')->nullable();
            $table->boolean('kena_diskon')->default(true);
            $table->string('id_tarif_surat', 20)->nullable();
            $table->string('id_dokumen_rme', 100)->nullable();
        });
        DB::statement('ALTER TABLE `detail_transaksi` MODIFY `id_obat` VARCHAR(60) NULL');

        Schema::table('pembayaran', function (Blueprint $table): void {
            $table->string('id_metode', 30)->nullable();
            $table->string('kode_pembayaran', 50)->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->decimal('nominal_bayar', 12, 2)->default(0);
            $table->decimal('nominal_diterapkan', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->string('referensi_non_tunai', 100)->nullable();
            $table->text('keterangan')->nullable();
        });
        DB::statement('UPDATE `pembayaran` SET `id_metode` = `metode_pembayaran_id`, `nominal_bayar` = `nominal_pembayaran`, `nominal_diterapkan` = `nominal_pembayaran`');

        Schema::table('metode_pembayaran', function (Blueprint $table): void {
            $table->string('kode', 30)->nullable();
            $table->string('icon', 40)->default('bi-wallet2');
            $table->boolean('is_active')->default(true);
        });
        DB::statement("UPDATE `metode_pembayaran` SET `kode` = CONCAT('metode-', `legacy_id`), `is_active` = 1");
        Schema::table('metode_pembayaran', function (Blueprint $table): void {
            $table->string('kode', 30)->nullable(false)->change();
            $table->unique('kode');
        });

        Schema::table('diskon', function (Blueprint $table): void {
            $table->string('jenis_nilai', 20)->default('nominal');
            $table->string('target_warga', 40)->nullable();
            $table->boolean('berlaku_untuk_sks')->default(false);
            $table->boolean('status_aktif')->default(true);
            $table->text('keterangan')->nullable();
        });
        DB::statement("
            UPDATE `diskon`
            SET `jenis_nilai` = CASE WHEN `kategori_diskon` IN ('persen', 'persentase') THEN 'persentase' ELSE 'nominal' END,
                `status_aktif` = CASE WHEN `status_diskon` = 'aktif' THEN 1 ELSE 0 END
        ");

        DB::statement('UPDATE `transaksi` SET `tanggal_transaksi` = COALESCE(`created_at`, CURRENT_TIMESTAMP), `total_biaya` = `total_bayar`, `total_akhir` = `total_bayar`, `subtotal_biaya` = `total_bayar`');
        DB::statement("
            UPDATE `transaksi` AS `t`
            LEFT JOIN (
                SELECT `transaksi_id`,
                    SUM(CASE WHEN `status_pembayaran` IN ('lunas', 'berhasil') THEN `nominal_diterapkan` ELSE 0 END) AS `total_dibayar`,
                    MAX(CASE WHEN `status_pembayaran` IN ('lunas', 'berhasil') THEN 1 ELSE 0 END) AS `has_payment`
                FROM `pembayaran`
                GROUP BY `transaksi_id`
            ) AS `p` ON `p`.`transaksi_id` = `t`.`id_transaksi`
            SET `t`.`total_dibayar` = COALESCE(`p`.`total_dibayar`, 0),
                `t`.`sisa_tunggakan` = GREATEST(`t`.`total_akhir` - COALESCE(`p`.`total_dibayar`, 0), 0),
                `t`.`status_pembayaran` = CASE
                    WHEN `t`.`total_akhir` = 0 AND COALESCE(`p`.`has_payment`, 0) = 1 THEN 'lunas'
                    WHEN `t`.`total_akhir` > 0 AND COALESCE(`p`.`total_dibayar`, 0) >= `t`.`total_akhir` THEN 'lunas'
                    WHEN COALESCE(`p`.`total_dibayar`, 0) > 0 THEN 'dibayar_sebagian'
                    ELSE 'belum_dibayar'
                END
        ");

        Schema::create('tarif_dokter', function (Blueprint $table): void {
            $table->string('id_dokter', 20)->primary();
            $table->string('nama_dokter', 120);
            $table->decimal('tarif_konsultasi', 12, 2);
            $table->timestamps();
        });

        Schema::create('tarif_surat', function (Blueprint $table): void {
            $table->string('id_tarif_surat', 20)->primary();
            $table->string('nama_surat', 150);
            $table->decimal('harga_surat', 12, 2);
            $table->boolean('status_tarif')->default(true);
            $table->timestamps();
        });

        DB::statement('
            INSERT INTO `tarif_dokter` (`id_dokter`, `nama_dokter`, `tarif_konsultasi`, `created_at`, `updated_at`)
            SELECT CONCAT(\'DR-\', LPAD(`id`, 3, \'0\')), `nama_dokter`, `tarif_konsultasi`, `created_at`, `updated_at`
            FROM `dokter`
        ');

        foreach ([
            'ALTER TABLE `transaksi` ADD CONSTRAINT `transaksi_diskon_id_foreign` FOREIGN KEY (`diskon_id`) REFERENCES `diskon` (`id_diskon`) ON DELETE SET NULL ON UPDATE CASCADE',
            'ALTER TABLE `detail_transaksi` ADD CONSTRAINT `detail_transaksi_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE',
            'ALTER TABLE `pembayaran` ADD CONSTRAINT `pembayaran_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE',
            'ALTER TABLE `pembayaran` ADD CONSTRAINT `pembayaran_metode_pembayaran_id_foreign` FOREIGN KEY (`metode_pembayaran_id`) REFERENCES `metode_pembayaran` (`id_metode`) ON DELETE RESTRICT ON UPDATE CASCADE',
            'ALTER TABLE `riwayat_transaksi` ADD CONSTRAINT `riwayat_transaksi_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE',
        ] as $statement) {
            DB::statement($statement);
        }
    }

    public function down(): void
    {
        $hasNonNumericReferences = DB::table('transaksi')
            ->whereNotNull('id_rme')
            ->whereRaw('`id_rme` NOT REGEXP ?', ['^[0-9]+$'])
            ->exists()
            || DB::table('detail_transaksi')
                ->whereNotNull('id_obat')
                ->whereRaw('`id_obat` NOT REGEXP ?', ['^[0-9]+$'])
                ->exists();

        if ($hasNonNumericReferences) {
            throw new RuntimeException('Cannot restore numeric RME or inventory references while non-numeric IDs are in use.');
        }

        foreach ([
            'ALTER TABLE `transaksi` DROP FOREIGN KEY `transaksi_diskon_id_foreign`',
            'ALTER TABLE `detail_transaksi` DROP FOREIGN KEY `detail_transaksi_transaksi_id_foreign`',
            'ALTER TABLE `pembayaran` DROP FOREIGN KEY `pembayaran_transaksi_id_foreign`',
            'ALTER TABLE `pembayaran` DROP FOREIGN KEY `pembayaran_metode_pembayaran_id_foreign`',
            'ALTER TABLE `riwayat_transaksi` DROP FOREIGN KEY `riwayat_transaksi_transaksi_id_foreign`',
        ] as $statement) {
            DB::statement($statement);
        }

        DB::statement('
            UPDATE `transaksi` AS `t`
            INNER JOIN `diskon` AS `d` ON `d`.`id_diskon` = `t`.`diskon_id`
            SET `t`.`diskon_id` = `d`.`legacy_id`
        ');
        DB::statement('
            UPDATE `detail_transaksi` AS `dt`
            INNER JOIN `transaksi` AS `t` ON `t`.`id_transaksi` = `dt`.`transaksi_id`
            SET `dt`.`transaksi_id` = `t`.`legacy_id`
        ');
        DB::statement('
            UPDATE `pembayaran` AS `p`
            INNER JOIN `transaksi` AS `t` ON `t`.`id_transaksi` = `p`.`transaksi_id`
            SET `p`.`transaksi_id` = `t`.`legacy_id`
        ');
        DB::statement('
            UPDATE `pembayaran` AS `p`
            INNER JOIN `metode_pembayaran` AS `m` ON `m`.`id_metode` = `p`.`metode_pembayaran_id`
            SET `p`.`metode_pembayaran_id` = `m`.`legacy_id`
        ');
        DB::statement('
            UPDATE `riwayat_transaksi` AS `r`
            INNER JOIN `transaksi` AS `t` ON `t`.`id_transaksi` = `r`.`transaksi_id`
            SET `r`.`transaksi_id` = `t`.`legacy_id`
        ');

        DB::statement('ALTER TABLE `transaksi` MODIFY `diskon_id` BIGINT UNSIGNED NULL, MODIFY `id_rme` BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE `detail_transaksi` MODIFY `transaksi_id` BIGINT UNSIGNED NOT NULL, MODIFY `id_obat` BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE `pembayaran` MODIFY `transaksi_id` BIGINT UNSIGNED NOT NULL, MODIFY `metode_pembayaran_id` BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE `riwayat_transaksi` MODIFY `transaksi_id` BIGINT UNSIGNED NOT NULL');

        $this->restorePrimaryKey('diskon', 'id_diskon');
        $this->restorePrimaryKey('metode_pembayaran', 'id_metode');
        $this->restorePrimaryKey('transaksi', 'id_transaksi');
        $this->restorePrimaryKey('detail_transaksi', 'id_detail_transaksi');
        $this->restorePrimaryKey('pembayaran', 'id_pembayaran');

        foreach ([
            'ALTER TABLE `transaksi` ADD CONSTRAINT `transaksi_diskon_id_foreign` FOREIGN KEY (`diskon_id`) REFERENCES `diskon` (`id`) ON DELETE SET NULL',
            'ALTER TABLE `detail_transaksi` ADD CONSTRAINT `detail_transaksi_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE',
            'ALTER TABLE `pembayaran` ADD CONSTRAINT `pembayaran_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE RESTRICT',
            'ALTER TABLE `pembayaran` ADD CONSTRAINT `pembayaran_metode_pembayaran_id_foreign` FOREIGN KEY (`metode_pembayaran_id`) REFERENCES `metode_pembayaran` (`id`) ON DELETE RESTRICT',
            'ALTER TABLE `riwayat_transaksi` ADD CONSTRAINT `riwayat_transaksi_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE',
        ] as $statement) {
            DB::statement($statement);
        }
    }

    private function convertPrimaryKey(string $table, string $column, string $prefix, int $padding): void
    {
        $legacyIndex = "{$table}_legacy_id_unique";
        $compatibilityIndex = "{$table}_id_compat_unique";

        DB::statement(sprintf(
            'ALTER TABLE `%s` DROP PRIMARY KEY, CHANGE COLUMN `id` `legacy_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, ADD COLUMN `%s` VARCHAR(30) NULL, ADD COLUMN `id` VARCHAR(30) NULL, ADD UNIQUE KEY `%s` (`legacy_id`)',
            $table,
            $column,
            $legacyIndex
        ));
        DB::statement(sprintf(
            "UPDATE `%s` SET `%s` = CONCAT('%s', LPAD(`legacy_id`, %d, '0')), `id` = CONCAT('%s', LPAD(`legacy_id`, %d, '0'))",
            $table,
            $column,
            $prefix,
            $padding,
            $prefix,
            $padding
        ));
        DB::statement(sprintf(
            'ALTER TABLE `%s` MODIFY COLUMN `%s` VARCHAR(30) NOT NULL, MODIFY COLUMN `id` VARCHAR(30) NOT NULL, ADD PRIMARY KEY (`%s`), ADD UNIQUE KEY `%s` (`id`)',
            $table,
            $column,
            $column,
            $compatibilityIndex
        ));
    }

    private function restorePrimaryKey(string $table, string $column): void
    {
        DB::statement(sprintf(
            'ALTER TABLE `%s` DROP PRIMARY KEY, DROP INDEX `%s_id_compat_unique`, DROP INDEX `%s_legacy_id_unique`, DROP COLUMN `id`, CHANGE COLUMN `legacy_id` `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `%s_%s_unique` (`%s`)',
            $table,
            $table,
            $table,
            $table,
            $column,
            $column
        ));
    }
};
