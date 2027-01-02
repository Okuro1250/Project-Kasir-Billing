<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_transaksi',
        'id_rme',
        'pasien_id',
        'rekam_medis_id',
        'user_id',
        'diskon_id',
        'total_bayar',
        'total_pendapatan',
        'tanggal_transaksi',
        'subtotal_biaya',
        'nominal_diskon',
        'total_biaya',
        'total_diskon',
        'total_akhir',
        'total_dibayar',
        'sisa_tunggakan',
        'status_pembayaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'datetime',
            'total_bayar' => 'decimal:2',
            'total_pendapatan' => 'decimal:2',
            'subtotal_biaya' => 'decimal:2',
            'nominal_diskon' => 'decimal:2',
            'total_biaya' => 'decimal:2',
            'total_diskon' => 'decimal:2',
            'total_akhir' => 'decimal:2',
            'total_dibayar' => 'decimal:2',
            'sisa_tunggakan' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $transaksi): void {
            $id = $transaksi->id_transaksi ?: 'TRX-'.Str::ulid();
            $transaksi->setAttribute('id_transaksi', $id);
            $transaksi->setAttribute('id', $id);
        });
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class);
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function diskon(): BelongsTo
    {
        return $this->belongsTo(Diskon::class);
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function suratKeteranganSehat(): HasOne
    {
        return $this->hasOne(SuratKeteranganSehat::class);
    }

    /**
     * Hitung ulang subtotal, diskon DSM (kecuali SKS), total, pembayaran, dan status (FR-03, FR-04, FR-10, FR-11).
     */
    public function hitungUlangTotal(): self
    {
        $details = $this->detailTransaksi()->get();
        $subtotal = (float) $details->sum('subtotal');
        $basisDiskon = (float) $details->where('kena_diskon', true)->sum('subtotal');

        $nominalDiskon = 0.0;
        if ($this->diskon_id) {
            $diskon = Diskon::find($this->diskon_id);
            if ($diskon && $diskon->status_diskon === 'aktif') {
                $targetBasis = $diskon->berlaku_untuk_sks ? $subtotal : $basisDiskon;
                $nominalDiskon = $diskon->hitungPotongan($targetBasis);
            }
        }

        $totalBiaya = max(0, round($subtotal - $nominalDiskon, 2));

        $pembayaranBerhasil = $this->pembayaran()
            ->where('status_pembayaran', 'berhasil')
            ->get();

        $totalDibayar = (float) $pembayaranBerhasil->sum('nominal_diterapkan');
        $sisaTunggakan = max(0, round($totalBiaya - $totalDibayar, 2));

        if ($details->count() === 0) {
            $status = 'belum_dibayar';
        } elseif ($totalBiaya == 0.0 && $pembayaranBerhasil->count() > 0) {
            $status = 'lunas';
        } elseif ($totalBiaya > 0.0 && $totalDibayar >= $totalBiaya) {
            $status = 'lunas';
        } elseif ($totalDibayar > 0.0) {
            $status = 'dibayar_sebagian';
        } else {
            $status = 'belum_dibayar';
        }

        $this->update([
            'subtotal_biaya' => $subtotal,
            'nominal_diskon' => $nominalDiskon,
            'total_biaya' => $subtotal,
            'total_diskon' => $nominalDiskon,
            'total_akhir' => $totalBiaya,
            'total_bayar' => $totalBiaya,
            'total_dibayar' => $totalDibayar,
            'sisa_tunggakan' => $sisaTunggakan,
            'status_pembayaran' => $status,
        ]);

        return $this->refresh();
    }

    public function hasSksItem(): bool
    {
        return $this->detailTransaksi()->where('jenis_item', 'sks')->exists();
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_pembayaran) {
            'lunas' => 'Lunas',
            'dibayar_sebagian' => 'Dibayar sebagian',
            default => 'Menunggu pembayaran',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status_pembayaran) {
            'lunas' => 'status-lunas',
            'dibayar_sebagian' => 'status-sebagian',
            default => 'status-menunggu',
        };
    }

    public static function generateKode(): string
    {
        $prefix = 'TRX-'.now()->format('ymd').'-';
        $last = self::where('kode_transaksi', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('kode_transaksi');

        $seq = 1;
        if ($last) {
            $parts = explode('-', $last);
            $seq = ((int) end($parts)) + 1;
        }

        return $prefix.str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
