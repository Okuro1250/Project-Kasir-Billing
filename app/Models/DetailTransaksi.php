<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $detail): void {
            $id = $detail->id_detail_transaksi ?: 'DT-'.Str::ulid();
            $detail->setAttribute('id_detail_transaksi', $id);
            $detail->setAttribute('id', $id);
        });
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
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
