<?php

namespace App\Exports;

use App\Models\PengajuanPrestasi;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SimtRekapExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return PengajuanPrestasi::with(['user', 'ajang', 'sinkronSimt'])
            ->where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI)
            ->orderByDesc('tanggal_sertifikat')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Kode Tiket',
            'NISN',
            'Nama Siswa',
            'Kelas',
            'Pembagian Lomba',
            'Nama Ajang',
            'Penyelenggara',
            'Rumpun Talenta',
            'Status Kurasi',
            'Jenis Ajang',
            'Tingkatan Prestasi',
            'Cabang Lomba',
            'Capaian',
            'Kepesertaan',
            'Ketua Tim',
            'Anggota Tim',
            'Tanggal Sertifikat',
            'Poin',
            'Status SIMT',
            'No. Registrasi KR',
            'Tanggal Sinkron',
        ];
    }

    /**
     * @param  PengajuanPrestasi  $row
     */
    public function map($row): array
    {
        return [
            $row->kode_tiket,
            $row->user->nomor_induk ?? '-',
            $row->user->nama_lengkap ?? '-',
            $row->user->kelas ?? '-',
            $row->pembagian_lomba ?? '-',
            $row->ajang->nama_ajang ?? '-',
            $row->ajang->penyelenggara ?? '-',
            $row->rumpun_talenta ?: ($row->ajang->bidang ?? '-'),
            $row->kategori_kurasi ?? '-',
            $row->jenis_ajang ?? '-',
            $row->tingkat_prestasi ?: ($row->ajang->tingkat ?? '-'),
            $row->cabang_lomba,
            $row->capaian,
            $row->kepesertaan,
            $row->ketua_tim ?? '-',
            ! empty($row->anggota_tim) ? implode(', ', $row->anggota_tim) : '-',
            $row->tanggal_sertifikat?->format('Y-m-d'),
            $row->poin,
            $row->sinkronSimt?->status_label ?? 'Belum Sinkron',
            $row->sinkronSimt?->nomor_registrasi_kr ?? '-',
            $row->sinkronSimt?->tanggal_sinkron?->format('Y-m-d H:i') ?? '-',
        ];
    }
}
