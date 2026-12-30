<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterStatusAntrian extends Model
{
    protected $table = 'master_status_antrian';

    protected $fillable = [
        'kode',
        'nama_status',
        'urutan',
        'is_final',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_final' => 'boolean',
        ];
    }

    public function antrean(): HasMany
    {
        return $this->hasMany(Antrian::class, 'status_id');
    }

    public function antreanResep(): HasMany
    {
        return $this->hasMany(AntrianResep::class, 'status_id');
    }
}
