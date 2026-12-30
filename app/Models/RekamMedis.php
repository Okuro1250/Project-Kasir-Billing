<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RekamMedis extends Model
{
    use HasFactory;

    protected $table = 'rekam_medis';

    protected $fillable = [
        'no_kunjungan',
        'pasien_id',
        'user_id',
        'tanggal_periksa',
        'poli_tujuan',
        'keluhan',
        'catatan_pelayanan',
        'hasil_pemeriksaan',
        'berat_badan',
        'tinggi_badan',
        'tekanan_darah',
        'golongan_darah',
        'status_verifikasi_diskon',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_periksa' => 'datetime',
            'status_verifikasi_diskon' => 'boolean',
        ];
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transaksi(): HasOne
    {
        return $this->hasOne(Transaksi::class);
    }

    public function suratKeteranganSehat(): HasOne
    {
        return $this->hasOne(SuratKeteranganSehat::class);
    }

    public function antrean(): HasOne
    {
        return $this->hasOne(Antrian::class);
    }

    public function resep(): HasMany
    {
        return $this->hasMany(RmeResep::class);
    }

    public function pembayaranRme(): HasMany
    {
        return $this->hasMany(PembayaranRme::class);
    }
}
