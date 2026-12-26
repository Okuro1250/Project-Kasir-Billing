<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'jabatan',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function rekamMedis(): HasMany
    {
        return $this->hasMany(RekamMedis::class);
    }

    public function suratKeteranganSehat(): HasMany
    {
        return $this->hasMany(SuratKeteranganSehat::class);
    }

    public function getInisialAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        $first = strtoupper(mb_substr($parts[0] ?? 'U', 0, 1));
        $second = strtoupper(mb_substr($parts[1] ?? '', 0, 1));

        return $first . $second;
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Admin Kasir',
            'kasir' => 'Petugas Kasir',
            'petugas_klinik' => 'Petugas Klinik',
            default => ucfirst($this->role),
        };
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
