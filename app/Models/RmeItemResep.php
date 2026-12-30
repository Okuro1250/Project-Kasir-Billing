<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RmeItemResep extends Model
{
    protected $table = 'rme_item_resep';

    protected $fillable = [
        'rme_resep_id',
        'layanan_id',
        'nama_obat',
        'dosis',
        'frekuensi',
        'durasi',
        'jumlah',
        'instruksi',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
        ];
    }

    public function resep(): BelongsTo
    {
        return $this->belongsTo(RmeResep::class, 'rme_resep_id');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }
}
