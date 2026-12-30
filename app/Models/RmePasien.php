<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RmePasien extends Model
{
    protected $table = 'pasien';

    protected $fillable = [
        'no_rm',
        'nim_ktm',
        'nama_pasien',
        'jenis_kelamin',
        'tanggal_lahir',
        'no_telepon',
        'alamat',
        'status_warga',
        'poli_tujuan',
    ];
}
