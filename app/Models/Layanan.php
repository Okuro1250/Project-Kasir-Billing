<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';

    protected $fillable = [
        'kode_layanan',
        'nama_layanan',
        'jenis_item',
        'deskripsi_layanan',
        'tarif_layanan',
        'satuan',
        'stok',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tarif_layanan' => 'decimal:2',
            'stok' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function obatLogs(): HasMany
    {
        return $this->hasMany(ObatLog::class);
    }

    public function resep(): HasMany
    {
        return $this->hasMany(RmeItemResep::class);
    }

    public function getJenisLabelAttribute(): string
    {
        return match ($this->jenis_item) {
            'konsultasi' => 'Konsultasi',
            'tindakan' => 'Tindakan Medis',
            'obat' => 'Obat',
            'sks' => 'Surat Keterangan Sehat',
            default => ucfirst($this->jenis_item),
        };
    }
}
