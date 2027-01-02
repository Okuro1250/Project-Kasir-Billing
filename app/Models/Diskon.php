<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Diskon extends Model
{
    use HasFactory;

    protected $table = 'diskon';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'nama_diskon',
        'kategori_diskon',
        'nilai_diskon',
        'target_warga',
        'berlaku_untuk_sks',
        'status_diskon',
        'jenis_nilai',
        'status_aktif',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'nilai_diskon' => 'decimal:2',
            'berlaku_untuk_sks' => 'boolean',
            'status_aktif' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $diskon): void {
            $id = $diskon->id_diskon ?: 'DS-'.Str::ulid();
            $diskon->setAttribute('id_diskon', $id);
            $diskon->setAttribute('id', $id);
        });

        static::saving(function (self $diskon): void {
            $diskon->setAttribute(
                'jenis_nilai',
                $diskon->kategori_diskon === 'persen' ? 'persentase' : 'nominal'
            );
            $diskon->setAttribute('status_aktif', $diskon->status_diskon === 'aktif');
        });
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function getLabelNilaiAttribute(): string
    {
        if ($this->kategori_diskon === 'persen') {
            return rtrim(rtrim(number_format((float) $this->nilai_diskon, 2, ',', '.'), '0'), ',').'%';
        }

        return 'Rp '.number_format((float) $this->nilai_diskon, 0, ',', '.');
    }

    public function hitungPotongan(float $basis): float
    {
        if ($this->status_diskon !== 'aktif' || $basis <= 0) {
            return 0;
        }

        if ($this->kategori_diskon === 'persen') {
            $persen = min(100, max(0, (float) $this->nilai_diskon));

            return round($basis * ($persen / 100), 2);
        }

        return round(min($basis, max(0, (float) $this->nilai_diskon)), 2);
    }
}
