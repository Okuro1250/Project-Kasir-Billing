<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pasien')) {
            Schema::create('pasien', function (Blueprint $table): void {
                $table->id();
                $table->string('no_rm', 30)->unique();
                $table->string('nim_ktm', 40)->nullable()->unique();
                $table->string('nama_pasien', 120);
                $table->string('jenis_kelamin', 20);
                $table->date('tanggal_lahir')->nullable();
                $table->string('no_telepon', 30)->nullable();
                $table->string('alamat', 500)->nullable();
                $table->string('status_warga', 30)->default('umum');
                $table->string('poli_tujuan', 60);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('layanan')) {
            Schema::create('layanan', function (Blueprint $table): void {
                $table->id();
                $table->string('kode_layanan', 30)->unique();
                $table->string('nama_layanan', 120);
                $table->string('jenis_item', 50);
                $table->text('deskripsi_layanan')->nullable();
                $table->decimal('tarif_layanan', 12, 2)->default(0);
                $table->string('satuan', 30)->nullable();
                $table->unsignedInteger('stok')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('rekam_medis')) {
            Schema::create('rekam_medis', function (Blueprint $table): void {
                $table->id();
                $table->string('no_kunjungan', 50)->unique();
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
                $table->index(['pasien_id', 'tanggal_periksa']);
            });
        }

        if (! Schema::hasTable('master_status_antrian')) {
            Schema::create('master_status_antrian', function (Blueprint $table): void {
                $table->id();
                $table->string('kode', 30)->unique();
                $table->string('nama_status', 60);
                $table->unsignedSmallInteger('urutan')->default(0);
                $table->boolean('is_final')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('antrian')) {
            Schema::create('antrian', function (Blueprint $table): void {
                $table->id();
                $table->string('nomor_antrian', 30);
                $table->date('tanggal_antrian');
                $table->foreignId('pasien_id')->constrained('pasien')->restrictOnDelete();
                $table->foreignId('rekam_medis_id')->nullable()->constrained('rekam_medis')->nullOnDelete();
                $table->foreignId('status_id')->constrained('master_status_antrian')->restrictOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('poli_tujuan', 60);
                $table->string('sumber', 30)->default('pendaftaran');
                $table->text('catatan')->nullable();
                $table->timestamps();
                $table->unique(['tanggal_antrian', 'poli_tujuan', 'nomor_antrian']);
                $table->index(['tanggal_antrian', 'status_id']);
            });
        }

        if (! Schema::hasTable('riwayat_transisi_status')) {
            Schema::create('riwayat_transisi_status', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('antrian_id')->constrained('antrian')->cascadeOnDelete();
                $table->foreignId('status_sebelum_id')->nullable()->constrained('master_status_antrian')->restrictOnDelete();
                $table->foreignId('status_sesudah_id')->constrained('master_status_antrian')->restrictOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->text('catatan')->nullable();
                $table->dateTime('berubah_pada');
                $table->timestamps();
                $table->index(['antrian_id', 'berubah_pada']);
            });
        }

        if (! Schema::hasTable('rme_resep')) {
            Schema::create('rme_resep', function (Blueprint $table): void {
                $table->id();
                $table->string('nomor_resep', 50)->unique();
                $table->foreignId('rekam_medis_id')->constrained('rekam_medis')->restrictOnDelete();
                $table->foreignId('pasien_id')->constrained('pasien')->restrictOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->dateTime('tanggal_resep');
                $table->string('status', 30)->default('menunggu');
                $table->text('catatan')->nullable();
                $table->timestamps();
                $table->index(['pasien_id', 'tanggal_resep']);
            });
        }

        if (! Schema::hasTable('rme_item_resep')) {
            Schema::create('rme_item_resep', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('rme_resep_id')->constrained('rme_resep')->cascadeOnDelete();
                $table->foreignId('layanan_id')->nullable()->constrained('layanan')->nullOnDelete();
                $table->string('nama_obat', 120);
                $table->string('dosis', 100)->nullable();
                $table->string('frekuensi', 100)->nullable();
                $table->string('durasi', 100)->nullable();
                $table->unsignedInteger('jumlah')->default(1);
                $table->text('instruksi')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('antrian_resep')) {
            Schema::create('antrian_resep', function (Blueprint $table): void {
                $table->id();
                $table->string('nomor_antrian', 30);
                $table->date('tanggal_antrian');
                $table->foreignId('rme_resep_id')->unique()->constrained('rme_resep')->restrictOnDelete();
                $table->foreignId('pasien_id')->constrained('pasien')->restrictOnDelete();
                $table->foreignId('rekam_medis_id')->constrained('rekam_medis')->restrictOnDelete();
                $table->foreignId('status_id')->constrained('master_status_antrian')->restrictOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('catatan')->nullable();
                $table->timestamps();
                $table->unique(['tanggal_antrian', 'nomor_antrian']);
                $table->index(['tanggal_antrian', 'status_id']);
            });
        }

        if (! Schema::hasTable('riwayat_antrian_resep')) {
            Schema::create('riwayat_antrian_resep', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('antrian_resep_id')->constrained('antrian_resep')->cascadeOnDelete();
                $table->foreignId('status_sebelum_id')->nullable()->constrained('master_status_antrian')->restrictOnDelete();
                $table->foreignId('status_sesudah_id')->constrained('master_status_antrian')->restrictOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->text('catatan')->nullable();
                $table->dateTime('berubah_pada');
                $table->timestamps();
                $table->index(['antrian_resep_id', 'berubah_pada']);
            });
        }

        if (! Schema::hasTable('dokumen_terbit')) {
            Schema::create('dokumen_terbit', function (Blueprint $table): void {
                $table->id();
                $table->string('nomor_dokumen', 60)->unique();
                $table->string('jenis_dokumen', 40);
                $table->foreignId('pasien_id')->constrained('pasien')->restrictOnDelete();
                $table->foreignId('rekam_medis_id')->nullable()->constrained('rekam_medis')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->date('tanggal_terbit');
                $table->string('keperluan', 200)->nullable();
                $table->string('diagnosis', 200)->nullable();
                $table->text('isi_dokumen')->nullable();
                $table->text('rekomendasi')->nullable();
                $table->string('tujuan_rujukan', 200)->nullable();
                $table->string('status_validasi', 30)->default('tervalidasi');
                $table->timestamps();
                $table->index(['jenis_dokumen', 'tanggal_terbit']);
            });
        }

        if (! Schema::hasTable('surat_keterangan_sehat')) {
            Schema::create('surat_keterangan_sehat', function (Blueprint $table): void {
                $table->id();
                $table->string('nomor_surat', 60)->unique();
                $table->foreignId('pasien_id')->constrained('pasien')->restrictOnDelete();
                $table->foreignId('rekam_medis_id')->nullable()->constrained('rekam_medis')->nullOnDelete();
                $table->foreignId('transaksi_id')->nullable()->constrained('transaksi')->nullOnDelete();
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
                $table->index(['pasien_id', 'tanggal_terbit']);
            });
        }

        if (! Schema::hasTable('obat_logs')) {
            Schema::create('obat_logs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('layanan_id')->constrained('layanan')->restrictOnDelete();
                $table->string('tipe', 20);
                $table->unsignedInteger('jumlah');
                $table->unsignedInteger('stok_sebelum');
                $table->unsignedInteger('stok_sesudah');
                $table->string('keterangan', 255)->nullable();
                $table->foreignId('transaksi_id')->nullable()->constrained('transaksi')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->dateTime('tanggal');
                $table->timestamps();
                $table->index(['layanan_id', 'tanggal']);
            });
        }

        if (! Schema::hasTable('pembayaran_antrian')) {
            Schema::create('pembayaran_antrian', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('pembayaran_id')->unique()->constrained('pembayaran')->cascadeOnDelete();
                $table->foreignId('antrian_id')->constrained('antrian')->restrictOnDelete();
                $table->foreignId('transaksi_id')->constrained('transaksi')->restrictOnDelete();
                $table->decimal('nominal_terkait', 12, 2);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pembayaran_rme')) {
            Schema::create('pembayaran_rme', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('pembayaran_id')->unique()->constrained('pembayaran')->cascadeOnDelete();
                $table->foreignId('rekam_medis_id')->constrained('rekam_medis')->restrictOnDelete();
                $table->foreignId('transaksi_id')->constrained('transaksi')->restrictOnDelete();
                $table->decimal('nominal_terkait', 12, 2);
                $table->timestamps();
            });
        }

        DB::table('master_status_antrian')->insertOrIgnore([
            ['kode' => 'menunggu', 'nama_status' => 'Menunggu', 'urutan' => 1, 'is_final' => false, 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'dipanggil', 'nama_status' => 'Dipanggil', 'urutan' => 2, 'is_final' => false, 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'dilayani', 'nama_status' => 'Sedang dilayani', 'urutan' => 3, 'is_final' => false, 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'selesai', 'nama_status' => 'Selesai', 'urutan' => 4, 'is_final' => true, 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'batal', 'nama_status' => 'Dibatalkan', 'urutan' => 5, 'is_final' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        $tables = [
            'pasien',
            'layanan',
            'rekam_medis',
            'master_status_antrian',
            'antrian',
            'riwayat_transisi_status',
            'rme_resep',
            'rme_item_resep',
            'antrian_resep',
            'riwayat_antrian_resep',
            'dokumen_terbit',
            'surat_keterangan_sehat',
            'obat_logs',
            'pembayaran_antrian',
            'pembayaran_rme',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && DB::table($table)->exists()) {
                throw new RuntimeException("Migration rollback refused because {$table} contains data.");
            }
        }

        foreach (array_reverse($tables) as $table) {
            Schema::dropIfExists($table);
        }
    }
};
