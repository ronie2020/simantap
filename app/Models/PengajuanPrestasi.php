<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengajuanPrestasi extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_prestasi';

    public const STATUS_MENUNGGU_PEMBINA = 'menunggu_pembina';
    public const STATUS_MENUNGGU_KURATOR = 'menunggu_kurator';
    public const STATUS_TERKURASI = 'terkurasi';
    public const STATUS_PERLU_REVISI = 'perlu_revisi';

    public const KURASI_KEMENDIKDASMEN = 'Ajang Talenta Kemendikdasmen';
    public const KURASI_PUSPRESNAS = 'Terkurasi Puspresnas';
    public const KURASI_SEKOLAH = 'Terkurasi Sekolah';

    protected $fillable = [
        'kode_tiket',
        'user_id',
        'ajang_id',
        'cabang_lomba',
        'rumpun_talenta',
        'kategori_kurasi',
        'jenis_ajang',
        'tingkat_prestasi',
        'pembagian_lomba',
        'capaian',
        'kepesertaan',
        'ketua_tim',
        'anggota_tim',
        'tanggal_sertifikat',
        'file_sertifikat',
        'file_sk',
        'foto_kegiatan',
        'poin',
        'status_kurasi',
        'catatan_revisi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sertifikat' => 'date',
            'poin' => 'integer',
            'anggota_tim' => 'array',
        ];
    }

    public static function generateKodeTiket(): string
    {
        do {
            $kode = 'SIM-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (self::where('kode_tiket', $kode)->exists());

        return $kode;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function anggotaUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pengajuan_prestasi_anggota', 'pengajuan_id', 'user_id')
            ->withPivot('peran')
            ->withTimestamps();
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $q) use ($user) {
            $q->where('user_id', $user->id)
                ->orWhereHas('anggotaUsers', fn (Builder $sub) => $sub->where('users.id', $user->id));
        });
    }

    public function berkasPath(string $jenis): ?string
    {
        return match ($jenis) {
            'sertifikat' => $this->file_sertifikat,
            'sk' => $this->file_sk,
            'foto' => $this->foto_kegiatan,
            default => null,
        };
    }

    public function hasBerkas(string $jenis): bool
    {
        $path = $this->berkasPath($jenis);

        return ! empty($path) && Storage::disk('public')->exists($path);
    }

    public function getRumpunLabelAttribute(): string
    {
        return $this->rumpun_talenta ?: ($this->ajang->bidang ?? '-');
    }

    public function getTingkatLabelAttribute(): string
    {
        return $this->tingkat_prestasi ?: ($this->ajang->tingkat ?? '-');
    }

    public function getKategoriKurasiLabelAttribute(): string
    {
        return $this->kategori_kurasi ?: self::KURASI_SEKOLAH;
    }

    public function getPembagianLabelAttribute(): string
    {
        return $this->pembagian_lomba ?: 'Murid / Peserta Didik / Siswa';
    }

    public function ajang(): BelongsTo
    {
        return $this->belongsTo(MasterAjang::class, 'ajang_id');
    }

    public function logKurasi(): HasMany
    {
        return $this->hasMany(LogKurasi::class, 'pengajuan_id')->latest();
    }

    public function sinkronSimt(): HasOne
    {
        return $this->hasOne(SinkronSimt::class, 'pengajuan_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_kurasi) {
            self::STATUS_MENUNGGU_PEMBINA => 'Menunggu Pembina',
            self::STATUS_MENUNGGU_KURATOR => 'Menunggu Kurator',
            self::STATUS_TERKURASI => 'Terkurasi',
            self::STATUS_PERLU_REVISI => 'Perlu Revisi',
            default => ucfirst(str_replace('_', ' ', $this->status_kurasi)),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status_kurasi) {
            self::STATUS_MENUNGGU_PEMBINA => 'bg-amber-100 text-amber-800 border-amber-200',
            self::STATUS_MENUNGGU_KURATOR => 'bg-sky-100 text-sky-800 border-sky-200',
            self::STATUS_TERKURASI => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_PERLU_REVISI => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }
}
