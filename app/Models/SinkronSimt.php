<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SinkronSimt extends Model
{
    use HasFactory;

    protected $table = 'sinkron_simt';

    protected $fillable = [
        'pengajuan_id',
        'nomor_registrasi_kr',
        'status_nasional',
        'tanggal_sinkron',
        'operator_id',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sinkron' => 'datetime',
        ];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPrestasi::class, 'pengajuan_id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_nasional) {
            'belum_sinkron' => 'Belum Sinkron',
            'proses' => 'Proses',
            'terdaftar' => 'Terdaftar',
            'ditolak' => 'Ditolak',
            default => ucfirst(str_replace('_', ' ', $this->status_nasional)),
        };
    }
}
