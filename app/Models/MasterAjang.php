<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterAjang extends Model
{
    use HasFactory;

    protected $table = 'master_ajang';

    protected $fillable = [
        'nama_ajang',
        'penyelenggara',
        'bidang',
        'tingkat',
        'is_verified',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pengajuanPrestasi(): HasMany
    {
        return $this->hasMany(PengajuanPrestasi::class, 'ajang_id');
    }
}
