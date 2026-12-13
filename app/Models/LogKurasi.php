<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogKurasi extends Model
{
    use HasFactory;

    protected $table = 'log_kurasi';

    protected $fillable = [
        'pengajuan_id',
        'kurator_id',
        'status_aksi',
        'catatan',
    ];

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPrestasi::class, 'pengajuan_id');
    }

    public function kurator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kurator_id');
    }
}
