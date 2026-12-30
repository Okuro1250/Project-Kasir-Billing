<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RmeResep extends Model
{
    protected $table = 'rme_resep';

    protected $fillable = [
        'nomor_resep',
        'rekam_medis_id',
        'pasien_id',
        'user_id',
        'tanggal_resep',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_resep' => 'datetime',
        ];
    }

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class);
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function itemResep(): HasMany
    {
        return $this->hasMany(RmeItemResep::class);
    }

    public function antrian(): HasMany
    {
        return $this->hasMany(AntrianResep::class);
    }
}
