<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function getJenisLabelAttribute(): string
    {
        return match ($this->jenis_item) {
            'konsultasi' => 'Konsultasi',
            'tindakan' => 'Tindakan',
            'obat' => 'Obat',
            'sks' => 'SKS',
            default => ucfirst($this->jenis_item),
        };
    }
}
