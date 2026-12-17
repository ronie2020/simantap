<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'nomor_induk',
        'sso_id',
        'nama_lengkap',
        'email',
        'password',
        'kelas',
        'bidang_minat',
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
        ];
    }

    /**
     * Kompatibilitas dengan komponen default Laravel yang mengakses $user->name.
     */
    public function getNameAttribute(): string
    {
        return $this->nama_lengkap ?? '';
    }

    public function pengajuanPrestasi(): HasMany
    {
        return $this->hasMany(PengajuanPrestasi::class);
    }

    public function prestasiTim(): BelongsToMany
    {
        return $this->belongsToMany(PengajuanPrestasi::class, 'pengajuan_prestasi_anggota', 'user_id', 'pengajuan_id')
            ->withPivot('peran')
            ->withTimestamps();
    }

    public function semuaPrestasiQuery(): Builder
    {
        return PengajuanPrestasi::forUser($this);
    }

    public function prestasiTerkurasi(): HasMany
    {
        return $this->hasMany(PengajuanPrestasi::class)->where('status_kurasi', 'terkurasi');
    }

    public function logKurasi(): HasMany
    {
        return $this->hasMany(LogKurasi::class, 'kurator_id');
    }

    public function getTotalPoinAttribute(): int
    {
        return (int) $this->prestasiTerkurasi()->sum('poin');
    }

    public function getRoleLabelAttribute(): string
    {
        if ($this->hasRole('admin')) {
            return 'Admin / Operator SIMT';
        }
        if ($this->hasRole('kurator')) {
            return 'Kurator (Wakasek)';
        }
        if ($this->hasRole('pembina')) {
            return 'Pembina';
        }

        return 'Siswa';
    }
}
