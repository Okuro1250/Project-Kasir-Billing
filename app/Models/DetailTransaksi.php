<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi';

    protected $fillable = [
        'transaksi_id',
        'layanan_id',
        'nama_item',
        'jenis_item',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'kena_diskon',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'kena_diskon' => 'boolean',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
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
