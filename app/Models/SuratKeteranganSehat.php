<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratKeteranganSehat extends Model
{
    use HasFactory;

    protected $table = 'surat_keterangan_sehat';

    protected $fillable = [
        'nomor_surat',
        'pasien_id',
        'rekam_medis_id',
        'transaksi_id',
        'user_id',
        'tanggal_terbit',
        'keperluan',
        'hasil_pemeriksaan',
        'berat_badan',
        'tinggi_badan',
        'tekanan_darah',
        'golongan_darah',
        'keterangan',
        'status_validasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
        ];
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class);
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function generateNomorSurat(): string
    {
        $bulanRomawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $romawi = $bulanRomawi[(int) now()->format('n')];
        $tahun = now()->format('Y');
        $seq = self::whereYear('tanggal_terbit', $tahun)->count() + 1;

        return sprintf('440/SKS/DSM-UNISA/%s/%s/%03d', $romawi, $tahun, $seq);
    }
}
