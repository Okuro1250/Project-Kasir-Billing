<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DokumenTerbit extends Model
{
    protected $table = 'dokumen_terbit';

    protected $fillable = [
        'nomor_dokumen',
        'jenis_dokumen',
        'pasien_id',
        'rekam_medis_id',
        'user_id',
        'tanggal_terbit',
        'keperluan',
        'diagnosis',
        'isi_dokumen',
        'rekomendasi',
        'tujuan_rujukan',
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

    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function generateNomor(string $jenisDokumen): string
    {
        $prefix = strtoupper(substr($jenisDokumen, 0, 3));

        return $prefix.'/'.now()->format('Ymd').'/'.Str::upper(Str::random(8));
    }
}
