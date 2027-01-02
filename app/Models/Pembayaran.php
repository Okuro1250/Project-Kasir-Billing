<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_pembayaran',
        'transaksi_id',
        'metode_pembayaran_id',
        'nominal_pembayaran',
        'user_id',
        'tanggal_pembayaran',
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

    protected static function booted(): void
    {
        static::creating(function (self $pembayaran): void {
            $id = $pembayaran->id_pembayaran ?: 'PB-'.Str::ulid();
            $pembayaran->setAttribute('id_pembayaran', $id);
            $pembayaran->setAttribute('id', $id);
        });

        static::saving(function (self $pembayaran): void {
            $pembayaran->setAttribute('id_metode', $pembayaran->metode_pembayaran_id);
            $pembayaran->setAttribute(
                'nominal_pembayaran',
                $pembayaran->nominal_diterapkan ?? $pembayaran->nominal_bayar ?? $pembayaran->nominal_pembayaran
            );
        });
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
