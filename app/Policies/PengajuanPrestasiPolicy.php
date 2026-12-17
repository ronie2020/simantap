<?php

namespace App\Policies;

use App\Models\PengajuanPrestasi;
use App\Models\User;

class PengajuanPrestasiPolicy
{
    public function view(User $user, PengajuanPrestasi $pengajuan): bool
    {
        return $pengajuan->user_id === $user->id
            || $user->hasAnyRole(['pembina', 'kurator', 'admin'])
            || $pengajuan->anggotaUsers()->where('users.id', $user->id)->exists();
    }

    public function update(User $user, PengajuanPrestasi $pengajuan): bool
    {
        return $pengajuan->user_id === $user->id
            && in_array($pengajuan->status_kurasi, [
                PengajuanPrestasi::STATUS_PERLU_REVISI,
                PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA,
            ], true);
    }

    public function delete(User $user, PengajuanPrestasi $pengajuan): bool
    {
        return ($pengajuan->user_id === $user->id
            && $pengajuan->status_kurasi !== PengajuanPrestasi::STATUS_TERKURASI)
            || $user->hasRole('admin');
    }

    public function verifyAsPembina(User $user, PengajuanPrestasi $pengajuan): bool
    {
        return $user->hasAnyRole(['pembina', 'admin'])
            && $pengajuan->status_kurasi === PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA;
    }

    public function verifyAsKurator(User $user, PengajuanPrestasi $pengajuan): bool
    {
        return $user->hasAnyRole(['kurator', 'admin'])
            && in_array($pengajuan->status_kurasi, [
                PengajuanPrestasi::STATUS_MENUNGGU_KURATOR,
                PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA,
            ], true);
    }
}
