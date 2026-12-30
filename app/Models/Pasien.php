<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasien';

    protected $fillable = [
        'no_rm',
        'nim_ktm',
        'nama_pasien',
        'jenis_kelamin',
        'tanggal_lahir',
        'no_telepon',
        'alamat',
        'status_warga',
        'poli_tujuan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function rekamMedis(): HasMany
    {
        return $this->hasMany(RekamMedis::class);
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function suratKeteranganSehat(): HasMany
    {
        return $this->hasMany(SuratKeteranganSehat::class);
    }

    public function antrean(): HasMany
    {
        return $this->hasMany(Antrian::class);
    }

    public function resep(): HasMany
    {
        return $this->hasMany(RmeResep::class);
    }

    public function dokumenTerbit(): HasMany
    {
        return $this->hasMany(DokumenTerbit::class);
    }

    public function getInisialAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->nama_pasien));
        $first = strtoupper(mb_substr($parts[0] ?? 'P', 0, 1));
        $second = strtoupper(mb_substr($parts[1] ?? '', 0, 1));

        return $first.$second;
    }

    public function getStatusWargaLabelAttribute(): string
    {
        return match ($this->status_warga) {
            'mahasiswa_unisa' => 'Mahasiswa UNISA (DSM)',
            'sivitas_unisa' => 'Sivitas UNISA (DSM)',
            default => 'Umum / Non-UNISA',
        };
    }

    public function isWargaUnisa(): bool
    {
        return in_array($this->status_warga, ['mahasiswa_unisa', 'sivitas_unisa'], true);
    }
}
