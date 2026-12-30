<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Antrian extends Model
{
    protected $table = 'antrian';

    protected $fillable = [
        'nomor_antrian',
        'tanggal_antrian',
        'pasien_id',
        'rekam_medis_id',
        'status_id',
        'created_by',
        'poli_tujuan',
        'sumber',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_antrian' => 'date',
        ];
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

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatTransisiStatus::class)->orderBy('berubah_pada');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public static function createForPatient(
        Pasien $pasien,
        string $poliTujuan,
        ?RekamMedis $rekamMedis,
        ?User $pembuat,
        string $sumber,
        ?string $catatan = null,
    ): self {
        $statusMenunggu = MasterStatusAntrian::query()->where('kode', 'menunggu')->firstOrFail();
        $antrian = self::create([
            'nomor_antrian' => 'TMP-'.Str::ulid(),
            'tanggal_antrian' => today(),
            'pasien_id' => $pasien->id,
            'rekam_medis_id' => $rekamMedis?->id,
            'status_id' => $statusMenunggu->id,
            'created_by' => $pembuat?->id,
            'poli_tujuan' => $poliTujuan,
            'sumber' => $sumber,
            'catatan' => $catatan,
        ]);

        $initial = substr((string) preg_replace('/[^A-Z]/', '', strtoupper($poliTujuan)), 0, 1) ?: 'A';
        $antrian->update([
            'nomor_antrian' => $initial.'-'.str_pad((string) $antrian->id, 3, '0', STR_PAD_LEFT),
        ]);

        RiwayatTransisiStatus::create([
            'antrian_id' => $antrian->id,
            'status_sebelum_id' => null,
            'status_sesudah_id' => $statusMenunggu->id,
            'user_id' => $pembuat?->id,
            'catatan' => 'Antrean dibuat.',
            'berubah_pada' => now(),
        ]);

        return $antrian->refresh();
    }
}
