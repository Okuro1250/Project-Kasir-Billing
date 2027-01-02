<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class MetodePembayaran extends Model
{
    use HasFactory;

    protected $table = 'metode_pembayaran';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode',
        'nama_metode',
        'icon',
        'keterangan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $metode): void {
            $id = $metode->id_metode ?: 'MP-'.Str::ulid();
            $metode->setAttribute('id_metode', $id);
            $metode->setAttribute('id', $id);
        });
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function isTunai(): bool
    {
        $kode = Str::lower((string) $this->kode);
        $nama = Str::lower($this->nama_metode);

        return in_array($kode, ['tunai', 'cash'], true)
            || Str::contains($nama, ['tunai', 'cash']);
    }
}
