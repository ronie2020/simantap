<?php

namespace App\Services;

class PoinCalculator
{
    public const TINGKAT_LIST = [
        'Kecamatan/Komisariat',
        'Kabupaten',
        'Regional',
        'Provinsi',
        'Nasional',
        'Internasional',
    ];

    public const CAPAIAN_KHUSUS_GROUP = 'Juara Harapan / Penghargaan Khusus / Honorable Mention';

    public const CAPAIAN_KHUSUS_LIST = [
        'Juara Harapan',
        'Penghargaan Khusus',
        'Honorable Mention',
    ];

    public const CAPAIAN_LIST = [
        'Juara 1',
        'Juara 2',
        'Juara 3',
        self::CAPAIAN_KHUSUS_GROUP,
        'Finalis',
        'Semi Finalis',
        'Kualifikasi',
    ];

    public const BIDANG_LIST = [
        'Sains, Riset, dan Inovasi',
        'Olahraga dan Ketangkasan',
        'Seni Budaya',
        'Bahasa dan Sastra',
        'Keagamaan',
    ];

    public const KATEGORI_KURASI_LIST = [
        'Ajang Talenta Kemendikdasmen',
        'Terkurasi Puspresnas',
        'Terkurasi Sekolah',
    ];

    public const JENIS_AJANG_LIST = [
        'Ajang Kompetisi',
        'Non Kompetisi',
        'Non Ajang',
    ];

    public const PEMBAGIAN_LOMBA_LIST = [
        'Kepala Sekolah',
        'Guru',
        'Tenaga Pendidik / Tenaga Kependidikan',
        'Murid / Peserta Didik / Siswa',
    ];

    private const TINGKAT_BOBOT = [
        'Kecamatan/Komisariat' => 20,
        'Kabupaten' => 35,
        'Regional' => 45,
        'Provinsi' => 60,
        'Nasional' => 100,
        'Internasional' => 150,
        // Legacy fallbacks
        'Sekolah' => 10,
        'Kecamatan' => 20,
    ];

    private const CAPAIAN_MULTIPLIER = [
        'Juara 1' => 1.5,
        'Juara 2' => 1.25,
        'Juara 3' => 1.0,
        'Juara Harapan' => 0.8,
        'Penghargaan Khusus' => 0.8,
        'Honorable Mention' => 0.8,
        self::CAPAIAN_KHUSUS_GROUP => 0.8,
        'Finalis' => 0.6,
        'Semi Finalis' => 0.4,
        'Kualifikasi' => 0.2,
        // Legacy fallbacks
        'Medali Emas' => 1.5,
        'Medali Perak' => 1.25,
        'Medali Perunggu' => 1.0,
        'Harapan 1' => 0.8,
        'Harapan 2' => 0.7,
        'Harapan 3' => 0.6,
        'Peserta' => 0.2,
    ];

    public static function hitung(string $tingkat, string $capaian): int
    {
        $base = self::TINGKAT_BOBOT[$tingkat] ?? 10;
        $multiplier = self::CAPAIAN_MULTIPLIER[$capaian] ?? 0.2;

        return (int) round($base * $multiplier);
    }

    public static function matrix(): array
    {
        $rows = [];
        foreach (self::TINGKAT_LIST as $tingkat) {
            $rows[$tingkat] = [];
            foreach (self::CAPAIAN_LIST as $capaian) {
                $rows[$tingkat][$capaian] = self::hitung($tingkat, $capaian);
            }
        }

        return $rows;
    }
}
