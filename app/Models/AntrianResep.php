<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AntrianResep extends Model
{
    protected $table = 'antrian_resep';

    protected $fillable = [
        'nomor_antrian',
        'tanggal_antrian',
        'rme_resep_id',
        'pasien_id',
        'rekam_medis_id',
        'status_id',
        'created_by',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_antrian' => 'date',
        ];
    }

    public function resep(): BelongsTo
    {
        return $this->belongsTo(RmeResep::class, 'rme_resep_id');
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(MasterStatusAntrian::class, 'status_id');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatAntrianResep::class)->orderBy('berubah_pada');
    }
}
