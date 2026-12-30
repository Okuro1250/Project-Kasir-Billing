<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenRme extends Model
{
    protected $table = 'dokumen_rme';

    protected $fillable = [
        'external_id',
        'nomor_dokumen',
        'jenis_dokumen',
        'no_rm',
        'nama_pasien',
        'nama_file',
        'mime_type',
        'ukuran_file',
        'file_url',
        'tanggal_terbit',
        'status',
        'diterima_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'diterima_pada' => 'datetime',
            'ukuran_file' => 'integer',
        ];
    }
}
