<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RmeKunjungan extends Model
{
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
    ];
}
