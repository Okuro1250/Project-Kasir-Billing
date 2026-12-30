<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranRme extends Model
{
    protected $table = 'pembayaran_rme';

    protected $fillable = [
        'pembayaran_id',
        'rekam_medis_id',
        'transaksi_id',
        'nominal_terkait',
    ];

    protected function casts(): array
    {
        return [
            'nominal_terkait' => 'decimal:2',
        ];
    }

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class);
    }

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class);
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }
}
