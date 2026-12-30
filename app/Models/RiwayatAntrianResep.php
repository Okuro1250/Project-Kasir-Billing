<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatAntrianResep extends Model
{
    protected $table = 'riwayat_antrian_resep';

    protected $fillable = [
        'antrian_resep_id',
        'status_sebelum_id',
        'status_sesudah_id',
        'user_id',
        'catatan',
        'berubah_pada',
    ];

    protected function casts(): array
    {
        return [
            'berubah_pada' => 'datetime',
        ];
    }

    public function antrianResep(): BelongsTo
    {
        return $this->belongsTo(AntrianResep::class);
    }

    public function statusSebelum(): BelongsTo
    {
        return $this->belongsTo(MasterStatusAntrian::class, 'status_sebelum_id');
    }

    public function statusSesudah(): BelongsTo
    {
        return $this->belongsTo(MasterStatusAntrian::class, 'status_sesudah_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
