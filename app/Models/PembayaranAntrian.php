<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranAntrian extends Model
{
    protected $table = 'pembayaran_antrian';

    protected $fillable = [
        'pembayaran_id',
        'antrian_id',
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

    public function antrian(): BelongsTo
    {
        return $this->belongsTo(Antrian::class);
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }
}
