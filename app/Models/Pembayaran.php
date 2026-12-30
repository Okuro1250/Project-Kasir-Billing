<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'kode_pembayaran',
        'transaksi_id',
        'metode_pembayaran_id',
        'user_id',
        'tanggal_pembayaran',
        'nominal_pembayaran',
        'nominal_bayar',
        'nominal_diterapkan',
        'kembalian',
        'referensi_non_tunai',
        'status_pembayaran',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pembayaran' => 'datetime',
            'nominal_pembayaran' => 'decimal:2',
            'nominal_bayar' => 'decimal:2',
            'nominal_diterapkan' => 'decimal:2',
            'kembalian' => 'decimal:2',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function metodePembayaran(): BelongsTo
    {
        return $this->belongsTo(MetodePembayaran::class);
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pembayaranAntrian(): HasOne
    {
        return $this->hasOne(PembayaranAntrian::class);
    }

    public function pembayaranRme(): HasOne
    {
        return $this->hasOne(PembayaranRme::class);
    }

    public static function generateKode(): string
    {
        $prefix = 'PAY-'.now()->format('ymd').'-';
        $last = self::where('kode_pembayaran', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('kode_pembayaran');

        $seq = 1;
        if ($last) {
            $parts = explode('-', $last);
            $seq = ((int) end($parts)) + 1;
        }

        return $prefix.str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
